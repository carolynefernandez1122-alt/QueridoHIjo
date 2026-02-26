<?php

namespace App\Repository;

use App\Entity\Testimonial;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Testimonial>
 */
class TestimonialRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Testimonial::class);
    }

    /**
     * Get all published testimonials ordered by publication date
     */
    public function findPublished(): array
    {
        return $this->createQueryBuilder('t')
            ->where('t.isPublished = :published')
            ->setParameter('published', true)
            ->orderBy('t.publishedAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Check if user has already submitted a testimonial
     */
    public function hasUserSubmittedTestimonial(int $userId): bool
    {
        $count = $this->createQueryBuilder('t')
            ->select('COUNT(t.id)')
            ->where('t.user = :userId')
            ->setParameter('userId', $userId)
            ->getQuery()
            ->getSingleScalarResult();

        return $count > 0;
    }

    /**
     * Get testimonials pending approval (for admin)
     */
    public function findPendingApproval(): array
    {
        return $this->createQueryBuilder('t')
            ->where('t.isPublished = :published')
            ->setParameter('published', false)
            ->orderBy('t.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
