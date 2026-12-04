<?php

namespace App\Controller;

use App\Entity\Voiture;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DetailController extends AbstractController
{
    #[Route('/voiture/details/{id}', name: 'app_detail', methods: ['GET'])]
    public function index(Voiture $voiture): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        return $this->render('detail/index.html.twig', [
            'voiture' => $voiture,
        ]);
    }
}