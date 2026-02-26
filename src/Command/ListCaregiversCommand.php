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
    name: 'app:list-caregivers',
    description: 'Listar todos los cuidadores'
)]
class ListCaregiversCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $caregivers = $this->entityManager->getRepository(Caregiver::class)->findAll();

        $io->title('Lista de Cuidadores (' . count($caregivers) . ' total)');

        $rows = [];
        foreach ($caregivers as $caregiver) {
            $rows[] = [
                $caregiver->getId(),
                $caregiver->getFullName(),
                $caregiver->getEmail(),
                $caregiver->isVerified() ? '✅' : '❌',
                $caregiver->isProfileComplete() ? '✅' : '❌',
            ];
        }

        $io->table(
            ['ID', 'Nombre', 'Email', 'Verificado', 'Perfil Completo'],
            $rows
        );

        return Command::SUCCESS;
    }
}
