<?php

namespace App\Repository;

use App\Entity\Conge;
use App\Entity\Employe;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class CongeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Conge::class);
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

    public function findCongesEnAttente(Employe $employe): array
    {
        return $this->createQueryBuilder('c')
            ->andWhere('c.employe = :employe')
            ->andWhere('c.statut = :statut')
            ->setParameter('employe', $employe)
            ->setParameter('statut', 'En attente')
            ->getQuery()
            ->getResult();
    }

    public function getTotalJoursCongeAnnuel(Employe $employe, int $annee): int
    {
        $result = $this->createQueryBuilder('c')
            ->select('SUM(DATEDIFF(c.dateFin, c.dateDebut)) as totalJours')
            ->andWhere('c.employe = :employe')
            ->andWhere('c.typeConge = :type')
            ->andWhere('YEAR(c.dateDebut) = :annee')
            ->andWhere('c.statut = :statut')
            ->setParameter('employe', $employe)
            ->setParameter('type', 'Annuel')
            ->setParameter('annee', $annee)
            ->setParameter('statut', 'Approuvé')
            ->getQuery()
            ->getSingleScalarResult();

        return (int) ($result ?? 0);
    }
}