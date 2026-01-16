import React from 'react';
import { Link } from 'react-router-dom';
import Card from '../common/Card';
import Button from '../common/Button';
import { resolveImageUrl } from '../../utils/resolveImageUrl';

const ProductCard = ({ product, onAddToCart, showPromoBadges = false }) => {
  if (!product) return null;

  const {
    id,
    nom = 'Produit',
    image_principale,
    prix_unitaire,
    description,
    description_courte,
    stock_disponible,
  } = product;

  const productImg = resolveImageUrl(image_principale);

  const unitPrice = Number(prix_unitaire);
  const hasValidUnitPrice = Number.isFinite(unitPrice);

  const tiers = Array.isArray(product?.prix_degressifs)
    ? product.prix_degressifs
    : [];
  const tierPrices = tiers
    .map((p) => Number(p?.prix_unitaire))
    .filter((n) => Number.isFinite(n));
  const minPrice = tierPrices.length ? Math.min(...tierPrices) : null;

  const stock = Number.isFinite(Number(stock_disponible))
    ? Number(stock_disponible)
    : 0;

  const shortDesc = description_courte || description;

  const handleAddToCart = (e) => {
    e.preventDefault();
    e.stopPropagation();
    if (typeof onAddToCart === 'function') {
      onAddToCart(product);
    }
  };

  return (
    <Link to={`/products/${id}`}>
      <Card hover className="h-full flex flex-col gap-[1.38rem]">
        {/* Image du produit */}
        <div className="h-[24rem] relative pb-[75%] bg-gray-100 rounded-[1.25rem] overflow-hidden mb-4">
          <img
            src={productImg || '/placeholder-product.svg'}
            alt={nom || 'Produit'}
            className="absolute inset-0 w-full h-full object-cover hover:scale-105 transition-transform duration-300"
            onError={(e) => {
              e.currentTarget.onerror = null;
              e.currentTarget.src = '/placeholder-product.svg';
            }}
          />

          {showPromoBadges && (
            <div className="absolute top-2 left-2 flex flex-col gap-2 z-10">
              {(() => {
                const badges = ['-20%', '2+1 OFFERT', 'Prix choc', 'Flash deal', 'Destockage'];
                const idx = Number(id ?? 0);
                const pick1 = badges[idx % badges.length];
                const pick2 = badges[(idx + 2) % badges.length];
                const selected = [pick1, pick2].filter((v, i, a) => a.indexOf(v) === i);
                return selected.map((label, i) => (
                  <span
                    key={i}
                    className={`px-2 py-1 rounded-full text-white text-[0.70rem] font-semibold shadow ${
                      i === 0 ? 'bg-lava' : 'bg-green-600'
                    }`}
                  >
                    {label}
                  </span>
                ));
              })()}
            </div>
          )}

          {stock <= 0 && (
            <div className="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center">
              <span className="text-white font-semibold">Rupture de stock</span>
            </div>
          )}
        </div>

          {/* Informations du produit */}
          <div className="flex flex-col gap-[0.94rem]">

              {/* Nom du produit */}
              <div className="flex flex-row items-center justify-between">
                <span className="text-lg font-semibold text-[1rem] text-volcanic_stone line-clamp-2">
                    {nom}
                </span>

                  {/* Prix et badges */}
                      <div className="flex items-center gap-2">
              <span className="bg-lava text-white text-xs font-normal px-2 py-1 rounded-[1.25rem]">
                {hasValidUnitPrice ? `${unitPrice.toFixed(2)}€` : 'Prix indisponible'}
              </span>
                          {Number.isFinite(minPrice) && hasValidUnitPrice && minPrice < unitPrice && (
                              <span className="bg-lava/10 text-lava text-xs font-semibold px-2 py-1 rounded-[1.25rem]">
                  jusqu'à {minPrice.toFixed(2)}€
                </span>
                          )}
                      </div>
              </div>

              {description && (
                  <p className="text-sm text-storm_gray line-clamp-2">{description}</p>
              )}

              <div className="flex flex-wrap gap-2">
                  <span className="text-xs bg-gray-100 text-volcanic_stone px-2 py-1 rounded-[1.25rem]">Achat de masse</span>
                  <span className="text-xs bg-gray-100 text-volcanic_stone px-2 py-1 rounded-[1.25rem]">Achat petite qt.</span>
              </div>

          </div>

          <Button
              variant="primary"
              className="w-full"
              onClick={handleAddToCart}
              disabled={stock <= 0}
          >
              Ajouter au panier
          </Button>
      </Card>
    </Link>
  );
};

export default ProductCard;