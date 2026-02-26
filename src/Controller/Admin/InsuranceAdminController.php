<?php

namespace App\Controller\Admin;

use App\Entity\Caregiver;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/seguros')]
#[IsGranted('ROLE_ADMIN')]
class InsuranceAdminController extends AbstractController
{
    #[Route('', name: 'admin_insurances')]
    public function index(EntityManagerInterface $entityManager): Response
    {
        // Obtener todos los cuidadores con seguro
        $caregivers = $entityManager->getRepository(Caregiver::class)
            ->createQueryBuilder('c')
            ->where('c.hasInsurance = :hasInsurance')
            ->setParameter('hasInsurance', true)
            ->orderBy('c.insuranceVerified', 'ASC') // Primero los no verificados
            ->addOrderBy('c.insuranceExpiryDate', 'ASC')
            ->getQuery()
            ->getResult();

        // Calcular estadísticas
        $stats = [
            'total' => count($caregivers),
            'pending' => 0,
            'verified' => 0,
            'expired' => 0,
            'expiringSoon' => 0, // En los próximos 30 días
        ];

        $now = new \DateTime();
        $in30Days = (clone $now)->modify('+30 days');

        foreach ($caregivers as $caregiver) {
            if (!$caregiver->isInsuranceVerified()) {
                $stats['pending']++;
            } else {
                $stats['verified']++;
            }

            if (!$caregiver->isInsuranceValid()) {
                $stats['expired']++;
            } elseif ($caregiver->getInsuranceExpiryDate() <= $in30Days) {
                $stats['expiringSoon']++;
            }
        }

        return $this->render('admin/insurances/index.html.twig', [
            'caregivers' => $caregivers,
            'stats' => $stats,
        ]);
    }

    #[Route('/{id}/verify', name: 'admin_insurance_verify', methods: ['POST'])]
    public function verifyInsurance(int $id, Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $caregiver = $entityManager->getRepository(Caregiver::class)->find($id);

        if (!$caregiver) {
            return new JsonResponse(['error' => 'Cuidador no encontrado'], 404);
        }

        if (!$caregiver->hasInsurance()) {
            return new JsonResponse(['error' => 'El cuidador no tiene seguro cargado'], 400);
        }

        $data = json_decode($request->getContent(), true);
        $notes = $data['notes'] ?? null;

        // Marcar como verificado
        $caregiver->setInsuranceVerified(true);
        $caregiver->setInsuranceVerifiedAt(new \DateTime());

        if ($notes) {
            $currentNotes = $caregiver->getVerificationNotes() ?? '';
            $newNote = sprintf(
                "[%s] Seguro verificado: %s\n",
                (new \DateTime())->format('Y-m-d H:i'),
                $notes
            );
            $caregiver->setVerificationNotes($currentNotes . $newNote);
        }

        $entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'message' => 'Seguro verificado correctamente',
            'verified_at' => $caregiver->getInsuranceVerifiedAt()->format('d/m/Y H:i'),
        ]);
    }

    #[Route('/{id}/reject', name: 'admin_insurance_reject', methods: ['POST'])]
    public function rejectInsurance(int $id, Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $caregiver = $entityManager->getRepository(Caregiver::class)->find($id);

        if (!$caregiver) {
            return new JsonResponse(['error' => 'Cuidador no encontrado'], 404);
        }

        if (!$caregiver->hasInsurance()) {
            return new JsonResponse(['error' => 'El cuidador no tiene seguro cargado'], 400);
        }

        $data = json_decode($request->getContent(), true);
        $reason = $data['reason'] ?? 'Sin especificar';

        // Marcar como no verificado y añadir nota
        $caregiver->setInsuranceVerified(false);
        $caregiver->setInsuranceVerifiedAt(null);

        $currentNotes = $caregiver->getVerificationNotes() ?? '';
        $newNote = sprintf(
            "[%s] Seguro RECHAZADO: %s\n",
            (new \DateTime())->format('Y-m-d H:i'),
            $reason
        );
        $caregiver->setVerificationNotes($currentNotes . $newNote);

        $entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'message' => 'Seguro rechazado. El cuidador ha sido notificado.',
        ]);
    }

    #[Route('/{id}/view-certificate', name: 'admin_insurance_view_certificate', methods: ['GET'])]
    public function viewCertificate(int $id, EntityManagerInterface $entityManager): JsonResponse
    {
        $caregiver = $entityManager->getRepository(Caregiver::class)->find($id);

        if (!$caregiver) {
            return new JsonResponse(['error' => 'Cuidador no encontrado'], 404);
        }

        if (!$caregiver->getInsuranceCertificatePath()) {
            return new JsonResponse(['error' => 'No hay certificado cargado'], 404);
        }

        $filePath = '/var/uploads/insurance/' . $caregiver->getId() . '/' . $caregiver->getInsuranceCertificatePath();
        $fullPath = $this->getParameter('kernel.project_dir') . $filePath;

        if (!file_exists($fullPath)) {
            return new JsonResponse(['error' => 'Archivo no encontrado'], 404);
        }

        // Retourner l'URL de la route qui servira le fichier
        return new JsonResponse([
            'url' => $this->generateUrl('admin_insurance_serve_file', ['id' => $id]),
            'filename' => $caregiver->getInsuranceCertificatePath(),
            'caregiver' => [
                'name' => $caregiver->getFirstName() . ' ' . $caregiver->getLastName(),
                'email' => $caregiver->getEmail(),
                'phone' => $caregiver->getPhone(),
            ],
            'insurance' => [
                'company' => $caregiver->getInsuranceCompany(),
                'expiry_date' => $caregiver->getInsuranceExpiryDate()?->format('d/m/Y'),
                'coverage_amount' => $caregiver->getInsuranceCoverageAmount(),
                'is_valid' => $caregiver->isInsuranceValid(),
            ],
        ]);
    }

    #[Route('/{id}/file', name: 'admin_insurance_serve_file', methods: ['GET'])]
    public function serveFile(int $id, EntityManagerInterface $entityManager): Response
    {
        $caregiver = $entityManager->getRepository(Caregiver::class)->find($id);

        if (!$caregiver || !$caregiver->getInsuranceCertificatePath()) {
            throw $this->createNotFoundException('Certificado no encontrado');
        }

        $filePath = $this->getParameter('kernel.project_dir') . '/var/uploads/insurance/' .
                    $caregiver->getId() . '/' . $caregiver->getInsuranceCertificatePath();

        if (!file_exists($filePath)) {
            throw $this->createNotFoundException('Archivo no encontrado');
        }

        return new BinaryFileResponse($filePath);
    }
}
