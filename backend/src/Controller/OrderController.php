<?php

namespace App\Controller;

use App\Entity\Commande;
use App\Entity\LigneCommande;
use App\Repository\OrderRepository;
use App\Repository\PanierRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/orders')]
class OrderController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private OrderRepository $orderRepository,
        private PanierRepository $panierRepository
    ) {}

    /**
     * Récupérer toutes les commandes de l'utilisateur connecté
     */
    #[Route('', name: 'api_orders_list', methods: ['GET'])]
    public function list(): JsonResponse
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->json(['error' => 'Non connecté'], Response::HTTP_UNAUTHORIZED);
        }

        // Récupérer les commandes de l'utilisateur
        $commandes = $this->orderRepository->findBy(['user' => $user], ['dateCommande' => 'DESC']);
        
        $orders = [];
        foreach ($commandes as $commande) {
            $orders[] = $this->formatOrderResponse($commande);
        }

        return $this->json($orders);
    }

    /**
     * Récupérer une commande spécifique
     */
    #[Route('/{id}', name: 'api_orders_show', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->json(['error' => 'Non connecté'], Response::HTTP_UNAUTHORIZED);
        }

        $commande = $this->orderRepository->find($id);
        if (!$commande || $commande->getUser()->getId() !== $user->getId()) {
            return $this->json(['error' => 'Commande non trouvée'], Response::HTTP_NOT_FOUND);
        }

        return $this->json($this->formatOrderResponse($commande));
    }

    /**
     * Créer une nouvelle commande
     */
    #[Route('', name: 'api_orders_create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->json(['error' => 'Non connecté'], Response::HTTP_UNAUTHORIZED);
        }

        $data = json_decode($request->getContent(), true);
        
        // Récupérer le panier de l'utilisateur
        $panier = $this->panierRepository->findOneBy(['user' => $user]);
        if (!$panier || !$panier->getLignes()->count()) {
            return $this->json(['error' => 'Panier vide'], Response::HTTP_BAD_REQUEST);
        }

        // Créer la commande
        $commande = new Commande();
        $commande->setUser($user);
        
        // Gérer l'adresse - elle peut venir directement dans le root ou dans $data['adresse']
        $adresseData = $data['adresse'] ?? $data;
        
        $commande->setAdresseLivraison(json_encode([
            'nom_destinataire' => $adresseData['nom_destinataire'] ?? '',
            'rue' => $adresseData['rue'] ?? $adresseData['adresse_livraison'] ?? '',
            'code_postal' => $adresseData['code_postal'] ?? $adresseData['code_postal_livraison'] ?? '',
            'ville' => $adresseData['ville'] ?? $adresseData['ville_livraison'] ?? '',
            'pays' => $adresseData['pays'] ?? $adresseData['pays_livraison'] ?? 'France',
            'telephone' => $adresseData['telephone'] ?? ''
        ]));
        
        $commande->setAdresseFacturation(json_encode([
            'nom_destinataire' => $adresseData['nom_destinataire'] ?? '',
            'rue' => $adresseData['rue'] ?? '',
            'code_postal' => $adresseData['code_postal'] ?? '',
            'ville' => $adresseData['ville'] ?? '',
            'pays' => $adresseData['pays'] ?? 'France',
            'telephone' => $adresseData['telephone'] ?? ''
        ]));

        // Copier les articles du panier
        $montantTotal = 0;
        foreach ($panier->getLignes() as $lignePanier) {
            $ligneCommande = new LigneCommande();
            $ligneCommande->setCommande($commande);
            $ligneCommande->setProduit($lignePanier->getProduit());
            $ligneCommande->setNomProduit($lignePanier->getProduit()->getNom());
            $ligneCommande->setReferenceProduit($lignePanier->getProduit()->getReference());
            $ligneCommande->setQuantite($lignePanier->getQuantite());
            $ligneCommande->setPrixUnitaire($lignePanier->getPrixUnitaire());
            
            $sousTotal = (float)$lignePanier->getPrixUnitaire() * $lignePanier->getQuantite();
            $ligneCommande->setMontantTotal((string)$sousTotal);
            
            $montantTotal += $sousTotal;
            
            $this->entityManager->persist($ligneCommande);
        }

        $commande->setMontantTotal((string)$montantTotal);
        $this->entityManager->persist($commande);
        
        // Vider le panier après la commande
        foreach ($panier->getLignes() as $ligne) {
            $this->entityManager->remove($ligne);
        }
        
        $this->entityManager->flush();

        return $this->json($this->formatOrderResponse($commande), Response::HTTP_CREATED);
    }

    /**
     * Annuler une commande
     */
    #[Route('/{id}/cancel', name: 'api_orders_cancel', methods: ['POST'])]
    public function cancel(int $id): JsonResponse
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->json(['error' => 'Non connecté'], Response::HTTP_UNAUTHORIZED);
        }

        $commande = $this->orderRepository->find($id);
        if (!$commande || $commande->getUser()->getId() !== $user->getId()) {
            return $this->json(['error' => 'Commande non trouvée'], Response::HTTP_NOT_FOUND);
        }

        // Vérifier si la commande peut être annulée
        if (!in_array($commande->getStatut(), ['en_attente', 'en_préparation'])) {
            return $this->json(['error' => 'Cette commande ne peut pas être annulée'], Response::HTTP_BAD_REQUEST);
        }

        $commande->setStatut('annulée');
        $this->entityManager->flush();

        return $this->json([
            'success' => true,
            'message' => 'Commande annulée avec succès',
            'order' => $this->formatOrderResponse($commande)
        ]);
    }

    /**
     * Payer une commande
     */
    #[Route('/{id}/pay', name: 'api_orders_pay', methods: ['POST'])]
    public function pay(int $id, Request $request): JsonResponse
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->json(['error' => 'Non connecté'], Response::HTTP_UNAUTHORIZED);
        }

        $commande = $this->orderRepository->find($id);
        if (!$commande || $commande->getUser()->getId() !== $user->getId()) {
            return $this->json(['error' => 'Commande non trouvée'], Response::HTTP_NOT_FOUND);
        }

        // Vérifier que le statut de paiement est "en_attente"
        if ($commande->getStatutPaiement() !== 'en_attente') {
            return $this->json(['error' => 'Cette commande a déjà été payée'], Response::HTTP_BAD_REQUEST);
        }

        // Marquer comme payée
        $commande->setStatutPaiement('payée');
        $commande->setStatut('confirmée'); // Passer à confirmée
        $this->entityManager->flush();

        return $this->json([
            'success' => true,
            'message' => 'Paiement effectué avec succès',
            'order' => $this->formatOrderResponse($commande)
        ]);
    }

    /**
     * Formater la réponse de la commande
     */
    private function formatOrderResponse(Commande $commande): array
    {
        $items = [];
        foreach ($commande->getLignes() as $ligne) {
            $product = $ligne->getProduit();
            $items[] = [
                'id' => $ligne->getId(),
                'produit' => [
                    'id' => $product->getId(),
                    'nom' => $product->getNom(),
                    'image_principale' => $product->getImagePrincipale()
                ],
                'quantite' => $ligne->getQuantite(),
                'prix_unitaire' => $ligne->getPrixUnitaire(),
                'montant' => (float)$ligne->getPrixUnitaire() * $ligne->getQuantite()
            ];
        }

        // Décoder les adresses JSON
        $adresseLivraison = json_decode($commande->getAdresseLivraison(), true) ?? [];
        $adresseFacturation = json_decode($commande->getAdresseFacturation(), true) ?? [];
        
        // Calculer les montants HT, TVA et TTC
        $montantHT = (float)$commande->getMontantTotal() - (float)$commande->getFraisLivraison();
        $montantTVA = $montantHT * 0.20; // 20% TVA
        $montantTTC = $montantHT + $montantTVA;

        return [
            'id' => $commande->getId(),
            'numero' => $commande->getNumeroCommande(),
            'numero_commande' => $commande->getNumeroCommande(), // Alias pour le frontend
            'date_commande' => $commande->getDateCommande()->format('c'),
            'statut' => $commande->getStatut(),
            'statut_paiement' => $commande->getStatutPaiement(),
            'montant_total' => (float)$commande->getMontantTotal(),
            'montant_ht' => $montantHT,
            'montant_tva' => $montantTVA,
            'montant_ttc' => $montantTTC,
            'frais_livraison' => (float)$commande->getFraisLivraison(),
            'adresse_livraison' => $adresseLivraison['rue'] ?? '',
            'code_postal_livraison' => $adresseLivraison['code_postal'] ?? '',
            'ville_livraison' => $adresseLivraison['ville'] ?? '',
            'pays_livraison' => $adresseLivraison['pays'] ?? 'France',
            'adresse_facturation' => $adresseFacturation['rue'] ?? '',
            'code_postal_facturation' => $adresseFacturation['code_postal'] ?? '',
            'ville_facturation' => $adresseFacturation['ville'] ?? '',
            'pays_facturation' => $adresseFacturation['pays'] ?? 'France',
            'notes' => $commande->getCommentaire(),
            'commentaire' => $commande->getCommentaire(),
            'items' => $items
        ];
    }
}