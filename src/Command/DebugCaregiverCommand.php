<?php

namespace App\Command;

use App\Entity\Caregiver;
use App\Entity\WorkSchedule;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:debug-caregiver',
    description: 'Ver información completa de un cuidador'
)]
class DebugCaregiverCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addArgument('email', InputArgument::REQUIRED, 'Email del cuidador');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $email = $input->getArgument('email');

        $caregiver = $this->entityManager->getRepository(Caregiver::class)
            ->findOneBy(['email' => $email]);

        if (!$caregiver) {
            $io->error('Cuidador no encontrado con email: ' . $email);
            return Command::FAILURE;
        }

        $io->title('Información del Cuidador: ' . $caregiver->getFullName());

        // Información básica
        $io->section('Datos básicos');
        $io->table(
            ['Campo', 'Valor'],
            [
                ['ID', $caregiver->getId()],
                ['Email', $caregiver->getEmail()],
                ['Email verificado', $caregiver->isVerified() ? 'Sí ✅' : 'No ❌'],
                ['Perfil completo', $caregiver->isProfileComplete() ? 'Sí ✅' : 'No ❌'],
                ['Teléfono', $caregiver->getPhone() ?: '-'],
            ]
        );

        // Información profesional
        $io->section('Información profesional');
        $io->table(
            ['Campo', 'Valor'],
            [
                ['Bio', $caregiver->getBio() ?: '-'],
                ['Años experiencia', $caregiver->getYearsOfExperience() ?: '0'],
                ['Tarifa horaria', $caregiver->getHourlyRate() ? $caregiver->getHourlyRate() . '€' : '-'],
                ['Tarifa mensual', $caregiver->getMonthlyRate() ? $caregiver->getMonthlyRate() . '€' : '-'],
                ['Modo trabajo', $caregiver->getWorkMode() ?: '-'],
                ['Servicios', !empty($caregiver->getServices()) ? implode(', ', $caregiver->getServices()) : '-'],
            ]
        );

        // Ubicación
        $io->section('Ubicación');
        $io->table(
            ['Campo', 'Valor'],
            [
                ['Dirección', $caregiver->getAddress() ?: '-'],
                ['Código postal', $caregiver->getPostalCode() ?: '-'],
                ['Ciudad', $caregiver->getCity() ?: '-'],
            ]
        );

        // Disponibilidad
        $io->section('Disponibilidad');
        $availability = $caregiver->getAvailability();
        if (!empty($availability)) {
            $io->text(json_encode($availability, JSON_PRETTY_PRINT));
        } else {
            $io->text('Sin disponibilidad configurada');
        }

        // Trabajos confirmados
        $io->section('Trabajos confirmados');
        $workSchedules = $this->entityManager->getRepository(WorkSchedule::class)
            ->createQueryBuilder('ws')
            ->where('ws.caregiver = :caregiver')
            ->andWhere('ws.status = :status')
            ->setParameter('caregiver', $caregiver)
            ->setParameter('status', 'confirmed')
            ->getQuery()
            ->getResult();

        if (empty($workSchedules)) {
            $io->text('Sin trabajos confirmados ✅');
        } else {
            foreach ($workSchedules as $ws) {
                $io->writeln(sprintf(
                    '- WorkSchedule #%d: %s con familia #%d (%s)',
                    $ws->getId(),
                    $ws->getWorkMode(),
                    $ws->getFamily()->getId(),
                    $ws->getFamily()->getFullName()
                ));
            }
        }

        // Verificar si tiene trabajo live-in confirmado
        $liveInConfirmed = $this->entityManager->getRepository(WorkSchedule::class)
            ->createQueryBuilder('ws')
            ->where('ws.caregiver = :caregiver')
            ->andWhere('ws.status = :status')
            ->andWhere('ws.workMode = :workMode')
            ->setParameter('caregiver', $caregiver)
            ->setParameter('status', 'confirmed')
            ->setParameter('workMode', 'live-in')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();

        $io->section('Razón de exclusión en búsqueda');
        if (!$caregiver->isProfileComplete()) {
            $io->error('❌ Perfil NO completo (isProfileComplete = false)');
        }
        if ($liveInConfirmed) {
            $io->error('❌ Tiene trabajo live-in confirmado (no disponible)');
        }
        if ($caregiver->isProfileComplete() && !$liveInConfirmed) {
            $io->success('✅ Debería aparecer en búsquedas');
        }

        return Command::SUCCESS;
    }
}
