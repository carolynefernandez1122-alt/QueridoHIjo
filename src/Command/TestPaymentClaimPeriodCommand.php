<?php

namespace App\Command;

use App\Entity\Payment;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:test-payment-claim',
    description: 'Test payment claim period calculation',
)]
class TestPaymentClaimPeriodCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $payment = $this->entityManager->getRepository(Payment::class)->find(5);

        if (!$payment) {
            $io->error('Payment ID 2 not found');
            return Command::FAILURE;
        }

        if (!$payment->getWorkSchedule()) {
            $io->error('Payment has no WorkSchedule');
            return Command::FAILURE;
        }

        $ws = $payment->getWorkSchedule();

        $io->section('WorkSchedule Info');
        $io->table(
            ['Property', 'Value'],
            [
                ['ID', $ws->getId()],
                ['Start Date', $ws->getStartDate()->format('Y-m-d (l)')],
                ['Week End Date', $ws->getWeekEndDate()->format('Y-m-d H:i:s (l)')],
                ['Claim Period Ends At', $ws->getClaimPeriodEndDate()->format('Y-m-d H:i:s (l)')],
            ]
        );

        $io->section('Payment Info');
        $io->table(
            ['Property', 'Value'],
            [
                ['ID', $payment->getId()],
                ['Status', $payment->getStatus()],
                ['Completed At', $payment->getCompletedAt()->format('Y-m-d H:i:s')],
                ['Claim Period Ends At (DB)', $payment->getClaimPeriodEndsAt() ? $payment->getClaimPeriodEndsAt()->format('Y-m-d H:i:s') : 'NULL'],
                ['Is Eligible for Transfer', $payment->isEligibleForTransfer() ? 'YES ✓' : 'NO ✗'],
                ['Is In Claim Period', $payment->isInClaimPeriod() ? 'YES' : 'NO'],
            ]
        );

        $io->success('Test completed');

        return Command::SUCCESS;
    }
}
