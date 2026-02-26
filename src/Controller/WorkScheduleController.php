<?php

namespace App\Controller;

use App\Entity\Family;
use App\Entity\Caregiver;
use App\Entity\WorkSchedule;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
class WorkScheduleController extends AbstractController
{
    public function __construct(
        private \App\Service\EmailService $emailService
    ) {
    }

    // Vue de proposition côté famille
    #[Route('/family/horarios/cuidador/{caregiverId}', name: 'app_family_schedule_propose')]
    #[Route('/family/horarios/modificar/{workScheduleId}', name: 'app_family_schedule_modify')]
    public function familyPropose(Request $request, EntityManagerInterface $entityManager, ?int $caregiverId = null, ?int $workScheduleId = null): Response
    {
        $user = $this->getUser();

        if (!$user instanceof Family) {
            return $this->redirectToRoute('app_home');
        }

        $caregiver = null;
        $confirmedSchedule = null;
        $workSchedule = null;
        $isModifying = false;

        // Mode modification : on part d'un WorkSchedule existant
        if ($workScheduleId) {
            $confirmedSchedule = $entityManager->getRepository(WorkSchedule::class)->find($workScheduleId);

            if (!$confirmedSchedule || $confirmedSchedule->getFamily()->getId() !== $user->getId()) {
                throw $this->createNotFoundException('Planning no encontrado');
            }

            $caregiver = $confirmedSchedule->getCaregiver();
            $workSchedule = $confirmedSchedule; // Pré-remplir avec le planning actuel
            $isModifying = true;
        }
        // Mode nouveau : on crée pour un cuidador
        else if ($caregiverId) {
            $caregiver = $entityManager->getRepository(Caregiver::class)->find($caregiverId);

            if (!$caregiver) {
                throw $this->createNotFoundException('Cuidador no encontrado');
            }

            // Chercher le planning confirmé le plus récent avec ce cuidador
            $confirmedSchedule = $entityManager->getRepository(WorkSchedule::class)
                ->createQueryBuilder('ws')
                ->where('ws.family = :family')
                ->andWhere('ws.caregiver = :caregiver')
                ->andWhere('ws.status = :confirmed')
                ->setParameter('family', $user)
                ->setParameter('caregiver', $caregiver)
                ->setParameter('confirmed', 'confirmed')
                ->orderBy('ws.updatedAt', 'DESC')
                ->setMaxResults(1)
                ->getQuery()
                ->getOneOrNullResult();

            // Si un planning confirmé existe, rediriger vers la vue confirmée
            if ($confirmedSchedule) {
                return $this->redirectToRoute('app_schedule_confirmed', [
                    'workScheduleId' => $confirmedSchedule->getId()
                ]);
            }

            // Chercher s'il y a un planning non-confirmé
            $workSchedule = $entityManager->getRepository(WorkSchedule::class)
                ->createQueryBuilder('ws')
                ->where('ws.family = :family')
                ->andWhere('ws.caregiver = :caregiver')
                ->andWhere('ws.status IN (:statuses)')
                ->setParameter('family', $user)
                ->setParameter('caregiver', $caregiver)
                ->setParameter('statuses', ['proposed', 'modified', 'rejected'])
                ->orderBy('ws.updatedAt', 'DESC')
                ->setMaxResults(1)
                ->getQuery()
                ->getOneOrNullResult();
        }

        return $this->render('family/schedule_propose.html.twig', [
            'family' => $user,
            'caregiver' => $caregiver,
            'workSchedule' => $workSchedule,
            'confirmedSchedule' => $confirmedSchedule,
            'isModifying' => $isModifying,
            'caregiverAvailability' => $caregiver->getAvailability(),
            'currentPage' => 'families'
        ]);
    }

    // Vue de révision côté cuidador
    #[Route('/cuidador/horarios/{workScheduleId}', name: 'app_caregiver_schedule_review')]
    public function caregiverReview(int $workScheduleId, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();

        if (!$user instanceof Caregiver) {
            return $this->redirectToRoute('app_home');
        }

        $workSchedule = $entityManager->getRepository(WorkSchedule::class)->find($workScheduleId);

        if (!$workSchedule || $workSchedule->getCaregiver()->getId() !== $user->getId()) {
            throw $this->createNotFoundException('Planning no encontrado');
        }

        if (!in_array($workSchedule->getStatus(), ['proposed', 'modified'])) {
            $this->addFlash('error', 'Este planning ya fue procesado');
            return $this->redirectToRoute('app_caregiver_families');
        }

        // Marquer comme vu par le cuidador
        $workSchedule->setViewedByCaregiverAt(new \DateTime());
        $entityManager->flush();

        return $this->render('caregiver/schedule_review.html.twig', [
            'caregiver' => $user,
            'family' => $workSchedule->getFamily(),
            'workSchedule' => $workSchedule,
            'currentPage' => 'families'
        ]);
    }

    // Vue du planning confirmé (accessible par les deux)
    #[Route('/horarios/{workScheduleId}/confirmed', name: 'app_schedule_confirmed')]
    public function confirmedSchedule(int $workScheduleId, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
        $workSchedule = $entityManager->getRepository(WorkSchedule::class)->find($workScheduleId);

        if (!$workSchedule) {
            throw $this->createNotFoundException('Planning no encontrado');
        }

        // Vérifier que l'utilisateur est impliqué dans cette relation
        if ($user instanceof Family) {
            if ($workSchedule->getFamily()->getId() !== $user->getId()) {
                throw $this->createAccessDeniedException();
            }
        } elseif ($user instanceof Caregiver) {
            if ($workSchedule->getCaregiver()->getId() !== $user->getId()) {
                throw $this->createAccessDeniedException();
            }
        }

        if ($workSchedule->getStatus() !== 'confirmed') {
            $this->addFlash('error', 'Este planning no está confirmado');
            return $this->redirectToRoute('app_home');
        }

        // Marcar como visto por la familia
        if ($user instanceof Family) {
            $workSchedule->setViewedByFamilyAt(new \DateTime());
            $entityManager->flush();
        }

        $templateVars = [
            'user' => $user,
            'workSchedule' => $workSchedule,
            'isFamily' => $user instanceof Family,
            'currentPage' => ''
        ];

        // Agregar variables específicas según el tipo de usuario
        if ($user instanceof Family) {
            $templateVars['family'] = $user;
        } else {
            $templateVars['caregiver'] = $user;
        }

        return $this->render('work_schedule/confirmed.html.twig', $templateVars);
    }

    // API: Proposer un planning (famille)
    #[Route('/api/work-schedule/propose', name: 'api_work_schedule_propose', methods: ['POST'])]
    public function proposeSchedule(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof Family) {
            return new JsonResponse(['error' => 'Acceso denegado'], 403);
        }

        $data = json_decode($request->getContent(), true);

        if (!isset($data['caregiverId'])) {
            return new JsonResponse(['error' => 'Datos incompletos'], 400);
        }

        // Determinar el tipo de trabajo (hourly o live-in)
        $workMode = $data['workMode'] ?? 'hourly';

        // Validar según el tipo de trabajo
        if ($workMode === 'live-in') {
            // Validar campos para trabajo interno
            if (!isset($data['startDate']) || !isset($data['daysOff']) ||
                !isset($data['agreedRate']) || !isset($data['accommodationDetails'])) {
                return new JsonResponse(['error' => 'Datos incompletos para trabajo interno'], 400);
            }
        } else {
            // Validar campos para trabajo por horas
            if (!isset($data['schedule'])) {
                return new JsonResponse(['error' => 'Datos incompletos'], 400);
            }
        }

        $caregiver = $entityManager->getRepository(Caregiver::class)->find($data['caregiverId']);

        if (!$caregiver) {
            return new JsonResponse(['error' => 'Cuidador no encontrado'], 404);
        }

        // Chercher s'il existe un planning confirmé entre cette famille et ce cuidador
        $confirmedSchedule = $entityManager->getRepository(WorkSchedule::class)
            ->findOneBy([
                'family' => $user,
                'caregiver' => $caregiver,
                'status' => 'confirmed'
            ]);

        // Chercher s'il existe une proposition en cours (non confirmée, non rejetée, non terminée)
        // On ne modifie PAS les plannings rejected ou ended - on en crée de nouveaux
        $pendingSchedule = $entityManager->getRepository(WorkSchedule::class)
            ->createQueryBuilder('ws')
            ->where('ws.family = :family')
            ->andWhere('ws.caregiver = :caregiver')
            ->andWhere('ws.status IN (:pendingStatuses)')
            ->setParameter('family', $user)
            ->setParameter('caregiver', $caregiver)
            ->setParameter('pendingStatuses', ['proposed', 'modified'])
            ->orderBy('ws.id', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();

        // Si un planning est confirmé, on crée TOUJOURS un NOUVEAU WorkSchedule pour la modification
        if ($confirmedSchedule) {
            // Si une proposition pendante existe déjà, on la modifie
            if ($pendingSchedule) {
                $workSchedule = $pendingSchedule;
                $isNewProposal = false;
            } else {
                // Sinon on crée une nouvelle proposition
                $workSchedule = new WorkSchedule();
                $workSchedule->setFamily($user);
                $workSchedule->setCaregiver($caregiver);
                $isNewProposal = true;
            }
        } else {
            // Pas de planning confirmé : on modifie ou crée la proposition
            if ($pendingSchedule) {
                $workSchedule = $pendingSchedule;
                $isNewProposal = false;
            } else {
                $workSchedule = new WorkSchedule();
                $workSchedule->setFamily($user);
                $workSchedule->setCaregiver($caregiver);
                $isNewProposal = true;
            }
        }

        // Asignar datos según el tipo de trabajo
        $workSchedule->setWorkMode($workMode);
        $workSchedule->setFamilyMessage($data['message'] ?? null);
        $workSchedule->setStatus('proposed');
        $workSchedule->setUpdatedAt(new \DateTime());

        if ($workMode === 'live-in') {
            // Trabajo interno: NO hay schedule hebdomadaire (array vacío)
            $workSchedule->setSchedule([]);
            $workSchedule->setStartDate(new \DateTime($data['startDate']));
            $workSchedule->setDaysOff($data['daysOff']);
            $workSchedule->setAgreedRate((string) $data['agreedRate']);
            $workSchedule->setAccommodationDetails($data['accommodationDetails']);
        } else {
            // Trabajo por horas
            $workSchedule->setSchedule($data['schedule']);
            if (isset($data['startDate'])) {
                $workSchedule->setStartDate(new \DateTime($data['startDate']));
            }
            // Nettoyage des champs live-in qui ne sont pas utilisés
            $workSchedule->setDaysOff(null);
            $workSchedule->setAccommodationDetails(null);
            $workSchedule->setAgreedRate(null);
        }

        // Ajouter à l'historique
        $action = $isNewProposal ? 'proposed' : 'modified';
        $workSchedule->addHistoryEntry($action, 'family', $data['message'] ?? null);

        $entityManager->persist($workSchedule);
        $entityManager->flush();

        // Envoyer une notification par email au cuidador (seulement pour les nouvelles propositions)
        try {
            if ($isNewProposal) {
                // Calculer les heures totales pour le travail horaire
                $totalHours = 0;
                if ($workSchedule->getWorkMode() !== 'live-in' && $workSchedule->getSchedule()) {
                    foreach ($workSchedule->getSchedule() as $day => $slots) {
                        if (is_array($slots)) {
                            foreach ($slots as $slot) {
                                if (isset($slot['start']) && isset($slot['end'])) {
                                    $start = \DateTime::createFromFormat('H:i', $slot['start']);
                                    $end = \DateTime::createFromFormat('H:i', $slot['end']);
                                    if ($start && $end) {
                                        $diff = $end->getTimestamp() - $start->getTimestamp();
                                        $totalHours += $diff / 3600;
                                    }
                                }
                            }
                        }
                    }
                    $totalHours = round($totalHours, 1);
                }

                $this->emailService->sendEmail(
                    recipientEmail: $caregiver->getEmail(),
                    recipientName: $caregiver->getFullName(),
                    subject: '🔔 Nueva propuesta de trabajo - QueridoHijo',
                    template: 'emails/new_work_proposal.html.twig',
                    context: [
                        'caregiver' => $caregiver,
                        'family' => $user,
                        'workSchedule' => $workSchedule,
                        'totalHours' => $totalHours,
                        'dashboardUrl' => $this->generateUrl('app_caregiver_families', [], \Symfony\Component\Routing\Generator\UrlGeneratorInterface::ABSOLUTE_URL),
                    ]
                );
            }
        } catch (\Exception $e) {
            // Log l'erreur mais ne pas faire échouer la requête
            // La proposition est déjà créée, l'email est secondaire
        }

        return new JsonResponse([
            'success' => true,
            'message' => 'Propuesta enviada correctamente',
            'workScheduleId' => $workSchedule->getId()
        ]);
    }

    // API: Répondre à une proposition (cuidador)
    #[Route('/api/work-schedule/{id}/respond', name: 'api_work_schedule_respond', methods: ['POST'])]
    public function respondToSchedule(
        int $id,
        Request $request,
        EntityManagerInterface $entityManager
    ): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof Caregiver) {
            return new JsonResponse(['error' => 'Acceso denegado'], 403);
        }

        $workSchedule = $entityManager->getRepository(WorkSchedule::class)->find($id);

        if (!$workSchedule || $workSchedule->getCaregiver()->getId() !== $user->getId()) {
            return new JsonResponse(['error' => 'Propuesta no encontrada'], 404);
        }

        $data = json_decode($request->getContent(), true);

        if (!isset($data['action'])) {
            return new JsonResponse(['error' => 'Acción no especificada'], 400);
        }

        $workSchedule->setCaregiverMessage($data['message'] ?? null);
        $workSchedule->setUpdatedAt(new \DateTime());

        switch ($data['action']) {
            case 'accept':
                // Marcar los schedules anteriores confirmados como inactivos
                $previousConfirmed = $entityManager->getRepository(WorkSchedule::class)
                    ->createQueryBuilder('ws')
                    ->where('ws.family = :family')
                    ->andWhere('ws.caregiver = :caregiver')
                    ->andWhere('ws.status = :status')
                    ->andWhere('ws.id != :currentId')
                    ->setParameter('family', $workSchedule->getFamily())
                    ->setParameter('caregiver', $workSchedule->getCaregiver())
                    ->setParameter('status', 'confirmed')
                    ->setParameter('currentId', $workSchedule->getId())
                    ->getQuery()
                    ->getResult();

                foreach ($previousConfirmed as $old) {
                    $old->setStatus('superseded'); // Marcar como reemplazado
                }

                $workSchedule->setStatus('confirmed');
                $workSchedule->setStartDate($workSchedule->getStartDate() ?? new \DateTime());
                // Définir la date de révision à 1 mois
                $nextReview = new \DateTime();
                $nextReview->modify('+1 month');
                $workSchedule->setNextReviewDate($nextReview);
                // IMPORTANTE: No establecer viewedByFamilyAt para que la familia sea notificada
                $workSchedule->setViewedByFamilyAt(null);
                $workSchedule->addHistoryEntry('accepted', 'caregiver', $data['message'] ?? null);

                // Envoyer email à la famille pour confirmer l'acceptation
                try {
                    // Calculer les heures totales pour le travail horaire
                    $totalHours = 0;
                    if ($workSchedule->getWorkMode() !== 'live-in' && $workSchedule->getSchedule()) {
                        foreach ($workSchedule->getSchedule() as $day => $slots) {
                            if (is_array($slots)) {
                                foreach ($slots as $slot) {
                                    if (isset($slot['start']) && isset($slot['end'])) {
                                        $start = \DateTime::createFromFormat('H:i', $slot['start']);
                                        $end = \DateTime::createFromFormat('H:i', $slot['end']);
                                        if ($start && $end) {
                                            $diff = $end->getTimestamp() - $start->getTimestamp();
                                            $totalHours += $diff / 3600;
                                        }
                                    }
                                }
                            }
                        }
                        $totalHours = round($totalHours, 1);
                    }

                    $this->emailService->sendEmail(
                        recipientEmail: $workSchedule->getFamily()->getEmail(),
                        recipientName: $workSchedule->getFamily()->getFullName(),
                        subject: '✅ Propuesta aceptada - QueridoHijo',
                        template: 'emails/proposal_accepted.html.twig',
                        context: [
                            'family' => $workSchedule->getFamily(),
                            'caregiver' => $workSchedule->getCaregiver(),
                            'workSchedule' => $workSchedule,
                            'totalHours' => $totalHours,
                            'dashboardUrl' => $this->generateUrl('app_schedule_confirmed', ['workScheduleId' => $workSchedule->getId()], \Symfony\Component\Routing\Generator\UrlGeneratorInterface::ABSOLUTE_URL),
                        ]
                    );
                } catch (\Exception $e) {
                    // Log mais ne pas faire échouer
                }

                break;

            case 'modify':
                if (!isset($data['modifications'])) {
                    return new JsonResponse(['error' => 'Modificaciones no proporcionadas'], 400);
                }
                $workSchedule->setCaregiverModifications($data['modifications']);
                $workSchedule->setStatus('modified');
                $workSchedule->addHistoryEntry('modified', 'caregiver', $data['message'] ?? null);
                break;

            case 'reject':
                $workSchedule->setStatus('rejected');
                $workSchedule->setSchedule([]); // Vider le planning
                $workSchedule->addHistoryEntry('rejected', 'caregiver', $data['message'] ?? null);
                $entityManager->flush();
                return new JsonResponse([
                    'success' => true,
                    'message' => 'Propuesta rechazada'
                ]);

            default:
                return new JsonResponse(['error' => 'Acción inválida'], 400);
        }

        $entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'message' => $data['action'] === 'accept' ? 'Planning confirmado' : 'Modificaciones enviadas',
            'status' => $workSchedule->getStatus()
        ]);
    }

    // API: Accepter les modifications du cuidador (famille)
    #[Route('/api/work-schedule/{id}/accept-modifications', name: 'api_work_schedule_accept_modifications', methods: ['POST'])]
    public function acceptModifications(int $id, EntityManagerInterface $entityManager): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof Family) {
            return new JsonResponse(['error' => 'Acceso denegado'], 403);
        }

        $workSchedule = $entityManager->getRepository(WorkSchedule::class)->find($id);

        if (!$workSchedule || $workSchedule->getFamily()->getId() !== $user->getId()) {
            return new JsonResponse(['error' => 'Propuesta no encontrada'], 404);
        }

        // Marcar los schedules anteriores confirmados como inactivos
        $previousConfirmed = $entityManager->getRepository(WorkSchedule::class)
            ->createQueryBuilder('ws')
            ->where('ws.family = :family')
            ->andWhere('ws.caregiver = :caregiver')
            ->andWhere('ws.status = :status')
            ->andWhere('ws.id != :currentId')
            ->setParameter('family', $workSchedule->getFamily())
            ->setParameter('caregiver', $workSchedule->getCaregiver())
            ->setParameter('status', 'confirmed')
            ->setParameter('currentId', $workSchedule->getId())
            ->getQuery()
            ->getResult();

        foreach ($previousConfirmed as $old) {
            $old->setStatus('superseded'); // Marcar como reemplazado
        }

        // Appliquer les modifications du cuidador au planning
        if ($workSchedule->getCaregiverModifications()) {
            $workSchedule->setSchedule($workSchedule->getCaregiverModifications());
        }

        $workSchedule->setStatus('confirmed');
        $workSchedule->setStartDate($workSchedule->getStartDate() ?? new \DateTime());
        $nextReview = new \DateTime();
        $nextReview->modify('+1 month');
        $workSchedule->setNextReviewDate($nextReview);
        $workSchedule->setUpdatedAt(new \DateTime());
        // La familia ya está viendo esto, así que marcar como visto
        $workSchedule->setViewedByFamilyAt(new \DateTime());

        $entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'message' => 'Planning confirmado'
        ]);
    }

    // API: Finalizar trabajo (cuidador o familia)
    #[Route('/api/work-schedule/{id}/end', name: 'api_work_schedule_end', methods: ['POST'])]
    public function endMission(int $id, Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $user = $this->getUser();

        // Verificar que sea cuidador o familia
        if (!$user instanceof Caregiver && !$user instanceof Family) {
            return new JsonResponse(['error' => 'Acceso denegado'], 403);
        }

        $workSchedule = $entityManager->getRepository(WorkSchedule::class)->find($id);

        if (!$workSchedule) {
            return new JsonResponse(['error' => 'Planning no encontrado'], 404);
        }

        // Verificar que el usuario esté relacionado con este workSchedule
        $isCaregiverOwner = $user instanceof Caregiver && $workSchedule->getCaregiver()->getId() === $user->getId();
        $isFamilyOwner = $user instanceof Family && $workSchedule->getFamily()->getId() === $user->getId();

        if (!$isCaregiverOwner && !$isFamilyOwner) {
            return new JsonResponse(['error' => 'No tienes permiso para finalizar este planning'], 403);
        }

        if ($workSchedule->getStatus() !== 'confirmed') {
            return new JsonResponse(['error' => 'Solo se pueden finalizar plannings confirmados'], 400);
        }

        $data = json_decode($request->getContent(), true);
        $reason = $data['reason'] ?? 'Sin motivo especificado';

        // Determinar quién finalizó
        $endedBy = $user instanceof Caregiver ? 'caregiver' : 'family';

        // Cambiar status a 'ended' (terminado)
        $workSchedule->setStatus('ended');
        $workSchedule->setUpdatedAt(new \DateTime());

        // Guardar el mensaje en el campo correspondiente
        if ($endedBy === 'caregiver') {
            $workSchedule->setCaregiverMessage($reason);
        } else {
            $workSchedule->setFamilyMessage($reason);
        }

        $workSchedule->addHistoryEntry('ended', $endedBy, $reason);

        $entityManager->flush();

        // Enviar email a la otra parte notificando la finalización
        try {
            $family = $workSchedule->getFamily();
            $caregiver = $workSchedule->getCaregiver();

            if ($endedBy === 'caregiver') {
                // El cuidador finalizó - enviar email a la familia
                $this->emailService->sendEmail(
                    recipientEmail: $family->getEmail(),
                    recipientName: $family->getFullName(),
                    subject: '⚠️ Trabajo finalizado - ' . $caregiver->getFullName(),
                    template: 'emails/work_ended_by_caregiver.html.twig',
                    context: [
                        'family' => $family,
                        'caregiver' => $caregiver,
                        'workSchedule' => $workSchedule,
                        'reason' => $reason,
                        'endDate' => $workSchedule->getUpdatedAt(),
                        'dashboardUrl' => $this->generateUrl('app_family_caregivers', [], \Symfony\Component\Routing\Generator\UrlGeneratorInterface::ABSOLUTE_URL),
                        'searchUrl' => $this->generateUrl('app_family_dashboard', [], \Symfony\Component\Routing\Generator\UrlGeneratorInterface::ABSOLUTE_URL),
                    ]
                );
            } else {
                // La familia finalizó - enviar email al cuidador
                $this->emailService->sendEmail(
                    recipientEmail: $caregiver->getEmail(),
                    recipientName: $caregiver->getFullName(),
                    subject: '⚠️ Trabajo finalizado - ' . $family->getFullName(),
                    template: 'emails/work_ended_by_family.html.twig',
                    context: [
                        'family' => $family,
                        'caregiver' => $caregiver,
                        'workSchedule' => $workSchedule,
                        'reason' => $reason,
                        'endDate' => $workSchedule->getUpdatedAt(),
                        'dashboardUrl' => $this->generateUrl('app_caregiver_families', [], \Symfony\Component\Routing\Generator\UrlGeneratorInterface::ABSOLUTE_URL),
                    ]
                );
            }
        } catch (\Exception $e) {
            // Log error but don't fail the request
            // El trabajo ya está finalizado, el email es secundario
        }

        return new JsonResponse([
            'success' => true,
            'message' => 'Trabajo finalizado correctamente'
        ]);
    }
}
