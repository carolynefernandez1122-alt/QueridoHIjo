<?php

namespace App\Controller;

use App\Entity\BlogPost;
use App\Repository\BlogPostRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class SitemapController extends AbstractController
{
    public function __construct(
        private BlogPostRepository $blogPostRepository
    ) {
    }

    #[Route('/sitemap.xml', name: 'app_sitemap', methods: ['GET'])]
    public function sitemap(UrlGeneratorInterface $urlGenerator): Response
    {
        // Define las URLs con prioridad y frecuencia de actualización
        $urls = [
            [
                'loc' => $urlGenerator->generate('app_home', [], UrlGeneratorInterface::ABSOLUTE_URL),
                'changefreq' => 'daily',
                'priority' => '1.0',
                'lastmod' => (new \DateTime())->format('Y-m-d'),
            ],
            [
                'loc' => $urlGenerator->generate('app_register_choice', [], UrlGeneratorInterface::ABSOLUTE_URL),
                'changefreq' => 'monthly',
                'priority' => '0.9',
            ],
            [
                'loc' => $urlGenerator->generate('app_register_family_step1', [], UrlGeneratorInterface::ABSOLUTE_URL),
                'changefreq' => 'monthly',
                'priority' => '0.8',
            ],
            [
                'loc' => $urlGenerator->generate('app_register_caregiver_step1', [], UrlGeneratorInterface::ABSOLUTE_URL),
                'changefreq' => 'monthly',
                'priority' => '0.8',
            ],
            [
                'loc' => $urlGenerator->generate('app_login', [], UrlGeneratorInterface::ABSOLUTE_URL),
                'changefreq' => 'monthly',
                'priority' => '0.7',
            ],
            [
                'loc' => $urlGenerator->generate('app_terms', [], UrlGeneratorInterface::ABSOLUTE_URL),
                'changefreq' => 'yearly',
                'priority' => '0.3',
            ],
        ];

        // Añadir página índice del blog
        $urls[] = [
            'loc' => $urlGenerator->generate('app_blog_index', [], UrlGeneratorInterface::ABSOLUTE_URL),
            'changefreq' => 'daily',
            'priority' => '0.9',
            'lastmod' => (new \DateTime())->format('Y-m-d'),
        ];

        // Añadir páginas de categorías del blog
        $categories = BlogPost::getCategories();
        foreach ($categories as $category) {
            $categorySlug = strtolower(str_replace(
                [' ', 'ó', 'í', 'é', 'á', 'ñ'],
                ['-', 'o', 'i', 'e', 'a', 'n'],
                $category
            ));

            $urls[] = [
                'loc' => $urlGenerator->generate('app_blog_category', [
                    'categorySlug' => $categorySlug
                ], UrlGeneratorInterface::ABSOLUTE_URL),
                'changefreq' => 'daily',
                'priority' => '0.8',
                'lastmod' => (new \DateTime())->format('Y-m-d'),
            ];
        }

        // Añadir todos los artículos publicados del blog
        $publishedArticles = $this->blogPostRepository->findPublished();
        foreach ($publishedArticles as $article) {
            $urls[] = [
                'loc' => $urlGenerator->generate('app_blog_show', [
                    'categorySlug' => $article->getCategorySlug(),
                    'slug' => $article->getSlug(),
                ], UrlGeneratorInterface::ABSOLUTE_URL),
                'changefreq' => 'weekly',
                'priority' => '0.7',
                'lastmod' => ($article->getUpdatedAt() ?? $article->getPublishedAt())->format('Y-m-d'),
            ];
        }

        // Generar XML
        $response = $this->render('sitemap/sitemap.xml.twig', [
            'urls' => $urls,
        ]);

        $response->headers->set('Content-Type', 'application/xml');

        return $response;
    }
}
