<?php

namespace App\Controller;

use App\Repository\VoitureRepository;
use App\Repository\MarqueRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class SearchController extends AbstractController
{
    #[Route('/recherche', name: 'app_search', methods: ['GET'])]
    public function index(
        Request $request,
        VoitureRepository $voitureRepository,
        MarqueRepository $marqueRepository
    ): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $recherche = trim($request->query->get('q', ''));

        $marque = (int) $request->query->get('marque', 0);

        $puissance = (int) $request->query->get('puissance', 0);

        $tri = $request->query->get('tri', 'recent');

        $voitures = $voitureRepository->rechercher(
            $recherche,
            $marque > 0 ? $marque : null,
            $puissance > 0 ? $puissance : null,
            $tri
        );

        return $this->render('voiture/index.html.twig', [
            'voitures' => $voitures,
            'marques' => $marqueRepository->findAll(),
            'recherche' => $recherche,
            'marqueSelectionnee' => $marque,
            'puissanceMin' => $puissance,
            'tri' => $tri,
        ]);
    }
}