<?php

namespace App\Entity;

use App\Repository\PersonRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PersonRepository::class)]
class Person
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $firstName = null;

    #[ORM\Column(length: 100)]
    private ?string $lastName = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $linkedinUrl = null;

    #[ORM\Column(length: 180, nullable: true)]
    private ?string $contactEmail = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $phone = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $websiteUrl = null;

    #[ORM\Column(options: ['default' => false])]
    private bool $helpOrientation = false;

    #[ORM\Column(options: ['default' => false])]
    private bool $helpJobDiscovery = false;

    #[ORM\Column(options: ['default' => false])]
    private bool $helpCvReview = false;

    #[ORM\Column(options: ['default' => false])]
    private bool $helpInternship = false;

    #[ORM\Column(options: ['default' => false])]
    private bool $helpSchoolTalk = false;

    #[ORM\Column(options: ['default' => true])]
    private bool $directoryVisible = true;

    #[ORM\Column(options: ['default' => true])]
    private bool $acceptsContact = true;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $informedAt = null;

    #[ORM\Column(length: 10)]
    private ?string $managedBy = null;

    #[ORM\Column(options: ['default' => false])]
    private bool $promptUpdate = false;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\OneToOne(inversedBy: 'person', cascade: ['persist'])]
    private ?User $user = null;

    #[ORM\ManyToOne]
    private ?Department $department = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(string $firstName): static
    {
        $this->firstName = $firstName;
        return $this;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function setLastName(string $lastName): static
    {
        $this->lastName = $lastName;
        return $this;
    }

    public function getLinkedinUrl(): ?string
    {
        return $this->linkedinUrl;
    }

    public function setLinkedinUrl(?string $linkedinUrl): static
    {
        $this->linkedinUrl = $linkedinUrl;
        return $this;
    }

    public function getContactEmail(): ?string
    {
        return $this->contactEmail;
    }

    public function setContactEmail(?string $contactEmail): static
    {
        $this->contactEmail = $contactEmail;
        return $this;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): static
    {
        $this->phone = $phone;
        return $this;
    }

    public function getWebsiteUrl(): ?string
    {
        return $this->websiteUrl;
    }

    public function setWebsiteUrl(?string $websiteUrl): static
    {
        $this->websiteUrl = $websiteUrl;
        return $this;
    }

    public function isHelpOrientation(): bool
    {
        return $this->helpOrientation;
    }

    public function setHelpOrientation(bool $helpOrientation): static
    {
        $this->helpOrientation = $helpOrientation;
        return $this;
    }

    public function isHelpJobDiscovery(): bool
    {
        return $this->helpJobDiscovery;
    }

    public function setHelpJobDiscovery(bool $helpJobDiscovery): static
    {
        $this->helpJobDiscovery = $helpJobDiscovery;
        return $this;
    }

    public function isHelpCvReview(): bool
    {
        return $this->helpCvReview;
    }

    public function setHelpCvReview(bool $helpCvReview): static
    {
        $this->helpCvReview = $helpCvReview;
        return $this;
    }

    public function isHelpInternship(): bool
    {
        return $this->helpInternship;
    }

    public function setHelpInternship(bool $helpInternship): static
    {
        $this->helpInternship = $helpInternship;
        return $this;
    }

    public function isHelpSchoolTalk(): bool
    {
        return $this->helpSchoolTalk;
    }

    public function setHelpSchoolTalk(bool $helpSchoolTalk): static
    {
        $this->helpSchoolTalk = $helpSchoolTalk;
        return $this;
    }

    public function isDirectoryVisible(): bool
    {
        return $this->directoryVisible;
    }

    public function setDirectoryVisible(bool $directoryVisible): static
    {
        $this->directoryVisible = $directoryVisible;
        return $this;
    }

    public function isAcceptsContact(): bool
    {
        return $this->acceptsContact;
    }

    public function setAcceptsContact(bool $acceptsContact): static
    {
        $this->acceptsContact = $acceptsContact;
        return $this;
    }

    public function getInformedAt(): ?\DateTimeImmutable
    {
        return $this->informedAt;
    }

    public function setInformedAt(?\DateTimeImmutable $informedAt): static
    {
        $this->informedAt = $informedAt;
        return $this;
    }

    public function getManagedBy(): ?string
    {
        return $this->managedBy;
    }

    public function setManagedBy(string $managedBy): static
    {
        $this->managedBy = $managedBy;
        return $this;
    }

    public function isPromptUpdate(): bool
    {
        return $this->promptUpdate;
    }

    public function setPromptUpdate(bool $promptUpdate): static
    {
        $this->promptUpdate = $promptUpdate;
        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(?\DateTimeImmutable $updatedAt): static
    {
        $this->updatedAt = $updatedAt;
        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        if ($this->user === $user) {
            return $this;
        }

        $oldUser = $this->user;
        $this->user = $user;

        if ($oldUser !== null && $oldUser->getPerson() === $this) {
            $oldUser->setPerson(null);
        }

        if ($user !== null && $user->getPerson() !== $this) {
            $user->setPerson($this);
        }

        return $this;
    }

    public function getDepartment(): ?Department
    {
        return $this->department;
    }

    public function setDepartment(?Department $department): static
    {
        $this->department = $department;
        return $this;
    }
}
