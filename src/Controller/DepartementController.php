<?php

namespace App\Controller;

use App\Entity\Departement;
use App\Repository\DepartementRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/departement')]
class DepartementController extends AbstractController
{
    #[Route('/', name: 'departement_index')]
    public function index(DepartementRepository $repo): Response
    {
        return $this->render('departement/index.html.twig', [
            'departements' => $repo->findAllOrderedByNom(),
        ]);
    }

    #[Route('/create', name: 'departement_create', methods: ['GET', 'POST'])]
    public function create(Request $request, EntityManagerInterface $em): Response
    {
        $departement = new Departement();

        if ($request->isMethod('POST')) {
            $departement->setNom($request->request->get('nom'));
            $departement->setCode($request->request->get('code'));
            $departement->setBudget((float) $request->request->get('budget'));

            $em->persist($departement);
            $em->flush();

            $this->addFlash('success', 'Département créé avec succès.');
            return $this->redirectToRoute('departement_index');
        }

        return $this->render('departement/create.html.twig');
    }

    #[Route('/edit/{id}', name: 'departement_edit', methods: ['GET', 'POST'])]
    public function edit(int $id, Request $request, DepartementRepository $repo, EntityManagerInterface $em): Response
    {
        $departement = $repo->find($id);
        if (!$departement) {
            $this->addFlash('error', 'Département introuvable.');
            return $this->redirectToRoute('departement_index');
        }

        if ($request->isMethod('POST')) {
            $departement->setNom($request->request->get('nom'));
            $departement->setCode($request->request->get('code'));
            $departement->setBudget((float) $request->request->get('budget'));
            $em->flush();

            $this->addFlash('success', 'Département modifié avec succès.');
            return $this->redirectToRoute('departement_index');
        }

        return $this->render('departement/edit.html.twig', [
            'departement' => $departement,
        ]);
    }

    #[Route('/delete/{id}', name: 'departement_delete', methods: ['POST'])]
    public function delete(int $id, DepartementRepository $repo, EntityManagerInterface $em): Response
    {
        $departement = $repo->find($id);
        if ($departement) {
            $em->remove($departement);
            $em->flush();
            $this->addFlash('success', 'Département supprimé.');
        }
        return $this->redirectToRoute('departement_index');
    }
}