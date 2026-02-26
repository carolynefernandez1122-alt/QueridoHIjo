<?php

namespace App\Command;

use App\Entity\Caregiver;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:update-caregivers-profile',
    description: 'Marcar todos los cuidadores como perfil completo'
)]
class UpdateCaregiversProfileCompleteCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        // Obtener todos los cuidadores
        $caregivers = $this->entityManager->getRepository(Caregiver::class)->findAll();

        $updated = 0;
        foreach ($caregivers as $caregiver) {
            if (!$caregiver->isProfileComplete()) {
                $caregiver->setIsProfileComplete(true);
                $updated++;
            }
        }

        $this->entityManager->flush();

        $io->success(sprintf('Se han actualizado %d cuidadores.', $updated));

        return Command::SUCCESS;
    }
}
