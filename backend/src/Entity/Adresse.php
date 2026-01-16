<?php
namespace App\Entity;

use App\Repository\AdresseRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AdresseRepository::class)]
#[ORM\Table(name: 'adresses')]
class Adresse
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'adresses')]
    #[ORM\JoinColumn(name: 'user_id', nullable: false, onDelete: 'CASCADE')]
    private ?User $user = null;

    #[ORM\Column(length: 20)]
    private ?string $typeAdresse = null;

    #[ORM\Column(length: 255)]
    private ?string $adresse = null;

    #[ORM\Column(length: 10)]
    private ?string $codePostal = null;

    #[ORM\Column(length: 100)]
    private ?string $ville = null;

    #[ORM\Column(length: 100)]
    private string $pays = 'France';

    #[ORM\Column(type: 'boolean')]
    private bool $estPrincipale = false;

    public function getId(): ?int { return $this->id; }
    public function getUser(): ?User { return $this->user; }
    public function setUser(?User $user): self { $this->user = $user; return $this; }
    public function getTypeAdresse(): ?string { return $this->typeAdresse; }
    public function setTypeAdresse(string $typeAdresse): self { $this->typeAdresse = $typeAdresse; return $this; }
    public function getAdresse(): ?string { return $this->adresse; }
    public function setAdresse(string $adresse): self { $this->adresse = $adresse; return $this; }
    public function getCodePostal(): ?string { return $this->codePostal; }
    public function setCodePostal(string $codePostal): self { $this->codePostal = $codePostal; return $this; }
    public function getVille(): ?string { return $this->ville; }
    public function setVille(string $ville): self { $this->ville = $ville; return $this; }
    public function getPays(): string { return $this->pays; }
    public function setPays(string $pays): self { $this->pays = $pays; return $this; }
    public function isEstPrincipale(): bool { return $this->estPrincipale; }
    public function setEstPrincipale(bool $estPrincipale): self { $this->estPrincipale = $estPrincipale; return $this; }
}