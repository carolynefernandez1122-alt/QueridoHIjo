<?php

namespace App\Controller\Admin;

use App\Entity\Caregiver;
use App\Service\ConfigService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/caregivers')]
class CaregiverAdminController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private ConfigService $configService,
        private Security $security
    ) {
    }

    #[Route('', name: 'admin_caregivers')]
    public function index(Request $request): Response
    {
        $page = max(1, $request->query->getInt('page', 1));
        $perPage = $request->query->getInt('per_page', 25);
        $search = $request->query->get('search', '');
        $city = $request->query->get('city', '');
        $verified = $request->query->get('verified', '');
        $service = $request->query->get('service', '');

        $qb = $this->entityManager->getRepository(Caregiver::class)->createQueryBuilder('c');

        // Search
        if ($search) {
            $qb->andWhere('c.firstName LIKE :search OR c.lastName LIKE :search OR c.email LIKE :search OR c.city LIKE :search')
               ->setParameter('search', '%' . $search . '%');
        }

        // Filter by city
        if ($city) {
            $qb->andWhere('c.city = :city')
               ->setParameter('city', $city);
        }

        // Filter by verification status
        if ($verified !== '') {
            $qb->andWhere('c.isIdentityVerified = :verified')
               ->setParameter('verified', (bool) $verified);
        }

        // Total count
        $totalQuery = clone $qb;
        $total = $totalQuery->select('COUNT(c.id)')->getQuery()->getSingleScalarResult();

        // Pagination
        $offset = ($page - 1) * $perPage;
        $caregivers = $qb->orderBy('c.createdAt', 'DESC')
                         ->setFirstResult($offset)
                         ->setMaxResults($perPage)
                         ->getQuery()
                         ->getResult();

        // Filter by service in PHP (JSON field)
        if ($service) {
            $caregivers = array_filter($caregivers, function($caregiver) use ($service) {
                return in_array($service, $caregiver->getServices() ?? []);
            });
            $total = count($caregivers);
        }

        $totalPages = ceil($total / $perPage);

        // Get unique cities for filter
        $cities = $this->entityManager->createQueryBuilder()
            ->select('DISTINCT c.city')
            ->from(Caregiver::class, 'c')
            ->where('c.city IS NOT NULL')
            ->orderBy('c.city', 'ASC')
            ->getQuery()
            ->getResult();

        $services = $this->configService->getServices();

        return $this->render('admin/caregivers/index.html.twig', [
            'caregivers' => $caregivers,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'totalPages' => $totalPages,
            'search' => $search,
            'cities' => array_column($cities, 'city'),
            'availableServices' => $services,
            'filters' => [
                'city' => $city,
                'verified' => $verified,
                'service' => $service,
            ]
        ]);
    }

    #[Route('/{id}', name: 'admin_caregiver_show', requirements: ['id' => '\d+'])]
    public function show(int $id): Response
    {
        $caregiver = $this->entityManager->getRepository(Caregiver::class)->find($id);

        if (!$caregiver) {
            $this->addFlash('error', 'Cuidador no encontrado');
            return $this->redirectToRoute('admin_caregivers');
        }

        // Get collaboration stats (plannings confirmés)
        $collaborations = $this->entityManager->createQueryBuilder()
            ->select('COUNT(ws.id)')
            ->from('App\Entity\WorkSchedule', 'ws')
            ->where('ws.caregiver = :caregiver')
            ->andWhere('ws.status = :status')
            ->setParameter('caregiver', $caregiver)
            ->setParameter('status', 'confirmed')
            ->getQuery()
            ->getSingleScalarResult();

        return $this->render('admin/caregivers/show.html.twig', [
            'caregiver' => $caregiver,
            'stats' => [
                'collaborations' => $collaborations,
            ]
        ]);
    }

    #[Route('/{id}/toggle-verified', name: 'admin_caregiver_toggle_verified', methods: ['POST'])]
    public function toggleVerified(int $id): Response
    {
        $caregiver = $this->entityManager->getRepository(Caregiver::class)->find($id);

        if (!$caregiver) {
            $this->addFlash('error', 'Cuidador no encontrado');
            return $this->redirectToRoute('admin_caregivers');
        }

        $caregiver->setIsIdentityVerified(!$caregiver->isIdentityVerified());
        $this->entityManager->flush();

        $this->addFlash('success', 'Statut de vérification DNI mis à jour');
        return $this->redirectToRoute('admin_caregiver_show', ['id' => $id]);
    }

    #[Route('/{id}/toggle-email-verified', name: 'admin_caregiver_toggle_email_verified', methods: ['POST'])]
    public function toggleEmailVerified(int $id): Response
    {
        $caregiver = $this->entityManager->getRepository(Caregiver::class)->find($id);

        if (!$caregiver) {
            $this->addFlash('error', 'Cuidador no encontrado');
            return $this->redirectToRoute('admin_caregivers');
        }

        $caregiver->setIsVerified(!$caregiver->isVerified());
        $this->entityManager->flush();

        $this->addFlash('success', 'Statut de vérification de compte mis à jour');
        return $this->redirectToRoute('admin_caregiver_show', ['id' => $id]);
    }

    #[Route('/{id}/delete', name: 'admin_caregiver_delete', methods: ['POST'])]
    public function delete(int $id): Response
    {
        $caregiver = $this->entityManager->getRepository(Caregiver::class)->find($id);

        if (!$caregiver) {
            $this->addFlash('error', 'Cuidador no encontrado');
            return $this->redirectToRoute('admin_caregivers');
        }

        $this->entityManager->remove($caregiver);
        $this->entityManager->flush();

        $this->addFlash('success', 'Cuidador supprimé avec succès');
        return $this->redirectToRoute('admin_caregivers');
    }

    #[Route('/{id}/clean-availability', name: 'admin_caregiver_clean_availability', methods: ['POST'])]
    public function cleanAvailability(int $id): Response
    {
        $caregiver = $this->entityManager->getRepository(Caregiver::class)->find($id);

        if (!$caregiver) {
            $this->addFlash('error', 'Cuidador no encontrado');
            return $this->redirectToRoute('admin_caregivers');
        }

        $caregiver->setAvailability(null);
        $this->entityManager->flush();

        $this->addFlash('success', 'Disponibilidad eliminada correctamente');
        return $this->redirectToRoute('admin_caregiver_show', ['id' => $id]);
    }

    #[Route('/{id}/identity-document', name: 'admin_caregiver_view_identity_document', methods: ['GET'])]
    public function viewIdentityDocument(int $id): Response
    {
        $caregiver = $this->entityManager->getRepository(Caregiver::class)->find($id);

        if (!$caregiver) {
            $this->addFlash('error', 'Cuidador no encontrado');
            return $this->redirectToRoute('admin_caregivers');
        }

        if (!$caregiver->hasIdentityDocument()) {
            $this->addFlash('error', 'Este cuidador no ha subido ningún documento de identidad');
            return $this->redirectToRoute('admin_caregiver_show', ['id' => $id]);
        }

        // El archivo se guarda en /var/uploads/identity/{userId}/filename
        $filePath = $this->getParameter('kernel.project_dir') . '/var/uploads/identity/' . $caregiver->getId() . '/' . $caregiver->getIdentityDocumentPath();

        if (!file_exists($filePath)) {
            $this->addFlash('error', 'El archivo de documento de identidad no existe en: ' . basename($filePath));
            return $this->redirectToRoute('admin_caregiver_show', ['id' => $id]);
        }

        return new BinaryFileResponse($filePath);
    }

    #[Route('/{id}/login-as', name: 'admin_caregiver_login_as', methods: ['GET'])]
    public function loginAs(int $id, Request $request): Response
    {
        $caregiver = $this->entityManager->getRepository(Caregiver::class)->find($id);

        if (!$caregiver) {
            $this->addFlash('error', 'Cuidador no encontrado');
            return $this->redirectToRoute('admin_caregivers');
        }

        // Store user ID and type in session for the switch
        $session = $request->getSession();
        $session->set('_switch_to_user_id', $caregiver->getId());
        $session->set('_switch_to_user_type', 'caregiver');

        // Redirect to public route that will handle the actual login
        return $this->redirectToRoute('app_switch_user');
    }
}
