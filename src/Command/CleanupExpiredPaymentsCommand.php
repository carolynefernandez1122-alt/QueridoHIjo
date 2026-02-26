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
    name: 'app:cleanup-expired-payments',
    description: 'Supprimer les paiements pending de plus de 60 minutes',
)]
class CleanupExpiredPaymentsCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $io->title('Nettoyage des paiements expirés');

        // Date limite: 60 minutes ago
        $expirationTime = new \DateTime('-60 minutes');

        // Trouver tous les paiements pending créés il y a plus de 60 minutes
        $expiredPayments = $this->entityManager->getRepository(Payment::class)
            ->createQueryBuilder('p')
            ->where('p.status = :status')
            ->andWhere('p.createdAt < :expirationTime')
            ->setParameter('status', 'pending')
            ->setParameter('expirationTime', $expirationTime)
            ->getQuery()
            ->getResult();

        $count = count($expiredPayments);

        if ($count === 0) {
            $io->success('Aucun paiement expiré à supprimer');
            return Command::SUCCESS;
        }

        $io->section("Paiements expirés trouvés: $count");

        $table = [];
        foreach ($expiredPayments as $payment) {
            $table[] = [
                $payment->getId(),
                $payment->getFamily()->getEmail(),
                $payment->getCaregiver()->getFullName(),
                $payment->getAmount() . '€',
                $payment->getCreatedAt()->format('Y-m-d H:i:s'),
            ];
        }

        $io->table(
            ['ID', 'Famille', 'Cuidador', 'Montant', 'Créé le'],
            $table
        );

        // Supprimer les paiements expirés
        foreach ($expiredPayments as $payment) {
            $this->entityManager->remove($payment);
        }

        $this->entityManager->flush();

        $io->success("$count paiement(s) expiré(s) supprimé(s) avec succès");

        return Command::SUCCESS;
    }
}
