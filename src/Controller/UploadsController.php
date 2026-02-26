<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class UploadsController extends AbstractController
{
    #[Route('/uploads/certifications/{userId}/{filename}', name: 'serve_certification', methods: ['GET'])]
    public function serveCertification(int $userId, string $filename): Response
    {
        $filePath = $this->getParameter('kernel.project_dir') . '/var/uploads/certifications/' . $userId . '/' . $filename;

        if (!file_exists($filePath)) {
            throw $this->createNotFoundException('Archivo no encontrado');
        }

        $response = new BinaryFileResponse($filePath);
        $response->headers->set('Content-Type', mime_content_type($filePath));

        // Permitir visualización en el navegador
        $response->setContentDisposition(
            \Symfony\Component\HttpFoundation\ResponseHeaderBag::DISPOSITION_INLINE,
            $filename
        );

        return $response;
    }

    #[Route('/uploads/verification/{userId}/{filename}', name: 'serve_verification', methods: ['GET'])]
    public function serveVerification(int $userId, string $filename): Response
    {
        $filePath = $this->getParameter('kernel.project_dir') . '/var/uploads/verification/' . $userId . '/' . $filename;

        if (!file_exists($filePath)) {
            throw $this->createNotFoundException('Archivo no encontrado');
        }

        $response = new BinaryFileResponse($filePath);
        $response->headers->set('Content-Type', mime_content_type($filePath));

        $response->setContentDisposition(
            \Symfony\Component\HttpFoundation\ResponseHeaderBag::DISPOSITION_INLINE,
            $filename
        );

        return $response;
    }
}
