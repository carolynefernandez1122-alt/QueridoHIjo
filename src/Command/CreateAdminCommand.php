<?php

namespace App\Command;

use App\Entity\Admin;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Question\Question;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:create-admin',
    description: 'Crear una nueva cuenta de administrador',
)]
class CreateAdminCommand extends Command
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
        $helper = $this->getHelper('question');

        $io->title('Creación de una nueva cuenta de administrador');

        // Email
        $emailQuestion = new Question('Email: ');
        $emailQuestion->setValidator(function ($answer) {
            if (!filter_var($answer, FILTER_VALIDATE_EMAIL)) {
                throw new \RuntimeException('Email inválido');
            }

            // Verificar si el email ya existe
            $existing = $this->entityManager->getRepository(Admin::class)->findOneBy(['email' => $answer]);
            if ($existing) {
                throw new \RuntimeException('Ya existe un administrador con este email');
            }

            return $answer;
        });
        $email = $helper->ask($input, $output, $emailQuestion);

        // Password
        $passwordQuestion = new Question('Contraseña: ');
        $passwordQuestion->setHidden(true);
        $passwordQuestion->setHiddenFallback(false);
        $passwordQuestion->setValidator(function ($answer) {
            if (strlen($answer) < 8) {
                throw new \RuntimeException('La contraseña debe contener al menos 8 caracteres');
            }
            return $answer;
        });
        $password = $helper->ask($input, $output, $passwordQuestion);

        // Confirmation password
        $confirmPasswordQuestion = new Question('Confirmar contraseña: ');
        $confirmPasswordQuestion->setHidden(true);
        $confirmPasswordQuestion->setHiddenFallback(false);
        $confirmPassword = $helper->ask($input, $output, $confirmPasswordQuestion);

        if ($password !== $confirmPassword) {
            $io->error('Las contraseñas no coinciden');
            return Command::FAILURE;
        }

        // First name
        $firstNameQuestion = new Question('Nombre: ');
        $firstNameQuestion->setValidator(function ($answer) {
            if (empty($answer)) {
                throw new \RuntimeException('El nombre no puede estar vacío');
            }
            return $answer;
        });
        $firstName = $helper->ask($input, $output, $firstNameQuestion);

        // Last name
        $lastNameQuestion = new Question('Apellido: ');
        $lastNameQuestion->setValidator(function ($answer) {
            if (empty($answer)) {
                throw new \RuntimeException('El apellido no puede estar vacío');
            }
            return $answer;
        });
        $lastName = $helper->ask($input, $output, $lastNameQuestion);

        // Crear el admin
        $admin = new Admin();
        $admin->setEmail($email);
        $admin->setFirstName($firstName);
        $admin->setLastName($lastName);

        // Hash de la contraseña
        $hashedPassword = $this->passwordHasher->hashPassword($admin, $password);
        $admin->setPassword($hashedPassword);

        // Persistir
        $this->entityManager->persist($admin);
        $this->entityManager->flush();

        $io->success([
            '¡Cuenta de administrador creada con éxito!',
            sprintf('Email: %s', $email),
            sprintf('Nombre: %s %s', $firstName, $lastName)
        ]);

        return Command::SUCCESS;
    }
}
