<?php

namespace App\Entity;

use App\Repository\ProductRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProductRepository::class)]
#[ORM\Table(name: 'produits')]
class Product
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Category::class, inversedBy: 'produits')]
    #[ORM\JoinColumn(name: 'categorie_id', referencedColumnName: 'id')]
    private ?Category $categorie = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column(length: 100, unique: true, nullable: true)]
    private ?string $reference = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $prixUnitaire = null;

    #[ORM\Column(type: Types::INTEGER)]
    private ?int $stockDisponible = 0;

    #[ORM\Column(type: Types::INTEGER)]
    private ?int $stockMinimum = 10;

    #[ORM\Column(length: 500, nullable: true)]
    private ?string $imagePrincipale = null;

    #[ORM\Column(type: Types::BOOLEAN)]
    private ?bool $estActif = true;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $dateCreation = null;

    #[ORM\OneToMany(mappedBy: 'produit', targetEntity: PrixDegressif::class, cascade: ['persist', 'remove'])]
    #[ORM\OrderBy(['quantiteMinimum' => 'ASC'])]
    private Collection $prixDegressifs;

    #[ORM\OneToMany(mappedBy: 'produit', targetEntity: LignePanier::class)]
    private Collection $lignesPanier;

    #[ORM\OneToMany(mappedBy: 'produit', targetEntity: LigneCommande::class)]
    private Collection $lignesCommande;

    #[ORM\OneToMany(mappedBy: 'produit', targetEntity: Avis::class, cascade: ['persist', 'remove'])]
    private Collection $avis;

    #[ORM\OneToMany(mappedBy: 'produit', targetEntity: StockMouvement::class)]
    private Collection $stockMouvements;

    public function __construct()
    {
        $this->prixDegressifs = new ArrayCollection();
        $this->lignesPanier = new ArrayCollection();
        $this->lignesCommande = new ArrayCollection();
        $this->avis = new ArrayCollection();
        $this->stockMouvements = new ArrayCollection();
        $this->dateCreation = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCategorie(): ?Category
    {
        return $this->categorie;
    }

    public function setCategorie(?Category $categorie): self
    {
        $this->categorie = $categorie;
        return $this;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): self
    {
        $this->nom = $nom;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): self
    {
        $this->description = $description;
        return $this;
    }

    public function getReference(): ?string
    {
        return $this->reference;
    }

    public function setReference(?string $reference): self
    {
        $this->reference = $reference;
        return $this;
    }

    public function getPrixUnitaire(): ?string
    {
        return $this->prixUnitaire;
    }

    public function setPrixUnitaire(string $prixUnitaire): self
    {
        $this->prixUnitaire = $prixUnitaire;
        return $this;
    }

    public function getStockDisponible(): ?int
    {
        return $this->stockDisponible;
    }

    public function setStockDisponible(int $stockDisponible): self
    {
        $this->stockDisponible = $stockDisponible;
        return $this;
    }

    public function getStockMinimum(): ?int
    {
        return $this->stockMinimum;
    }

    public function setStockMinimum(int $stockMinimum): self
    {
        $this->stockMinimum = $stockMinimum;
        return $this;
    }

    public function getImagePrincipale(): ?string
    {
        return $this->imagePrincipale;
    }

    public function setImagePrincipale(?string $imagePrincipale): self
    {
        $this->imagePrincipale = $imagePrincipale;
        return $this;
    }

    public function isEstActif(): ?bool
    {
        return $this->estActif;
    }

    public function setEstActif(bool $estActif): self
    {
        $this->estActif = $estActif;
        return $this;
    }

    public function getDateCreation(): ?\DateTimeInterface
    {
        return $this->dateCreation;
    }

    public function setDateCreation(\DateTimeInterface $dateCreation): self
    {
        $this->dateCreation = $dateCreation;
        return $this;
    }

    /**
     * @return Collection<int, PrixDegressif>
     */
    public function getPrixDegressifs(): Collection
    {
        return $this->prixDegressifs;
    }

    public function addPrixDegressif(PrixDegressif $prixDegressif): self
    {
        if (!$this->prixDegressifs->contains($prixDegressif)) {
            $this->prixDegressifs->add($prixDegressif);
            $prixDegressif->setProduit($this);
        }
        return $this;
    }

    public function removePrixDegressif(PrixDegressif $prixDegressif): self
    {
        if ($this->prixDegressifs->removeElement($prixDegressif)) {
            if ($prixDegressif->getProduit() === $this) {
                $prixDegressif->setProduit(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, LignePanier>
     */
    public function getLignesPanier(): Collection
    {
        return $this->lignesPanier;
    }

    /**
     * @return Collection<int, LigneCommande>
     */
    public function getLignesCommande(): Collection
    {
        return $this->lignesCommande;
    }

    /**
     * @return Collection<int, Avis>
     */
    public function getAvis(): Collection
    {
        return $this->avis;
    }

    /**
     * @return Collection<int, StockMouvement>
     */
    public function getStockMouvements(): Collection
    {
        return $this->stockMouvements;
    }
}