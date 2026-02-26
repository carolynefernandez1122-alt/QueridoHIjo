<?php

namespace App\Command;

use App\Entity\Family;
use App\Repository\CaregiverRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:test-search',
    description: 'Tester la recherche de cuidadors pour une famille'
)]
class TestSearchCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private CaregiverRepository $caregiverRepository
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addArgument('family-email', InputArgument::REQUIRED, 'Email de la familia');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $familyEmail = $input->getArgument('family-email');

        $family = $this->entityManager->getRepository(Family::class)
            ->findOneBy(['email' => $familyEmail]);

        if (!$family) {
            $io->error('Familia no encontrada con email: ' . $familyEmail);
            return Command::FAILURE;
        }

        $io->title('Buscando cuidadores para: ' . $family->getFullName());

        $io->section('Filtros de búsqueda de la familia');
        $io->table(
            ['Campo', 'Valor'],
            [
                ['Servicios deseados', !empty($family->getDesiredServices()) ? implode(', ', $family->getDesiredServices()) : 'Ninguno'],
                ['Código postal', $family->getPostalCode() ?: '-'],
            ]
        );

        // Simuler la recherche
        $filters = [
            'services' => $family->getDesiredServices(),
            'experience' => null,
            'hourlyRate' => null,
            'maxRate' => null,
            'workMode' => [],
            'availability' => null,
            'withCertifications' => false,
        ];

        $caregivers = $this->caregiverRepository->findByFilters($filters, $family->getPostalCode());

        $io->section('Resultados (' . count($caregivers) . ' cuidadores encontrados)');

        if (empty($caregivers)) {
            $io->warning('No se encontraron cuidadores');
            return Command::SUCCESS;
        }

        $rows = [];
        foreach ($caregivers as $caregiver) {
            $rows[] = [
                $caregiver->getId(),
                $caregiver->getFullName(),
                $caregiver->getEmail(),
                !empty($caregiver->getServices()) ? implode(', ', array_slice($caregiver->getServices(), 0, 2)) : '-',
            ];
        }

        $io->table(
            ['ID', 'Nombre', 'Email', 'Servicios (primeros 2)'],
            $rows
        );

        return Command::SUCCESS;
    }
}
