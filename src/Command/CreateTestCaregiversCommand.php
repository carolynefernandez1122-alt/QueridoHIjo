<?php

namespace App\Command;

use App\Entity\Caregiver;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:create-test-caregivers',
    description: 'Crear cuidadores de prueba con datos aleatorios',
)]
class CreateTestCaregiversCommand extends Command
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

        // Datos de cuidadores de prueba
        $caregivers = [
            [
                'email' => 'maria.garcia@test.com',
                'firstName' => 'María',
                'lastName' => 'García López',
                'phone' => '+34 612 345 678',
                'bio' => 'Cuidadora profesional con más de 10 años de experiencia en atención a personas mayores. Me apasiona mi trabajo y trato a cada persona con el cariño y respeto que merecen.',
                'yearsOfExperience' => 10,
                'hourlyRate' => 15.50,
                'address' => 'Calle Mayor 45, 3°B',
                'city' => 'Madrid',
                'postalCode' => '28013',
                'services' => ['Ayuda a la autonomía', 'Ayuda en la vida diaria', 'Compañía y vida social'],
                'languages' => ['Español', 'Inglés'],
                'certifications' => ['Primeros Auxilios', 'Curso de Alzheimer', 'Certificado de Gerontología']
            ],
            [
                'email' => 'juan.martinez@test.com',
                'firstName' => 'Juan',
                'lastName' => 'Martínez Ruiz',
                'phone' => '+34 623 456 789',
                'bio' => 'Auxiliar de enfermería especializado en cuidados geriátricos. Certificado en primeros auxilios y movilización de personas con movilidad reducida.',
                'yearsOfExperience' => 7,
                'hourlyRate' => 18.00,
                'address' => 'Avenida de la Constitución 12',
                'city' => 'Barcelona',
                'postalCode' => '08001',
                'services' => ['Ayuda a la autonomía', 'Presencia nocturna', 'Apoyo post-hospitalización'],
                'languages' => ['Español', 'Catalán'],
                'certifications' => ['Auxiliar de Enfermería', 'Movilización de Personas', 'Primeros Auxilios']
            ],
            [
                'email' => 'ana.rodriguez@test.com',
                'firstName' => 'Ana',
                'lastName' => 'Rodríguez Pérez',
                'phone' => '+34 634 567 890',
                'bio' => 'Cuidadora con formación en Alzheimer y demencias. Experiencia en acompañamiento terapéutico y actividades de estimulación cognitiva.',
                'yearsOfExperience' => 5,
                'hourlyRate' => 16.00,
                'address' => 'Calle San Juan 78, 1°A',
                'city' => 'Valencia',
                'postalCode' => '46001',
                'services' => ['Compañía y vida social', 'Ayuda en la vida diaria'],
                'languages' => ['Español', 'Francés']
            ],
            [
                'email' => 'carlos.lopez@test.com',
                'firstName' => 'Carlos',
                'lastName' => 'López Fernández',
                'phone' => '+34 645 678 901',
                'bio' => 'Profesional del cuidado con certificación en gerontología. Especializado en cuidados paliativos y atención a personas dependientes.',
                'yearsOfExperience' => 12,
                'hourlyRate' => 20.00,
                'address' => 'Plaza España 5, 4°C',
                'city' => 'Sevilla',
                'postalCode' => '41001',
                'services' => ['Ayuda a la autonomía', 'Presencia nocturna', 'Apoyo post-hospitalización', 'Ayuda en la vida diaria'],
                'languages' => ['Español', 'Inglés', 'Portugués'],
                'certifications' => ['Certificado en Gerontología', 'Cuidados Paliativos', 'Atención a Dependientes']
            ],
            [
                'email' => 'laura.sanchez@test.com',
                'firstName' => 'Laura',
                'lastName' => 'Sánchez Moreno',
                'phone' => '+34 656 789 012',
                'bio' => 'Cuidadora vocacional con experiencia en atención domiciliaria. Me caracterizo por mi paciencia, empatía y profesionalidad.',
                'yearsOfExperience' => 4,
                'hourlyRate' => 14.50,
                'address' => 'Calle del Carmen 23',
                'city' => 'Zaragoza',
                'postalCode' => '50001',
                'services' => ['Compañía y vida social', 'Ayuda en la vida diaria'],
                'languages' => ['Español']
            ]
        ];

        // Franjas horarias disponibles
        $timeSlots = ['morning', 'afternoon', 'evening', 'night'];
        $weekDays = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'];

        $io->title('Creando cuidadores de prueba');

        $created = 0;
        $skipped = 0;

        foreach ($caregivers as $caregiverData) {
            // Verificar si el email ya existe
            $existingCaregiver = $this->entityManager->getRepository(Caregiver::class)->findOneBy(['email' => $caregiverData['email']]);

            if ($existingCaregiver) {
                $io->warning("Email {$caregiverData['email']} ya existe. Saltando...");
                $skipped++;
                continue;
            }

            $caregiver = new Caregiver();
            $caregiver->setEmail($caregiverData['email']);

            // Hash de la contraseña "pppppppp"
            $hashedPassword = $this->passwordHasher->hashPassword($caregiver, 'pppppppp');
            $caregiver->setPassword($hashedPassword);

            $caregiver->setFirstName($caregiverData['firstName']);
            $caregiver->setLastName($caregiverData['lastName']);
            $caregiver->setPhone($caregiverData['phone']);
            $caregiver->setBio($caregiverData['bio']);
            $caregiver->setYearsOfExperience($caregiverData['yearsOfExperience']);
            $caregiver->setHourlyRate($caregiverData['hourlyRate']);
            $caregiver->setAddress($caregiverData['address']);
            $caregiver->setCity($caregiverData['city']);
            $caregiver->setPostalCode($caregiverData['postalCode']);
            $caregiver->setServices($caregiverData['services']);
            $caregiver->setLanguages($caregiverData['languages']);

            // Añadir certificaciones si existen
            if (isset($caregiverData['certifications'])) {
                $caregiver->setCertifications($caregiverData['certifications']);
            }

            // Marcar como verificado
            $caregiver->setIsVerified(true);
            $caregiver->setVerificationToken(null);

            // Marcar perfil como completo
            $caregiver->setIsProfileComplete(true);

            // Generar disponibilidad aleatoria de lunes a viernes
            $availability = ['weekly' => []];

            foreach ($weekDays as $day) {
                // Decidir aleatoriamente si el día está disponible (80% de probabilidad)
                if (rand(1, 10) <= 8) {
                    // Número aleatorio de franjas horarias (1-3)
                    $numSlots = rand(1, 3);
                    $selectedSlots = [];

                    // Seleccionar franjas aleatorias
                    $shuffledSlots = $timeSlots;
                    shuffle($shuffledSlots);

                    for ($i = 0; $i < $numSlots; $i++) {
                        $selectedSlots[] = $shuffledSlots[$i];
                    }

                    if (!empty($selectedSlots)) {
                        $availability['weekly'][$day] = $selectedSlots;
                    }
                }
            }

            $caregiver->setAvailability($availability);

            $this->entityManager->persist($caregiver);

            $certCount = isset($caregiverData['certifications']) ? count($caregiverData['certifications']) : 0;
            $io->success("Cuidador creado: {$caregiverData['firstName']} {$caregiverData['lastName']} ({$caregiverData['email']}) - Disponibilidad: " . count($availability['weekly']) . " días - Certificaciones: $certCount");
            $created++;
        }

        $this->entityManager->flush();

        $io->success("Proceso completado: $created creados, $skipped saltados");
        $io->note('Credenciales de acceso: Email (uno de los anteriores) / Contraseña: pppppppp');

        return Command::SUCCESS;
    }
}
