<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'work_schedules')]
class WorkSchedule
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

    #[ORM\Column(type: 'json')]
    private array $schedule = [];

    #[ORM\Column(length: 50)]
    private string $status = 'proposed'; // proposed, modified, confirmed

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $familyMessage = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $caregiverMessage = null;

    #[ORM\Column(type: 'json', nullable: true)]
    private ?array $caregiverModifications = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $createdAt = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $updatedAt = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $startDate = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $nextReviewDate = null;

    #[ORM\Column(type: 'json', nullable: true)]
    private ?array $history = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $viewedByCaregiverAt = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $viewedByFamilyAt = null;

    // NUEVOS CAMPOS PARA TRABAJO INTERNO
    #[ORM\Column(length: 20, options: ['default' => 'hourly'])]
    private string $workMode = 'hourly'; // Valores: 'hourly', 'live-in'

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: true)]
    private ?string $agreedRate = null; // Tarifa acordada (€/hora o €/mes según workMode)

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $daysOff = null; // Días libres (solo para live-in)

    #[ORM\Column(type: 'json', nullable: true)]
    private ?array $accommodationDetails = null; // Detalles de alojamiento (solo para live-in)

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $endReason = null; // Razón de fin (natural_end, problem, other)

    // CAMPOS PARA TRACKING DE PAGO (solo live-in)
    #[ORM\Column(length: 20, options: ['default' => 'pending'])]
    private string $paymentStatus = 'pending'; // pending, paid, failed, cancelled

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $stripeSessionId = null; // ID de la sesión Stripe

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $stripePaymentIntentId = null; // ID del PaymentIntent Stripe

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $paymentDate = null; // Fecha en que se completó el pago

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: true)]
    private ?string $serviceFeeAmount = null; // Monto de la comisión pagada (10% del salario)

    public function __construct()
    {
        $this->createdAt = new \DateTime();
        $this->updatedAt = new \DateTime();
        $this->history = [];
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

    public function getSchedule(): array
    {
        return $this->schedule;
    }

    public function setSchedule(array $schedule): static
    {
        $this->schedule = $schedule;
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

    public function getFamilyMessage(): ?string
    {
        return $this->familyMessage;
    }

    public function setFamilyMessage(?string $familyMessage): static
    {
        $this->familyMessage = $familyMessage;
        return $this;
    }

    public function getCaregiverMessage(): ?string
    {
        return $this->caregiverMessage;
    }

    public function setCaregiverMessage(?string $caregiverMessage): static
    {
        $this->caregiverMessage = $caregiverMessage;
        return $this;
    }

    public function getCaregiverModifications(): ?array
    {
        return $this->caregiverModifications;
    }

    public function setCaregiverModifications(?array $caregiverModifications): static
    {
        $this->caregiverModifications = $caregiverModifications;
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

    public function getUpdatedAt(): ?\DateTimeInterface
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(\DateTimeInterface $updatedAt): static
    {
        $this->updatedAt = $updatedAt;
        return $this;
    }

    public function getStartDate(): ?\DateTimeInterface
    {
        return $this->startDate;
    }

    public function setStartDate(?\DateTimeInterface $startDate): static
    {
        $this->startDate = $startDate;
        return $this;
    }

    public function getNextReviewDate(): ?\DateTimeInterface
    {
        return $this->nextReviewDate;
    }

    public function setNextReviewDate(?\DateTimeInterface $nextReviewDate): static
    {
        $this->nextReviewDate = $nextReviewDate;
        return $this;
    }

    public function getHistory(): ?array
    {
        return $this->history;
    }

    public function setHistory(?array $history): static
    {
        $this->history = $history;
        return $this;
    }

    public function addHistoryEntry(string $action, string $actor, ?string $message = null): static
    {
        if ($this->history === null) {
            $this->history = [];
        }

        $this->history[] = [
            'action' => $action, // 'proposed', 'modified', 'accepted', 'rejected'
            'actor' => $actor, // 'family' or 'caregiver'
            'message' => $message,
            'timestamp' => (new \DateTime())->format('Y-m-d H:i:s')
        ];

        return $this;
    }

    public function getViewedByCaregiverAt(): ?\DateTimeInterface
    {
        return $this->viewedByCaregiverAt;
    }

    public function setViewedByCaregiverAt(?\DateTimeInterface $viewedByCaregiverAt): static
    {
        $this->viewedByCaregiverAt = $viewedByCaregiverAt;
        return $this;
    }

    public function hasUnviewedChanges(): bool
    {
        // Si le cuidador n'a jamais vu la proposition
        if ($this->viewedByCaregiverAt === null) {
            return true;
        }

        // Si la proposition a été modifiée après la dernière vue du cuidador
        return $this->updatedAt > $this->viewedByCaregiverAt;
    }

    public function getViewedByFamilyAt(): ?\DateTimeInterface
    {
        return $this->viewedByFamilyAt;
    }

    public function setViewedByFamilyAt(?\DateTimeInterface $viewedByFamilyAt): static
    {
        $this->viewedByFamilyAt = $viewedByFamilyAt;
        return $this;
    }

    public function hasUnviewedChangesByFamily(): bool
    {
        // Solo para schedules confirmados
        if ($this->status !== 'confirmed') {
            return false;
        }

        // Si la familia nunca ha visto este schedule confirmado
        if ($this->viewedByFamilyAt === null) {
            return true;
        }

        // Si el schedule fue confirmado/actualizado después de la última vista de la familia
        return $this->updatedAt > $this->viewedByFamilyAt;
    }

    /**
     * Calcule la date de fin de la semaine de travail (dimanche à 23:59:59)
     * basée sur le startDate du planning
     */
    public function getWeekEndDate(): ?\DateTimeInterface
    {
        if (!$this->startDate) {
            return null;
        }

        // Cloner la date de début
        $weekEnd = clone $this->startDate;

        // Trouver le dimanche de cette semaine
        // Si on est déjà dimanche, c'est ce jour
        // Sinon, aller au dimanche suivant
        $dayOfWeek = (int)$weekEnd->format('N'); // 1 (lundi) à 7 (dimanche)

        if ($dayOfWeek < 7) {
            // Ajouter les jours jusqu'au dimanche
            $daysUntilSunday = 7 - $dayOfWeek;
            $weekEnd->modify("+{$daysUntilSunday} days");
        }

        // Mettre l'heure à 23:59:59 (fin de journée)
        $weekEnd->setTime(23, 59, 59);

        return $weekEnd;
    }

    /**
     * Calcule la date de fin de la période de réclamation (48h après la fin de semaine)
     */
    public function getClaimPeriodEndDate(): ?\DateTimeInterface
    {
        $weekEnd = $this->getWeekEndDate();

        if (!$weekEnd) {
            return null;
        }

        // Cloner pour ne pas modifier l'original
        $claimEnd = clone $weekEnd;

        // Ajouter 48 heures
        $claimEnd->modify('+48 hours');

        return $claimEnd;
    }

    // GETTERS Y SETTERS PARA TRABAJO INTERNO

    public function getWorkMode(): string
    {
        return $this->workMode;
    }

    public function setWorkMode(string $workMode): static
    {
        if (!in_array($workMode, ['hourly', 'live-in'])) {
            throw new \InvalidArgumentException('Invalid work mode');
        }
        $this->workMode = $workMode;
        return $this;
    }

    public function getAgreedRate(): ?string
    {
        return $this->agreedRate;
    }

    public function setAgreedRate(?string $agreedRate): static
    {
        $this->agreedRate = $agreedRate;
        return $this;
    }

    public function getDaysOff(): ?string
    {
        return $this->daysOff;
    }

    public function setDaysOff(?string $daysOff): static
    {
        $this->daysOff = $daysOff;
        return $this;
    }

    public function getAccommodationDetails(): ?array
    {
        return $this->accommodationDetails;
    }

    public function setAccommodationDetails(?array $accommodationDetails): static
    {
        $this->accommodationDetails = $accommodationDetails;
        return $this;
    }

    public function getEndReason(): ?string
    {
        return $this->endReason;
    }

    public function setEndReason(?string $endReason): static
    {
        if ($endReason !== null && !in_array($endReason, ['natural_end', 'problem', 'other'])) {
            throw new \InvalidArgumentException('Invalid end reason');
        }
        $this->endReason = $endReason;
        return $this;
    }

    /**
     * Vérifie si c'est un trabajo interno (live-in)
     */
    public function isLiveInWork(): bool
    {
        return $this->workMode === 'live-in';
    }

    /**
     * Vérifie si c'est un trabajo por horas (hourly)
     */
    public function isHourlyWork(): bool
    {
        return $this->workMode === 'hourly';
    }

    /**
     * Vérifie si les champs obligatoires pour live-in sont remplis
     */
    public function hasCompleteLiveInInfo(): bool
    {
        if (!$this->isLiveInWork()) {
            return true; // Not applicable
        }

        return $this->agreedRate !== null
            && $this->daysOff !== null
            && $this->accommodationDetails !== null
            && !empty($this->accommodationDetails);
    }

    // GETTERS Y SETTERS PARA TRACKING DE PAGO

    public function getPaymentStatus(): string
    {
        return $this->paymentStatus;
    }

    public function setPaymentStatus(string $paymentStatus): static
    {
        if (!in_array($paymentStatus, ['pending', 'paid', 'failed', 'cancelled'])) {
            throw new \InvalidArgumentException('Invalid payment status');
        }
        $this->paymentStatus = $paymentStatus;
        return $this;
    }

    public function getStripeSessionId(): ?string
    {
        return $this->stripeSessionId;
    }

    public function setStripeSessionId(?string $stripeSessionId): static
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

    public function getPaymentDate(): ?\DateTimeInterface
    {
        return $this->paymentDate;
    }

    public function setPaymentDate(?\DateTimeInterface $paymentDate): static
    {
        $this->paymentDate = $paymentDate;
        return $this;
    }

    public function getServiceFeeAmount(): ?string
    {
        return $this->serviceFeeAmount;
    }

    public function setServiceFeeAmount(?string $serviceFeeAmount): static
    {
        $this->serviceFeeAmount = $serviceFeeAmount;
        return $this;
    }

    /**
     * Vérifie si le paiement a été effectué
     */
    public function isPaid(): bool
    {
        return $this->paymentStatus === 'paid';
    }

    /**
     * Vérifie si le paiement est en attente
     */
    public function isPaymentPending(): bool
    {
        return $this->paymentStatus === 'pending';
    }

    /**
     * Retourne le statut de paiement traduit en espagnol
     */
    public function getPaymentStatusLabel(): string
    {
        return match($this->paymentStatus) {
            'pending' => 'Pendiente',
            'paid' => 'Pagado',
            'failed' => 'Fallido',
            'cancelled' => 'Cancelado',
            default => 'Desconocido'
        };
    }
}
