<?php

namespace App\Command;

use App\Entity\BlogPost;
use App\Repository\BlogPostRepository;
use App\Service\FacebookService;
use App\Service\TelegramService;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:blog:publish',
    description: 'Publie les articles de blog approuvés sur le site et Facebook'
)]
class PublishBlogPostCommand extends Command
{
    public function __construct(
        private BlogPostRepository $blogPostRepository,
        private FacebookService $facebookService,
        private TelegramService $telegramService,
        private EntityManagerInterface $entityManager,
        private LoggerInterface $logger
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addOption('force-id', 'f', InputOption::VALUE_OPTIONAL, 'Forcer la publication d\'un article spécifique par son ID')
            ->setHelp('Cette commande publie les articles approuvés (status=approved) sur le site et Facebook.');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $io->title('Publication automatique d\'articles de blog');

        try {
            // Récupérer les articles à publier
            $forceId = $input->getOption('force-id');

            if ($forceId) {
                $article = $this->blogPostRepository->find($forceId);

                if (!$article) {
                    $io->error('Article non trouvé avec l\'ID : ' . $forceId);
                    return Command::FAILURE;
                }

                $articles = [$article];
                $io->info('Publication forcée de l\'article : ' . $article->getTitle());

            } else {
                // Récupérer tous les articles approuvés en attente de publication
                $articles = $this->blogPostRepository->findApprovedPendingPublish();

                if (empty($articles)) {
                    $io->info('Aucun article en attente de publication');
                    return Command::SUCCESS;
                }

                $io->info(count($articles) . ' article(s) à publier');
            }

            // Publier chaque article
            foreach ($articles as $article) {
                $io->section('Publication de : ' . $article->getTitle());

                // 1. Mettre le statut à "published"
                $article->setStatus('published');
                $article->setPublishedAt(new \DateTime());

                // 2. Publier sur Facebook
                if ($article->getFacebookPostContent()) {
                    $io->text('Publication sur Facebook...');

                    $facebookPostId = $this->facebookService->publishPost($article);

                    if ($facebookPostId) {
                        $article->setFacebookPostId($facebookPostId);
                        $article->setPublishedOnFacebook(true);
                        $io->success('✓ Publié sur Facebook (ID: ' . $facebookPostId . ')');
                    } else {
                        $io->warning('✗ Échec de la publication Facebook');
                        $this->logger->warning('[BlogPublish] Échec publication Facebook pour : ' . $article->getTitle());
                    }
                } else {
                    $io->info('Pas de contenu Facebook défini, publication uniquement sur le site');
                }

                // 3. Sauvegarder
                $this->entityManager->flush();

                // 4. Envoyer notification Telegram de succès
                $this->telegramService->sendPublicationSuccess($article);

                $io->success('✓ Article publié : ' . $article->getUrl());
                $this->logger->info('[BlogPublish] Article publié : ' . $article->getTitle());
            }

            // Récapitulatif
            $io->section('Récapitulatif');
            $io->table(
                ['Titre', 'URL', 'Facebook'],
                array_map(function($article) {
                    return [
                        $article->getTitle(),
                        $article->getUrl(),
                        $article->isPublishedOnFacebook() ? '✓' : '✗'
                    ];
                }, $articles)
            );

            return Command::SUCCESS;

        } catch (\Exception $e) {
            $io->error('Erreur lors de la publication : ' . $e->getMessage());
            $this->logger->error('[BlogPublish] Erreur : ' . $e->getMessage());

            // Envoyer notification d'erreur à Telegram
            $this->telegramService->sendError('Publication article blog', $e->getMessage());

            return Command::FAILURE;
        }
    }
}
