<?php

namespace App\Controller;

use App\Repository\EmployeRepository;
use App\Repository\DepartementRepository;
use App\Repository\ContratRepository;
use App\Repository\CongeRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class DashboardController extends AbstractController
{
    #[Route('/', name: 'dashboard')]
    public function index(
        EmployeRepository $employeRepo,
        DepartementRepository $deptRepo,
        ContratRepository $contratRepo,
        CongeRepository $congeRepo,
    ): Response {
        return $this->render('dashboard/index.html.twig', [
            'totalEmployes' => count($employeRepo->findAll()),
            'totalDepartements' => count($deptRepo->findAll()),
            'totalContrats' => count($contratRepo->findAll()),
            'congesEnAttente' => count($congeRepo->findBy(['statut' => 'En attente'])),
        ]);
    }
}