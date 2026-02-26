<?php

namespace App\Entity;

use App\Repository\FamilyRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: FamilyRepository::class)]
class Family extends User
{
    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $address = null;

    #[ORM\Column(length: 10, nullable: true)]
    private ?string $postalCode = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $city = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $needsDescription = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $elderlySituation = null; // Situation de la personne âgée (autonome, dépendante, etc.)

    #[ORM\Column(type: 'json', nullable: true)]
    private ?array $desiredSchedule = null; // Horaires souhaités pour le service (format weekly)

    #[ORM\Column(type: 'json', nullable: true)]
    private ?array $desiredServices = null; // Services recherchés (array de strings)

    #[ORM\Column(type: 'boolean')]
    private bool $isIdentityVerified = false;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $identityDocumentPath = null; // Chemin du fichier de la carte d'identité

    public function __construct()
    {
        parent::__construct();
        $this->setRoles(['ROLE_FAMILY']);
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

    public function getNeedsDescription(): ?string
    {
        return $this->needsDescription;
    }

    public function setNeedsDescription(?string $needsDescription): static
    {
        $this->needsDescription = $needsDescription;
        return $this;
    }

    public function getElderlySituation(): ?string
    {
        return $this->elderlySituation;
    }

    public function setElderlySituation(?string $elderlySituation): static
    {
        $this->elderlySituation = $elderlySituation;
        return $this;
    }

    public function getDesiredSchedule(): ?array
    {
        return $this->desiredSchedule;
    }

    public function setDesiredSchedule(?array $desiredSchedule): static
    {
        $this->desiredSchedule = $desiredSchedule;
        return $this;
    }

    public function getDesiredServices(): ?array
    {
        return $this->desiredServices;
    }

    public function setDesiredServices(?array $desiredServices): static
    {
        $this->desiredServices = $desiredServices;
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
}
