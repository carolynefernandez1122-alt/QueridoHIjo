<?php

namespace App\Controller\Admin;

use App\Entity\BlogPost;
use App\Repository\BlogPostRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\String\Slugger\SluggerInterface;

#[Route('/admin/blog')]
class BlogAdminController extends AbstractController
{
    public function __construct(
        private BlogPostRepository $blogPostRepository,
        private EntityManagerInterface $entityManager,
        private SluggerInterface $slugger
    ) {
    }

    #[Route('', name: 'admin_blog_list')]
    public function index(Request $request): Response
    {
        $page = max(1, $request->query->getInt('page', 1));
        $limit = 20;
        $offset = ($page - 1) * $limit;

        // Filtres
        $status = $request->query->get('status');
        $category = $request->query->get('category');
        $search = $request->query->get('search');

        $qb = $this->blogPostRepository->createQueryBuilder('b')
            ->orderBy('b.createdAt', 'DESC');

        if ($status) {
            $qb->andWhere('b.status = :status')
               ->setParameter('status', $status);
        }

        if ($category) {
            $qb->andWhere('b.category = :category')
               ->setParameter('category', $category);
        }

        if ($search) {
            $qb->andWhere('b.title LIKE :search OR b.content LIKE :search')
               ->setParameter('search', '%' . $search . '%');
        }

        $totalQuery = clone $qb;
        $total = count($totalQuery->getQuery()->getResult());
        $totalPages = (int) ceil($total / $limit);

        $articles = $qb->setFirstResult($offset)
                       ->setMaxResults($limit)
                       ->getQuery()
                       ->getResult();

        // Statistiques
        $stats = [
            'total' => $this->blogPostRepository->count([]),
            'published' => $this->blogPostRepository->countByStatus('published'),
            'draft' => $this->blogPostRepository->countByStatus('draft'),
            'rejected' => $this->blogPostRepository->countByStatus('rejected'),
        ];

        return $this->render('admin/blog/index.html.twig', [
            'articles' => $articles,
            'stats' => $stats,
            'categories' => BlogPost::getCategories(),
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'filters' => [
                'status' => $status,
                'category' => $category,
                'search' => $search,
            ],
        ]);
    }

    #[Route('/create', name: 'admin_blog_create')]
    public function create(Request $request): Response
    {
        if ($request->isMethod('POST')) {
            return $this->handleFormSubmit($request, new BlogPost());
        }

        return $this->render('admin/blog/form.html.twig', [
            'article' => new BlogPost(),
            'categories' => BlogPost::getCategories(),
            'isEdit' => false,
        ]);
    }

    #[Route('/{id}', name: 'admin_blog_show', requirements: ['id' => '\d+'])]
    public function show(int $id): Response
    {
        $article = $this->blogPostRepository->find($id);

        if (!$article) {
            $this->addFlash('error', 'Article non trouvé');
            return $this->redirectToRoute('admin_blog_list');
        }

        return $this->render('admin/blog/show.html.twig', [
            'article' => $article,
        ]);
    }

    #[Route('/{id}/edit', name: 'admin_blog_edit', requirements: ['id' => '\d+'])]
    public function edit(int $id, Request $request): Response
    {
        $article = $this->blogPostRepository->find($id);

        if (!$article) {
            $this->addFlash('error', 'Article non trouvé');
            return $this->redirectToRoute('admin_blog_list');
        }

        if ($request->isMethod('POST')) {
            return $this->handleFormSubmit($request, $article);
        }

        return $this->render('admin/blog/form.html.twig', [
            'article' => $article,
            'categories' => BlogPost::getCategories(),
            'isEdit' => true,
        ]);
    }

    #[Route('/{id}/delete', name: 'admin_blog_delete', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function delete(int $id, Request $request): Response
    {
        $article = $this->blogPostRepository->find($id);

        if (!$article) {
            $this->addFlash('error', 'Article non trouvé');
            return $this->redirectToRoute('admin_blog_list');
        }

        // Vérifier le token CSRF
        $token = $request->request->get('_token');
        if (!$this->isCsrfTokenValid('delete-blog-' . $article->getId(), $token)) {
            $this->addFlash('error', 'Token CSRF invalide');
            return $this->redirectToRoute('admin_blog_list');
        }

        // Supprimer l'image associée si elle existe
        if ($article->getImagePath()) {
            $imagePath = $this->getParameter('kernel.project_dir') . '/public' . $article->getImagePath();
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        $this->entityManager->remove($article);
        $this->entityManager->flush();

        $this->addFlash('success', 'Article supprimé avec succès');
        return $this->redirectToRoute('admin_blog_list');
    }

    #[Route('/{id}/publish', name: 'admin_blog_publish', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function publish(int $id, Request $request): Response
    {
        $article = $this->blogPostRepository->find($id);

        if (!$article) {
            $this->addFlash('error', 'Article non trouvé');
            return $this->redirectToRoute('admin_blog_list');
        }

        // Vérifier le token CSRF
        $token = $request->request->get('_token');
        if (!$this->isCsrfTokenValid('publish-blog-' . $article->getId(), $token)) {
            $this->addFlash('error', 'Token CSRF invalide');
            return $this->redirectToRoute('admin_blog_list');
        }

        $article->setStatus('published');
        $article->setPublishedAt(new \DateTime());
        $this->entityManager->flush();

        $this->addFlash('success', 'Article publié avec succès');
        return $this->redirectToRoute('admin_blog_show', ['id' => $article->getId()]);
    }

    #[Route('/{id}/unpublish', name: 'admin_blog_unpublish', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function unpublish(int $id, Request $request): Response
    {
        $article = $this->blogPostRepository->find($id);

        if (!$article) {
            $this->addFlash('error', 'Article non trouvé');
            return $this->redirectToRoute('admin_blog_list');
        }

        // Vérifier le token CSRF
        $token = $request->request->get('_token');
        if (!$this->isCsrfTokenValid('unpublish-blog-' . $article->getId(), $token)) {
            $this->addFlash('error', 'Token CSRF invalide');
            return $this->redirectToRoute('admin_blog_list');
        }

        $article->setStatus('draft');
        $this->entityManager->flush();

        $this->addFlash('success', 'Article dépublié avec succès');
        return $this->redirectToRoute('admin_blog_show', ['id' => $article->getId()]);
    }

    private function handleFormSubmit(Request $request, BlogPost $article): Response
    {
        // Vérifier le token CSRF
        $token = $request->request->get('_token');
        $tokenId = $article->getId() ? 'edit-blog-' . $article->getId() : 'create-blog';

        if (!$this->isCsrfTokenValid($tokenId, $token)) {
            $this->addFlash('error', 'Token CSRF invalide');
            return $this->redirectToRoute('admin_blog_list');
        }

        // Récupérer les données du formulaire
        $title = $request->request->get('title');
        $category = $request->request->get('category');
        $content = $request->request->get('content');
        $excerpt = $request->request->get('excerpt');
        $metaDescription = $request->request->get('metaDescription');
        $metaKeywords = $request->request->get('metaKeywords');
        $imageAlt = $request->request->get('imageAlt');
        $status = $request->request->get('status', 'draft');
        $author = $request->request->get('author');
        $facebookPostContent = $request->request->get('facebookPostContent');

        // Validation
        if (empty($title) || empty($category) || empty($content)) {
            $this->addFlash('error', 'Titre, catégorie et contenu sont obligatoires');
            return $this->render('admin/blog/form.html.twig', [
                'article' => $article,
                'categories' => BlogPost::getCategories(),
                'isEdit' => (bool) $article->getId(),
            ]);
        }

        // Générer le slug à partir du titre
        $slug = $this->slugger->slug($title)->lower()->toString();

        // Vérifier l'unicité du slug
        $existingArticle = $this->blogPostRepository->findOneBy(['slug' => $slug]);
        if ($existingArticle && $existingArticle->getId() !== $article->getId()) {
            $slug = $slug . '-' . time();
        }

        // Mise à jour des champs
        $article->setTitle($title);
        $article->setSlug($slug);
        $article->setCategory($category);
        $article->setContent($content);
        $article->setExcerpt($excerpt);
        $article->setMetaDescription($metaDescription);
        $article->setImageAlt($imageAlt);
        $article->setStatus($status);
        $article->setAuthor($author ?: 'QueridoHijo Blog');
        $article->setFacebookPostContent($facebookPostContent);

        // Meta keywords (convert comma-separated string to array)
        if ($metaKeywords) {
            $keywords = array_map('trim', explode(',', $metaKeywords));
            $article->setMetaKeywords($keywords);
        }

        // Upload de l'image
        $imageFile = $request->files->get('image');
        if ($imageFile) {
            // Valider le fichier
            $allowedMimeTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
            if (!in_array($imageFile->getMimeType(), $allowedMimeTypes)) {
                $this->addFlash('error', 'Format d\'image invalide (JPG, PNG ou WebP uniquement)');
                return $this->render('admin/blog/form.html.twig', [
                    'article' => $article,
                    'categories' => BlogPost::getCategories(),
                    'isEdit' => (bool) $article->getId(),
                ]);
            }

            if ($imageFile->getSize() > 5 * 1024 * 1024) {
                $this->addFlash('error', 'L\'image est trop volumineuse (max 5MB)');
                return $this->render('admin/blog/form.html.twig', [
                    'article' => $article,
                    'categories' => BlogPost::getCategories(),
                    'isEdit' => (bool) $article->getId(),
                ]);
            }

            // Supprimer l'ancienne image
            if ($article->getImagePath()) {
                $oldImagePath = $this->getParameter('kernel.project_dir') . '/public' . $article->getImagePath();
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            // Créer le répertoire si nécessaire
            $uploadDir = $this->getParameter('kernel.project_dir') . '/public/uploads/blog/' . date('Y') . '/' . date('m');
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            // Générer le nom du fichier
            $extension = $imageFile->guessExtension();
            $fileName = time() . '_' . $slug . '.' . $extension;

            // Déplacer le fichier
            $imageFile->move($uploadDir, $fileName);

            // Sauvegarder le chemin relatif
            $relativePath = '/uploads/blog/' . date('Y') . '/' . date('m') . '/' . $fileName;
            $article->setImagePath($relativePath);
        }

        // Si publication, définir la date
        if ($status === 'published' && !$article->getPublishedAt()) {
            $article->setPublishedAt(new \DateTime());
        }

        // Persister
        if (!$article->getId()) {
            $this->entityManager->persist($article);
        }

        $this->entityManager->flush();

        $this->addFlash('success', $article->getId() ? 'Article modifié avec succès' : 'Article créé avec succès');
        return $this->redirectToRoute('admin_blog_show', ['id' => $article->getId()]);
    }
}
