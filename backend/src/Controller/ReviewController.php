<?php

namespace App\Controller;

use App\Entity\Review;
use App\Entity\User;
use App\Repository\ReviewRepository;
use App\Repository\ProductRepository;
use App\Repository\OrderRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/reviews')]
class ReviewController extends AbstractController
{
    public function __construct(
        private ReviewRepository $reviewRepository,
        private ProductRepository $productRepository,
        private OrderRepository $orderRepository,
        private EntityManagerInterface $entityManager,
        private ValidatorInterface $validator
    ) {}

    /**
     * Lister les avis d'un produit
     */
    #[Route('/product/{productId}', name: 'api_reviews_by_product', methods: ['GET'])]
    public function byProduct(int $productId, Request $request): JsonResponse
    {
        $product = $this->productRepository->find($productId);

        if (!$product) {
            return $this->json([
                'error' => 'Produit non trouvé'
            ], Response::HTTP_NOT_FOUND);
        }

        $page = max(1, (int) $request->query->get('page', 1));
        $limit = min(50, max(1, (int) $request->query->get('limit', 10)));
        $offset = ($page - 1) * $limit;
        $rating = $request->query->get('rating');

        $criteria = ['produit' => $product, 'valide' => true];
        
        if ($rating) {
            $criteria['note'] = (int) $rating;
        }

        $reviews = $this->reviewRepository->findBy(
            $criteria,
            ['dateCreation' => 'DESC'],
            $limit,
            $offset
        );

        $total = $this->reviewRepository->count($criteria);

        $reviewsData = array_map(function (Review $review) {
            return $this->formatReviewData($review);
        }, $reviews);

        // Calculer les statistiques des notes
        $stats = $this->calculateRatingStats($product);

        return $this->json([
            'reviews' => $reviewsData,
            'stats' => $stats,
            'pagination' => [
                'page' => $page,
                'limit' => $limit,
                'total' => $total,
                'pages' => ceil($total / $limit)
            ]
        ]);
    }

    /**
     * Créer un nouvel avis
     */
    #[Route('', name: 'api_reviews_create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof User) {
            return $this->json([
                'error' => 'Non authentifié'
            ], Response::HTTP_UNAUTHORIZED);
        }

        $data = json_decode($request->getContent(), true);

        // Validation des données requises
        if (!isset($data['product_id'], $data['note'], $data['titre'], $data['commentaire'])) {
            return $this->json([
                'error' => 'Champs requis: product_id, note, titre, commentaire'
            ], Response::HTTP_BAD_REQUEST);
        }

        $product = $this->productRepository->find($data['product_id']);

        if (!$product) {
            return $this->json([
                'error' => 'Produit non trouvé'
            ], Response::HTTP_NOT_FOUND);
        }

        // Vérifier que l'utilisateur a acheté le produit
        $hasOrdered = $this->orderRepository->hasUserOrderedProduct($user, $product);

        if (!$hasOrdered) {
            return $this->json([
                'error' => 'Vous devez avoir acheté ce produit pour laisser un avis'
            ], Response::HTTP_FORBIDDEN);
        }

        // Vérifier si l'utilisateur a déjà laissé un avis pour ce produit
        $existingReview = $this->reviewRepository->findOneBy([
            'utilisateur' => $user,
            'produit' => $product
        ]);

        if ($existingReview) {
            return $this->json([
                'error' => 'Vous avez déjà laissé un avis pour ce produit'
            ], Response::HTTP_CONFLICT);
        }

        // Créer l'avis
        $review = new Review();
        $review->setUtilisateur($user);
        $review->setProduit($product);
        $review->setNote($data['note']);
        $review->setTitre($data['titre']);
        $review->setCommentaire($data['commentaire']);
        $review->setAchatVerifie($hasOrdered);
        $review->setValide(false); // En attente de validation

        // Images (si fournies)
        if (isset($data['images']) && is_array($data['images'])) {
            $review->setImages($data['images']);
        }

        // Valider l'entité
        $errors = $this->validator->validate($review);
        if (count($errors) > 0) {
            $errorMessages = [];
            foreach ($errors as $error) {
                $errorMessages[] = $error->getMessage();
            }
            return $this->json([
                'error' => 'Erreur de validation',
                'details' => $errorMessages
            ], Response::HTTP_BAD_REQUEST);
        }

        $this->entityManager->persist($review);
        $this->entityManager->flush();

        return $this->json([
            'message' => 'Avis créé avec succès. Il sera publié après validation.',
            'review' => $this->formatReviewData($review)
        ], Response::HTTP_CREATED);
    }

    /**
     * Mettre à jour un avis
     */
    #[Route('/{id}', name: 'api_reviews_update', methods: ['PUT'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof User) {
            return $this->json([
                'error' => 'Non authentifié'
            ], Response::HTTP_UNAUTHORIZED);
        }

        $review = $this->reviewRepository->find($id);

        if (!$review) {
            return $this->json([
                'error' => 'Avis non trouvé'
            ], Response::HTTP_NOT_FOUND);
        }

        if ($review->getUtilisateur() !== $user) {
            return $this->json([
                'error' => 'Vous n\'êtes pas autorisé à modifier cet avis'
            ], Response::HTTP_FORBIDDEN);
        }

        $data = json_decode($request->getContent(), true);

        // Mise à jour des champs
        if (isset($data['note'])) $review->setNote($data['note']);
        if (isset($data['titre'])) $review->setTitre($data['titre']);
        if (isset($data['commentaire'])) $review->setCommentaire($data['commentaire']);
        if (isset($data['images'])) $review->setImages($data['images']);

        // Repasser en validation
        $review->setValide(false);

        // Valider l'entité
        $errors = $this->validator->validate($review);
        if (count($errors) > 0) {
            $errorMessages = [];
            foreach ($errors as $error) {
                $errorMessages[] = $error->getMessage();
            }
            return $this->json([
                'error' => 'Erreur de validation',
                'details' => $errorMessages
            ], Response::HTTP_BAD_REQUEST);
        }

        $this->entityManager->flush();

        return $this->json([
            'message' => 'Avis mis à jour avec succès. Il sera publié après validation.',
            'review' => $this->formatReviewData($review)
        ]);
    }

    /**
     * Supprimer un avis
     */
    #[Route('/{id}', name: 'api_reviews_delete', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof User) {
            return $this->json([
                'error' => 'Non authentifié'
            ], Response::HTTP_UNAUTHORIZED);
        }

        $review = $this->reviewRepository->find($id);

        if (!$review) {
            return $this->json([
                'error' => 'Avis non trouvé'
            ], Response::HTTP_NOT_FOUND);
        }

        if ($review->getUtilisateur() !== $user) {
            return $this->json([
                'error' => 'Vous n\'êtes pas autorisé à supprimer cet avis'
            ], Response::HTTP_FORBIDDEN);
        }

        $this->entityManager->remove($review);
        $this->entityManager->flush();

        return $this->json([
            'message' => 'Avis supprimé avec succès'
        ]);
    }

    /**
     * Lister les avis de l'utilisateur connecté
     */
    #[Route('/my-reviews', name: 'api_reviews_my_reviews', methods: ['GET'])]
    public function myReviews(Request $request): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof User) {
            return $this->json([
                'error' => 'Non authentifié'
            ], Response::HTTP_UNAUTHORIZED);
        }

        $page = max(1, (int) $request->query->get('page', 1));
        $limit = min(50, max(1, (int) $request->query->get('limit', 10)));
        $offset = ($page - 1) * $limit;

        $reviews = $this->reviewRepository->findBy(
            ['utilisateur' => $user],
            ['dateCreation' => 'DESC'],
            $limit,
            $offset
        );

        $total = $this->reviewRepository->count(['utilisateur' => $user]);

        $reviewsData = array_map(function (Review $review) {
            return $this->formatReviewData($review);
        }, $reviews);

        return $this->json([
            'reviews' => $reviewsData,
            'pagination' => [
                'page' => $page,
                'limit' => $limit,
                'total' => $total,
                'pages' => ceil($total / $limit)
            ]
        ]);
    }

    /**
     * Marquer un avis comme utile
     */
    #[Route('/{id}/helpful', name: 'api_reviews_mark_helpful', methods: ['POST'])]
    public function markHelpful(int $id): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof User) {
            return $this->json([
                'error' => 'Non authentifié'
            ], Response::HTTP_UNAUTHORIZED);
        }

        $review = $this->reviewRepository->find($id);

        if (!$review) {
            return $this->json([
                'error' => 'Avis non trouvé'
            ], Response::HTTP_NOT_FOUND);
        }

        if (!$review->isValide()) {
            return $this->json([
                'error' => 'Cet avis n\'est pas encore validé'
            ], Response::HTTP_BAD_REQUEST);
        }

        $review->setNombreUtiles($review->getNombreUtiles() + 1);
        $this->entityManager->flush();

        return $this->json([
            'message' => 'Avis marqué comme utile',
            'helpful_count' => $review->getNombreUtiles()
        ]);
    }

    /**
     * Calculer les statistiques des notes d'un produit
     */
    private function calculateRatingStats($product): array
    {
        $reviews = $this->reviewRepository->findBy(['produit' => $product, 'valide' => true]);
        
        $total = count($reviews);
        $ratingCounts = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];
        $sum = 0;

        foreach ($reviews as $review) {
            $note = $review->getNote();
            $ratingCounts[$note]++;
            $sum += $note;
        }

        $average = $total > 0 ? round($sum / $total, 2) : 0;

        // Calculer les pourcentages
        $percentages = [];
        foreach ($ratingCounts as $rating => $count) {
            $percentages[$rating] = $total > 0 ? round(($count / $total) * 100, 1) : 0;
        }

        return [
            'total_reviews' => $total,
            'average_rating' => $average,
            'rating_counts' => $ratingCounts,
            'rating_percentages' => $percentages
        ];
    }

    /**
     * Formater les données d'un avis
     */
    private function formatReviewData(Review $review): array
    {
        return [
            'id' => $review->getId(),
            'note' => $review->getNote(),
            'titre' => $review->getTitre(),
            'commentaire' => $review->getCommentaire(),
            'images' => $review->getImages(),
            'achat_verifie' => $review->isAchatVerifie(),
            'valide' => $review->isValide(),
            'nombre_utiles' => $review->getNombreUtiles(),
            'utilisateur' => [
                'nom' => $review->getUtilisateur()->getNom(),
                'prenom' => $review->getUtilisateur()->getPrenom()
            ],
            'produit' => [
                'id' => $review->getProduit()->getId(),
                'nom' => $review->getProduit()->getNom()
            ],
            'date_creation' => $review->getDateCreation()->format('Y-m-d H:i:s')
        ];
    }
}
