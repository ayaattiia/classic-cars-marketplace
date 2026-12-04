<?php

namespace App\Controller;

use App\Entity\User;
use App\Entity\Voiture;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class FavorisController extends AbstractController
{
    // Afficher les favoris de l'utilisateur

    #[Route('/favoris', name: 'app_favoris', methods: ['GET'])]
    public function index(): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $user = $this->getUser();

        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();
        }

        return $this->render('favoris/index.html.twig', [
            'voitures' => $user->getFavoris(),
        ]);
    }


    // Ajouter ou retirer une voiture des favoris

    #[Route('/favoris/toggle/{id}', name: 'toggle_favori', methods: ['POST'])]
    public function toggle(
        Voiture $voiture,
        Request $request,
        EntityManagerInterface $em
    ): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $user = $this->getUser();

        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();
        }

        if (!$this->isCsrfTokenValid(
            'favori' . $voiture->getId(),
            $request->request->get('_token')
        )) {
            throw $this->createAccessDeniedException(
                'Jeton CSRF invalide.'
            );
        }

        $favoris = $user->getFavoris();

        if ($favoris->contains($voiture)) {

            $favoris->removeElement($voiture);

            $this->addFlash(
                'success',
                'Voiture retirée de vos favoris.'
            );

        } else {

            $favoris->add($voiture);

            $this->addFlash(
                'success',
                'Voiture ajoutée à vos favoris.'
            );

        }

        $em->flush();

        // Retourner vers la page précédente

        $retour = $request->request->get('retour');

        if ($retour === 'detail') {

            return $this->redirectToRoute('app_detail', [
                'id' => $voiture->getId()
            ]);

        }

        if ($retour === 'favoris') {

            return $this->redirectToRoute('app_favoris');

        }

        return $this->redirectToRoute('app_voiture');
    }
}
