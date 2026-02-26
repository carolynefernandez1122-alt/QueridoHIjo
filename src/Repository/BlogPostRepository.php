<?php

namespace App\Repository;

use App\Entity\BlogPost;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<BlogPost>
 */
class BlogPostRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, BlogPost::class);
    }

    /**
     * Trouve tous les articles publiés triés par date décroissante
     *
     * @return BlogPost[]
     */
    public function findPublished(int $limit = null): array
    {
        $qb = $this->createQueryBuilder('b')
            ->where('b.status = :status')
            ->setParameter('status', 'published')
            ->orderBy('b.publishedAt', 'DESC');

        if ($limit) {
            $qb->setMaxResults($limit);
        }

        return $qb->getQuery()->getResult();
    }

    /**
     * Trouve les articles publiés d'une catégorie
     *
     * @return BlogPost[]
     */
    public function findPublishedByCategory(string $category, int $limit = null): array
    {
        $qb = $this->createQueryBuilder('b')
            ->where('b.status = :status')
            ->andWhere('b.category = :category')
            ->setParameter('status', 'published')
            ->setParameter('category', $category)
            ->orderBy('b.publishedAt', 'DESC');

        if ($limit) {
            $qb->setMaxResults($limit);
        }

        return $qb->getQuery()->getResult();
    }

    /**
     * Trouve un article publié par son slug et sa catégorie
     */
    public function findPublishedBySlugAndCategory(string $slug, string $categorySlug): ?BlogPost
    {
        // Mapper le slug de catégorie vers le nom complet
        $categoryMap = [
            'consejos-familias' => 'Consejos para Familias',
            'consejos-cuidadores' => 'Consejos para Cuidadores',
            'salud-bienestar' => 'Salud y Bienestar Senior',
            'testimonios' => 'Testimonios',
            'legislacion-ayudas' => 'Legislación y Ayudas',
            'actividades-estimulacion' => 'Actividades y Estimulación',
            'nutricion-alimentacion' => 'Nutrición y Alimentación',
            'noticias' => 'Noticias QueridoHijo',
        ];

        $category = $categoryMap[$categorySlug] ?? null;

        if (!$category) {
            return null;
        }

        return $this->createQueryBuilder('b')
            ->where('b.slug = :slug')
            ->andWhere('b.category = :category')
            ->andWhere('b.status = :status')
            ->setParameter('slug', $slug)
            ->setParameter('category', $category)
            ->setParameter('status', 'published')
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * Trouve un article par son token de validation
     */
    public function findByValidationToken(string $token): ?BlogPost
    {
        return $this->createQueryBuilder('b')
            ->where('b.validationToken = :token')
            ->setParameter('token', $token)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * Trouve les articles similaires (même catégorie, excluant l'article courant)
     *
     * @return BlogPost[]
     */
    public function findSimilar(BlogPost $article, int $limit = 3): array
    {
        return $this->createQueryBuilder('b')
            ->where('b.category = :category')
            ->andWhere('b.id != :id')
            ->andWhere('b.status = :status')
            ->setParameter('category', $article->getCategory())
            ->setParameter('id', $article->getId())
            ->setParameter('status', 'published')
            ->orderBy('b.publishedAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Recherche d'articles par titre ou contenu
     *
     * @return BlogPost[]
     */
    public function search(string $query, int $limit = 20): array
    {
        return $this->createQueryBuilder('b')
            ->where('b.status = :status')
            ->andWhere('b.title LIKE :query OR b.content LIKE :query OR b.excerpt LIKE :query')
            ->setParameter('status', 'published')
            ->setParameter('query', '%' . $query . '%')
            ->orderBy('b.publishedAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Trouve les articles en attente de validation (draft généré par IA)
     *
     * @return BlogPost[]
     */
    public function findPendingValidation(): array
    {
        return $this->createQueryBuilder('b')
            ->where('b.status = :status')
            ->andWhere('b.validationToken IS NOT NULL')
            ->setParameter('status', 'draft')
            ->orderBy('b.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Trouve les articles approuvés en attente de publication
     *
     * @return BlogPost[]
     */
    public function findApprovedPendingPublish(): array
    {
        $now = new \DateTime();

        return $this->createQueryBuilder('b')
            ->where('b.status = :approved')
            ->andWhere('b.publishedAt IS NULL OR b.publishedAt <= :now')
            ->setParameter('approved', 'approved')
            ->setParameter('now', $now)
            ->orderBy('b.createdAt', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Compte le nombre d'articles par statut
     */
    public function countByStatus(string $status): int
    {
        return (int) $this->createQueryBuilder('b')
            ->select('COUNT(b.id)')
            ->where('b.status = :status')
            ->setParameter('status', $status)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Compte le nombre d'articles par catégorie (publiés uniquement)
     *
     * @return array<string, int>
     */
    public function countByCategory(): array
    {
        $results = $this->createQueryBuilder('b')
            ->select('b.category, COUNT(b.id) as count')
            ->where('b.status = :status')
            ->setParameter('status', 'published')
            ->groupBy('b.category')
            ->getQuery()
            ->getResult();

        $counts = [];
        foreach ($results as $result) {
            $counts[$result['category']] = (int) $result['count'];
        }

        return $counts;
    }

    /**
     * Trouve les articles les plus vus
     *
     * @return BlogPost[]
     */
    public function findMostViewed(int $limit = 5): array
    {
        return $this->createQueryBuilder('b')
            ->where('b.status = :status')
            ->setParameter('status', 'published')
            ->orderBy('b.views', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Trouve les articles récents pour le sitemap
     *
     * @return BlogPost[]
     */
    public function findForSitemap(): array
    {
        return $this->createQueryBuilder('b')
            ->where('b.status = :status')
            ->setParameter('status', 'published')
            ->orderBy('b.publishedAt', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
