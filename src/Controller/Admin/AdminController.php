<?php

namespace App\Controller\Admin;

use App\Entity\Admin;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/admins')]
class AdminController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private UserPasswordHasherInterface $passwordHasher
    ) {
    }

    #[Route('', name: 'admin_admins')]
    public function index(Request $request): Response
    {
        $page = max(1, $request->query->getInt('page', 1));
        $perPage = $request->query->getInt('per_page', 25);
        $search = $request->query->get('search', '');
        $activeFilter = $request->query->get('active', '');

        $qb = $this->entityManager->getRepository(Admin::class)->createQueryBuilder('a');

        // Search
        if ($search) {
            $qb->andWhere('a.firstName LIKE :search OR a.lastName LIKE :search OR a.email LIKE :search')
               ->setParameter('search', '%' . $search . '%');
        }

        // Filter by active status
        if ($activeFilter !== '') {
            $qb->andWhere('a.isActive = :active')
               ->setParameter('active', $activeFilter === '1');
        }

        // Total count
        $totalQuery = clone $qb;
        $total = $totalQuery->select('COUNT(a.id)')->getQuery()->getSingleScalarResult();

        // Pagination
        $offset = ($page - 1) * $perPage;
        $admins = $qb->orderBy('a.createdAt', 'DESC')
                     ->setFirstResult($offset)
                     ->setMaxResults($perPage)
                     ->getQuery()
                     ->getResult();

        $totalPages = ceil($total / $perPage);

        // Stats
        $stats = [
            'total' => $this->entityManager->getRepository(Admin::class)->count([]),
            'active' => $this->entityManager->getRepository(Admin::class)->count(['isActive' => true]),
            'inactive' => $this->entityManager->getRepository(Admin::class)->count(['isActive' => false]),
        ];

        return $this->render('admin/admins/index.html.twig', [
            'admins' => $admins,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'totalPages' => $totalPages,
            'search' => $search,
            'stats' => $stats,
            'filters' => [
                'active' => $activeFilter,
            ]
        ]);
    }

    #[Route('/create', name: 'admin_admin_create')]
    public function create(Request $request): Response
    {
        if ($request->isMethod('POST')) {
            $email = $request->request->get('email');
            $password = $request->request->get('password');
            $firstName = $request->request->get('firstName');
            $lastName = $request->request->get('lastName');

            // Validation
            if (!$email || !$password || !$firstName || !$lastName) {
                $this->addFlash('error', 'Todos los campos son obligatorios');
                return $this->render('admin/admins/create.html.twig', [
                    'formData' => $request->request->all()
                ]);
            }

            // Check if email exists
            $existing = $this->entityManager->getRepository(Admin::class)->findOneBy(['email' => $email]);
            if ($existing) {
                $this->addFlash('error', 'Este email ya está en uso');
                return $this->render('admin/admins/create.html.twig', [
                    'formData' => $request->request->all()
                ]);
            }

            // Create admin
            $admin = new Admin();
            $admin->setEmail($email);
            $admin->setFirstName($firstName);
            $admin->setLastName($lastName);
            $admin->setPassword($this->passwordHasher->hashPassword($admin, $password));

            $this->entityManager->persist($admin);
            $this->entityManager->flush();

            $this->addFlash('success', 'Administrador creado con éxito');
            return $this->redirectToRoute('admin_admins');
        }

        return $this->render('admin/admins/create.html.twig');
    }

    #[Route('/{id}', name: 'admin_admin_show', requirements: ['id' => '\d+'])]
    public function show(int $id): Response
    {
        $admin = $this->entityManager->getRepository(Admin::class)->find($id);

        if (!$admin) {
            $this->addFlash('error', 'Administrador no encontrado');
            return $this->redirectToRoute('admin_admins');
        }

        return $this->render('admin/admins/show.html.twig', [
            'admin' => $admin,
        ]);
    }

    #[Route('/{id}/edit', name: 'admin_admin_edit')]
    public function edit(int $id, Request $request): Response
    {
        $admin = $this->entityManager->getRepository(Admin::class)->find($id);

        if (!$admin) {
            $this->addFlash('error', 'Administrador no encontrado');
            return $this->redirectToRoute('admin_admins');
        }

        if ($request->isMethod('POST')) {
            $firstName = $request->request->get('firstName');
            $lastName = $request->request->get('lastName');
            $email = $request->request->get('email');
            $newPassword = $request->request->get('password');

            // Check email uniqueness
            if ($email !== $admin->getEmail()) {
                $existing = $this->entityManager->getRepository(Admin::class)->findOneBy(['email' => $email]);
                if ($existing) {
                    $this->addFlash('error', 'Este email ya está en uso');
                    return $this->render('admin/admins/edit.html.twig', ['admin' => $admin]);
                }
            }

            $admin->setFirstName($firstName);
            $admin->setLastName($lastName);
            $admin->setEmail($email);

            // Update password if provided
            if ($newPassword) {
                $admin->setPassword($this->passwordHasher->hashPassword($admin, $newPassword));
            }

            $this->entityManager->flush();

            $this->addFlash('success', 'Administrador modificado con éxito');
            return $this->redirectToRoute('admin_admin_show', ['id' => $id]);
        }

        return $this->render('admin/admins/edit.html.twig', [
            'admin' => $admin,
        ]);
    }

    #[Route('/{id}/toggle-active', name: 'admin_admin_toggle_active', methods: ['POST'])]
    public function toggleActive(int $id): Response
    {
        $admin = $this->entityManager->getRepository(Admin::class)->find($id);

        if (!$admin) {
            $this->addFlash('error', 'Administrador no encontrado');
            return $this->redirectToRoute('admin_admins');
        }

        // Prevent deactivating yourself
        if ($admin->getId() === $this->getUser()->getId()) {
            $this->addFlash('error', 'No puedes desactivar tu propia cuenta');
            return $this->redirectToRoute('admin_admin_show', ['id' => $id]);
        }

        $admin->setIsActive(!$admin->isActive());
        $this->entityManager->flush();

        $status = $admin->isActive() ? 'activado' : 'desactivado';
        $this->addFlash('success', "Administrador {$status} con éxito");
        return $this->redirectToRoute('admin_admin_show', ['id' => $id]);
    }

    #[Route('/{id}/delete', name: 'admin_admin_delete', methods: ['POST'])]
    public function delete(int $id): Response
    {
        $admin = $this->entityManager->getRepository(Admin::class)->find($id);

        if (!$admin) {
            $this->addFlash('error', 'Administrador no encontrado');
            return $this->redirectToRoute('admin_admins');
        }

        // Prevent deleting yourself
        if ($admin->getId() === $this->getUser()->getId()) {
            $this->addFlash('error', 'No puedes eliminar tu propia cuenta');
            return $this->redirectToRoute('admin_admins');
        }

        $this->entityManager->remove($admin);
        $this->entityManager->flush();

        $this->addFlash('success', 'Administrador eliminado con éxito');
        return $this->redirectToRoute('admin_admins');
    }
}
