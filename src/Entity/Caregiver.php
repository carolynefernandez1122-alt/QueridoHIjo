<?php

namespace App\Entity;

use App\Repository\CaregiverRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CaregiverRepository::class)]
class Caregiver extends User
{
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $bio = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $profilePicture = null;

    #[ORM\Column(type: 'integer', nullable: true)]
    private ?int $yearsOfExperience = null;

    #[ORM\Column(type: 'json', nullable: true)]
    private array $services = []; // Types de services proposés

    #[ORM\Column(type: 'json', nullable: true)]
    private array $languages = []; // Langues parlées

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: true)]
    private ?string $hourlyRate = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $interventionZone = null; // Zone géographique d'intervention

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $address = null;

    #[ORM\Column(length: 10, nullable: true)]
    private ?string $postalCode = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $city = null;

    #[ORM\Column(type: 'json', nullable: true)]
    private array $availability = []; // Disponibilités (jours/horaires)

    #[ORM\Column(type: 'boolean')]
    private bool $isProfileComplete = false;

    #[ORM\Column(type: 'boolean')]
    private bool $isIdentityVerified = false;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $identityDocumentPath = null; // Chemin du fichier de la carte d'identité

    #[ORM\Column(type: 'boolean')]
    private bool $hasInsurance = false;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $insuranceCertificatePath = null; // Chemin du fichier PDF du certificat

    #[ORM\Column(type: 'date', nullable: true)]
    private ?\DateTimeInterface $insuranceExpiryDate = null; // Date d'expiration de l'assurance

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $insuranceCompany = null; // Compagnie d'assurance (Occident, AXA, etc.)

    #[ORM\Column(type: 'integer', nullable: true)]
    private ?int $insuranceCoverageAmount = null; // Montant de couverture en euros

    #[ORM\Column(type: 'boolean', options: ['default' => false])]
    private bool $insuranceVerified = false; // Assurance vérifiée par l'admin

    #[ORM\Column(type: 'datetime', nullable: true)]
    private ?\DateTimeInterface $insuranceVerifiedAt = null; // Date de vérification par l'admin

    #[ORM\Column(type: 'boolean', options: ['default' => false])]
    private bool $isProfileActive = true; // Profil actif (false si assurance expirée)

    #[ORM\Column(type: 'json', nullable: true)]
    private array $certifications = []; // Certifications et badges

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $verificationNotes = null; // Notes de l'admin lors de la vérification

    // Informations bancaires pour les paiements
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $bankAccountHolder = null; // Titulaire du compte

    #[ORM\Column(length: 34, nullable: true)]
    private ?string $iban = null; // IBAN (max 34 caractères)

    #[ORM\Column(length: 11, nullable: true)]
    private ?string $bic = null; // BIC/SWIFT (8 ou 11 caractères)

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $bankName = null; // Nom de la banque

    // NUEVOS CAMPOS PARA TRABAJO INTERNO
    #[ORM\Column(length: 20, options: ['default' => 'hourly'])]
    private string $workMode = 'hourly'; // Valores: 'hourly', 'live-in', 'both'

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: true)]
    private ?string $monthlyRate = null; // Tarifa mensual para trabajo interno

    #[ORM\Column(type: 'boolean', nullable: true)]
    private ?bool $acceptsPets = null; // Acepta mascotas (para trabajo interno)

    #[ORM\Column(type: 'boolean', nullable: true)]
    private ?bool $isSmoker = null; // Es fumador (para trabajo interno)

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $dietaryRegime = null; // omnivore, vegetarian, vegan, other

    #[ORM\Column(type: 'boolean', nullable: true)]
    private ?bool $hasDriverLicense = null; // Tiene carnet de conducir

    #[ORM\Column(type: 'boolean', nullable: true)]
    private ?bool $availableImmediately = null; // Disponible inmediatamente

    #[ORM\Column(type: 'date', nullable: true)]
    private ?\DateTimeInterface $availableFrom = null; // Disponible a partir de (si availableImmediately = false)

    public function __construct()
    {
        parent::__construct();
        $this->setRoles(['ROLE_CAREGIVER']);
    }

    public function getBio(): ?string
    {
        return $this->bio;
    }

    public function setBio(?string $bio): static
    {
        $this->bio = $bio;
        return $this;
    }

    public function getProfilePicture(): ?string
    {
        return $this->profilePicture;
    }

    public function setProfilePicture(?string $profilePicture): static
    {
        $this->profilePicture = $profilePicture;
        return $this;
    }

    public function getYearsOfExperience(): ?int
    {
        return $this->yearsOfExperience;
    }

    public function setYearsOfExperience(?int $yearsOfExperience): static
    {
        $this->yearsOfExperience = $yearsOfExperience;
        return $this;
    }

    public function getServices(): array
    {
        return $this->services ?? [];
    }

    public function setServices(?array $services): static
    {
        $this->services = $services ?? [];
        return $this;
    }

    public function getLanguages(): array
    {
        return $this->languages ?? [];
    }

    public function setLanguages(?array $languages): static
    {
        $this->languages = $languages ?? [];
        return $this;
    }

    public function getHourlyRate(): ?string
    {
        return $this->hourlyRate;
    }

    public function setHourlyRate(?string $hourlyRate): static
    {
        $this->hourlyRate = $hourlyRate;
        return $this;
    }

    /**
     * Calcule le tarif avec commission de 10% pour la famille
     * @return string|null
     */
    public function getHourlyRateWithCommission(): ?string
    {
        if ($this->hourlyRate === null) {
            return null;
        }

        $rate = (float) $this->hourlyRate;
        $rateWithCommission = $rate * 1.10; // Ajouter 10%
        return number_format($rateWithCommission, 2, '.', '');
    }

    /**
     * Constante pour la commission de la plateforme
     */
    public const PLATFORM_COMMISSION_RATE = 0.10; // 10%

    public function getInterventionZone(): ?string
    {
        return $this->interventionZone;
    }

    public function setInterventionZone(?string $interventionZone): static
    {
        $this->interventionZone = $interventionZone;
        return $this;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function setAddress(?string $address): static
    {
        $this->address = $address;
        return $this;
    }

    public function getPostalCode(): ?string
    {
        return $this->postalCode;
    }

    public function setPostalCode(?string $postalCode): static
    {
        $this->postalCode = $postalCode;
        return $this;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function setCity(?string $city): static
    {
        $this->city = $city;
        return $this;
    }

    public function getAvailability(): array
    {
        return $this->availability ?? [];
    }

    public function setAvailability(?array $availability): static
    {
        $this->availability = $availability ?? [];
        return $this;
    }

    public function isProfileComplete(): bool
    {
        return $this->isProfileComplete;
    }

    public function setIsProfileComplete(bool $isProfileComplete): static
    {
        $this->isProfileComplete = $isProfileComplete;
        return $this;
    }

    public function isIdentityVerified(): bool
    {
        return $this->isIdentityVerified;
    }

    public function setIsIdentityVerified(bool $isIdentityVerified): static
    {
        $this->isIdentityVerified = $isIdentityVerified;
        return $this;
    }

    public function getIdentityDocumentPath(): ?string
    {
        return $this->identityDocumentPath;
    }

    public function setIdentityDocumentPath(?string $identityDocumentPath): static
    {
        $this->identityDocumentPath = $identityDocumentPath;
        return $this;
    }

    public function hasIdentityDocument(): bool
    {
        return !empty($this->identityDocumentPath);
    }

    public function hasInsurance(): bool
    {
        return $this->hasInsurance;
    }

    public function setHasInsurance(bool $hasInsurance): static
    {
        $this->hasInsurance = $hasInsurance;
        return $this;
    }

    public function getInsuranceCertificatePath(): ?string
    {
        return $this->insuranceCertificatePath;
    }

    public function setInsuranceCertificatePath(?string $insuranceCertificatePath): static
    {
        $this->insuranceCertificatePath = $insuranceCertificatePath;
        return $this;
    }

    public function getInsuranceExpiryDate(): ?\DateTimeInterface
    {
        return $this->insuranceExpiryDate;
    }

    public function setInsuranceExpiryDate(?\DateTimeInterface $insuranceExpiryDate): static
    {
        $this->insuranceExpiryDate = $insuranceExpiryDate;
        return $this;
    }

    public function getInsuranceCompany(): ?string
    {
        return $this->insuranceCompany;
    }

    public function setInsuranceCompany(?string $insuranceCompany): static
    {
        $this->insuranceCompany = $insuranceCompany;
        return $this;
    }

    public function getInsuranceCoverageAmount(): ?int
    {
        return $this->insuranceCoverageAmount;
    }

    public function setInsuranceCoverageAmount(?int $insuranceCoverageAmount): static
    {
        $this->insuranceCoverageAmount = $insuranceCoverageAmount;
        return $this;
    }

    public function isInsuranceValid(): bool
    {
        if (!$this->hasInsurance || !$this->insuranceExpiryDate) {
            return false;
        }

        $now = new \DateTime();
        return $this->insuranceExpiryDate > $now;
    }

    public function isInsuranceVerified(): bool
    {
        return $this->insuranceVerified;
    }

    public function setInsuranceVerified(bool $insuranceVerified): static
    {
        $this->insuranceVerified = $insuranceVerified;
        return $this;
    }

    public function getInsuranceVerifiedAt(): ?\DateTimeInterface
    {
        return $this->insuranceVerifiedAt;
    }

    public function setInsuranceVerifiedAt(?\DateTimeInterface $insuranceVerifiedAt): static
    {
        $this->insuranceVerifiedAt = $insuranceVerifiedAt;
        return $this;
    }

    public function isProfileActive(): bool
    {
        return $this->isProfileActive;
    }

    public function setIsProfileActive(bool $isProfileActive): static
    {
        $this->isProfileActive = $isProfileActive;
        return $this;
    }

    /**
     * Vérifie si l'assurance est complète et vérifiée
     */
    public function hasValidVerifiedInsurance(): bool
    {
        return $this->hasInsurance
            && $this->insuranceVerified
            && $this->isInsuranceValid();
    }

    public function getCertifications(): array
    {
        return $this->certifications ?? [];
    }

    public function setCertifications(?array $certifications): static
    {
        $this->certifications = $certifications ?? [];
        return $this;
    }

    public function getVerificationNotes(): ?string
    {
        return $this->verificationNotes;
    }

    public function setVerificationNotes(?string $verificationNotes): static
    {
        $this->verificationNotes = $verificationNotes;
        return $this;
    }

    public function getBankAccountHolder(): ?string
    {
        return $this->bankAccountHolder;
    }

    public function setBankAccountHolder(?string $bankAccountHolder): static
    {
        $this->bankAccountHolder = $bankAccountHolder;
        return $this;
    }

    public function getIban(): ?string
    {
        return $this->iban;
    }

    public function setIban(?string $iban): static
    {
        // Normaliser l'IBAN (enlever les espaces)
        $this->iban = $iban ? str_replace(' ', '', strtoupper($iban)) : null;
        return $this;
    }

    public function getBic(): ?string
    {
        return $this->bic;
    }

    public function setBic(?string $bic): static
    {
        $this->bic = $bic ? strtoupper($bic) : null;
        return $this;
    }

    public function getBankName(): ?string
    {
        return $this->bankName;
    }

    public function setBankName(?string $bankName): static
    {
        $this->bankName = $bankName;
        return $this;
    }

    /**
     * Vérifie si le cuidador a fourni ses informations bancaires
     */
    public function hasBankingInfo(): bool
    {
        return !empty($this->iban) && !empty($this->bankAccountHolder);
    }

    /**
     * Retourne l'IBAN masqué pour l'affichage (ex: ES12****1234)
     */
    public function getMaskedIban(): ?string
    {
        if (!$this->iban) {
            return null;
        }

        $length = strlen($this->iban);
        if ($length < 8) {
            return str_repeat('*', $length);
        }

        return substr($this->iban, 0, 4) . str_repeat('*', $length - 8) . substr($this->iban, -4);
    }

    // GETTERS Y SETTERS PARA TRABAJO INTERNO

    public function getWorkMode(): string
    {
        return $this->workMode;
    }

    public function setWorkMode(string $workMode): static
    {
        if (!in_array($workMode, ['hourly', 'live-in', 'both'])) {
            throw new \InvalidArgumentException('Invalid work mode');
        }
        $this->workMode = $workMode;
        return $this;
    }

    public function getMonthlyRate(): ?string
    {
        return $this->monthlyRate;
    }

    public function setMonthlyRate(?string $monthlyRate): static
    {
        $this->monthlyRate = $monthlyRate;
        return $this;
    }

    /**
     * Calcula tarifa mensual con comisión de 10% para la familia
     */
    public function getMonthlyRateWithCommission(): ?string
    {
        if ($this->monthlyRate === null) {
            return null;
        }

        $rate = (float) $this->monthlyRate;
        $rateWithCommission = $rate * 1.10; // Añadir 10%
        return number_format($rateWithCommission, 2, '.', '');
    }

    public function acceptsPets(): ?bool
    {
        return $this->acceptsPets;
    }

    public function setAcceptsPets(?bool $acceptsPets): static
    {
        $this->acceptsPets = $acceptsPets;
        return $this;
    }

    public function isSmoker(): ?bool
    {
        return $this->isSmoker;
    }

    public function setIsSmoker(?bool $isSmoker): static
    {
        $this->isSmoker = $isSmoker;
        return $this;
    }

    public function getDietaryRegime(): ?string
    {
        return $this->dietaryRegime;
    }

    public function setDietaryRegime(?string $dietaryRegime): static
    {
        if ($dietaryRegime !== null && !in_array($dietaryRegime, ['omnivore', 'vegetarian', 'vegan', 'other'])) {
            throw new \InvalidArgumentException('Invalid dietary regime');
        }
        $this->dietaryRegime = $dietaryRegime;
        return $this;
    }

    public function hasDriverLicense(): ?bool
    {
        return $this->hasDriverLicense;
    }

    public function setHasDriverLicense(?bool $hasDriverLicense): static
    {
        $this->hasDriverLicense = $hasDriverLicense;
        return $this;
    }

    public function isAvailableImmediately(): ?bool
    {
        return $this->availableImmediately;
    }

    public function setAvailableImmediately(?bool $availableImmediately): static
    {
        $this->availableImmediately = $availableImmediately;
        return $this;
    }

    public function getAvailableFrom(): ?\DateTimeInterface
    {
        return $this->availableFrom;
    }

    public function setAvailableFrom(?\DateTimeInterface $availableFrom): static
    {
        $this->availableFrom = $availableFrom;
        return $this;
    }

    /**
     * Vérifie si le cuidador offre trabajo interno (live-in ou both)
     */
    public function offersLiveInWork(): bool
    {
        return in_array($this->workMode, ['live-in', 'both']);
    }

    /**
     * Vérifie si le cuidador offre trabajo por horas (hourly ou both)
     */
    public function offersHourlyWork(): bool
    {
        return in_array($this->workMode, ['hourly', 'both']);
    }

    /**
     * Vérifie si les champs obligatoires pour trabajo interno sont remplis
     */
    public function hasCompleteLiveInInfo(): bool
    {
        if (!$this->offersLiveInWork()) {
            return true; // Not applicable
        }

        return $this->monthlyRate !== null
            && $this->isSmoker !== null
            && $this->hasDriverLicense !== null
            && $this->availableImmediately !== null
            && ($this->availableImmediately === true || $this->availableFrom !== null);
    }
}
