<?php

namespace App\Entity;

use App\Repository\PaymentRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PaymentRepository::class)]
#[ORM\Table(name: 'payments')]
class Payment
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Family::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Family $family = null;

    #[ORM\ManyToOne(targetEntity: Caregiver::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Caregiver $caregiver = null;

    #[ORM\ManyToOne(targetEntity: WorkSchedule::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?WorkSchedule $workSchedule = null;

    #[ORM\Column(length: 255)]
    private ?string $stripeSessionId = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $stripePaymentIntentId = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $amount = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $platformCommission = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $caregiverAmount = null;

    #[ORM\Column(length: 50)]
    private string $status = 'pending'; // pending, completed, failed, refunded

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column(type: Types::JSON, nullable: true)]
    private ?array $metadata = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $createdAt = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $completedAt = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $claimPeriodEndsAt = null;

    #[ORM\Column(type: 'boolean', options: ['default' => false])]
    private bool $transferredToCaregiver = false;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $transferredAt = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $transferReference = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $transferNotes = null;

    public function __construct()
    {
        $this->createdAt = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFamily(): ?Family
    {
        return $this->family;
    }

    public function setFamily(?Family $family): static
    {
        $this->family = $family;
        return $this;
    }

    public function getCaregiver(): ?Caregiver
    {
        return $this->caregiver;
    }

    public function setCaregiver(?Caregiver $caregiver): static
    {
        $this->caregiver = $caregiver;
        return $this;
    }

    public function getWorkSchedule(): ?WorkSchedule
    {
        return $this->workSchedule;
    }

    public function setWorkSchedule(?WorkSchedule $workSchedule): static
    {
        $this->workSchedule = $workSchedule;
        return $this;
    }

    public function getStripeSessionId(): ?string
    {
        return $this->stripeSessionId;
    }

    public function setStripeSessionId(string $stripeSessionId): static
    {
        $this->stripeSessionId = $stripeSessionId;
        return $this;
    }

    public function getStripePaymentIntentId(): ?string
    {
        return $this->stripePaymentIntentId;
    }

    public function setStripePaymentIntentId(?string $stripePaymentIntentId): static
    {
        $this->stripePaymentIntentId = $stripePaymentIntentId;
        return $this;
    }

    public function getAmount(): ?string
    {
        return $this->amount;
    }

    public function setAmount(string $amount): static
    {
        $this->amount = $amount;
        return $this;
    }

    public function getPlatformCommission(): ?string
    {
        return $this->platformCommission;
    }

    public function setPlatformCommission(string $platformCommission): static
    {
        $this->platformCommission = $platformCommission;
        return $this;
    }

    public function getCaregiverAmount(): ?string
    {
        return $this->caregiverAmount;
    }

    public function setCaregiverAmount(string $caregiverAmount): static
    {
        $this->caregiverAmount = $caregiverAmount;
        return $this;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): static
    {
        $this->status = $status;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;
        return $this;
    }

    public function getMetadata(): ?array
    {
        return $this->metadata;
    }

    public function setMetadata(?array $metadata): static
    {
        $this->metadata = $metadata;
        return $this;
    }

    public function getCreatedAt(): ?\DateTimeInterface
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeInterface $createdAt): static
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    public function getCompletedAt(): ?\DateTimeInterface
    {
        return $this->completedAt;
    }

    public function setCompletedAt(?\DateTimeInterface $completedAt): static
    {
        $this->completedAt = $completedAt;
        return $this;
    }

    public function getClaimPeriodEndsAt(): ?\DateTimeInterface
    {
        return $this->claimPeriodEndsAt;
    }

    public function setClaimPeriodEndsAt(?\DateTimeInterface $claimPeriodEndsAt): static
    {
        $this->claimPeriodEndsAt = $claimPeriodEndsAt;
        return $this;
    }

    public function isTransferredToCaregiver(): bool
    {
        return $this->transferredToCaregiver;
    }

    public function setTransferredToCaregiver(bool $transferredToCaregiver): static
    {
        $this->transferredToCaregiver = $transferredToCaregiver;
        return $this;
    }

    public function getTransferredAt(): ?\DateTimeInterface
    {
        return $this->transferredAt;
    }

    public function setTransferredAt(?\DateTimeInterface $transferredAt): static
    {
        $this->transferredAt = $transferredAt;
        return $this;
    }

    public function getTransferReference(): ?string
    {
        return $this->transferReference;
    }

    public function setTransferReference(?string $transferReference): static
    {
        $this->transferReference = $transferReference;
        return $this;
    }

    public function getTransferNotes(): ?string
    {
        return $this->transferNotes;
    }

    public function setTransferNotes(?string $transferNotes): static
    {
        $this->transferNotes = $transferNotes;
        return $this;
    }

    /**
     * Calcule et définit automatiquement la date de fin de la période de réclamation
     * basée sur le WorkSchedule (fin de semaine + 48h)
     */
    public function calculateAndSetClaimPeriodEndDate(): void
    {
        if (!$this->workSchedule) {
            return;
        }

        $claimEndDate = $this->workSchedule->getClaimPeriodEndDate();

        if ($claimEndDate) {
            $this->claimPeriodEndsAt = $claimEndDate;
        }
    }

    /**
     * Vérifie si le paiement est éligible pour un transfert
     */
    public function isEligibleForTransfer(): bool
    {
        // Si pas de date de fin de période de réclamation, calculer depuis le WorkSchedule
        if ($this->claimPeriodEndsAt === null && $this->workSchedule) {
            $this->claimPeriodEndsAt = $this->workSchedule->getClaimPeriodEndDate();
        }

        // Le paiement doit être complété et la période de réclamation doit être terminée
        return $this->status === 'completed'
            && !$this->transferredToCaregiver
            && $this->claimPeriodEndsAt !== null
            && new \DateTime() >= $this->claimPeriodEndsAt;
    }

    /**
     * Vérifie si le paiement est en période de réclamation
     */
    public function isInClaimPeriod(): bool
    {
        // Si pas de date de fin de période de réclamation, calculer depuis le WorkSchedule
        if ($this->claimPeriodEndsAt === null && $this->workSchedule) {
            $this->claimPeriodEndsAt = $this->workSchedule->getClaimPeriodEndDate();
        }

        return $this->status === 'completed'
            && $this->claimPeriodEndsAt !== null
            && new \DateTime() < $this->claimPeriodEndsAt;
    }
}
