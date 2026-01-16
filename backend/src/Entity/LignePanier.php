<?php
namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'lignes_panier')]
#[ORM\UniqueConstraint(name: 'un_produit_par_panier', columns: ['panier_id', 'produit_id'])]
class LignePanier
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Panier::class, inversedBy: 'lignes')]
    #[ORM\JoinColumn(name: 'panier_id', nullable: false, onDelete: 'CASCADE')]
    private ?Panier $panier = null;

    #[ORM\ManyToOne(targetEntity: Product::class, inversedBy: 'lignesPanier')]
    #[ORM\JoinColumn(name: 'produit_id', nullable: false, onDelete: 'CASCADE')]
    private ?Product $produit = null;

    #[ORM\Column(type: Types::INTEGER)]
    private int $quantite = 1;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $prixUnitaire = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $dateAjout = null;

    public function __construct()
    {
        $this->dateAjout = new \DateTime();
    }

    public function getId(): ?int { return $this->id; }
    public function getPanier(): ?Panier { return $this->panier; }
    public function setPanier(?Panier $panier): self { $this->panier = $panier; return $this; }
    public function getProduit(): ?Product { return $this->produit; }
    public function setProduit(?Product $produit): self { $this->produit = $produit; return $this; }
    public function getQuantite(): int { return $this->quantite; }
    public function setQuantite(int $quantite): self { $this->quantite = $quantite; return $this; }
    public function getPrixUnitaire(): ?string { return $this->prixUnitaire; }
    public function setPrixUnitaire(string $prixUnitaire): self { $this->prixUnitaire = $prixUnitaire; return $this; }
    public function getDateAjout(): ?\DateTimeInterface { return $this->dateAjout; }
    public function setDateAjout(\DateTimeInterface $dateAjout): self { $this->dateAjout = $dateAjout; return $this; }
}