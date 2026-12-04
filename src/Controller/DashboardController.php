<?php

namespace App\Controller;

use App\Repository\MarqueRepository;
use App\Repository\VoitureRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DashboardController extends AbstractController
{
    #[Route('/admin/dashboard', name: 'app_dashboard')]
    public function index(
        MarqueRepository $marqueRepository,
        VoitureRepository $voitureRepository,
        UserRepository $userRepository
    ): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $nbMarques = $marqueRepository->count([]);

        $nbVoitures = $voitureRepository->count([]);

        $nbUsers = $userRepository->count([]);

        $marques = $marqueRepository->findAll();

        $statistiques = [];

        foreach ($marques as $marque) {

            $statistiques[] = [
                'nom' => $marque->getNomMarque(),

                'nombre' => $voitureRepository->count([
                    'marque' => $marque
                ])
            ];
        }

        $dernieresVoitures = $voitureRepository->findBy(
            [],
            ['id' => 'DESC'],
            5
        );

        return $this->render('dashboard/index.html.twig', [
            'nbMarques' => $nbMarques,
            'nbVoitures' => $nbVoitures,
            'nbUsers' => $nbUsers,
            'statistiques' => $statistiques,
            'dernieresVoitures' => $dernieresVoitures
        ]);
    }
}