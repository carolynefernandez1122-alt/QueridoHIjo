<?php

namespace App\Controller;

use App\Repository\CaregiverRepository;
use App\Service\ConfigService;
use App\Service\StripeService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class FamilyDashboardController extends AbstractController
{
    public function __construct(
        private CaregiverRepository $caregiverRepository,
        private ConfigService $configService,
        private StripeService $stripeService
    ) {
    }

    #[Route('/family/dashboard', name: 'app_family_dashboard')]
    public function index(): Response
    {
        $user = $this->getUser();

        if (!$user instanceof \App\Entity\Family) {
            return $this->redirectToRoute('app_home');
        }

        return $this->render('family/dashboard.html.twig', [
            'family' => $user,
        ]);
    }

    #[Route('/api/caregivers', name: 'api_caregivers_search', methods: ['GET'])]
    public function searchCaregivers(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        // Get the logged-in family user
        $user = $this->getUser();
        $familyLocation = null;
        $familyDesiredSchedule = null;
        $familyDesiredServices = null;

        if ($user instanceof \App\Entity\Family) {
            $familyLocation = $user->getPostalCode();
            $familyDesiredSchedule = $user->getDesiredSchedule();
            $familyDesiredServices = $user->getDesiredServices();
        }

        // Use family's desired services instead of filter
        $filters = [
            'services' => $familyDesiredServices, // Pass array directly
            'experience' => $request->query->get('experience') ? (int)$request->query->get('experience') : null,
            'hourlyRate' => $request->query->get('hourly_rate') ? (int)$request->query->get('hourly_rate') : null,
            'maxRate' => $request->query->get('max_rate') ? (int)$request->query->get('max_rate') : null,
            'workMode' => $request->query->all('work_mode') ?: [], // Array de valores: 'hourly', 'live-in', o ambos
            'availability' => null, // Removed availability filter as it's now calculated via compatibility
            'withCertifications' => $request->query->get('with_certifications') === '1',
        ];

        $caregivers = $this->caregiverRepository->findByFilters($filters, $familyLocation);

        // Obtener el repositorio de reviews
        $reviewRepo = $entityManager->getRepository(\App\Entity\Review::class);

        $data = [];
        foreach ($caregivers as $caregiver) {
            $compatibilityRate = $this->calculateScheduleCompatibility($familyDesiredSchedule, $caregiver->getAvailability());
            $certifications = $caregiver->getCertifications();
            $hasCertifications = !empty($certifications);

            // Obtener valoraciones del cuidador
            $averageRating = $reviewRepo->getAverageRating($caregiver);
            $reviewCount = $reviewRepo->getReviewCount($caregiver);

            $data[] = [
                'id' => $caregiver->getId(),
                'firstName' => $caregiver->getFirstName(),
                'lastName' => $caregiver->getLastName(),
                'services' => $caregiver->getServices(),
                'yearsOfExperience' => $caregiver->getYearsOfExperience(),
                'hourlyRate' => $caregiver->getHourlyRateWithCommission(), // Tarif avec 10% de commission
                'hourlyRateBase' => $caregiver->getHourlyRate(), // Tarif de base du cuidador
                'workMode' => $caregiver->getWorkMode(),
                'monthlyRate' => $caregiver->getMonthlyRate(),
                'interventionZone' => $caregiver->getInterventionZone(),
                'postalCode' => $caregiver->getPostalCode(),
                'city' => $caregiver->getCity(),
                'profilePicture' => $caregiver->getProfilePicture() ?? '/images/default-avatar.svg',
                'compatibilityRate' => $compatibilityRate,
                'hasCertifications' => $hasCertifications,
                'isIdentityVerified' => $caregiver->isIdentityVerified(),
                'hasValidVerifiedInsurance' => $caregiver->hasValidVerifiedInsurance(),
                'averageRating' => $averageRating ?? 0,
                'reviewCount' => $reviewCount,
                // Campos de trabajo interno
                'isSmoker' => $caregiver->isSmoker(),
                'hasDriverLicense' => $caregiver->hasDriverLicense(),
                'availableImmediately' => $caregiver->isAvailableImmediately(),
                'availableFrom' => $caregiver->getAvailableFrom() ? $caregiver->getAvailableFrom()->format('Y-m-d') : null,
            ];
        }

        // Trier par taux de compatibilité décroissant
        usort($data, function($a, $b) {
            return $b['compatibilityRate'] <=> $a['compatibilityRate'];
        });

        return new JsonResponse($data);
    }

    private function calculateScheduleCompatibility(?array $familyDesiredSchedule, ?array $caregiverAvailability): int
    {
        // Si la famille n'a pas renseigné d'horaires, retourner 0
        if (!$familyDesiredSchedule || !isset($familyDesiredSchedule['weekly']) || empty($familyDesiredSchedule['weekly'])) {
            return 0;
        }

        // Si le soignant n'a pas de disponibilité, retourner 0
        if (!$caregiverAvailability || !isset($caregiverAvailability['weekly']) || empty($caregiverAvailability['weekly'])) {
            return 0;
        }

        $familyWeekly = $familyDesiredSchedule['weekly'];
        $caregiverWeekly = $caregiverAvailability['weekly'];

        $totalSlots = 0;
        $matchedSlots = 0;

        // Parcourir chaque jour souhaité par la famille
        foreach ($familyWeekly as $day => $familySlots) {
            if (!is_array($familySlots)) {
                continue;
            }

            $totalSlots += count($familySlots);

            // Vérifier si le soignant est disponible ce jour-là
            if (isset($caregiverWeekly[$day]) && is_array($caregiverWeekly[$day])) {
                $caregiverSlots = $caregiverWeekly[$day];

                // Compter les créneaux qui matchent
                foreach ($familySlots as $familySlot) {
                    foreach ($caregiverSlots as $caregiverSlot) {
                        if ($this->slotsOverlap($familySlot, $caregiverSlot)) {
                            $matchedSlots++;
                            break; // Un match trouvé pour ce créneau famille, passer au suivant
                        }
                    }
                }
            }
        }

        // Calculer le pourcentage
        if ($totalSlots === 0) {
            return 0;
        }

        return (int) round(($matchedSlots / $totalSlots) * 100);
    }

    private function slotsOverlap($slot1, $slot2): bool
    {
        // Normaliser les slots au format {startTime, endTime}
        $normalizedSlot1 = $this->normalizeSlot($slot1);
        $normalizedSlot2 = $this->normalizeSlot($slot2);

        if (!$normalizedSlot1 || !$normalizedSlot2) {
            return false;
        }

        // Convertir les temps en minutes
        $start1 = $this->timeToMinutes($normalizedSlot1['startTime']);
        $end1 = $this->timeToMinutes($normalizedSlot1['endTime']);
        $start2 = $this->timeToMinutes($normalizedSlot2['startTime']);
        $end2 = $this->timeToMinutes($normalizedSlot2['endTime']);

        // Gérer les créneaux de nuit qui passent minuit (ex: 22:00 - 08:00)
        $isOvernight1 = $end1 < $start1;
        $isOvernight2 = $end2 < $start2;

        if ($isOvernight1 && $isOvernight2) {
            // Les deux passent minuit - ils se chevauchent toujours
            return true;
        }

        if ($isOvernight1) {
            // slot1 passe minuit: (22:00-08:00), slot2 normal
            // Chevauchement si slot2 commence avant que slot1 se termine OU slot2 se termine après que slot1 commence
            return $start2 < $end1 || $end2 > $start1;
        }

        if ($isOvernight2) {
            // slot2 passe minuit, slot1 normal
            return $start1 < $end2 || $end1 > $start2;
        }

        // Cas normal: les deux créneaux sont dans la même journée
        // Chevauchement si: start1 < end2 ET start2 < end1
        return $start1 < $end2 && $start2 < $end1;
    }

    private function normalizeSlot($slot): ?array
    {
        // Déjà au format {startTime, endTime}
        if (is_array($slot) && isset($slot['startTime']) && isset($slot['endTime'])) {
            return $slot;
        }

        // Ancien format avec startHour/endHour (nombres)
        if (is_array($slot) && isset($slot['startHour']) && isset($slot['endHour'])) {
            return [
                'startTime' => $this->hourToTime($slot['startHour']),
                'endTime' => $this->hourToTime($slot['endHour'])
            ];
        }

        // Très ancien format: noms de créneaux (morning, afternoon, etc.)
        if (is_string($slot)) {
            $slotMap = [
                'morning' => ['startTime' => '08:00', 'endTime' => '12:00'],
                'afternoon' => ['startTime' => '12:00', 'endTime' => '18:00'],
                'evening' => ['startTime' => '18:00', 'endTime' => '22:00'],
                'night' => ['startTime' => '22:00', 'endTime' => '08:00']
            ];
            return $slotMap[$slot] ?? null;
        }

        return null;
    }

    private function timeToMinutes(string $time): int
    {
        [$hours, $minutes] = explode(':', $time);
        return (int)$hours * 60 + (int)$minutes;
    }

    private function hourToTime(float $hour): string
    {
        $hours = floor($hour);
        $minutes = round(($hour - $hours) * 60);
        return sprintf('%02d:%02d', $hours, $minutes);
    }

    private function timeRangeToSlotKey(string $startTime, string $endTime): ?string
    {
        // Map exact time ranges to slot keys
        $exactMatches = [
            '08:00-12:00' => 'morning',
            '12:00-18:00' => 'afternoon',
            '18:00-22:00' => 'evening',
            '22:00-08:00' => 'night',
        ];

        $rangeKey = $startTime . '-' . $endTime;
        if (isset($exactMatches[$rangeKey])) {
            return $exactMatches[$rangeKey];
        }

        // If no exact match, determine slot based on start time
        $startMinutes = $this->timeToMinutes($startTime);

        if ($startMinutes >= 0 && $startMinutes < 720) {
            return 'morning'; // 0:00 - 12:00
        }
        if ($startMinutes >= 720 && $startMinutes < 1080) {
            return 'afternoon'; // 12:00 - 18:00
        }
        if ($startMinutes >= 1080 && $startMinutes < 1320) {
            return 'evening'; // 18:00 - 22:00
        }
        return 'night'; // 22:00 - 24:00
    }

    #[Route('/api/caregivers/{id}', name: 'api_caregiver_detail', methods: ['GET'])]
    public function getCaregiverDetails(int $id, EntityManagerInterface $entityManager): JsonResponse
    {
        $caregiver = $this->caregiverRepository->find($id);

        if (!$caregiver) {
            return new JsonResponse(['error' => 'Cuidador no encontrado'], 404);
        }

        // Get all confirmed work schedules for this caregiver
        $workScheduleRepo = $entityManager->getRepository(\App\Entity\WorkSchedule::class);
        $confirmedSchedules = $workScheduleRepo->createQueryBuilder('ws')
            ->where('ws.caregiver = :caregiver')
            ->andWhere('ws.status = :status')
            ->setParameter('caregiver', $caregiver)
            ->setParameter('status', 'confirmed')
            ->getQuery()
            ->getResult();

        // Build booked time ranges array (precise times instead of generic slots)
        $bookedTimeRanges = [
            'monday' => [],
            'tuesday' => [],
            'wednesday' => [],
            'thursday' => [],
            'friday' => [],
            'saturday' => [],
            'sunday' => []
        ];

        foreach ($confirmedSchedules as $workSchedule) {
            $schedule = $workSchedule->getSchedule();
            if (isset($schedule['weekly'])) {
                foreach ($schedule['weekly'] as $day => $slots) {
                    foreach ($slots as $slotData) {
                        $timeRange = null;

                        // Extract the precise time range
                        if (is_array($slotData) && isset($slotData['startTime']) && isset($slotData['endTime'])) {
                            // Already has precise times
                            $timeRange = [
                                'startTime' => $slotData['startTime'],
                                'endTime' => $slotData['endTime']
                            ];
                        } else if (is_string($slotData)) {
                            // Convert generic slot to time range
                            $timeRange = $this->normalizeSlot($slotData);
                        }

                        // Add to booked time ranges
                        if ($timeRange) {
                            $bookedTimeRanges[$day][] = $timeRange;
                        }
                    }
                }
            }
        }

        $data = [
            'id' => $caregiver->getId(),
            'firstName' => $caregiver->getFirstName(),
            'lastName' => $caregiver->getLastName(),
            'bio' => $caregiver->getBio(),
            'services' => $caregiver->getServices(),
            'yearsOfExperience' => $caregiver->getYearsOfExperience(),
            'hourlyRate' => $caregiver->getHourlyRateWithCommission(), // Tarif avec 10% de commission
            'hourlyRateBase' => $caregiver->getHourlyRate(), // Tarif de base du cuidador
            'workMode' => $caregiver->getWorkMode(),
            'monthlyRate' => $caregiver->getMonthlyRate(),
            'interventionZone' => $caregiver->getInterventionZone(),
            'postalCode' => $caregiver->getPostalCode(),
            'city' => $caregiver->getCity(),
            'availability' => $caregiver->getAvailability(),
            'languages' => $caregiver->getLanguages(),
            'certifications' => $caregiver->getCertifications(),
            'profilePicture' => $caregiver->getProfilePicture() ?? '/images/default-avatar.svg',
            'isIdentityVerified' => $caregiver->isIdentityVerified(),
            'hasInsurance' => $caregiver->hasInsurance(),
            'bookedTimeRanges' => $bookedTimeRanges,
            // Campos de trabajo interno
            'isSmoker' => $caregiver->isSmoker(),
            'hasDriverLicense' => $caregiver->hasDriverLicense(),
            'availableImmediately' => $caregiver->isAvailableImmediately(),
            'availableFrom' => $caregiver->getAvailableFrom() ? $caregiver->getAvailableFrom()->format('Y-m-d') : null,
        ];

        return new JsonResponse($data);
    }

    #[Route('/familia/horarios', name: 'app_family_schedule')]
    public function schedule(): Response
    {
        $user = $this->getUser();

        if (!$user instanceof \App\Entity\Family) {
            return $this->redirectToRoute('app_home');
        }

        return $this->render('family/schedule.html.twig', [
            'family' => $user,
            'currentPage' => 'schedule'
        ]);
    }

    #[Route('/familia/servicios', name: 'app_family_services')]
    public function services(): Response
    {
        $user = $this->getUser();

        if (!$user instanceof \App\Entity\Family) {
            return $this->redirectToRoute('app_home');
        }

        $services = $this->configService->getServices();

        return $this->render('family/services.html.twig', [
            'family' => $user,
            'availableServices' => $services,
            'currentPage' => 'services'
        ]);
    }

    #[Route('/family/cuidadores', name: 'app_family_caregivers')]
    public function caregivers(EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();

        if (!$user instanceof \App\Entity\Family) {
            return $this->redirectToRoute('app_home');
        }

        // Obtener todos los plannings confirmados con esta familia
        $confirmedSchedules = $entityManager->getRepository(\App\Entity\WorkSchedule::class)
            ->createQueryBuilder('ws')
            ->where('ws.family = :family')
            ->andWhere('ws.status = :status')
            ->setParameter('family', $user)
            ->setParameter('status', 'confirmed')
            ->orderBy('ws.createdAt', 'DESC')
            ->getQuery()
            ->getResult();

        // Obtener plannings finalizados (ended) con esta familia
        $endedSchedules = $entityManager->getRepository(\App\Entity\WorkSchedule::class)
            ->createQueryBuilder('ws')
            ->where('ws.family = :family')
            ->andWhere('ws.status = :status')
            ->setParameter('family', $user)
            ->setParameter('status', 'ended')
            ->orderBy('ws.updatedAt', 'DESC')
            ->getQuery()
            ->getResult();

        // Detectar schedules confirmados recientemente que la familia no ha visto
        $newlyConfirmedSchedules = [];
        foreach ($confirmedSchedules as $schedule) {
            if ($schedule->hasUnviewedChangesByFamily()) {
                $newlyConfirmedSchedules[$schedule->getId()] = true;
            }
        }

        // Detectar schedules finalizados que la familia aún no ha visto
        $newlyEndedSchedules = [];
        foreach ($endedSchedules as $schedule) {
            if ($schedule->hasUnviewedChangesByFamily()) {
                $newlyEndedSchedules[$schedule->getId()] = true;
            }
        }

        // Obtener información de pago para cada WorkSchedule confirmado
        $workScheduleIds = array_map(fn($ws) => $ws->getId(), $confirmedSchedules);
        $payments = [];

        if (!empty($workScheduleIds)) {
            $paymentsData = $entityManager->getRepository(\App\Entity\Payment::class)
                ->createQueryBuilder('p')
                ->where('p.workSchedule IN (:workScheduleIds)')
                ->andWhere('p.status IN (:statuses)')
                ->setParameter('workScheduleIds', $workScheduleIds)
                ->setParameter('statuses', ['pending', 'completed'])
                ->getQuery()
                ->getResult();

            // Crear un mapa de workScheduleId => payment
            foreach ($paymentsData as $payment) {
                if ($payment->getWorkSchedule()) {
                    $payments[$payment->getWorkSchedule()->getId()] = $payment;
                }
            }
        }

        // Obtener reviews existentes para todos los schedules (confirmados y finalizados)
        $allScheduleIds = array_merge(
            array_map(fn($ws) => $ws->getId(), $confirmedSchedules),
            array_map(fn($ws) => $ws->getId(), $endedSchedules)
        );
        $existingReviews = [];

        if (!empty($allScheduleIds)) {
            $reviewsData = $entityManager->getRepository(\App\Entity\Review::class)
                ->createQueryBuilder('r')
                ->where('r.workSchedule IN (:scheduleIds)')
                ->setParameter('scheduleIds', $allScheduleIds)
                ->getQuery()
                ->getResult();

            // Crear un mapa de workScheduleId => review
            foreach ($reviewsData as $review) {
                if ($review->getWorkSchedule()) {
                    $existingReviews[$review->getWorkSchedule()->getId()] = $review;
                }
            }
        }

        // Obtener el promedio de valoraciones y cantidad de reviews para cada cuidador
        $caregiverRatings = [];
        $allSchedules = array_merge($confirmedSchedules, $endedSchedules);
        $reviewRepo = $entityManager->getRepository(\App\Entity\Review::class);

        foreach ($allSchedules as $schedule) {
            $caregiver = $schedule->getCaregiver();
            $caregiverId = $caregiver->getId();

            // Solo calcular una vez por cuidador
            if (!isset($caregiverRatings[$caregiverId])) {
                $average = $reviewRepo->getAverageRating($caregiver);
                $count = $reviewRepo->getReviewCount($caregiver);

                $caregiverRatings[$caregiverId] = [
                    'average' => $average,
                    'count' => $count
                ];
            }
        }

        return $this->render('family/caregivers.html.twig', [
            'family' => $user,
            'confirmedSchedules' => $confirmedSchedules,
            'endedSchedules' => $endedSchedules,
            'newlyConfirmedSchedules' => $newlyConfirmedSchedules,
            'newlyEndedSchedules' => $newlyEndedSchedules,
            'payments' => $payments,
            'existingReviews' => $existingReviews,
            'caregiverRatings' => $caregiverRatings,
            'currentPage' => 'caregivers',
            'stripe_public_key' => $this->stripeService->getPublicKey()
        ]);
    }

    #[Route('/api/family/desired-services', name: 'api_family_desired_services', methods: ['PUT'])]
    public function updateDesiredServices(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof \App\Entity\Family) {
            return new JsonResponse(['error' => 'Debes estar autenticado como familia'], 403);
        }

        $data = json_decode($request->getContent(), true);

        if (!isset($data['desiredServices'])) {
            return new JsonResponse(['error' => 'El campo desiredServices es requerido'], 400);
        }

        $desiredServices = $data['desiredServices'];

        // Validation
        if (!is_array($desiredServices)) {
            return new JsonResponse(['error' => 'El formato de servicios debe ser un array'], 400);
        }

        // Get valid services from config
        $validServices = $this->configService->getServices();

        // Validate each service
        foreach ($desiredServices as $service) {
            if (!in_array($service, $validServices)) {
                return new JsonResponse(['error' => 'Servicio inválido: ' . $service], 400);
            }
        }

        // Update the desired services
        $user->setDesiredServices($desiredServices);
        $entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'message' => 'Servicios actualizados correctamente'
        ]);
    }

    #[Route('/api/family/desired-schedule', name: 'api_family_desired_schedule', methods: ['PUT'])]
    public function updateDesiredSchedule(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof \App\Entity\Family) {
            return new JsonResponse(['error' => 'Debes estar autenticado como familia'], 403);
        }

        $data = json_decode($request->getContent(), true);

        if (!isset($data['desiredSchedule'])) {
            return new JsonResponse(['error' => 'El campo desiredSchedule es requerido'], 400);
        }

        $desiredSchedule = $data['desiredSchedule'];

        // Validation structure
        if (!is_array($desiredSchedule)) {
            return new JsonResponse(['error' => 'El formato de horarios debe ser un objeto'], 400);
        }

        // Valid time slots (old format)
        $validSlots = ['morning', 'afternoon', 'evening', 'night'];

        // Valid days of the week
        $validDays = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];

        // Check if it's weekly format
        if (isset($desiredSchedule['weekly']) && is_array($desiredSchedule['weekly'])) {
            // Validate weekly format
            foreach ($desiredSchedule['weekly'] as $day => $slots) {
                // Validate day
                if (!in_array($day, $validDays)) {
                    return new JsonResponse(['error' => 'Día inválido: ' . $day], 400);
                }

                // Validate slots array
                if (!is_array($slots)) {
                    return new JsonResponse(['error' => 'Las franjas horarias deben ser un array para ' . $day], 400);
                }

                // Validate each slot (support string format, old hour format, and new time format)
                foreach ($slots as $slot) {
                    // Object format (new and old)
                    if (is_array($slot)) {
                        // New format with startTime and endTime (HH:MM strings)
                        if (isset($slot['startTime']) && isset($slot['endTime'])) {
                            // Validate time format
                            if (!preg_match('/^\d{2}:\d{2}$/', $slot['startTime']) || !preg_match('/^\d{2}:\d{2}$/', $slot['endTime'])) {
                                return new JsonResponse(['error' => 'Formato de hora inválido para ' . $day . ': debe ser HH:MM'], 400);
                            }
                        }
                        // Old format with startHour and endHour (numbers) - still supported
                        else if (isset($slot['startHour']) && isset($slot['endHour'])) {
                            if (!is_numeric($slot['startHour']) || !is_numeric($slot['endHour'])) {
                                return new JsonResponse(['error' => 'Las horas deben ser numéricas para ' . $day], 400);
                            }
                            if ($slot['startHour'] < 0 || $slot['startHour'] > 24 || $slot['endHour'] < 0 || $slot['endHour'] > 24) {
                                return new JsonResponse(['error' => 'Las horas deben estar entre 0 y 24 para ' . $day], 400);
                            }
                        }
                        else {
                            return new JsonResponse(['error' => 'Formato de horario inválido para ' . $day], 400);
                        }
                    }
                    // Old format: string slot name
                    else if (is_string($slot)) {
                        if (!in_array($slot, $validSlots)) {
                            return new JsonResponse(['error' => 'Franja horaria inválida: ' . $slot . ' para ' . $day], 400);
                        }
                    }
                    else {
                        return new JsonResponse(['error' => 'Formato de slot inválido para ' . $day], 400);
                    }
                }
            }
        }

        // Update the desired schedule
        $user->setDesiredSchedule($desiredSchedule);
        $entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'message' => 'Horarios actualizados correctamente'
        ]);
    }

    #[Route('/familia/perfil', name: 'app_family_profile')]
    public function profile(): Response
    {
        $user = $this->getUser();

        if (!$user instanceof \App\Entity\Family) {
            return $this->redirectToRoute('app_home');
        }

        return $this->render('family/profile.html.twig', [
            'family' => $user,
            'currentPage' => 'profile'
        ]);
    }

    #[Route('/api/family/personal-info', name: 'api_family_personal_info', methods: ['POST'])]
    public function updatePersonalInfo(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof \App\Entity\Family) {
            return new JsonResponse(['error' => 'Acceso denegado'], 403);
        }

        $data = json_decode($request->getContent(), true);

        // Validación básica
        if (empty($data['firstName']) || empty($data['lastName']) || empty($data['phone'])) {
            return new JsonResponse(['error' => 'Todos los campos son obligatorios'], 400);
        }

        // Actualizar información
        $user->setFirstName($data['firstName']);
        $user->setLastName($data['lastName']);
        $user->setPhone($data['phone']);
        $user->setAddress($data['address'] ?? '');
        $user->setCity($data['city'] ?? '');
        $user->setPostalCode($data['postalCode'] ?? '');

        $entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'message' => 'Información actualizada correctamente'
        ]);
    }

    #[Route('/api/family/needs-info', name: 'api_family_needs_info', methods: ['POST'])]
    public function updateNeedsInfo(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof \App\Entity\Family) {
            return new JsonResponse(['error' => 'Acceso denegado'], 403);
        }

        $data = json_decode($request->getContent(), true);

        // Actualizar información de necesidades
        if (isset($data['elderlySituation'])) {
            $user->setElderlySituation($data['elderlySituation']);
        }

        if (isset($data['needsDescription'])) {
            $user->setNeedsDescription($data['needsDescription']);
        }

        $entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'message' => 'Información de necesidades actualizada correctamente'
        ]);
    }

    #[Route('/familia/pagos', name: 'app_family_payments')]
    public function payments(EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();

        if (!$user instanceof \App\Entity\Family) {
            return $this->redirectToRoute('app_home');
        }

        // Obtener todos los pagos de esta familia
        $payments = $entityManager->getRepository(\App\Entity\Payment::class)
            ->createQueryBuilder('p')
            ->where('p.family = :family')
            ->setParameter('family', $user)
            ->orderBy('p.createdAt', 'DESC')
            ->getQuery()
            ->getResult();

        return $this->render('family/payments.html.twig', [
            'family' => $user,
            'payments' => $payments,
            'currentPage' => 'payments'
        ]);
    }

    #[Route('/api/reviews/create', name: 'api_review_create', methods: ['POST'])]
    public function createReview(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof \App\Entity\Family) {
            return new JsonResponse(['error' => 'Debes estar autenticado como familia'], 403);
        }

        $data = json_decode($request->getContent(), true);

        // Validación
        if (!isset($data['workScheduleId']) || !isset($data['rating'])) {
            return new JsonResponse(['error' => 'Faltan datos requeridos'], 400);
        }

        $rating = (int)$data['rating'];
        if ($rating < 1 || $rating > 5) {
            return new JsonResponse(['error' => 'La valoración debe estar entre 1 y 5 estrellas'], 400);
        }

        // Buscar el WorkSchedule
        $workSchedule = $entityManager->getRepository(\App\Entity\WorkSchedule::class)->find($data['workScheduleId']);

        if (!$workSchedule) {
            return new JsonResponse(['error' => 'Planning no encontrado'], 404);
        }

        // Verificar que es de esta familia y está confirmado o finalizado
        if ($workSchedule->getFamily()->getId() !== $user->getId()) {
            return new JsonResponse(['error' => 'No tienes permiso para valorar este planning'], 403);
        }

        if (!in_array($workSchedule->getStatus(), ['confirmed', 'ended'])) {
            return new JsonResponse(['error' => 'Solo puedes valorar trabajos confirmados o finalizados'], 400);
        }

        // Verificar que no haya ya una review para este WorkSchedule
        $existingReview = $entityManager->getRepository(\App\Entity\Review::class)
            ->findOneBy(['workSchedule' => $workSchedule]);

        if ($existingReview) {
            return new JsonResponse(['error' => 'Ya has valorado este trabajo'], 400);
        }

        // Crear la review
        $review = new \App\Entity\Review();
        $review->setCaregiver($workSchedule->getCaregiver());
        $review->setFamily($user);
        $review->setWorkSchedule($workSchedule);
        $review->setRating($rating);
        $review->setComment($data['comment'] ?? null);

        $entityManager->persist($review);
        $entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'message' => 'Valoración enviada correctamente',
            'review' => [
                'id' => $review->getId(),
                'rating' => $review->getRating(),
                'comment' => $review->getComment(),
                'createdAt' => $review->getCreatedAt()->format('Y-m-d H:i:s')
            ]
        ]);
    }

    #[Route('/api/reviews/caregiver/{id}', name: 'api_caregiver_reviews', methods: ['GET'])]
    public function getCaregiverReviews(int $id, EntityManagerInterface $entityManager): JsonResponse
    {
        $caregiver = $this->caregiverRepository->find($id);

        if (!$caregiver) {
            return new JsonResponse(['error' => 'Cuidador no encontrado'], 404);
        }

        $reviewRepo = $entityManager->getRepository(\App\Entity\Review::class);
        $reviews = $reviewRepo->findByCaregiver($caregiver, 20);

        $data = [];
        foreach ($reviews as $review) {
            $data[] = [
                'id' => $review->getId(),
                'rating' => $review->getRating(),
                'comment' => $review->getComment(),
                'familyName' => $review->getFamily()->getFirstName(),
                'createdAt' => $review->getCreatedAt()->format('d/m/Y')
            ];
        }

        // Obtener promedio y total
        $average = $reviewRepo->getAverageRating($caregiver);
        $count = $reviewRepo->getReviewCount($caregiver);

        return new JsonResponse([
            'reviews' => $data,
            'average' => $average,
            'count' => $count
        ]);
    }

    #[Route('/dejar-testimonio', name: 'app_testimonial_form')]
    public function testimonialForm(EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();

        // Verificar si el usuario está autenticado
        if (!$user) {
            $this->addFlash('error', 'Debes iniciar sesión para dejar un testimonio');
            return $this->redirectToRoute('app_login');
        }

        // Verificar si es familia o cuidador
        if (!($user instanceof \App\Entity\Family) && !($user instanceof \App\Entity\Caregiver)) {
            return $this->redirectToRoute('app_home');
        }

        // Verificar si el usuario ya ha dejado un testimonio
        $testimonialRepo = $entityManager->getRepository(\App\Entity\Testimonial::class);
        $hasTestimonial = $testimonialRepo->hasUserSubmittedTestimonial($user->getId());

        // Determinar el tipo de usuario
        $userType = $user instanceof \App\Entity\Family ? 'family' : 'caregiver';

        // Verificar requisitos mínimos
        $canSubmit = true;
        $reason = '';

        if ($userType === 'family') {
            // Verificar que tenga al menos 1 WorkSchedule confirmado de +2 semanas
            $confirmedSchedules = $entityManager->getRepository(\App\Entity\WorkSchedule::class)
                ->createQueryBuilder('ws')
                ->where('ws.family = :family')
                ->andWhere('ws.status = :status')
                ->andWhere('ws.startDate <= :twoWeeksAgo')
                ->setParameter('family', $user)
                ->setParameter('status', 'confirmed')
                ->setParameter('twoWeeksAgo', new \DateTime('-2 weeks'))
                ->getQuery()
                ->getResult();

            if (count($confirmedSchedules) === 0) {
                $canSubmit = false;
                $reason = 'Necesitas tener al menos un trabajo confirmado de más de 2 semanas para dejar un testimonio';
            }
        } else {
            // Para cuidadores, verificar lo mismo
            $confirmedSchedules = $entityManager->getRepository(\App\Entity\WorkSchedule::class)
                ->createQueryBuilder('ws')
                ->where('ws.caregiver = :caregiver')
                ->andWhere('ws.status = :status')
                ->andWhere('ws.startDate <= :twoWeeksAgo')
                ->setParameter('caregiver', $user)
                ->setParameter('status', 'confirmed')
                ->setParameter('twoWeeksAgo', new \DateTime('-2 weeks'))
                ->getQuery()
                ->getResult();

            if (count($confirmedSchedules) === 0) {
                $canSubmit = false;
                $reason = 'Necesitas tener al menos un trabajo confirmado de más de 2 semanas para dejar un testimonio';
            }
        }

        return $this->render('testimonial/form.html.twig', [
            'user' => $user,
            'userType' => $userType,
            'hasTestimonial' => $hasTestimonial,
            'canSubmit' => $canSubmit,
            'reason' => $reason
        ]);
    }

    #[Route('/familia/identidad', name: 'app_family_identity')]
    public function identity(): Response
    {
        $user = $this->getUser();

        if (!$user instanceof \App\Entity\Family) {
            return $this->redirectToRoute('app_home');
        }

        return $this->render('family/identity.html.twig', [
            'family' => $user,
            'currentPage' => 'identity'
        ]);
    }

    #[Route('/api/family/identity-document', name: 'api_family_upload_identity', methods: ['POST'])]
    public function uploadIdentityDocument(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof \App\Entity\Family) {
            return new JsonResponse(['error' => 'Debes estar autenticado como familia'], 403);
        }

        $file = $request->files->get('file');

        if (!$file) {
            return new JsonResponse(['error' => 'Archivo requerido'], 400);
        }

        // Validar archivo
        $allowedMimeTypes = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png'];
        if (!in_array($file->getMimeType(), $allowedMimeTypes)) {
            return new JsonResponse(['error' => 'Solo se permiten archivos PDF, JPG o PNG'], 400);
        }

        if ($file->getSize() > 5 * 1024 * 1024) { // 5MB
            return new JsonResponse(['error' => 'El archivo es demasiado grande (máx. 5MB)'], 400);
        }

        // Eliminar documento anterior si existe
        $oldDocument = $user->getIdentityDocumentPath();
        if ($oldDocument) {
            $oldFilePath = $this->getParameter('kernel.project_dir') . '/var/uploads/identity/' . $user->getId() . '/' . basename($oldDocument);
            if (file_exists($oldFilePath)) {
                unlink($oldFilePath);
            }
        }

        // Guardar nuevo archivo
        $uploadDir = $this->getParameter('kernel.project_dir') . '/var/uploads/identity/' . $user->getId();
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $extension = $file->guessExtension();
        $fileName = 'identity_document_' . time() . '.' . $extension;
        $file->move($uploadDir, $fileName);

        // Actualizar entidad
        $user->setIdentityDocumentPath($fileName);
        $entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'message' => 'Documento de identidad subido correctamente',
            'has_document' => true,
        ]);
    }

    #[Route('/api/family/identity-document', name: 'api_family_delete_identity', methods: ['DELETE'])]
    public function deleteIdentityDocument(EntityManagerInterface $entityManager): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof \App\Entity\Family) {
            return new JsonResponse(['error' => 'Debes estar autenticado como familia'], 403);
        }

        if (!$user->hasIdentityDocument()) {
            return new JsonResponse(['error' => 'No tienes un documento cargado'], 404);
        }

        // Eliminar archivo
        $documentPath = $user->getIdentityDocumentPath();
        if ($documentPath) {
            $filePath = $this->getParameter('kernel.project_dir') . '/var/uploads/identity/' . $user->getId() . '/' . basename($documentPath);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        // Limpiar entidad
        $user->setIdentityDocumentPath(null);
        $entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'message' => 'Documento de identidad eliminado correctamente'
        ]);
    }

    #[Route('/api/family/identity-document/view', name: 'api_family_view_identity', methods: ['GET'])]
    public function viewIdentityDocument(): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof \App\Entity\Family) {
            return new JsonResponse(['error' => 'Debes estar autenticado como familia'], 403);
        }

        if (!$user->hasIdentityDocument() || !$user->getIdentityDocumentPath()) {
            return new JsonResponse(['error' => 'No tienes un documento cargado'], 404);
        }

        $filePath = '/var/uploads/identity/' . $user->getId() . '/' . $user->getIdentityDocumentPath();
        $fullPath = $this->getParameter('kernel.project_dir') . $filePath;

        if (!file_exists($fullPath)) {
            return new JsonResponse(['error' => 'Archivo no encontrado'], 404);
        }

        return new JsonResponse([
            'url' => $filePath,
            'filename' => $user->getIdentityDocumentPath()
        ]);
    }

    #[Route('/api/testimonials/submit', name: 'api_testimonial_submit', methods: ['POST'])]
    public function submitTestimonial(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $user = $this->getUser();

        if (!$user) {
            return new JsonResponse(['error' => 'Debes estar autenticado'], 403);
        }

        // Verificar que sea familia o cuidador
        if (!($user instanceof \App\Entity\Family) && !($user instanceof \App\Entity\Caregiver)) {
            return new JsonResponse(['error' => 'Acceso denegado'], 403);
        }

        $data = json_decode($request->getContent(), true);

        // Validación
        if (empty($data['content'])) {
            return new JsonResponse(['error' => 'El testimonio no puede estar vacío'], 400);
        }

        if (strlen($data['content']) < 20) {
            return new JsonResponse(['error' => 'El testimonio debe tener al menos 20 caracteres'], 400);
        }

        if (strlen($data['content']) > 500) {
            return new JsonResponse(['error' => 'El testimonio no puede exceder 500 caracteres'], 400);
        }

        // Verificar si ya ha dejado un testimonio
        $testimonialRepo = $entityManager->getRepository(\App\Entity\Testimonial::class);
        if ($testimonialRepo->hasUserSubmittedTestimonial($user->getId())) {
            return new JsonResponse(['error' => 'Ya has enviado un testimonio'], 400);
        }

        // Determinar el tipo de usuario
        $userType = $user instanceof \App\Entity\Family ? 'family' : 'caregiver';

        // Verificar requisitos mínimos (WorkSchedule confirmado de +2 semanas)
        $queryBuilder = $entityManager->getRepository(\App\Entity\WorkSchedule::class)
            ->createQueryBuilder('ws')
            ->where('ws.status = :status')
            ->andWhere('ws.startDate <= :twoWeeksAgo')
            ->setParameter('status', 'confirmed')
            ->setParameter('twoWeeksAgo', new \DateTime('-2 weeks'));

        if ($userType === 'family') {
            $queryBuilder->andWhere('ws.family = :user');
        } else {
            $queryBuilder->andWhere('ws.caregiver = :user');
        }

        $queryBuilder->setParameter('user', $user);
        $confirmedSchedules = $queryBuilder->getQuery()->getResult();

        if (count($confirmedSchedules) === 0) {
            return new JsonResponse(['error' => 'Necesitas tener al menos un trabajo confirmado de más de 2 semanas'], 400);
        }

        // Crear el testimonio
        $testimonial = new \App\Entity\Testimonial();
        $testimonial->setUser($user);
        $testimonial->setContent($data['content']);
        $testimonial->setDisplayName($user->getFirstName() . ' ' . substr($user->getLastName(), 0, 1) . '.');
        $testimonial->setCity($user->getCity() ?? 'Madrid');
        $testimonial->setUserType($userType);
        $testimonial->setIsPublished(false); // Requiere aprobación

        $entityManager->persist($testimonial);
        $entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'message' => 'Testimonio enviado correctamente. Será revisado antes de publicarse.'
        ]);
    }
}
