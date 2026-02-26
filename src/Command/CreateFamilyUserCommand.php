<?php

namespace App\Command;

use App\Entity\Family;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:create-family-user',
    description: 'Create a test family user',
)]
class CreateFamilyUserCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private UserPasswordHasherInterface $passwordHasher
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $family = new Family();
        $family->setEmail('familia@test.com');
        $family->setFirstName('María');
        $family->setLastName('García');
        $family->setPhone('+34612345678');
        $family->setIsVerified(true);
        $family->setAddress('Calle Mayor 123');
        $family->setPostalCode('28013');
        $family->setCity('Madrid');
        $family->setNeedsDescription('Necesito ayuda para cuidar a mi madre que tiene movilidad reducida');
        $family->setElderlySituation('Dependiente parcial');

        // Hash password
        $hashedPassword = $this->passwordHasher->hashPassword($family, 'pppppppp');
        $family->setPassword($hashedPassword);

        $this->entityManager->persist($family);
        $this->entityManager->flush();

        $io->success('Family user created successfully!');
        $io->table(
            ['Field', 'Value'],
            [
                ['Email', $family->getEmail()],
                ['Name', $family->getFullName()],
                ['Phone', $family->getPhone()],
                ['City', $family->getCity()],
                ['Verified', $family->isVerified() ? 'Yes' : 'No'],
                ['Password', 'pppppppp'],
            ]
        );

        return Command::SUCCESS;
    }
}
