<?php

namespace App\Repository;

use App\Entity\Address;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Address>
 */
class AddressRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Address::class);
    }

    /**
     * Obtenir toutes les adresses d'un utilisateur
     */
    public function findByUser(User $user): array
    {
        return $this->findBy(['user' => $user], ['par_defaut' => 'DESC']);
    }

    /**
     * Obtenir l'adresse par défaut d'un utilisateur par type
     */
    public function findDefaultByType(User $user, string $type): ?Address
    {
        return $this->findOneBy([
            'user' => $user,
            'type' => $type,
            'par_defaut' => true
        ]);
    }

    /**
     * Obtenir les adresses de livraison d'un utilisateur
     */
    public function findShippingAddresses(User $user): array
    {
        return $this->findBy(
            ['user' => $user, 'type' => 'livraison'],
            ['par_defaut' => 'DESC']
        );
    }

    /**
     * Obtenir les adresses de facturation d'un utilisateur
     */
    public function findBillingAddresses(User $user): array
    {
        return $this->findBy(
            ['user' => $user, 'type' => 'facturation'],
            ['par_defaut' => 'DESC']
        );
    }

    /**
     * Rechercher des adresses par ville
     */
    public function findByCity(User $user, string $city): array
    {
        return $this->createQueryBuilder('a')
            ->where('a.user = :user')
            ->andWhere('a.ville LIKE :city')
            ->setParameter('user', $user)
            ->setParameter('city', '%' . $city . '%')
            ->getQuery()
            ->getResult();
    }

    /**
     * Compter les adresses d'un utilisateur
     */
    public function countByUser(User $user): int
    {
        return $this->count(['user' => $user]);
    }
}
