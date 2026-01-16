<?php

namespace App\Controller;

use App\Entity\Product;
use App\Repository\ProductRepository;
use App\Repository\CategoryRepository;
use App\Service\PricingService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/products')]
class ProductController extends AbstractController
{
    public function __construct(
        private ProductRepository $productRepository,
        private CategoryRepository $categoryRepository,
        private EntityManagerInterface $entityManager,
        private PricingService $pricingService
    ) {}

    // ProductController.php

#[Route('', name: 'api_products_list', methods: ['GET'])]
public function list(Request $request): JsonResponse
{
    $page = max(1, (int) $request->query->get('page', 1));
    $limit = min(50, max(1, (int) $request->query->get('limit', 20)));
    
    // On récupère l'ID de la catégorie depuis l'URL (ex: ?category_id=5)
    $categoryId = $request->query->get('category_id');
    $search = $request->query->get('search');
    $sortBy = $request->query->get('sort', 'nom');
    $order = $request->query->get('order', 'ASC');

    $criteria = ['estActif' => true];

    // SÉCURITÉ : On vérifie que categoryId est présent et numérique
    if ($categoryId && is_numeric($categoryId)) {
        $category = $this->categoryRepository->find($categoryId);
        if ($category) {
            $criteria['categorie'] = $category;
        }
    }

    $offset = ($page - 1) * $limit;
    
    if ($search) {
        $products = $this->productRepository->searchProducts($search, $criteria, $sortBy, $order, $limit, $offset);
        $total = $this->productRepository->countSearchResults($search, $criteria);
    } else {
        // C'est ici que le filtrage par catégorie s'applique via $criteria
        $products = $this->productRepository->findBy($criteria, [$sortBy => $order], $limit, $offset);
        $total = $this->productRepository->count($criteria);
    }

    $productsData = array_map(function (Product $product) {
        return $this->formatProductData($product);
    }, $products);

    return $this->json([
        'data' => $productsData,
        'total' => $total,
        'page' => $page,
        'limit' => $limit,
        'pagination' => [
            'page' => $page,
            'total' => $total,
            'pages' => ceil($total / $limit)
        ]
    ]);
}

    /**
     * Rechercher des produits
     */
    #[Route('/search', name: 'api_products_search', methods: ['GET'])]
    public function search(Request $request): JsonResponse
    {
        $search = $request->query->get('q', '');
        $limit = min(50, max(1, (int) $request->query->get('limit', 20)));
        $offset = 0;
        
        if (!$search) {
            return $this->json(['products' => [], 'total' => 0]);
        }
        
        $products = $this->productRepository->searchProducts($search, ['estActif' => true], 'nom', 'ASC', $limit, $offset);
        $total = $this->productRepository->countSearchResults($search, ['estActif' => true]);
        
        $productsData = array_map(function (Product $product) {
            return $this->formatProductData($product);
        }, $products);
        
        return $this->json(['products' => $productsData, 'total' => $total]);
    }

    /**
     * NOUVEAU : Correction de l'erreur 404 "popular-searches"
     */
    #[Route('/popular-searches', name: 'api_products_popular_searches', methods: ['GET'])]
    public function popularSearches(): JsonResponse
    {
        return $this->json(['Riz', 'Huile', 'Café', 'Sucre', 'Pâtes']);
    }

    /**
     * Obtenir les détails d'un produit
     */
    #[Route('/{id}', name: 'api_products_show', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function show(int $id, Request $request): JsonResponse
    {
        $product = $this->productRepository->find($id);

        if (!$product || !$product->isActif()) {
            return $this->json(['error' => 'Produit non trouvé'], Response::HTTP_NOT_FOUND);
        }

        $quantity = max(1, (int) $request->query->get('quantity', 1));
        $productData = $this->formatProductData($product, true);
        $productData['calculated_price'] = $this->pricingService->calculatePrice($product, $quantity);

        return $this->json(['product' => $productData]);
    }

    /**
     * Formater les données d'un produit
     */
    private function formatProductData(Product $product, bool $detailed = false): array
    {
        // Initialisation des données de base
        $data = [
            'id' => $product->getId(),
            'nom' => $product->getNom(),
            'reference' => $product->getReference(),
            'description_courte' => substr($product->getDescription() ?? '', 0, 150) . '...',
            'prix_unitaire' => (float) $product->getPrixUnitaire(), 
            'stock_disponible' => $product->getStockDisponible(),
            'en_stock' => $product->getStockDisponible() > 0,
            'image_principale' => $product->getImagePrincipale(),
            'category' => $product->getCategorie() ? [
                'id' => $product->getCategorie()->getId(),
                'nom' => $product->getCategorie()->getNom()
            ] : null,
        ];

        // Ajout des détails si demandé (sans faire de return prématuré)
        if ($detailed) {
            $data['description_longue'] = $product->getDescription();
            $data['specifications'] = $product->getSpecifications() ?? [];
            $data['images'] = $product->getImages() ?? [];
            $data['poids'] = $product->getPoids();
            $data['dimensions'] = $product->getDimensions();
            $data['note_moyenne'] = $product->getNoteMoyenne() ?? 0;
            $data['nombre_avis'] = $product->getNombreAvis() ?? 0;
            
            $pricingRules = [];
            $degressifs = $product->getPrixDegressifs();
            if ($degressifs) {
                foreach ($degressifs as $rule) {
                    $pricingRules[] = [
                        'quantity_min' => $rule->getQuantiteMin(),
                        'quantity_max' => $rule->getQuantiteMax(),
                        'unit_price' => $rule->getPrixUnitaire(),
                        'discount_percentage' => $rule->getPourcentageRemise()
                    ];
                }
            }
            $data['pricing_rules'] = $pricingRules;
        }

        return $data;
    }
}