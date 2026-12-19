<?php

declare(strict_types=1);

namespace App\Entity;

use App\Enum\AssetStatus;
use App\Repository\AssetRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: AssetRepository::class)]
#[ORM\Table(name: 'assets')]
#[ORM\HasLifecycleCallbacks]
#[UniqueEntity(fields: ['code'], message: 'Ce code inventaire est déjà attribué à un équipement.')]
class Asset
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 40, unique: true)]
    #[Assert\NotBlank(message: 'Le code inventaire est obligatoire.')]
    #[Assert\Length(max: 40)]
    private string $code = '';

    #[ORM\Column(length: 140)]
    #[Assert\NotBlank(message: 'Le nom de l\'équipement est obligatoire.')]
    #[Assert\Length(max: 140)]
    private string $name = '';

    #[ORM\Column(length: 80)]
    #[Assert\NotBlank(message: 'La catégorie est obligatoire.')]
    private string $category = 'Informatique';

    #[ORM\Column(length: 120)]
    #[Assert\NotBlank(message: 'La localisation est obligatoire.')]
    private string $location = '';

    #[ORM\Column(enumType: AssetStatus::class)]
    private AssetStatus $status = AssetStatus::IN_SERVICE;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $notes = null;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $lastMaintenanceAt = null;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $updatedAt;

    public function __construct()
    {
        $now = new \DateTimeImmutable();
        $this->createdAt = $now;
        $this->updatedAt = $now;
    }

    #[ORM\PreUpdate]
    public function onPreUpdate(): void
    {
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function setCode(string $code): self
    {
        $this->code = strtoupper(trim($code));
        return $this;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = trim($name);
        return $this;
    }

    public function getCategory(): string
    {
        return $this->category;
    }

    public function setCategory(string $category): self
    {
        $this->category = trim($category);
        return $this;
    }

    public function getLocation(): string
    {
        return $this->location;
    }

    public function setLocation(string $location): self
    {
        $this->location = trim($location);
        return $this;
    }

    public function getStatus(): AssetStatus
    {
        return $this->status;
    }

    public function setStatus(AssetStatus $status): self
    {
        if ($status === AssetStatus::MAINTENANCE) {
            $this->lastMaintenanceAt = new \DateTimeImmutable();
        }
        $this->status = $status;
        return $this;
    }

    public function getNotes(): ?string
    {
        return $this->notes;
    }

    public function setNotes(?string $notes): self
    {
        $this->notes = $notes;
        return $this;
    }

    public function getLastMaintenanceAt(): ?\DateTimeImmutable
    {
        return $this->lastMaintenanceAt;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): \DateTimeImmutable
    {
        return $this->updatedAt;
    }
}