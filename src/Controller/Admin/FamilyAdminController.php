<?php

namespace App\Controller\Admin;

use App\Entity\Family;
use App\Service\ConfigService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/families')]
class FamilyAdminController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private ConfigService $configService,
        private Security $security
    ) {
    }

    #[Route('', name: 'admin_families')]
    public function index(Request $request): Response
    {
        $page = max(1, $request->query->getInt('page', 1));
        $perPage = $request->query->getInt('per_page', 25);
        $search = $request->query->get('search', '');
        $city = $request->query->get('city', '');
        $service = $request->query->get('service', '');

        $qb = $this->entityManager->getRepository(Family::class)->createQueryBuilder('f');

        // Search
        if ($search) {
            $qb->andWhere('f.firstName LIKE :search OR f.lastName LIKE :search OR f.email LIKE :search OR f.city LIKE :search')
               ->setParameter('search', '%' . $search . '%');
        }

        // Filter by city
        if ($city) {
            $qb->andWhere('f.city = :city')
               ->setParameter('city', $city);
        }

        // Total count
        $totalQuery = clone $qb;
        $total = $totalQuery->select('COUNT(f.id)')->getQuery()->getSingleScalarResult();

        // Pagination
        $offset = ($page - 1) * $perPage;
        $families = $qb->orderBy('f.createdAt', 'DESC')
                       ->setFirstResult($offset)
                       ->setMaxResults($perPage)
                       ->getQuery()
                       ->getResult();

        // Filter by service in PHP (JSON field)
        if ($service) {
            $families = array_filter($families, function($family) use ($service) {
                return in_array($service, $family->getDesiredServices() ?? []);
            });
            $total = count($families);
        }

        $totalPages = ceil($total / $perPage);

        // Get unique cities for filter
        $cities = $this->entityManager->createQueryBuilder()
            ->select('DISTINCT f.city')
            ->from(Family::class, 'f')
            ->where('f.city IS NOT NULL')
            ->orderBy('f.city', 'ASC')
            ->getQuery()
            ->getResult();

        $services = $this->configService->getServices();

        return $this->render('admin/families/index.html.twig', [
            'families' => $families,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'totalPages' => $totalPages,
            'search' => $search,
            'cities' => array_column($cities, 'city'),
            'availableServices' => $services,
            'filters' => [
                'city' => $city,
                'service' => $service,
            ]
        ]);
    }

    #[Route('/{id}', name: 'admin_family_show', requirements: ['id' => '\d+'])]
    public function show(int $id): Response
    {
        $family = $this->entityManager->getRepository(Family::class)->find($id);

        if (!$family) {
            $this->addFlash('error', 'Familia no encontrada');
            return $this->redirectToRoute('admin_families');
        }

        // Get collaboration stats (plannings confirmés)
        $collaborations = $this->entityManager->createQueryBuilder()
            ->select('COUNT(ws.id)')
            ->from('App\Entity\WorkSchedule', 'ws')
            ->where('ws.family = :family')
            ->andWhere('ws.status = :status')
            ->setParameter('family', $family)
            ->setParameter('status', 'confirmed')
            ->getQuery()
            ->getSingleScalarResult();

        // Get pending requests (propositions en attente)
        $pendingRequests = $this->entityManager->createQueryBuilder()
            ->select('COUNT(ws.id)')
            ->from('App\Entity\WorkSchedule', 'ws')
            ->where('ws.family = :family')
            ->andWhere('ws.status IN (:statuses)')
            ->setParameter('family', $family)
            ->setParameter('statuses', ['proposed', 'modified'])
            ->getQuery()
            ->getSingleScalarResult();

        return $this->render('admin/families/show.html.twig', [
            'family' => $family,
            'stats' => [
                'collaborations' => $collaborations,
                'pendingRequests' => $pendingRequests,
            ]
        ]);
    }

    #[Route('/{id}/toggle-verified', name: 'admin_family_toggle_verified', methods: ['POST'])]
    public function toggleVerified(int $id): Response
    {
        $family = $this->entityManager->getRepository(Family::class)->find($id);

        if (!$family) {
            $this->addFlash('error', 'Familia no encontrada');
            return $this->redirectToRoute('admin_families');
        }

        $family->setIsIdentityVerified(!$family->isIdentityVerified());
        $this->entityManager->flush();

        $this->addFlash('success', 'Statut de vérification DNI mis à jour');
        return $this->redirectToRoute('admin_family_show', ['id' => $id]);
    }

    #[Route('/{id}/toggle-email-verified', name: 'admin_family_toggle_email_verified', methods: ['POST'])]
    public function toggleEmailVerified(int $id): Response
    {
        $family = $this->entityManager->getRepository(Family::class)->find($id);

        if (!$family) {
            $this->addFlash('error', 'Familia no encontrada');
            return $this->redirectToRoute('admin_families');
        }

        $family->setIsVerified(!$family->isVerified());
        $this->entityManager->flush();

        $this->addFlash('success', 'Statut de vérification de compte mis à jour');
        return $this->redirectToRoute('admin_family_show', ['id' => $id]);
    }

    #[Route('/{id}/delete', name: 'admin_family_delete', methods: ['POST'])]
    public function delete(int $id): Response
    {
        $family = $this->entityManager->getRepository(Family::class)->find($id);

        if (!$family) {
            $this->addFlash('error', 'Familia no encontrada');
            return $this->redirectToRoute('admin_families');
        }

        $this->entityManager->remove($family);
        $this->entityManager->flush();

        $this->addFlash('success', 'Familia supprimée avec succès');
        return $this->redirectToRoute('admin_families');
    }

    #[Route('/{id}/identity-document', name: 'admin_family_view_identity_document', methods: ['GET'])]
    public function viewIdentityDocument(int $id): Response
    {
        $family = $this->entityManager->getRepository(Family::class)->find($id);

        if (!$family) {
            $this->addFlash('error', 'Familia no encontrada');
            return $this->redirectToRoute('admin_families');
        }

        if (!$family->hasIdentityDocument()) {
            $this->addFlash('error', 'Esta familia no ha subido ningún documento de identidad');
            return $this->redirectToRoute('admin_family_show', ['id' => $id]);
        }

        // El archivo se guarda en /var/uploads/identity/{userId}/filename
        $filePath = $this->getParameter('kernel.project_dir') . '/var/uploads/identity/' . $family->getId() . '/' . $family->getIdentityDocumentPath();

        if (!file_exists($filePath)) {
            $this->addFlash('error', 'El archivo de documento de identidad no existe en: ' . basename($filePath));
            return $this->redirectToRoute('admin_family_show', ['id' => $id]);
        }

        return new BinaryFileResponse($filePath);
    }

    #[Route('/{id}/login-as', name: 'admin_family_login_as', methods: ['GET'])]
    public function loginAs(int $id, Request $request): Response
    {
        $family = $this->entityManager->getRepository(Family::class)->find($id);

        if (!$family) {
            $this->addFlash('error', 'Familia no encontrada');
            return $this->redirectToRoute('admin_families');
        }

        // Store user ID and type in session for the switch
        $session = $request->getSession();
        $session->set('_switch_to_user_id', $family->getId());
        $session->set('_switch_to_user_type', 'family');

        // Redirect to public route that will handle the actual login
        return $this->redirectToRoute('app_switch_user');
    }
}
