<?php

namespace App\Entity;

use App\Repository\PrixDegressifRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PrixDegressifRepository::class)]
#[ORM\Table(name: 'prix_degressifs')]
class PrixDegressif
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Product::class, inversedBy: 'prixDegressifs')]
    #[ORM\JoinColumn(name: 'produit_id', nullable: false, onDelete: 'CASCADE')]
    private ?Product $produit = null;

    #[ORM\Column(type: Types::INTEGER)]
    private ?int $quantiteMinimum = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $prixUnitaire = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 5, scale: 2, nullable: true)]
    private ?string $pourcentageReduction = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getProduit(): ?Product
    {
        return $this->produit;
    }

    public function setProduit(?Product $produit): self
    {
        $this->produit = $produit;
        return $this;
    }

    public function getQuantiteMinimum(): ?int
    {
        return $this->quantiteMinimum;
    }

    public function setQuantiteMinimum(int $quantiteMinimum): self
    {
        $this->quantiteMinimum = $quantiteMinimum;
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

    public function getPourcentageReduction(): ?string
    {
        return $this->pourcentageReduction;
    }

    public function setPourcentageReduction(?string $pourcentageReduction): self
    {
        $this->pourcentageReduction = $pourcentageReduction;
        return $this;
    }
}