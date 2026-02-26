<?php

namespace App\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:test-truncated-week',
    description: 'Test truncated week payment calculation',
)]
class TestTruncatedWeekPaymentCommand extends Command
{
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        // Schedule hebdomadaire complet: Lundi à Vendredi, 4h par jour = 20h/semaine
        $schedule = [
            'weekly' => [
                'monday' => [
                    'slot_0' => ['startTime' => '08:00', 'endTime' => '12:00']
                ],
                'tuesday' => [
                    'slot_0' => ['startTime' => '08:00', 'endTime' => '12:00']
                ],
                'wednesday' => [
                    'slot_0' => ['startTime' => '08:00', 'endTime' => '12:00']
                ],
                'thursday' => [
                    'slot_0' => ['startTime' => '08:00', 'endTime' => '12:00']
                ],
                'friday' => [
                    'slot_0' => ['startTime' => '08:00', 'endTime' => '12:00']
                ],
            ]
        ];

        $io->section('Test 1: Semaine complète');
        $io->text('Schedule: Lundi-Vendredi, 4h/jour = 20h/semaine');
        $io->text('Start Date: Lundi (début de semaine)');

        $startDateMonday = new \DateTime('2025-10-06'); // Un lundi
        $totalHours = $this->calculateTotalHours($schedule, $startDateMonday);

        $io->success("Total heures: $totalHours h (attendu: 20h)");

        $io->section('Test 2: Semaine tronquée - Commence Vendredi');
        $io->text('Schedule: Lundi-Vendredi, 4h/jour');
        $io->text('Start Date: Vendredi 10 octobre 2025');
        $io->text('Jours travaillés: Vendredi, Samedi, Dimanche = Vendredi seulement dans le schedule');

        $startDateFriday = new \DateTime('2025-10-10'); // Vendredi 10 oct
        $totalHoursTruncated = $this->calculateTotalHours($schedule, $startDateFriday);

        $io->success("Total heures: $totalHoursTruncated h (attendu: 4h - seulement vendredi)");

        $io->section('Test 3: Semaine tronquée - Commence Mercredi');
        $io->text('Schedule: Lundi-Vendredi, 4h/jour');
        $io->text('Start Date: Mercredi 8 octobre 2025');
        $io->text('Jours travaillés: Mercredi, Jeudi, Vendredi, Samedi, Dimanche');

        $startDateWednesday = new \DateTime('2025-10-08'); // Mercredi 8 oct
        $totalHoursWed = $this->calculateTotalHours($schedule, $startDateWednesday);

        $io->success("Total heures: $totalHoursWed h (attendu: 12h - mercredi, jeudi, vendredi)");

        return Command::SUCCESS;
    }

    private function calculateTotalHours(array $schedule, ?\DateTimeInterface $startDate = null): float
    {
        $totalMinutes = 0;

        if (!isset($schedule['weekly'])) {
            return 0;
        }

        $dayMap = [
            'monday' => 1,
            'tuesday' => 2,
            'wednesday' => 3,
            'thursday' => 4,
            'friday' => 5,
            'saturday' => 6,
            'sunday' => 7,
        ];

        $startDayOfWeek = null;
        if ($startDate) {
            $startDayOfWeek = (int)$startDate->format('N');
        }

        foreach ($schedule['weekly'] as $day => $slots) {
            if ($startDayOfWeek !== null && $startDayOfWeek > 1) {
                $currentDayNumber = $dayMap[$day] ?? 0;

                if ($currentDayNumber < $startDayOfWeek) {
                    continue;
                }
            }

            foreach ($slots as $slot) {
                if (isset($slot['startTime']) && isset($slot['endTime'])) {
                    $start = \DateTime::createFromFormat('H:i', $slot['startTime']);
                    $end = \DateTime::createFromFormat('H:i', $slot['endTime']);

                    if ($start && $end) {
                        $diff = $end->diff($start);
                        $totalMinutes += ($diff->h * 60) + $diff->i;
                    }
                }
            }
        }

        return $totalMinutes / 60;
    }
}
