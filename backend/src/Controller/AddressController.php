<?php

namespace App\Controller;

use App\Entity\Address;
use App\Entity\User;
use App\Repository\AddressRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/addresses')]
class AddressController extends AbstractController
{
    public function __construct(
        private AddressRepository $addressRepository,
        private EntityManagerInterface $entityManager,
        private ValidatorInterface $validator
    ) {}

    /**
     * Lister toutes les adresses de l'utilisateur
     */
    #[Route('', name: 'api_addresses_list', methods: ['GET'])]
    public function list(): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof User) {
            return $this->json([
                'error' => 'Non authentifié'
            ], Response::HTTP_UNAUTHORIZED);
        }

        $addresses = $this->addressRepository->findBy(['user' => $user], ['par_defaut' => 'DESC']);

        $addressesData = array_map(function (Address $address) {
            return $this->formatAddressData($address);
        }, $addresses);

        return $this->json([
            'addresses' => $addressesData
        ]);
    }

    /**
     * Créer une nouvelle adresse
     */
    #[Route('', name: 'api_addresses_create', methods: ['POST'])]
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
        $requiredFields = ['type', 'ligne1', 'code_postal', 'ville', 'pays'];
        foreach ($requiredFields as $field) {
            if (!isset($data[$field]) || empty($data[$field])) {
                return $this->json([
                    'error' => "Le champ '$field' est requis"
                ], Response::HTTP_BAD_REQUEST);
            }
        }

        // Créer la nouvelle adresse
        $address = new Address();
        $address->setUser($user);
        $address->setType($data['type']);
        $address->setLigne1($data['ligne1']);
        $address->setLigne2($data['ligne2'] ?? null);
        $address->setCodePostal($data['code_postal']);
        $address->setVille($data['ville']);
        $address->setPays($data['pays']);
        $address->setNom($data['nom'] ?? null);
        $address->setPrenom($data['prenom'] ?? null);
        $address->setTelephone($data['telephone'] ?? null);
        
        $parDefaut = $data['par_defaut'] ?? false;
        
        // Si c'est l'adresse par défaut, retirer le flag des autres
        if ($parDefaut) {
            $this->removeDefaultFlag($user, $data['type']);
        }
        
        $address->setParDefaut($parDefaut);

        // Valider l'entité
        $errors = $this->validator->validate($address);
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

        $this->entityManager->persist($address);
        $this->entityManager->flush();

        return $this->json([
            'message' => 'Adresse créée avec succès',
            'address' => $this->formatAddressData($address)
        ], Response::HTTP_CREATED);
    }

    /**
     * Obtenir les détails d'une adresse
     */
    #[Route('/{id}', name: 'api_addresses_show', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof User) {
            return $this->json([
                'error' => 'Non authentifié'
            ], Response::HTTP_UNAUTHORIZED);
        }

        $address = $this->addressRepository->find($id);

        if (!$address) {
            return $this->json([
                'error' => 'Adresse non trouvée'
            ], Response::HTTP_NOT_FOUND);
        }

        if ($address->getUser() !== $user) {
            return $this->json([
                'error' => 'Vous n\'êtes pas autorisé à accéder à cette adresse'
            ], Response::HTTP_FORBIDDEN);
        }

        return $this->json([
            'address' => $this->formatAddressData($address)
        ]);
    }

    /**
     * Mettre à jour une adresse
     */
    #[Route('/{id}', name: 'api_addresses_update', methods: ['PUT'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof User) {
            return $this->json([
                'error' => 'Non authentifié'
            ], Response::HTTP_UNAUTHORIZED);
        }

        $address = $this->addressRepository->find($id);

        if (!$address) {
            return $this->json([
                'error' => 'Adresse non trouvée'
            ], Response::HTTP_NOT_FOUND);
        }

        if ($address->getUser() !== $user) {
            return $this->json([
                'error' => 'Vous n\'êtes pas autorisé à modifier cette adresse'
            ], Response::HTTP_FORBIDDEN);
        }

        $data = json_decode($request->getContent(), true);

        // Mise à jour des champs
        if (isset($data['type'])) $address->setType($data['type']);
        if (isset($data['ligne1'])) $address->setLigne1($data['ligne1']);
        if (isset($data['ligne2'])) $address->setLigne2($data['ligne2']);
        if (isset($data['code_postal'])) $address->setCodePostal($data['code_postal']);
        if (isset($data['ville'])) $address->setVille($data['ville']);
        if (isset($data['pays'])) $address->setPays($data['pays']);
        if (isset($data['nom'])) $address->setNom($data['nom']);
        if (isset($data['prenom'])) $address->setPrenom($data['prenom']);
        if (isset($data['telephone'])) $address->setTelephone($data['telephone']);

        // Gestion de l'adresse par défaut
        if (isset($data['par_defaut']) && $data['par_defaut'] === true) {
            $this->removeDefaultFlag($user, $address->getType());
            $address->setParDefaut(true);
        } elseif (isset($data['par_defaut']) && $data['par_defaut'] === false) {
            $address->setParDefaut(false);
        }

        // Valider l'entité
        $errors = $this->validator->validate($address);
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
            'message' => 'Adresse mise à jour avec succès',
            'address' => $this->formatAddressData($address)
        ]);
    }

    /**
     * Supprimer une adresse
     */
    #[Route('/{id}', name: 'api_addresses_delete', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof User) {
            return $this->json([
                'error' => 'Non authentifié'
            ], Response::HTTP_UNAUTHORIZED);
        }

        $address = $this->addressRepository->find($id);

        if (!$address) {
            return $this->json([
                'error' => 'Adresse non trouvée'
            ], Response::HTTP_NOT_FOUND);
        }

        if ($address->getUser() !== $user) {
            return $this->json([
                'error' => 'Vous n\'êtes pas autorisé à supprimer cette adresse'
            ], Response::HTTP_FORBIDDEN);
        }

        $this->entityManager->remove($address);
        $this->entityManager->flush();

        return $this->json([
            'message' => 'Adresse supprimée avec succès'
        ]);
    }

    /**
     * Définir une adresse comme adresse par défaut
     */
    #[Route('/{id}/set-default', name: 'api_addresses_set_default', methods: ['POST'])]
    public function setDefault(int $id): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof User) {
            return $this->json([
                'error' => 'Non authentifié'
            ], Response::HTTP_UNAUTHORIZED);
        }

        $address = $this->addressRepository->find($id);

        if (!$address) {
            return $this->json([
                'error' => 'Adresse non trouvée'
            ], Response::HTTP_NOT_FOUND);
        }

        if ($address->getUser() !== $user) {
            return $this->json([
                'error' => 'Vous n\'êtes pas autorisé à modifier cette adresse'
            ], Response::HTTP_FORBIDDEN);
        }

        // Retirer le flag par défaut des autres adresses du même type
        $this->removeDefaultFlag($user, $address->getType());

        // Définir cette adresse comme par défaut
        $address->setParDefaut(true);
        $this->entityManager->flush();

        return $this->json([
            'message' => 'Adresse définie par défaut',
            'address' => $this->formatAddressData($address)
        ]);
    }

    /**
     * Obtenir l'adresse par défaut
     */
    #[Route('/default/{type}', name: 'api_addresses_get_default', methods: ['GET'])]
    public function getDefault(string $type): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof User) {
            return $this->json([
                'error' => 'Non authentifié'
            ], Response::HTTP_UNAUTHORIZED);
        }

        if (!in_array($type, ['livraison', 'facturation'])) {
            return $this->json([
                'error' => 'Type d\'adresse invalide. Valeurs acceptées: livraison, facturation'
            ], Response::HTTP_BAD_REQUEST);
        }

        $address = $this->addressRepository->findOneBy([
            'user' => $user,
            'type' => $type,
            'par_defaut' => true
        ]);

        if (!$address) {
            return $this->json([
                'message' => 'Aucune adresse par défaut trouvée',
                'address' => null
            ]);
        }

        return $this->json([
            'address' => $this->formatAddressData($address)
        ]);
    }

    /**
     * Retirer le flag par défaut des autres adresses
     */
    private function removeDefaultFlag(User $user, string $type): void
    {
        $addresses = $this->addressRepository->findBy([
            'user' => $user,
            'type' => $type,
            'par_defaut' => true
        ]);

        foreach ($addresses as $address) {
            $address->setParDefaut(false);
        }
    }

    /**
     * Formater les données d'une adresse
     */
    private function formatAddressData(Address $address): array
    {
        return [
            'id' => $address->getId(),
            'type' => $address->getType(),
            'nom' => $address->getNom(),
            'prenom' => $address->getPrenom(),
            'ligne1' => $address->getLigne1(),
            'ligne2' => $address->getLigne2(),
            'code_postal' => $address->getCodePostal(),
            'ville' => $address->getVille(),
            'pays' => $address->getPays(),
            'telephone' => $address->getTelephone(),
            'par_defaut' => $address->isParDefaut()
        ];
    }
}
