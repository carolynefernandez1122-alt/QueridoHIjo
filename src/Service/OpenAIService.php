<?php

namespace App\Service;

use OpenAI;
use Psr\Log\LoggerInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class OpenAIService
{
    private $client;

    public function __construct(
        private LoggerInterface $logger,
        private string $projectDir,
        private string $apiKey,
        private string $model,
        private string $imageModel,
        private HttpClientInterface $httpClient
    ) {
        if (!$apiKey) {
            throw new \RuntimeException('OPENAI_API_KEY not configured in .env');
        }

        $this->client = OpenAI::client($apiKey);
    }

    /**
     * Génère un article de blog complet
     *
     * @param string $category Catégorie de l'article
     * @param array $recentTitles Titres récents à éviter
     * @return array ['title' => string, 'content' => string, 'excerpt' => string, 'metaDescription' => string, 'metaKeywords' => array, 'imagePrompt' => string, 'facebookPost' => string]
     */
    public function generateBlogPost(string $category, array $recentTitles = []): array
    {
        $this->logger->info('[OpenAI] Génération article pour catégorie: ' . $category);

        // Contexte adapté selon la catégorie
        $context = $this->getCategoryContext($category);

        // Contexte sur les articles récents
        $recentContext = '';
        if (!empty($recentTitles)) {
            $recentContext = "\n**Artículos recientes (EVITA temas similares)**:\n";
            foreach ($recentTitles as $title) {
                $recentContext .= "- $title\n";
            }
        }

        // Prompt pour générer l'article
        $prompt = <<<PROMPT
Eres un experto en contenido para el blog de QueridoHijo, una plataforma española que conecta familias con cuidadores profesionales de personas mayores.

**Categoría**: {$category}
**Contexto**: {$context}{$recentContext}

**Instrucciones**:
1. **Título**: Crea un título atractivo, optimizado para SEO, que responda a una necesidad real de la audiencia.
2. **Contenido**: Escribe un artículo completo en HTML con:
   - Una introducción empática que conecte con el lector
   - Estructura con subtítulos <h2> y <h3>
   - Listas cuando sea apropiado (<ul>, <ol>)
   - Párrafos bien espaciados (<p>)
   - Menciona sutilmente QueridoHijo cuando sea relevante
   - Adapta el tono y la longitud al tema (puede ser corto o largo según necesidad)
   - Incluye un CTA suave al final si es apropiado
3. **Extracto**: Un resumen atractivo de 2-3 líneas
4. **Meta Description**: 150-160 caracteres optimizados para Google
5. **Palabras clave**: 5-7 palabras clave relevantes (formato: array de strings)
6. **Prompt imagen**: Descripción detallada en inglés para DALL-E (estilo fotográfico profesional, cálido, positivo, contexto español)
7. **Post Facebook**: Un post corto y atractivo (2-3 líneas + emojis) que invite a leer el artículo completo en el sitio

**Público objetivo**: 50% familias buscando cuidadores, 50% cuidadores profesionales

**Formato de respuesta (JSON estricto)**:
{
  "title": "...",
  "content": "...",
  "excerpt": "...",
  "metaDescription": "...",
  "metaKeywords": ["palabra1", "palabra2", ...],
  "imagePrompt": "...",
  "facebookPost": "..."
}

**IMPORTANTE**: Devuelve SOLO el JSON válido, sin markdown, sin explicaciones adicionales.
PROMPT;

        try {
            // GPT-5 : appel direct à l'API REST (le SDK PHP ne le supporte pas encore)
            $fullPrompt = "Eres un experto en redacción de contenido SEO para blogs de salud y cuidado de personas mayores en España.\n\n" . $prompt;

            $content = $this->callGPT5Api($fullPrompt);
            $this->logger->info('[OpenAI] Réponse brute: ' . substr($content, 0, 200) . '...');

            // Nettoyer la réponse (enlever markdown si présent)
            $content = preg_replace('/^```json\s*|\s*```$/m', '', trim($content));

            $data = json_decode($content, true);

            if (!$data) {
                throw new \RuntimeException('Réponse OpenAI invalide (JSON non parsable): ' . $content);
            }

            // Validation des champs requis
            $required = ['title', 'content', 'excerpt', 'metaDescription', 'metaKeywords', 'imagePrompt', 'facebookPost'];
            foreach ($required as $field) {
                if (!isset($data[$field])) {
                    throw new \RuntimeException("Champ manquant dans la réponse OpenAI: {$field}");
                }
            }

            $this->logger->info('[OpenAI] Article généré avec succès: ' . $data['title']);
            return $data;

        } catch (\Exception $e) {
            $this->logger->error('[OpenAI] Erreur génération article: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Génère une image via DALL-E
     *
     * @param string $prompt Description de l'image à générer
     * @param string $slug Slug de l'article (pour le nom du fichier)
     * @return string Chemin relatif de l'image sauvegardée
     */
    public function generateImage(string $prompt, string $slug): string
    {
        $this->logger->info('[OpenAI] Génération image pour: ' . $slug);

        // Ajouter contexte de base pour cohérence visuelle
        $enhancedPrompt = $prompt . ". Professional photography, warm colors, natural lighting, positive atmosphere, Spanish cultural context. High quality, realistic style.";

        try {
            $response = $this->client->images()->create([
                'model' => $this->imageModel,
                'prompt' => $enhancedPrompt,
                'n' => 1,
                'size' => '1024x1024',
                'quality' => 'standard',
            ]);

            $imageUrl = $response->data[0]->url;
            $this->logger->info('[OpenAI] Image générée: ' . $imageUrl);

            // Télécharger et sauvegarder l'image
            $imageContent = file_get_contents($imageUrl);

            if (!$imageContent) {
                throw new \RuntimeException('Impossible de télécharger l\'image depuis: ' . $imageUrl);
            }

            // Créer le répertoire si nécessaire
            $uploadDir = $this->projectDir . '/public/uploads/blog/' . date('Y') . '/' . date('m');
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            // Générer le nom du fichier
            $fileName = time() . '_' . $slug . '.png';
            $filePath = $uploadDir . '/' . $fileName;

            // Sauvegarder
            file_put_contents($filePath, $imageContent);

            $relativePath = '/uploads/blog/' . date('Y') . '/' . date('m') . '/' . $fileName;
            $this->logger->info('[OpenAI] Image sauvegardée: ' . $relativePath);

            return $relativePath;

        } catch (\Exception $e) {
            $this->logger->error('[OpenAI] Erreur génération image: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Retourne le contexte spécifique à chaque catégorie
     */
    private function getCategoryContext(string $category): string
    {
        return match($category) {
            'Consejos para Familias' => 'Consejos prácticos y empáticos para familias que buscan o trabajan con cuidadores. Enfócate en sus preocupaciones, dudas y necesidades emocionales.',

            'Consejos para Cuidadores' => 'Consejos profesionales para cuidadores: técnicas, bienestar personal, gestión del estrés, desarrollo profesional. Tono profesional pero cercano.',

            'Salud y Bienestar Senior' => 'Información médica y de bienestar para personas mayores: prevención, salud física y mental, envejecimiento activo. Tono educativo pero accesible.',

            'Legislación y Ayudas' => 'Información sobre derechos, ayudas económicas, aspectos legales del cuidado en España. Tono profesional, claro y preciso.',

            'Actividades y Estimulación' => 'Ideas de actividades para mantener activos física y mentalmente a los mayores. Tono positivo, inspirador y práctico.',

            'Nutrición y Alimentación' => 'Consejos nutricionales adaptados a personas mayores: recetas, dietas, hidratación. Tono educativo y práctico.',

            'Noticias QueridoHijo' => 'Actualidades de la plataforma, nuevas funciones, testimonios, consejos de la comunidad. Tono cercano y comunitario.',

            default => 'Contenido general sobre el cuidado de personas mayores en España.',
        };
    }

    /**
     * Test de connexion à l'API OpenAI
     */
    public function testConnection(): bool
    {
        try {
            $content = $this->callGPT5Api('Say "OK" if you can read this.');
            return $content !== null && !empty($content);
        } catch (\Exception $e) {
            $this->logger->error('[OpenAI] Test connexion échoué: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Appel direct à l'API GPT-5 via HTTP
     * (Le SDK PHP ne supporte pas encore l'API responses)
     */
    private function callGPT5Api(string $input): string
    {
        $this->logger->info('[OpenAI] Appel direct API GPT-5: ' . $this->model);

        try {
            $response = $this->httpClient->request('POST', 'https://api.openai.com/v1/responses', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->apiKey,
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'model' => $this->model,
                    'input' => $input,
                    'reasoning' => [
                        'effort' => 'low'  // Fast response pour gpt-5-nano
                    ],
                    'text' => [
                        'verbosity' => 'low'  // Réponses concises
                    ]
                ],
                'timeout' => 120,  // 2 minutes max
            ]);

            $statusCode = $response->getStatusCode();

            if ($statusCode !== 200) {
                $this->logger->error('[OpenAI] Erreur HTTP: ' . $statusCode);
                throw new \RuntimeException('Erreur API OpenAI: HTTP ' . $statusCode);
            }

            $data = $response->toArray();

            // GPT-5 retourne: output[1].content[0].text
            if (!isset($data['output']) || !is_array($data['output'])) {
                $this->logger->error('[OpenAI] Réponse invalide, pas de output: ' . json_encode($data));
                throw new \RuntimeException('Réponse API OpenAI invalide');
            }

            // Chercher le message (type="message") dans output
            foreach ($data['output'] as $item) {
                if (isset($item['type']) && $item['type'] === 'message' && isset($item['content'])) {
                    foreach ($item['content'] as $content) {
                        if (isset($content['type']) && $content['type'] === 'output_text' && isset($content['text'])) {
                            return $content['text'];
                        }
                    }
                }
            }

            $this->logger->error('[OpenAI] Impossible de trouver le texte dans output');
            throw new \RuntimeException('Structure de réponse GPT-5 invalide');

        } catch (\Exception $e) {
            $this->logger->error('[OpenAI] Erreur appel API GPT-5: ' . $e->getMessage());
            throw $e;
        }
    }
}
