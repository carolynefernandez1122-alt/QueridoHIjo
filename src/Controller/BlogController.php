<?php

namespace App\Controller;

use App\Entity\BlogPost;
use App\Repository\BlogPostRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/blog')]
class BlogController extends AbstractController
{
    public function __construct(
        private BlogPostRepository $blogPostRepository,
        private EntityManagerInterface $entityManager
    ) {
    }

    /**
     * Liste de tous les articles publiés
     */
    #[Route('', name: 'app_blog_index')]
    public function index(Request $request): Response
    {
        $page = max(1, $request->query->getInt('page', 1));
        $limit = 12;
        $offset = ($page - 1) * $limit;

        $articles = $this->blogPostRepository->findPublished();
        $total = count($articles);
        $totalPages = (int) ceil($total / $limit);

        $articles = array_slice($articles, $offset, $limit);

        // Compter les articles par catégorie et préparer les slugs
        $categoryCounts = $this->blogPostRepository->countByCategory();

        $categoryMap = [
            'Consejos para Familias' => 'consejos-familias',
            'Consejos para Cuidadores' => 'consejos-cuidadores',
            'Salud y Bienestar Senior' => 'salud-bienestar',
            'Testimonios' => 'testimonios',
            'Legislación y Ayudas' => 'legislacion-ayudas',
            'Actividades y Estimulación' => 'actividades-estimulacion',
            'Nutrición y Alimentación' => 'nutricion-alimentacion',
            'Noticias QueridoHijo' => 'noticias',
        ];

        $categories = [];
        foreach ($categoryCounts as $name => $count) {
            $categories[] = [
                'name' => $name,
                'slug' => $categoryMap[$name] ?? 'general',
                'count' => $count,
            ];
        }

        return $this->render('blog/index.html.twig', [
            'articles' => $articles,
            'categories' => $categories,
            'currentPage' => $page,
            'totalPages' => $totalPages,
        ]);
    }

    /**
     * Articles d'une catégorie spécifique
     */
    #[Route('/{categorySlug}', name: 'app_blog_category', priority: -1)]
    public function category(string $categorySlug, Request $request): Response
    {
        // Mapper le slug vers le nom complet de catégorie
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
            throw $this->createNotFoundException('Catégorie non trouvée');
        }

        $page = max(1, $request->query->getInt('page', 1));
        $limit = 12;

        $allArticles = $this->blogPostRepository->findPublishedByCategory($category);
        $total = count($allArticles);
        $totalPages = (int) ceil($total / $limit);

        $offset = ($page - 1) * $limit;
        $articles = array_slice($allArticles, $offset, $limit);

        // Compter les articles par catégorie pour la sidebar
        $categoryCounts = $this->blogPostRepository->countByCategory();

        $categoryMap = [
            'Consejos para Familias' => 'consejos-familias',
            'Consejos para Cuidadores' => 'consejos-cuidadores',
            'Salud y Bienestar Senior' => 'salud-bienestar',
            'Testimonios' => 'testimonios',
            'Legislación y Ayudas' => 'legislacion-ayudas',
            'Actividades y Estimulación' => 'actividades-estimulacion',
            'Nutrición y Alimentación' => 'nutricion-alimentacion',
            'Noticias QueridoHijo' => 'noticias',
        ];

        $categories = [];
        foreach ($categoryCounts as $name => $count) {
            $categories[] = [
                'name' => $name,
                'slug' => $categoryMap[$name] ?? 'general',
                'count' => $count,
            ];
        }

        return $this->render('blog/category.html.twig', [
            'articles' => $articles,
            'category' => $category,
            'categorySlug' => $categorySlug,
            'categories' => $categories,
            'currentPage' => $page,
            'totalPages' => $totalPages,
        ]);
    }

    /**
     * Détail d'un article publié
     */
    #[Route('/{categorySlug}/{slug}', name: 'app_blog_show')]
    public function show(string $categorySlug, string $slug): Response
    {
        $article = $this->blogPostRepository->findPublishedBySlugAndCategory($slug, $categorySlug);

        if (!$article) {
            throw $this->createNotFoundException('Article non trouvé');
        }

        // Incrémenter le compteur de vues
        $article->incrementViews();
        $this->entityManager->flush();

        // Récupérer les articles similaires (même catégorie)
        $similarArticles = $this->blogPostRepository->findSimilar($article, 3);

        return $this->render('blog/show.html.twig', [
            'article' => $article,
            'similarArticles' => $similarArticles,
        ]);
    }

    /**
     * Preview d'un article via token (pour validation Telegram)
     */
    #[Route('/preview/{token}', name: 'app_blog_preview', priority: 10)]
    public function preview(string $token): Response
    {
        $article = $this->blogPostRepository->findByValidationToken($token);

        if (!$article) {
            throw $this->createNotFoundException('Article non trouvé ou token invalide');
        }

        return $this->render('blog/preview.html.twig', [
            'article' => $article,
        ]);
    }

    /**
     * Recherche d'articles
     */
    #[Route('/search', name: 'app_blog_search', priority: 10)]
    public function search(Request $request): Response
    {
        $query = $request->query->get('q', '');

        if (strlen($query) < 3) {
            return $this->render('blog/search.html.twig', [
                'query' => $query,
                'articles' => [],
                'error' => 'La recherche doit contenir au moins 3 caractères',
            ]);
        }

        $articles = $this->blogPostRepository->search($query);

        return $this->render('blog/search.html.twig', [
            'query' => $query,
            'articles' => $articles,
        ]);
    }
}
