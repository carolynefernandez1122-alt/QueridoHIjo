<?php

namespace App\Service;

use Psr\Log\LoggerInterface;

class FaceVerificationService
{
    private string $faceppApiKey;
    private string $faceppApiSecret;
    private LoggerInterface $logger;

    public function __construct(
        string $faceppApiKey,
        string $faceppApiSecret,
        LoggerInterface $logger
    ) {
        $this->faceppApiKey = $faceppApiKey;
        $this->faceppApiSecret = $faceppApiSecret;
        $this->logger = $logger;
    }

    /**
     * Compara dos rostros usando Face++ API
     *
     * @param string $image1Path Ruta a la primera imagen (DNI)
     * @param string $image2Path Ruta a la segunda imagen (selfie)
     * @return array ['success' => bool, 'confidence' => float, 'message' => string]
     */
    public function compareFaces(string $image1Path, string $image2Path): array
    {
        try {
            // Usar file_get_contents con multipart/form-data
            $boundary = uniqid();
            $delimiter = '-------------' . $boundary;

            $postData = $this->buildMultipartFormData([
                'api_key' => $this->faceppApiKey,
                'api_secret' => $this->faceppApiSecret,
            ], [
                'image_file1' => $image1Path,
                'image_file2' => $image2Path
            ], $delimiter);

            $context = stream_context_create([
                'http' => [
                    'method' => 'POST',
                    'header' => "Content-Type: multipart/form-data; boundary=" . $delimiter,
                    'content' => $postData,
                    'timeout' => 30
                ]
            ]);

            $response = file_get_contents('https://api-us.faceplusplus.com/facepp/v3/compare', false, $context);

            if ($response === false) {
                $this->logger->error('Error al conectar con Face++ API');
                return [
                    'success' => false,
                    'confidence' => 0,
                    'message' => 'Error de conexión con el servicio de verificación'
                ];
            }

            $result = json_decode($response, true);

            // Verificar si hubo error en la respuesta
            if (isset($result['error_message'])) {
                $this->logger->error('Face++ API error: ' . $result['error_message']);
                return [
                    'success' => false,
                    'confidence' => 0,
                    'message' => 'Error en la verificación: ' . $result['error_message']
                ];
            }

            // Verificar si no se detectaron rostros
            if (!isset($result['confidence'])) {
                $this->logger->warning('No se detectaron rostros en las imágenes');
                return [
                    'success' => false,
                    'confidence' => 0,
                    'message' => 'No se detectó un rostro claro en una o ambas imágenes. Por favor, intenta de nuevo con mejor iluminación.'
                ];
            }

            $confidence = $result['confidence'];
            $threshold = 80.0; // Umbral de confianza (80%)

            if ($confidence >= $threshold) {
                return [
                    'success' => true,
                    'confidence' => $confidence,
                    'message' => '¡Identidad verificada automáticamente! Nivel de confianza: ' . round($confidence, 2) . '%',
                    'is_verified' => true
                ];
            } else {
                return [
                    'success' => true,
                    'confidence' => $confidence,
                    'message' => 'La verificación automática no alcanzó el nivel de confianza requerido (' . round($confidence, 2) . '%). Tu solicitud será revisada manualmente.',
                    'is_verified' => false
                ];
            }

        } catch (\Exception $e) {
            $this->logger->error('Error en comparación de rostros: ' . $e->getMessage());
            return [
                'success' => false,
                'confidence' => 0,
                'message' => 'Error inesperado en la verificación'
            ];
        }
    }

    /**
     * Elimina archivos temporales de forma segura
     */
    public function cleanupFiles(array $filePaths): void
    {
        foreach ($filePaths as $path) {
            if (file_exists($path)) {
                try {
                    unlink($path);
                } catch (\Exception $e) {
                    $this->logger->warning('No se pudo eliminar archivo temporal: ' . $path);
                }
            }
        }
    }

    /**
     * Construye datos multipart/form-data sin usar cURL
     */
    private function buildMultipartFormData(array $fields, array $files, string $delimiter): string
    {
        $data = '';

        // Agregar campos de texto
        foreach ($fields as $name => $content) {
            $data .= "--" . $delimiter . "\r\n";
            $data .= 'Content-Disposition: form-data; name="' . $name . '"' . "\r\n\r\n";
            $data .= $content . "\r\n";
        }

        // Agregar archivos
        foreach ($files as $name => $filePath) {
            $fileContent = file_get_contents($filePath);
            $fileName = basename($filePath);

            $data .= "--" . $delimiter . "\r\n";
            $data .= 'Content-Disposition: form-data; name="' . $name . '"; filename="' . $fileName . '"' . "\r\n";
            $data .= 'Content-Type: application/octet-stream' . "\r\n\r\n";
            $data .= $fileContent . "\r\n";
        }

        $data .= "--" . $delimiter . "--\r\n";

        return $data;
    }
}
