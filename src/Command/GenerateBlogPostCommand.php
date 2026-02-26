<?php

namespace App\Command;

use App\Entity\BlogPost;
use App\Repository\BlogPostRepository;
use App\Service\OpenAIService;
use App\Service\TelegramService;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\String\Slugger\SluggerInterface;

#[AsCommand(
    name: 'app:blog:generate',
    description: 'Génère automatiquement un article de blog via OpenAI et envoie une notification Telegram pour validation'
)]
class GenerateBlogPostCommand extends Command
{
    public function __construct(
        private OpenAIService $openAIService,
        private TelegramService $telegramService,
        private EntityManagerInterface $entityManager,
        private BlogPostRepository $blogPostRepository,
        private SluggerInterface $slugger,
        private LoggerInterface $logger
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addOption('category', 'c', InputOption::VALUE_OPTIONAL, 'Forcer une catégorie spécifique')
            ->addOption('no-notification', null, InputOption::VALUE_NONE, 'Ne pas envoyer de notification Telegram')
            ->setHelp('Cette commande génère un article de blog automatiquement via OpenAI et envoie une notification Telegram pour validation.');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $io->title('Génération automatique d\'article de blog');

        try {
            // 1. Sélectionner une catégorie
            $category = $input->getOption('category');

            if (!$category) {
                $categories = BlogPost::getAICategories();
                $category = $categories[array_rand($categories)];
                $io->info('Catégorie sélectionnée aléatoirement : ' . $category);
            } else {
                $io->info('Catégorie forcée : ' . $category);
            }

            // 2. Récupérer les titres récents (30 derniers jours) pour éviter les duplicatas
            $recentArticles = $this->blogPostRepository->createQueryBuilder('b')
                ->where('b.createdAt > :thirtyDaysAgo')
                ->setParameter('thirtyDaysAgo', new \DateTime('-30 days'))
                ->orderBy('b.createdAt', 'DESC')
                ->setMaxResults(10)
                ->getQuery()
                ->getResult();

            $recentTitles = array_map(fn($article) => $article->getTitle(), $recentArticles);

            if (!empty($recentTitles)) {
                $io->info('📚 Articles récents trouvés : ' . count($recentTitles));
                $io->text('L\'IA évitera de générer des sujets similaires.');
            }

            // 3. Générer le contenu avec OpenAI
            $io->section('Génération du contenu avec OpenAI...');
            $articleData = $this->openAIService->generateBlogPost($category, $recentTitles);

            $io->success('Contenu généré :');
            $io->listing([
                'Titre : ' . $articleData['title'],
                'Longueur : ' . strlen($articleData['content']) . ' caractères',
                'Mots-clés : ' . implode(', ', $articleData['metaKeywords']),
            ]);

            // 4. Générer le slug et vérifier les duplicatas
            $slug = $this->slugger->slug($articleData['title'])->lower()->toString();

            // Vérifier si un article avec un titre similaire existe déjà (derniers 30 jours)
            $recentArticles = $this->blogPostRepository->createQueryBuilder('b')
                ->where('b.createdAt > :thirtyDaysAgo')
                ->andWhere('b.title LIKE :title OR b.slug LIKE :slug')
                ->setParameter('thirtyDaysAgo', new \DateTime('-30 days'))
                ->setParameter('title', '%' . substr($articleData['title'], 0, 50) . '%')
                ->setParameter('slug', $slug . '%')
                ->getQuery()
                ->getResult();

            if (count($recentArticles) > 0) {
                $io->warning('⚠️  Article similaire détecté dans les 30 derniers jours !');
                foreach ($recentArticles as $similar) {
                    $io->text('  - ' . $similar->getTitle() . ' (ID: ' . $similar->getId() . ')');
                }

                // Demander à l'IA de régénérer avec un angle différent
                $io->info('🔄 Régénération avec un angle différent...');
                $articleData = $this->openAIService->generateBlogPost($category, $recentTitles);
                $slug = $this->slugger->slug($articleData['title'])->lower()->toString();

                $io->success('Nouveau contenu généré :');
                $io->listing([
                    'Titre : ' . $articleData['title'],
                    'Longueur : ' . strlen($articleData['content']) . ' caractères',
                ]);
            }

            // Vérifier unicité finale du slug
            $existingArticle = $this->blogPostRepository->findOneBy(['slug' => $slug]);
            if ($existingArticle) {
                $slug = $slug . '-' . time();
                $io->warning('Slug modifié pour unicité : ' . $slug);
            }

            // 5. Générer l'image avec DALL-E
            $io->section('Génération de l\'image avec DALL-E...');
            $imagePath = $this->openAIService->generateImage($articleData['imagePrompt'], $slug);
            $io->success('Image générée : ' . $imagePath);

            // 6. Créer l'entité BlogPost
            $io->section('Création de l\'article dans la base de données...');

            $article = new BlogPost();
            $article->setTitle($articleData['title']);
            $article->setSlug($slug);
            $article->setCategory($category);
            $article->setContent($articleData['content']);
            $article->setExcerpt($articleData['excerpt']);
            $article->setMetaDescription($articleData['metaDescription']);
            $article->setMetaKeywords($articleData['metaKeywords']);
            $article->setImagePath($imagePath);
            $article->setImageAlt($articleData['title']); // Utiliser le titre comme alt par défaut
            $article->setFacebookPostContent($articleData['facebookPost']);
            $article->setAuthor('QueridoHijo');
            $article->setStatus('draft'); // En attente de validation
            $article->generateValidationToken(); // Génère un token unique

            $this->entityManager->persist($article);
            $this->entityManager->flush();

            $io->success('Article créé avec ID : ' . $article->getId());

            // 7. Envoyer notification Telegram
            if (!$input->getOption('no-notification')) {
                $io->section('Envoi de la notification Telegram...');

                $sent = $this->telegramService->sendArticleValidationRequest($article);

                if ($sent) {
                    $io->success('Notification Telegram envoyée avec succès !');
                } else {
                    $io->error('Échec de l\'envoi de la notification Telegram');
                }
            } else {
                $io->info('Notification Telegram désactivée (--no-notification)');
            }

            // 8. Récapitulatif
            $io->section('Récapitulatif');
            $io->table(
                ['Champ', 'Valeur'],
                [
                    ['ID', $article->getId()],
                    ['Titre', $article->getTitle()],
                    ['Slug', $article->getSlug()],
                    ['Catégorie', $article->getCategory()],
                    ['Statut', $article->getStatus()],
                    ['Token', $article->getValidationToken()],
                    ['URL Preview', 'http://queridohijo.es/blog/preview/' . $article->getValidationToken()],
                ]
            );

            $this->logger->info('[BlogGenerate] Article généré avec succès : ' . $article->getTitle());

            return Command::SUCCESS;

        } catch (\Exception $e) {
            $io->error('Erreur lors de la génération : ' . $e->getMessage());
            $this->logger->error('[BlogGenerate] Erreur : ' . $e->getMessage());

            // Envoyer notification d'erreur à Telegram
            if (!$input->getOption('no-notification')) {
                $this->telegramService->sendError('Génération article blog', $e->getMessage());
            }

            return Command::FAILURE;
        }
    }
}
