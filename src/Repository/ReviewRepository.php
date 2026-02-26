<?php

namespace App\Repository;

use App\Entity\Review;
use App\Entity\Caregiver;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Review>
 */
class ReviewRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Review::class);
    }

    /**
     * Obtener el promedio de valoraciones de un cuidador
     */
    public function getAverageRating(Caregiver $caregiver): ?float
    {
        $result = $this->createQueryBuilder('r')
            ->select('AVG(r.rating) as average')
            ->where('r.caregiver = :caregiver')
            ->setParameter('caregiver', $caregiver)
            ->getQuery()
            ->getSingleScalarResult();

        return $result ? round((float)$result, 1) : null;
    }

    /**
     * Obtener el número total de reseñas de un cuidador
     */
    public function getReviewCount(Caregiver $caregiver): int
    {
        return $this->createQueryBuilder('r')
            ->select('COUNT(r.id)')
            ->where('r.caregiver = :caregiver')
            ->setParameter('caregiver', $caregiver)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Obtener todas las reseñas de un cuidador
     */
    public function findByCaregiver(Caregiver $caregiver, int $limit = 10): array
    {
        return $this->createQueryBuilder('r')
            ->where('r.caregiver = :caregiver')
            ->setParameter('caregiver', $caregiver)
            ->orderBy('r.createdAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }
}
