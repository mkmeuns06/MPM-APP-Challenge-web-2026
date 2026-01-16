<?php
namespace App\Entity;

use App\Repository\CommandeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CommandeRepository::class)]
#[ORM\Table(name: 'commandes')]
class Commande
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50, unique: true)]
    private ?string $numeroCommande = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'commandes')]
    #[ORM\JoinColumn(name: 'user_id', nullable: false)]
    private ?User $user = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $adresseLivraison = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $adresseFacturation = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $montantTotal = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private string $fraisLivraison = '0.00';

    #[ORM\Column(length: 50)]
    private string $statut = 'en_attente';

    #[ORM\Column(length: 50)]
    private string $statutPaiement = 'en_attente';

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $dateCommande = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $commentaire = null;

    #[ORM\OneToMany(mappedBy: 'commande', targetEntity: LigneCommande::class, cascade: ['persist', 'remove'])]
    private Collection $lignes;

    public function __construct()
    {
        $this->lignes = new ArrayCollection();
        $this->dateCommande = new \DateTime();
        $this->numeroCommande = 'CMD-' . date('Y') . '-' . uniqid();
    }

    public function getId(): ?int { return $this->id; }
    public function getNumeroCommande(): ?string { return $this->numeroCommande; }
    public function setNumeroCommande(string $numeroCommande): self { $this->numeroCommande = $numeroCommande; return $this; }
    public function getUser(): ?User { return $this->user; }
    public function setUser(?User $user): self { $this->user = $user; return $this; }
    public function getAdresseLivraison(): ?string { return $this->adresseLivraison; }
    public function setAdresseLivraison(string $adresseLivraison): self { $this->adresseLivraison = $adresseLivraison; return $this; }
    public function getAdresseFacturation(): ?string { return $this->adresseFacturation; }
    public function setAdresseFacturation(string $adresseFacturation): self { $this->adresseFacturation = $adresseFacturation; return $this; }
    public function getMontantTotal(): ?string { return $this->montantTotal; }
    public function setMontantTotal(string $montantTotal): self { $this->montantTotal = $montantTotal; return $this; }
    public function getFraisLivraison(): string { return $this->fraisLivraison; }
    public function setFraisLivraison(string $fraisLivraison): self { $this->fraisLivraison = $fraisLivraison; return $this; }
    public function getStatut(): string { return $this->statut; }
    public function setStatut(string $statut): self { $this->statut = $statut; return $this; }
    public function getStatutPaiement(): string { return $this->statutPaiement; }
    public function setStatutPaiement(string $statutPaiement): self { $this->statutPaiement = $statutPaiement; return $this; }
    public function getDateCommande(): ?\DateTimeInterface { return $this->dateCommande; }
    public function setDateCommande(\DateTimeInterface $dateCommande): self { $this->dateCommande = $dateCommande; return $this; }
    public function getCommentaire(): ?string { return $this->commentaire; }
    public function setCommentaire(?string $commentaire): self { $this->commentaire = $commentaire; return $this; }
    public function getLignes(): Collection { return $this->lignes; }
}