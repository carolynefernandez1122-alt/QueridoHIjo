<?php

namespace App\Command;

use App\Repository\CaregiverRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:clean-availability',
    description: 'Limpia o convierte la disponibilidad de cuidadores del formato antiguo al nuevo',
)]
class CleanAvailabilityCommand extends Command
{
    public function __construct(
        private CaregiverRepository $caregiverRepository,
        private EntityManagerInterface $entityManager
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addOption('reset', null, InputOption::VALUE_NONE, 'Resetear toda la disponibilidad (eliminar)')
            ->addOption('convert', null, InputOption::VALUE_NONE, 'Convertir formato antiguo a nuevo formato con horarios exactos')
            ->addOption('dry-run', null, InputOption::VALUE_NONE, 'Ver qué se haría sin aplicar cambios')
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $dryRun = $input->getOption('dry-run');
        $reset = $input->getOption('reset');
        $convert = $input->getOption('convert');

        if (!$reset && !$convert) {
            $io->error('Debes especificar --reset o --convert');
            return Command::FAILURE;
        }

        $caregivers = $this->caregiverRepository->findAll();
        $io->info(sprintf('Encontrados %d cuidadores', count($caregivers)));

        $modified = 0;
        $skipped = 0;

        foreach ($caregivers as $caregiver) {
            $availability = $caregiver->getAvailability();

            if ($availability === null || empty($availability)) {
                $skipped++;
                continue;
            }

            $hasOldFormat = false;
            if (isset($availability['weekly'])) {
                foreach ($availability['weekly'] as $day => $slots) {
                    if (is_array($slots) && count($slots) > 0) {
                        // Check if first slot is string (old format: 'morning', 'afternoon', etc.)
                        if (is_string($slots[0])) {
                            $hasOldFormat = true;
                            break;
                        }
                    }
                }
            }

            if ($reset) {
                // Reset: eliminar toda la disponibilidad
                $io->writeln(sprintf(
                    'Reseteando disponibilidad de %s %s (ID: %d)',
                    $caregiver->getFirstName(),
                    $caregiver->getLastName(),
                    $caregiver->getId()
                ));

                if (!$dryRun) {
                    $caregiver->setAvailability(null);
                    $modified++;
                }
            } elseif ($convert && $hasOldFormat) {
                // Convert: convertir formato antiguo a nuevo
                $io->writeln(sprintf(
                    'Convirtiendo disponibilidad de %s %s (ID: %d)',
                    $caregiver->getFirstName(),
                    $caregiver->getLastName(),
                    $caregiver->getId()
                ));

                $newAvailability = ['weekly' => []];

                foreach ($availability['weekly'] as $day => $slots) {
                    if (is_array($slots) && count($slots) > 0) {
                        $newSlots = [];
                        foreach ($slots as $slot) {
                            if (is_string($slot)) {
                                // Convert old string format to new object format
                                $converted = $this->convertSlotToTimeFormat($slot);
                                if ($converted) {
                                    $newSlots[] = $converted;
                                }
                            } else {
                                // Already in new format, keep it
                                $newSlots[] = $slot;
                            }
                        }
                        if (count($newSlots) > 0) {
                            $newAvailability['weekly'][$day] = $newSlots;
                        }
                    }
                }

                if (!$dryRun) {
                    $caregiver->setAvailability($newAvailability);
                    $modified++;
                }

                $io->writeln('  Antes: ' . json_encode($availability['weekly']));
                $io->writeln('  Después: ' . json_encode($newAvailability['weekly']));
            } else {
                $skipped++;
            }
        }

        if (!$dryRun) {
            $this->entityManager->flush();
            $io->success(sprintf(
                'Proceso completado: %d cuidadores modificados, %d sin cambios',
                $modified,
                $skipped
            ));
        } else {
            $io->warning(sprintf(
                'DRY RUN: Se modificarían %d cuidadores, %d sin cambios',
                $modified,
                $skipped
            ));
            $io->info('Ejecuta sin --dry-run para aplicar los cambios');
        }

        return Command::SUCCESS;
    }

    private function convertSlotToTimeFormat(string $slot): ?array
    {
        $slotToTimes = [
            'morning' => ['startTime' => '08:00', 'endTime' => '12:00', 'startHour' => 8, 'endHour' => 12],
            'afternoon' => ['startTime' => '12:00', 'endTime' => '18:00', 'startHour' => 12, 'endHour' => 18],
            'evening' => ['startTime' => '18:00', 'endTime' => '22:00', 'startHour' => 18, 'endHour' => 22],
            'night' => ['startTime' => '22:00', 'endTime' => '08:00', 'startHour' => 22, 'endHour' => 8],
        ];

        return $slotToTimes[$slot] ?? null;
    }
}
