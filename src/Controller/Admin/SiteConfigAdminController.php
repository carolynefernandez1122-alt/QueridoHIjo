<?php

namespace App\Controller\Admin;

use App\Entity\SiteConfig;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/config')]
class SiteConfigAdminController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
    }

    #[Route('', name: 'admin_config')]
    public function index(): Response
    {
        $configs = $this->entityManager->getRepository(SiteConfig::class)
            ->createQueryBuilder('c')
            ->orderBy('c.configKey', 'ASC')
            ->getQuery()
            ->getResult();

        return $this->render('admin/config/index.html.twig', [
            'configs' => $configs,
        ]);
    }

    #[Route('/create', name: 'admin_config_create')]
    public function create(Request $request): Response
    {
        if ($request->isMethod('POST')) {
            $key = $request->request->get('key');
            $type = $request->request->get('type');
            $value = $request->request->get('value');
            $description = $request->request->get('description');

            // Validation
            if (!$key || !$type) {
                $this->addFlash('error', 'La clé et le type sont requis');
                return $this->render('admin/config/create.html.twig', [
                    'formData' => $request->request->all()
                ]);
            }

            // Check if key exists
            $existing = $this->entityManager->getRepository(SiteConfig::class)->findOneBy(['configKey' => $key]);
            if ($existing) {
                $this->addFlash('error', 'Cette clé existe déjà');
                return $this->render('admin/config/create.html.twig', [
                    'formData' => $request->request->all()
                ]);
            }

            // Create config
            $config = new SiteConfig();
            $config->setConfigKey($key);
            $config->setType($type);
            $config->setValue($value ?? '');
            $config->setDescription($description);

            $this->entityManager->persist($config);
            $this->entityManager->flush();

            $this->addFlash('success', 'Configuration créée avec succès');
            return $this->redirectToRoute('admin_config');
        }

        return $this->render('admin/config/create.html.twig');
    }

    #[Route('/{id}', name: 'admin_config_show', requirements: ['id' => '\d+'])]
    public function show(int $id): Response
    {
        $config = $this->entityManager->getRepository(SiteConfig::class)->find($id);

        if (!$config) {
            $this->addFlash('error', 'Configuration non trouvée');
            return $this->redirectToRoute('admin_config');
        }

        return $this->render('admin/config/show.html.twig', [
            'config' => $config,
        ]);
    }

    #[Route('/{id}/edit', name: 'admin_config_edit')]
    public function edit(int $id, Request $request): Response
    {
        $config = $this->entityManager->getRepository(SiteConfig::class)->find($id);

        if (!$config) {
            $this->addFlash('error', 'Configuration non trouvée');
            return $this->redirectToRoute('admin_config');
        }

        if ($request->isMethod('POST')) {
            $type = $request->request->get('type');
            $value = $request->request->get('value');
            $description = $request->request->get('description');

            $config->setType($type);
            $config->setValue($value ?? '');
            $config->setDescription($description);
            $config->setUpdatedAt(new \DateTime());

            $this->entityManager->flush();

            $this->addFlash('success', 'Configuration modifiée avec succès');
            return $this->redirectToRoute('admin_config_show', ['id' => $id]);
        }

        return $this->render('admin/config/edit.html.twig', [
            'config' => $config,
        ]);
    }

    #[Route('/{id}/delete', name: 'admin_config_delete', methods: ['POST'])]
    public function delete(int $id): Response
    {
        $config = $this->entityManager->getRepository(SiteConfig::class)->find($id);

        if (!$config) {
            $this->addFlash('error', 'Configuration non trouvée');
            return $this->redirectToRoute('admin_config');
        }

        $this->entityManager->remove($config);
        $this->entityManager->flush();

        $this->addFlash('success', 'Configuration supprimée avec succès');
        return $this->redirectToRoute('admin_config');
    }
}
