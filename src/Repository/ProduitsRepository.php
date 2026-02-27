<?php

namespace App\Repository;

use App\Entity\Produits;   // ← ou Produits si ton entité s'appelle Produits
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Produit>
 */
class ProduitsRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Produits::class);  // ← Produit::class ou Produits::class
    }
}