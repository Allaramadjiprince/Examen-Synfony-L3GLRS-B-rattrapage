<?php

namespace App\Repository;

use App\Entity\Employe;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class EmployeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Employe::class);
    }

    public function findByDepartement(int $departementId): array
    {
        return $this->createQueryBuilder('e')
            ->andWhere('e.departement = :deptId')
            ->setParameter('deptId', $departementId)
            ->orderBy('e.nom', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findWithActiveContrat(): array
    {
        return $this->createQueryBuilder('e')
            ->join('e.contrats', 'c')
            ->andWhere('c.actif = :actif')
            ->setParameter('actif', true)
            ->orderBy('e.nom', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function searchByNomOrMatricule(string $query): array
    {
        return $this->createQueryBuilder('e')
            ->andWhere('e.nom LIKE :q OR e.prenom LIKE :q OR e.matricule LIKE :q')
            ->setParameter('q', '%' . $query . '%')
            ->orderBy('e.nom', 'ASC')
            ->getQuery()
            ->getResult();
    }
}