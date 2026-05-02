<?php

namespace App\Repository;

use App\Entity\Contrat;
use App\Entity\Employe;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ContratRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Contrat::class);
    }

    public function findContratActif(Employe $employe): ?Contrat
    {
        return $this->createQueryBuilder('c')
            ->andWhere('c.employe = :employe')
            ->andWhere('c.actif = :actif')
            ->setParameter('employe', $employe)
            ->setParameter('actif', true)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function findByEmploye(Employe $employe): array
    {
        return $this->createQueryBuilder('c')
            ->andWhere('c.employe = :employe')
            ->setParameter('employe', $employe)
            ->orderBy('c.dateDebut', 'DESC')
            ->getQuery()
            ->getResult();
    }
}