<?php

namespace App\Repository;

use App\Entity\Evaluation;
use App\Entity\Employe;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class EvaluationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Evaluation::class);
    }

    public function findByEmploye(Employe $employe): array
    {
        return $this->createQueryBuilder('ev')
            ->andWhere('ev.employe = :employe')
            ->setParameter('employe', $employe)
            ->orderBy('ev.dateEvaluation', 'DESC')
            ->getQuery()
            ->getResult();
    }
}