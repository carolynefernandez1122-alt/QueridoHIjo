<?php

namespace App\Command;

use App\Entity\Family;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:list-families',
    description: 'Listar todas las familias con sus servicios deseados'
)]
class ListFamiliesCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $families = $this->entityManager->getRepository(Family::class)->findAll();

        $io->title('Lista de Familias (' . count($families) . ' total)');

        foreach ($families as $family) {
            $io->section($family->getFullName() . ' (ID: ' . $family->getId() . ')');
            $io->table(
                ['Campo', 'Valor'],
                [
                    ['Email', $family->getEmail()],
                    ['Verificado', $family->isVerified() ? '✅' : '❌'],
                    ['Servicios deseados', !empty($family->getDesiredServices()) ? implode(', ', $family->getDesiredServices()) : '-'],
                    ['Código postal', $family->getPostalCode() ?: '-'],
                ]
            );
        }

        return Command::SUCCESS;
    }
}
