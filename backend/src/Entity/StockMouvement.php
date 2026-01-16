<?php
namespace App\Entity;

use App\Repository\StockMouvementRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: StockMouvementRepository::class)]
#[ORM\Table(name: 'stock_mouvements')]
class StockMouvement
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Product::class, inversedBy: 'stockMouvements')]
    #[ORM\JoinColumn(name: 'produit_id', nullable: false)]
    private ?Product $produit = null;

    #[ORM\Column(length: 50)]
    private ?string $typeMouvement = null;

    #[ORM\Column(type: Types::INTEGER)]
    private ?int $quantite = null;

    #[ORM\Column(type: Types::INTEGER)]
    private ?int $stockAvant = null;

    #[ORM\Column(type: Types::INTEGER)]
    private ?int $stockApres = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $commentaire = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $dateMouvement = null;

    public function __construct()
    {
        $this->dateMouvement = new \DateTime();
    }

    public function getId(): ?int { return $this->id; }
    public function getProduit(): ?Product { return $this->produit; }
    public function setProduit(?Product $produit): self { $this->produit = $produit; return $this; }
    public function getTypeMouvement(): ?string { return $this->typeMouvement; }
    public function setTypeMouvement(string $typeMouvement): self { $this->typeMouvement = $typeMouvement; return $this; }
    public function getQuantite(): ?int { return $this->quantite; }
    public function setQuantite(int $quantite): self { $this->quantite = $quantite; return $this; }
    public function getStockAvant(): ?int { return $this->stockAvant; }
    public function setStockAvant(int $stockAvant): self { $this->stockAvant = $stockAvant; return $this; }
    public function getStockApres(): ?int { return $this->stockApres; }
    public function setStockApres(int $stockApres): self { $this->stockApres = $stockApres; return $this; }
    public function getCommentaire(): ?string { return $this->commentaire; }
    public function setCommentaire(?string $commentaire): self { $this->commentaire = $commentaire; return $this; }
    public function getDateMouvement(): ?\DateTimeInterface { return $this->dateMouvement; }
    public function setDateMouvement(\DateTimeInterface $dateMouvement): self { $this->dateMouvement = $dateMouvement; return $this; }
}