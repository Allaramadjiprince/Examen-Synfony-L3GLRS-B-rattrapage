<?php

namespace App\Controller;

use App\Entity\Employe;
use App\Entity\Contrat;
use App\Entity\Evaluation;
use App\Entity\Conge;
use App\Form\EmployeType;
use App\Form\ContratType;
use App\Form\EvaluationType;
use App\Form\CongeType;
use App\Repository\EmployeRepository;
use App\Repository\ContratRepository;
use App\Service\EmployeService;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/employe')]
class EmployeController extends AbstractController
{
    public function __construct(
        private EmployeService $employeService,
    ) {}

    #[Route('/', name: 'employe_index')]
    public function index(
        Request $request,
        EmployeRepository $employeRepo,
        ContratRepository $contratRepo,
        PaginatorInterface $paginator
    ): Response {
        $query = $request->query->get('q', '');

        if ($query) {
            $employes = $employeRepo->searchByNomOrMatricule($query);
        } else {
            $employes = $employeRepo->findAll();
        }

        $pagination = $paginator->paginate(
            $employes,
            $request->query->getInt('page', 1),
            10
        );

        // Récupérer le contrat actif pour chaque employé
        $contratsActifs = [];
        foreach ($employes as $employe) {
            $contratsActifs[$employe->getId()] = $contratRepo->findContratActif($employe);
        }

        return $this->render('employe/index.html.twig', [
            'pagination' => $pagination,
            'contratsActifs' => $contratsActifs,
            'query' => $query,
        ]);
    }

    #[Route('/create', name: 'employe_create', methods: ['GET', 'POST'])]
    public function create(Request $request): Response
    {
        $employe = new Employe();
        $form = $this->createForm(EmployeType::class, $employe);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $result = $this->employeService->creerEmploye($employe);

            if ($result->isSuccess()) {
                $this->addFlash('success', 'Employé créé avec succès.');
                return $this->redirectToRoute('employe_index');
            }

            $this->addFlash('error', $result->getErrorMessage());
        }

        return $this->render('employe/create.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/edit/{id}', name: 'employe_edit', methods: ['GET', 'POST'])]
    public function edit(int $id, Request $request, EmployeRepository $repo): Response
    {
        $employe = $repo->find($id);
        if (!$employe) {
            $this->addFlash('error', 'Employé introuvable.');
            return $this->redirectToRoute('employe_index');
        }

        $form = $this->createForm(EmployeType::class, $employe);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $result = $this->employeService->modifierEmploye($employe);

            if ($result->isSuccess()) {
                $this->addFlash('success', 'Employé modifié avec succès.');
                return $this->redirectToRoute('employe_index');
            }

            $this->addFlash('error', $result->getErrorMessage());
        }

        return $this->render('employe/edit.html.twig', [
            'form' => $form->createView(),
            'employe' => $employe,
        ]);
    }

    #[Route('/details/{id}', name: 'employe_details')]
    public function details(int $id, EmployeRepository $repo, ContratRepository $contratRepo): Response
    {
        $employe = $repo->find($id);
        if (!$employe) {
            $this->addFlash('error', 'Employé introuvable.');
            return $this->redirectToRoute('employe_index');
        }

        return $this->render('employe/details.html.twig', [
            'employe' => $employe,
            'contratActif' => $contratRepo->findContratActif($employe),
        ]);
    }

    #[Route('/delete/{id}', name: 'employe_delete', methods: ['POST'])]
    public function delete(int $id): Response
    {
        $result = $this->employeService->supprimerEmploye($id);

        if ($result->isSuccess()) {
            $this->addFlash('success', 'Employé supprimé avec succès.');
        } else {
            $this->addFlash('error', $result->getErrorMessage());
        }

        return $this->redirectToRoute('employe_index');
    }

    #[Route('/{id}/contrat', name: 'employe_ajouter_contrat', methods: ['GET', 'POST'])]
    public function ajouterContrat(int $id, Request $request, EmployeRepository $repo): Response
    {
        $employe = $repo->find($id);
        if (!$employe) {
            $this->addFlash('error', 'Employé introuvable.');
            return $this->redirectToRoute('employe_index');
        }

        $contrat = new Contrat();
        $form = $this->createForm(ContratType::class, $contrat);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $result = $this->employeService->ajouterContrat($employe, $contrat);

            if ($result->isSuccess()) {
                $this->addFlash('success', 'Contrat ajouté avec succès.');
                return $this->redirectToRoute('employe_details', ['id' => $id]);
            }

            $this->addFlash('error', $result->getErrorMessage());
        }

        return $this->render('contrat/ajouter.html.twig', [
            'form' => $form->createView(),
            'employe' => $employe,
        ]);
    }

    #[Route('/{id}/evaluation', name: 'employe_ajouter_evaluation', methods: ['GET', 'POST'])]
    public function ajouterEvaluation(int $id, Request $request, EmployeRepository $repo): Response
    {
        $employe = $repo->find($id);
        if (!$employe) {
            $this->addFlash('error', 'Employé introuvable.');
            return $this->redirectToRoute('employe_index');
        }

        $evaluation = new Evaluation();
        $form = $this->createForm(EvaluationType::class, $evaluation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $result = $this->employeService->ajouterEvaluation($employe, $evaluation);

            if ($result->isSuccess()) {
                $this->addFlash('success', 'Évaluation ajoutée avec succès.');
                return $this->redirectToRoute('employe_details', ['id' => $id]);
            }

            $this->addFlash('error', $result->getErrorMessage());
        }

        return $this->render('evaluation/ajouter.html.twig', [
            'form' => $form->createView(),
            'employe' => $employe,
        ]);
    }

    #[Route('/{id}/conge', name: 'employe_ajouter_conge', methods: ['GET', 'POST'])]
    public function ajouterConge(int $id, Request $request, EmployeRepository $repo): Response
    {
        $employe = $repo->find($id);
        if (!$employe) {
            $this->addFlash('error', 'Employé introuvable.');
            return $this->redirectToRoute('employe_index');
        }

        $conge = new Conge();
        $form = $this->createForm(CongeType::class, $conge);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $result = $this->employeService->ajouterConge($employe, $conge);

            if ($result->isSuccess()) {
                $this->addFlash('success', 'Congé ajouté avec succès.');
                return $this->redirectToRoute('employe_details', ['id' => $id]);
            }

            $this->addFlash('error', $result->getErrorMessage());
        }

        return $this->render('conge/ajouter.html.twig', [
            'form' => $form->createView(),
            'employe' => $employe,
        ]);
    }
}