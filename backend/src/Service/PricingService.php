<?php

namespace App\Service;

use App\Entity\Product;
use App\Entity\PrixDegressif;

/**
 * Service de calcul des prix dégressifs
 * Gère la logique métier pour calculer les prix en fonction des quantités
 */
class PricingService
{
    /**
     * Calculer le prix unitaire en fonction de la quantité
     * Applique automatiquement les règles de prix dégressifs
     *
     * @param Product $product Le produit
     * @param int $quantity La quantité demandée
     * @return float Le prix unitaire applicable
     */
    public function calculatePrice(Product $product, int $quantity): float
    {
        // Si pas de règles de prix dégressifs, retourner le prix de base
        if ($product->getPrixDegressifs()->isEmpty()) {
            return $product->getPrixBase();
        }

        // Chercher la règle de prix applicable
        $applicableRule = $this->findApplicablePriceRule($product, $quantity);

        // Si aucune règle trouvée, utiliser le prix de base
        if (!$applicableRule) {
            return $product->getPrixBase();
        }

        return $applicableRule->getPrixUnitaire();
    }

    /**
     * Calculer le prix total pour une quantité donnée
     *
     * @param Product $product Le produit
     * @param int $quantity La quantité
     * @return float Le prix total
     */
    public function calculateTotalPrice(Product $product, int $quantity): float
    {
        $unitPrice = $this->calculatePrice($product, $quantity);
        return $unitPrice * $quantity;
    }

    /**
     * Trouver la règle de prix dégressif applicable
     *
     * @param Product $product Le produit
     * @param int $quantity La quantité
     * @return PrixDegressif|null La règle applicable ou null
     */
    private function findApplicablePriceRule(Product $product, int $quantity): ?PrixDegressif
    {
        $applicableRule = null;

        foreach ($product->getPrixDegressifs() as $rule) {
            // Vérifier si la quantité est dans la plage
            $minQuantity = $rule->getQuantiteMin();
            $maxQuantity = $rule->getQuantiteMax();

            // Si quantité >= min ET (pas de max OU quantité <= max)
            if ($quantity >= $minQuantity && ($maxQuantity === null || $quantity <= $maxQuantity)) {
                $applicableRule = $rule;
                break;
            }
        }

        return $applicableRule;
    }

    /**
     * Obtenir tous les paliers de prix pour un produit
     * Utile pour afficher les économies possibles au client
     *
     * @param Product $product Le produit
     * @return array Tableau des paliers avec économies calculées
     */
    public function getPriceTiers(Product $product): array
    {
        $tiers = [];
        $basePrice = $product->getPrixBase();

        foreach ($product->getPrixDegressifs() as $rule) {
            $unitPrice = $rule->getPrixUnitaire();
            $savings = $basePrice - $unitPrice;
            $savingsPercent = ($savings / $basePrice) * 100;

            $tiers[] = [
                'quantity_min' => $rule->getQuantiteMin(),
                'quantity_max' => $rule->getQuantiteMax(),
                'unit_price' => $unitPrice,
                'discount_percentage' => $rule->getPourcentageRemise(),
                'savings_per_unit' => round($savings, 2),
                'savings_percentage' => round($savingsPercent, 2),
                'total_for_min_quantity' => round($unitPrice * $rule->getQuantiteMin(), 2)
            ];
        }

        // Trier par quantité minimum croissante
        usort($tiers, function ($a, $b) {
            return $a['quantity_min'] <=> $b['quantity_min'];
        });

        return $tiers;
    }

    /**
     * Calculer les économies réalisées par rapport au prix de base
     *
     * @param Product $product Le produit
     * @param int $quantity La quantité
     * @return array Détails des économies
     */
    public function calculateSavings(Product $product, int $quantity): array
    {
        $basePrice = $product->getPrixBase();
        $actualPrice = $this->calculatePrice($product, $quantity);
        
        $baseTotalPrice = $basePrice * $quantity;
        $actualTotalPrice = $actualPrice * $quantity;
        
        $totalSavings = $baseTotalPrice - $actualTotalPrice;
        $savingsPercentage = $baseTotalPrice > 0 ? ($totalSavings / $baseTotalPrice) * 100 : 0;

        return [
            'base_unit_price' => round($basePrice, 2),
            'actual_unit_price' => round($actualPrice, 2),
            'quantity' => $quantity,
            'base_total_price' => round($baseTotalPrice, 2),
            'actual_total_price' => round($actualTotalPrice, 2),
            'total_savings' => round($totalSavings, 2),
            'savings_percentage' => round($savingsPercentage, 2),
            'has_discount' => $totalSavings > 0
        ];
    }

    /**
     * Suggérer la prochaine quantité optimale pour économiser plus
     *
     * @param Product $product Le produit
     * @param int $currentQuantity La quantité actuelle
     * @return array|null Suggestion ou null si déjà au meilleur prix
     */
    public function suggestNextTier(Product $product, int $currentQuantity): ?array
    {
        $currentPrice = $this->calculatePrice($product, $currentQuantity);
        
        // Chercher le prochain palier
        $nextTier = null;
        $minNextQuantity = PHP_INT_MAX;

        foreach ($product->getPrixDegressifs() as $rule) {
            $tierMinQuantity = $rule->getQuantiteMin();
            $tierPrice = $rule->getPrixUnitaire();

            // Si ce palier est au-dessus de la quantité actuelle ET moins cher
            if ($tierMinQuantity > $currentQuantity && $tierPrice < $currentPrice) {
                if ($tierMinQuantity < $minNextQuantity) {
                    $minNextQuantity = $tierMinQuantity;
                    $additionalQuantity = $tierMinQuantity - $currentQuantity;
                    $currentTotal = $currentPrice * $currentQuantity;
                    $nextTotal = $tierPrice * $tierMinQuantity;
                    $additionalCost = $nextTotal - $currentTotal;

                    $nextTier = [
                        'next_quantity' => $tierMinQuantity,
                        'additional_quantity_needed' => $additionalQuantity,
                        'new_unit_price' => round($tierPrice, 2),
                        'current_total' => round($currentTotal, 2),
                        'next_total' => round($nextTotal, 2),
                        'additional_cost' => round($additionalCost, 2),
                        'new_savings_percentage' => round((($currentPrice - $tierPrice) / $currentPrice) * 100, 2)
                    ];
                }
            }
        }

        return $nextTier;
    }

    /**
     * Vérifier si un produit a des prix dégressifs
     *
     * @param Product $product Le produit
     * @return bool True si le produit a des prix dégressifs
     */
    public function hasVolumePricing(Product $product): bool
    {
        return !$product->getPrixDegressifs()->isEmpty();
    }

    /**
     * Obtenir le prix minimum possible pour un produit
     *
     * @param Product $product Le produit
     * @return float Le prix minimum
     */
    public function getMinimumPrice(Product $product): float
    {
        if ($product->getPrixDegressifs()->isEmpty()) {
            return $product->getPrixBase();
        }

        $minPrice = $product->getPrixBase();

        foreach ($product->getPrixDegressifs() as $rule) {
            $price = $rule->getPrixUnitaire();
            if ($price < $minPrice) {
                $minPrice = $price;
            }
        }

        return $minPrice;
    }

    /**
     * Obtenir le prix maximum (prix de base)
     *
     * @param Product $product Le produit
     * @return float Le prix maximum
     */
    public function getMaximumPrice(Product $product): float
    {
        return $product->getPrixBase();
    }

    /**
     * Calculer le pourcentage de remise maximum disponible
     *
     * @param Product $product Le produit
     * @return float Le pourcentage de remise maximum
     */
    public function getMaximumDiscountPercentage(Product $product): float
    {
        if ($product->getPrixDegressifs()->isEmpty()) {
            return 0.0;
        }

        $maxDiscount = 0.0;

        foreach ($product->getPrixDegressifs() as $rule) {
            $discount = $rule->getPourcentageRemise();
            if ($discount > $maxDiscount) {
                $maxDiscount = $discount;
            }
        }

        return $maxDiscount;
    }
}
