<?php

namespace App\DataFixtures;

use App\Entity\Departement;
use App\Entity\Poste;
use App\Entity\Employe;
use App\Entity\Contrat;
use App\Entity\Evaluation;
use App\Entity\Conge;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // ===== DÉPARTEMENTS =====
        $dept1 = new Departement();
        $dept1->setNom('Informatique')->setCode('INFO')->setBudget(5000000);

        $dept2 = new Departement();
        $dept2->setNom('Ressources Humaines')->setCode('RH')->setBudget(3000000);

        $dept3 = new Departement();
        $dept3->setNom('Finance')->setCode('FIN')->setBudget(4000000);

        $manager->persist($dept1);
        $manager->persist($dept2);
        $manager->persist($dept3);

        // ===== POSTES =====
        $poste1 = new Poste();
        $poste1->setIntitule('Développeur Senior')
            ->setNiveauHierarchique(3)
            ->setSalaireMin(400000)
            ->setSalaireMax(800000);

        $poste2 = new Poste();
        $poste2->setIntitule('Développeur Junior')
            ->setNiveauHierarchique(1)
            ->setSalaireMin(200000)
            ->setSalaireMax(400000);

        $poste3 = new Poste();
        $poste3->setIntitule('Chef de Projet')
            ->setNiveauHierarchique(4)
            ->setSalaireMin(600000)
            ->setSalaireMax(1200000);

        $poste4 = new Poste();
        $poste4->setIntitule('Comptable')
            ->setNiveauHierarchique(2)
            ->setSalaireMin(300000)
            ->setSalaireMax(600000);

        $poste5 = new Poste();
        $poste5->setIntitule('Responsable RH')
            ->setNiveauHierarchique(3)
            ->setSalaireMin(400000)
            ->setSalaireMax(700000);

        $manager->persist($poste1);
        $manager->persist($poste2);
        $manager->persist($poste3);
        $manager->persist($poste4);
        $manager->persist($poste5);

        // ===== EMPLOYÉS =====
        $employes = [
            ['EMP001', 'Diallo', 'Mamadou', 'mamadou.diallo@sentech.sn', '1990-05-15', 'M', $dept1, $poste1, 500000, 'CDI'],
            ['EMP002', 'Ndiaye', 'Fatou', 'fatou.ndiaye@sentech.sn', '1992-08-20', 'F', $dept1, $poste2, 300000, 'CDI'],
            ['EMP003', 'Sow', 'Ibrahima', 'ibrahima.sow@sentech.sn', '1988-03-10', 'M', $dept1, $poste3, 900000, 'CDI'],
            ['EMP004', 'Fall', 'Aissatou', 'aissatou.fall@sentech.sn', '1995-11-25', 'F', $dept2, $poste5, 500000, 'CDI'],
            ['EMP005', 'Ba', 'Ousmane', 'ousmane.ba@sentech.sn', '1993-07-14', 'M', $dept2, $poste2, 250000, 'CDD'],
            ['EMP006', 'Diop', 'Mariama', 'mariama.diop@sentech.sn', '1991-02-28', 'F', $dept3, $poste4, 400000, 'CDI'],
            ['EMP007', 'Sarr', 'Cheikh', 'cheikh.sarr@sentech.sn', '1987-09-05', 'M', $dept3, $poste3, 800000, 'CDI'],
            ['EMP008', 'Mbaye', 'Rokhaya', 'rokhaya.mbaye@sentech.sn', '1996-04-18', 'F', $dept1, $poste2, 280000, 'Stage'],
            ['EMP009', 'Gueye', 'Modou', 'modou.gueye@sentech.sn', '1989-12-30', 'M', $dept2, $poste4, 350000, 'CDI'],
            ['EMP010', 'Cisse', 'Aminata', 'aminata.cisse@sentech.sn', '1994-06-22', 'F', $dept3, $poste1, 600000, 'CDI'],
        ];

        foreach ($employes as $index => $data) {
            $employe = new Employe();
            $employe->setMatricule($data[0])
                ->setNom($data[1])
                ->setPrenom($data[2])
                ->setEmail($data[3])
                ->setDateNaissance(new \DateTime($data[4]))
                ->setGenre($data[5])
                ->setDepartement($data[6])
                ->setPoste($data[7]);

            $manager->persist($employe);

            // Contrat pour chaque employé
            $contrat = new Contrat();
            $contrat->setTypeContrat($data[9])
                ->setDateDebut(new \DateTime('-1 year'))
                ->setSalaireBase($data[8])
                ->setPeriodeEssai(false)
                ->setActif(true)
                ->setEmploye($employe);

            if ($data[9] !== 'CDI') {
                $contrat->setDateFin(new \DateTime('+6 months'));
            }

            $manager->persist($contrat);

            // Évaluation pour les 5 premiers employés
            if ($index < 5) {
                $evaluation = new Evaluation();
                $evaluation->setPeriode('2025-S1')
                    ->setNote(rand(10, 20) + 0.0)
                    ->setCommentaire('Bonne performance globale.')
                    ->setDateEvaluation(new \DateTime('-3 months'))
                    ->setEmploye($employe);
                $manager->persist($evaluation);
            }

            // Congé pour les 3 premiers employés
            if ($index < 3) {
                $conge = new Conge();
                $conge->setTypeConge('Annuel')
                    ->setDateDebut(new \DateTime('+1 month'))
                    ->setDateFin(new \DateTime('+20 days +1 month'))
                    ->setStatut('Approuvé')
                    ->setMotif('Congé annuel')
                    ->setEmploye($employe);
                $manager->persist($conge);
            }
        }

        $manager->flush();
    }
}