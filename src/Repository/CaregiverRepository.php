<?php

namespace App\Repository;

use App\Entity\Caregiver;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Caregiver>
 */
class CaregiverRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Caregiver::class);
    }

    /**
     * Recherche des soignants par critères
     */
    public function findBySearchCriteria(
        ?string $postalCode = null,
        ?array $services = null,
        ?float $maxHourlyRate = null,
        bool $verifiedOnly = false
    ): array {
        $qb = $this->createQueryBuilder('c')
            ->where('c.isProfileComplete = :complete')
            ->setParameter('complete', true);

        if ($postalCode) {
            $qb->andWhere('c.postalCode = :postalCode')
               ->setParameter('postalCode', $postalCode);
        }

        if ($services && count($services) > 0) {
            $qb->andWhere('JSON_CONTAINS(c.services, :services) = 1')
               ->setParameter('services', json_encode($services));
        }

        if ($maxHourlyRate) {
            $qb->andWhere('c.hourlyRate <= :maxRate')
               ->setParameter('maxRate', $maxHourlyRate);
        }

        if ($verifiedOnly) {
            $qb->andWhere('c.isIdentityVerified = :verified')
               ->setParameter('verified', true);
        }

        return $qb->orderBy('c.createdAt', 'DESC')
                  ->getQuery()
                  ->getResult();
    }

    /**
     * Recherche des soignants par critères de filtre.
     *
     * @param array $filters Tableau associatif des filtres (services, experience, hourlyRate, availability, certifications).
     * @param string|null $familyLocation Code postal de la famille pour le filtrage par zone d'intervention.
     * @return Caregiver[]
     */
    public function findByFilters(array $filters, ?string $familyLocation = null): array
    {
        $qb = $this->createQueryBuilder('c')
            ->where('c.isVerified = :verified')
            ->setParameter('verified', true)
            // Filtrar solo cuidadores con tarifa y ubicación completas
            ->andWhere('c.hourlyRate IS NOT NULL')
            ->andWhere('c.address IS NOT NULL')
            ->andWhere('c.city IS NOT NULL')
            ->andWhere('c.postalCode IS NOT NULL');

        // Filter by years of experience
        if (!empty($filters['experience'])) {
            $qb->andWhere('c.yearsOfExperience >= :experience')
               ->setParameter('experience', $filters['experience']);
        }

        // Filter by work mode (hourly, live-in, both)
        if (!empty($filters['workMode']) && is_array($filters['workMode'])) {
            $workModes = $filters['workMode'];

            // Si les deux types sont sélectionnés, pas besoin de filtrer
            if (count($workModes) === 1) {
                if (in_array('hourly', $workModes)) {
                    // Mostrar cuidadores que ofrecen trabajo por horas (hourly o both)
                    $qb->andWhere('c.workMode IN (:workModesHourly)')
                       ->setParameter('workModesHourly', ['hourly', 'both']);
                } elseif (in_array('live-in', $workModes)) {
                    // Mostrar cuidadores que ofrecen trabajo interno (live-in o both)
                    $qb->andWhere('c.workMode IN (:workModesLiveIn)')
                       ->setParameter('workModesLiveIn', ['live-in', 'both']);
                }
            }
        }

        // Filter by hourly rate (legacy support)
        if (!empty($filters['hourlyRate'])) {
            $qb->andWhere('c.hourlyRate <= :hourlyRate')
               ->setParameter('hourlyRate', $filters['hourlyRate']);
        }

        $caregivers = $qb->orderBy('c.createdAt', 'DESC')
                        ->getQuery()
                        ->getResult();

        // Filter by services in PHP (Doctrine DQL doesn't support JSON_CONTAINS)
        if (!empty($filters['services']) && is_array($filters['services'])) {
            $caregivers = array_filter($caregivers, function($caregiver) use ($filters) {
                $caregiverServices = $caregiver->getServices() ?? [];
                foreach ($filters['services'] as $desiredService) {
                    if (in_array($desiredService, $caregiverServices)) {
                        return true; // At least one service matches
                    }
                }
                return false;
            });
        }

        // Filter by certifications presence in PHP
        if (!empty($filters['withCertifications'])) {
            $caregivers = array_filter($caregivers, function($caregiver) {
                $caregiverCerts = $caregiver->getCertifications() ?? [];
                return !empty($caregiverCerts);
            });
        }

        // Filter by max rate (supports both hourly and monthly rates)
        if (!empty($filters['maxRate'])) {
            $maxRate = $filters['maxRate'];
            $workModeFilter = $filters['workMode'] ?? [];

            $caregivers = array_filter($caregivers, function($caregiver) use ($maxRate, $workModeFilter) {
                $caregiverWorkMode = $caregiver->getWorkMode();

                // Si el filtro especifica solo hourly, filtrar por tarifa horaria
                if (count($workModeFilter) === 1 && in_array('hourly', $workModeFilter)) {
                    if ($caregiverWorkMode === 'hourly' || $caregiverWorkMode === 'both') {
                        return $caregiver->getHourlyRate() !== null && (float)$caregiver->getHourlyRate() <= $maxRate;
                    }
                    return false;
                }

                // Si el filtro especifica solo live-in, filtrar por tarifa mensual
                if (count($workModeFilter) === 1 && in_array('live-in', $workModeFilter)) {
                    if ($caregiverWorkMode === 'live-in' || $caregiverWorkMode === 'both') {
                        return $caregiver->getMonthlyRate() !== null && (float)$caregiver->getMonthlyRate() <= $maxRate;
                    }
                    return false;
                }

                // Si no hay filtro específico o ambos están seleccionados, aceptar si cualquier tarifa cumple
                $matchesHourly = ($caregiverWorkMode === 'hourly' || $caregiverWorkMode === 'both') &&
                                 $caregiver->getHourlyRate() !== null &&
                                 (float)$caregiver->getHourlyRate() <= $maxRate;

                $matchesMonthly = ($caregiverWorkMode === 'live-in' || $caregiverWorkMode === 'both') &&
                                  $caregiver->getMonthlyRate() !== null &&
                                  (float)$caregiver->getMonthlyRate() <= $maxRate;

                return $matchesHourly || $matchesMonthly;
            });
        }

        // Excluir cuidadores que tienen un trabajo interno (live-in) confirmado
        // Un cuidador con trabajo interno 24/7 no está disponible para otros trabajos
        $caregivers = array_filter($caregivers, function($caregiver) {
            $em = $this->getEntityManager();
            $workScheduleRepo = $em->getRepository(\App\Entity\WorkSchedule::class);

            // Buscar si tiene algún WorkSchedule confirmado de tipo live-in
            $confirmedLiveIn = $workScheduleRepo->createQueryBuilder('ws')
                ->where('ws.caregiver = :caregiver')
                ->andWhere('ws.status = :status')
                ->andWhere('ws.workMode = :workMode')
                ->setParameter('caregiver', $caregiver)
                ->setParameter('status', 'confirmed')
                ->setParameter('workMode', 'live-in')
                ->setMaxResults(1)
                ->getQuery()
                ->getOneOrNullResult();

            // Si tiene trabajo interno confirmado, excluirlo de la búsqueda
            return $confirmedLiveIn === null;
        });

        return array_values($caregivers); // Re-index array
    }
}
