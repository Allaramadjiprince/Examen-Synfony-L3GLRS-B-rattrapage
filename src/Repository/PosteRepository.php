<?php

namespace App\Repository;

use App\Entity\Poste;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class PosteRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Poste::class);
    }

    public function findByNiveau(int $niveau): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.niveauHierarchique = :niveau')
            ->setParameter('niveau', $niveau)
            ->orderBy('p.intitule', 'ASC')
            ->getQuery()
            ->getResult();
    }
}