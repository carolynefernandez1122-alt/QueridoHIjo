<?php

namespace App\Controller\Admin;

use App\Entity\Testimonial;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/testimonials')]
class TestimonialAdminController extends AbstractController
{
    #[Route('', name: 'admin_testimonials_list')]
    public function list(EntityManagerInterface $entityManager): Response
    {
        // Obtener todos los testimonios ordenados por fecha de creación
        $testimonials = $entityManager->getRepository(Testimonial::class)
            ->createQueryBuilder('t')
            ->orderBy('t.createdAt', 'DESC')
            ->getQuery()
            ->getResult();

        return $this->render('admin/testimonials/list.html.twig', [
            'testimonials' => $testimonials
        ]);
    }

    #[Route('/{id}', name: 'admin_testimonials_detail', requirements: ['id' => '\d+'])]
    public function detail(int $id, EntityManagerInterface $entityManager): Response
    {
        $testimonial = $entityManager->getRepository(Testimonial::class)->find($id);

        if (!$testimonial) {
            throw $this->createNotFoundException('Testimonio no encontrado');
        }

        return $this->render('admin/testimonials/detail.html.twig', [
            'testimonial' => $testimonial
        ]);
    }

    #[Route('/api/approve/{id}', name: 'admin_testimonials_approve', methods: ['POST'])]
    public function approve(int $id, EntityManagerInterface $entityManager): JsonResponse
    {
        $testimonial = $entityManager->getRepository(Testimonial::class)->find($id);

        if (!$testimonial) {
            return new JsonResponse(['error' => 'Testimonio no encontrado'], 404);
        }

        if ($testimonial->isPublished()) {
            return new JsonResponse(['error' => 'El testimonio ya está publicado'], 400);
        }

        $testimonial->setIsPublished(true);
        $testimonial->setPublishedAt(new \DateTimeImmutable());

        $entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'message' => 'Testimonio aprobado y publicado correctamente'
        ]);
    }

    #[Route('/api/reject/{id}', name: 'admin_testimonials_reject', methods: ['POST'])]
    public function reject(int $id, EntityManagerInterface $entityManager): JsonResponse
    {
        $testimonial = $entityManager->getRepository(Testimonial::class)->find($id);

        if (!$testimonial) {
            return new JsonResponse(['error' => 'Testimonio no encontrado'], 404);
        }

        // Eliminar el testimonio
        $entityManager->remove($testimonial);
        $entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'message' => 'Testimonio rechazado y eliminado correctamente'
        ]);
    }

    #[Route('/api/unpublish/{id}', name: 'admin_testimonials_unpublish', methods: ['POST'])]
    public function unpublish(int $id, EntityManagerInterface $entityManager): JsonResponse
    {
        $testimonial = $entityManager->getRepository(Testimonial::class)->find($id);

        if (!$testimonial) {
            return new JsonResponse(['error' => 'Testimonio no encontrado'], 404);
        }

        if (!$testimonial->isPublished()) {
            return new JsonResponse(['error' => 'El testimonio no está publicado'], 400);
        }

        $testimonial->setIsPublished(false);
        $testimonial->setPublishedAt(null);

        $entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'message' => 'Testimonio despublicado correctamente'
        ]);
    }
}
