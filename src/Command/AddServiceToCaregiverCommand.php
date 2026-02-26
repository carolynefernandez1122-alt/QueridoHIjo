<?php

namespace App\Command;

use App\Entity\Caregiver;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:add-service',
    description: 'Añadir un servicio a un cuidador'
)]
class AddServiceToCaregiverCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addArgument('email', InputArgument::REQUIRED, 'Email del cuidador');
        $this->addArgument('service', InputArgument::REQUIRED, 'Servicio a añadir');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $email = $input->getArgument('email');
        $serviceName = $input->getArgument('service');

        $caregiver = $this->entityManager->getRepository(Caregiver::class)
            ->findOneBy(['email' => $email]);

        if (!$caregiver) {
            $io->error('Cuidador no encontrado con email: ' . $email);
            return Command::FAILURE;
        }

        $services = $caregiver->getServices() ?? [];

        if (!in_array($serviceName, $services)) {
            $services[] = $serviceName;
            $caregiver->setServices($services);
            $this->entityManager->flush();

            $io->success('Servicio añadido: ' . $serviceName);
        } else {
            $io->warning('El cuidador ya tiene este servicio');
        }

        $io->section('Servicios actuales:');
        $io->listing($caregiver->getServices());

        return Command::SUCCESS;
    }
}
