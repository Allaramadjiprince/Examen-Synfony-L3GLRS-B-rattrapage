<?php

namespace App\Service;

use App\Entity\Contrat;
use App\Entity\Employe;
use App\Model\ServiceResult;
use App\Repository\ContratRepository;
use Doctrine\ORM\EntityManagerInterface;

class ContratService{
    public function __construct(
        private EntityManagerInterface $em,
        private ContratRepository $contratRepo,
    ) {}

    public function creerContrat(Employe $employe, Contrat $contrat): ServiceResult
    {
        try {
            $contrat->setEmploye($employe);
            $contrat->setActif(true);
            $this->em->persist($contrat);
            $this->em->flush();
            return ServiceResult::ok($contrat);
        } catch (\Exception $e) {
            return ServiceResult::fail('Erreur création contrat : ' . $e->getMessage());
        }
    }

    public function cloturerContrat(Contrat $contrat): ServiceResult
    {
        try {
            $contrat->setActif(false);
            $contrat->setDateFin(new \DateTime());
            $this->em->flush();
            return ServiceResult::ok($contrat);
        } catch (\Exception $e) {
            return ServiceResult::fail('Erreur clôture contrat : ' . $e->getMessage());
        }
    }

    public function getContratActif(Employe $employe): ?Contrat
    {
        return $this->contratRepo->findContratActif($employe);
    }
}