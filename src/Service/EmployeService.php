<?php

namespace App\Service;

use App\Entity\Employe;
use App\Entity\Contrat;
use App\Entity\Evaluation;
use App\Entity\Conge;
use App\Entity\Departement;
use App\Model\ServiceResult;
use App\Repository\EmployeRepository;
use App\Repository\ContratRepository;
use App\Repository\CongeRepository;
use App\Repository\DepartementRepository;
use Doctrine\ORM\EntityManagerInterface;

class EmployeService{
    public function __construct(
        private EntityManagerInterface $em,
        private EmployeRepository $employeRepo,
        private ContratRepository $contratRepo,
        private CongeRepository $congeRepo,
        private DepartementRepository $departementRepo,
    ) {}

    // RG05 : Employé doit avoir au moins 18 ans
    private function verifierAge(Employe $employe): bool
    {
        $dateNaissance = $employe->getDateNaissance();
        $age = (new \DateTime())->diff($dateNaissance)->y;
        return $age >= 18;
    }

    // RG01 : Un seul contrat actif à la fois
    private function verifierContratUnique(Employe $employe): bool
    {
        $contratActif = $this->contratRepo->findContratActif($employe);
        return $contratActif === null;
    }

    // RG02 : Salaire entre min et max du poste
    private function verifierSalairePoste(Employe $employe, Contrat $contrat): bool
    {
        $poste = $employe->getPoste();
        if (!$poste) return false;
        return $contrat->getSalaireBase() >= $poste->getSalaireMin()
            && $contrat->getSalaireBase() <= $poste->getSalaireMax();
    }

    // RG07 : Budget département non dépassé
    private function verifierBudgetDepartement(Employe $employe, float $salaire): bool
    {
        $departement = $employe->getDepartement();
        if (!$departement) return false;

        $employes = $this->employeRepo->findByDepartement($departement->getId());
        $totalSalaires = 0;

        foreach ($employes as $emp) {
            $contrat = $this->contratRepo->findContratActif($emp);
            if ($contrat && $emp->getId() !== $employe->getId()) {
                $totalSalaires += $contrat->getSalaireBase();
            }
        }

        return ($totalSalaires + $salaire) <= $departement->getBudget();
    }

    // RG04 : Max 30 jours de congés annuels
    private function verifierCongesAnnuels(Employe $employe, Conge $conge): bool
    {
        if ($conge->getTypeConge() !== 'Annuel') return true;

        $annee = (int) $conge->getDateDebut()->format('Y');
        $totalJours = $this->congeRepo->getTotalJoursCongeAnnuel($employe, $annee);
        $nouveauxJours = $conge->getDateDebut()->diff($conge->getDateFin())->days;

        return ($totalJours + $nouveauxJours) <= 30;
    }

    // RG06 : Évaluation après 6 mois d'ancienneté
    private function verifierAnciennete(Employe $employe): bool
    {
        $contrats = $employe->getContrats();
        if ($contrats->isEmpty()) return false;

        $premierContrat = $contrats->first();
        $mois = (new \DateTime())->diff($premierContrat->getDateDebut())->m
            + ((new \DateTime())->diff($premierContrat->getDateDebut())->y * 12);

        return $mois >= 6;
    }

    public function creerEmploye(Employe $employe): ServiceResult
    {
        try {
            // RG05
            if (!$this->verifierAge($employe)) {
                return ServiceResult::fail('RG05 : L\'employé doit avoir au moins 18 ans.');
            }

            $this->em->persist($employe);
            $this->em->flush();

            return ServiceResult::ok($employe);
        } catch (\Exception $e) {
            return ServiceResult::fail('Erreur lors de la création : ' . $e->getMessage());
        }
    }

    public function modifierEmploye(Employe $employe): ServiceResult
    {
        try {
            if (!$this->verifierAge($employe)) {
                return ServiceResult::fail('RG05 : L\'employé doit avoir au moins 18 ans.');
            }

            $this->em->flush();
            return ServiceResult::ok($employe);
        } catch (\Exception $e) {
            return ServiceResult::fail('Erreur lors de la modification : ' . $e->getMessage());
        }
    }

    public function supprimerEmploye(int $id): ServiceResult
    {
        try {
            $employe = $this->employeRepo->find($id);
            if (!$employe) {
                return ServiceResult::fail('Employé introuvable.');
            }

            // RG03 : Pas de suppression si CDI actif
            $contratActif = $this->contratRepo->findContratActif($employe);
            if ($contratActif && $contratActif->getTypeContrat() === 'CDI') {
                return ServiceResult::fail('RG03 : Impossible de supprimer un employé avec un CDI actif.');
            }

            // RG03 : Pas de suppression si congés en attente
            $congesEnAttente = $this->congeRepo->findCongesEnAttente($employe);
            if (count($congesEnAttente) > 0) {
                return ServiceResult::fail('RG03 : Impossible de supprimer un employé avec des congés en attente.');
            }

            $this->em->remove($employe);
            $this->em->flush();

            return ServiceResult::ok();
        } catch (\Exception $e) {
            return ServiceResult::fail('Erreur lors de la suppression : ' . $e->getMessage());
        }
    }

    public function ajouterContrat(Employe $employe, Contrat $contrat): ServiceResult
    {
        try {
            // RG01
            if (!$this->verifierContratUnique($employe)) {
                return ServiceResult::fail('RG01 : L\'employé a déjà un contrat actif.');
            }

            // RG02
            if (!$this->verifierSalairePoste($employe, $contrat)) {
                return ServiceResult::fail('RG02 : Le salaire doit être compris entre le min et max du poste.');
            }

            // RG07
            if (!$this->verifierBudgetDepartement($employe, $contrat->getSalaireBase())) {
                return ServiceResult::fail('RG07 : Le budget du département serait dépassé.');
            }

            $contrat->setEmploye($employe);
            $contrat->setActif(true);

            $this->em->persist($contrat);
            $this->em->flush();

            return ServiceResult::ok($contrat);
        } catch (\Exception $e) {
            return ServiceResult::fail('Erreur lors de l\'ajout du contrat : ' . $e->getMessage());
        }
    }

    public function ajouterEvaluation(Employe $employe, Evaluation $evaluation): ServiceResult
    {
        try {
            // RG06
            if (!$this->verifierAnciennete($employe)) {
                return ServiceResult::fail('RG06 : L\'employé doit avoir au moins 6 mois d\'ancienneté.');
            }

            $evaluation->setEmploye($employe);
            $this->em->persist($evaluation);
            $this->em->flush();

            return ServiceResult::ok($evaluation);
        } catch (\Exception $e) {
            return ServiceResult::fail('Erreur lors de l\'ajout de l\'évaluation : ' . $e->getMessage());
        }
    }

    public function ajouterConge(Employe $employe, Conge $conge): ServiceResult
    {
        try {
            // RG04
            if (!$this->verifierCongesAnnuels($employe, $conge)) {
                return ServiceResult::fail('RG04 : La durée totale des congés annuels ne peut dépasser 30 jours.');
            }

            $conge->setEmploye($employe);
            $this->em->persist($conge);
            $this->em->flush();

            return ServiceResult::ok($conge);
        } catch (\Exception $e) {
            return ServiceResult::fail('Erreur lors de l\'ajout du congé : ' . $e->getMessage());
        }
    }

    public function transfererEmploye(Employe $employe, int $nouveauDepartementId, Contrat $nouveauContrat): ServiceResult
    {
        try {
            $this->em->beginTransaction();

            // Clôturer l'ancien contrat
            $ancienContrat = $this->contratRepo->findContratActif($employe);
            if ($ancienContrat) {
                $ancienContrat->setActif(false);
                $ancienContrat->setDateFin(new \DateTime());
            }

            // Changer le département
            $nouveauDept = $this->departementRepo->find($nouveauDepartementId);
            if (!$nouveauDept) {
                $this->em->rollback();
                return ServiceResult::fail('Département introuvable.');
            }

            $employe->setDepartement($nouveauDept);

            // RG07 : Vérifier budget nouveau département
            if (!$this->verifierBudgetDepartement($employe, $nouveauContrat->getSalaireBase())) {
                $this->em->rollback();
                return ServiceResult::fail('RG07 : Le budget du nouveau département serait dépassé.');
            }

            // Créer le nouveau contrat
            $nouveauContrat->setEmploye($employe);
            $nouveauContrat->setActif(true);
            $this->em->persist($nouveauContrat);

            $this->em->flush();
            $this->em->commit();

            return ServiceResult::ok($employe);
        } catch (\Exception $e) {
            $this->em->rollback();
            return ServiceResult::fail('Erreur lors du transfert : ' . $e->getMessage());
        }
    }
}