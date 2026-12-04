<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\VoitureRepository;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Voiture;
use App\Form\VoitureType;
use App\Repository\MarqueRepository;

final class VoitureController extends AbstractController
{
#[Route('/voiture', name: 'app_voiture')]
public function show(
    VoitureRepository $repository,
    MarqueRepository $marqueRepository
): Response
{
    $this->denyAccessUnlessGranted('ROLE_USER');

    return $this->render('voiture/index.html.twig', [
        'voitures' => $repository->findBy([], ['id' => 'DESC']),
        'marques' => $marqueRepository->findAll(),
        'recherche' => '',
        'marqueSelectionnee' => 0,
        'puissanceMin' => 0,
        'tri' => 'recent',
    ]);
}

    #[Route('/voiture/add', name: 'add_voiture')]
    public function Ajouter(Request $request, EntityManagerInterface $em): Response
    {
        $voiture = new Voiture();

        $form = $this->createForm(VoitureType::class, $voiture);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $em->persist($voiture);
            $em->flush();

            $this->addFlash('success', 'Voiture ajoutée avec succès.');

            return $this->redirectToRoute('app_voiture');
        }

        return $this->render('voiture/add.html.twig', [
            'form' => $form->createView(),
        ]);
    }


    #[Route('/voiture/edit/{id}', name: 'edit_voiture')]
public function editAll(Voiture $voiture, Request $request, EntityManagerInterface $em): Response
{
    $form = $this->createForm(VoitureType::class, $voiture);

    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {

        $em->flush();

        $this->addFlash('success', 'Voiture modifiée avec succès.');

        return $this->redirectToRoute('app_voiture');
    }

    return $this->render('voiture/edit.html.twig', [
        'form' => $form->createView(),
    ]);
}

#[Route('/voiture/delete/{id}', name: 'delete_voiture', methods: ['POST'])]
public function delete(
    int $id,
    VoitureRepository $repository,
    Request $request,
    EntityManagerInterface $em
): Response
{
    $this->denyAccessUnlessGranted('ROLE_ADMIN');

    $voiture = $repository->find($id);

    if (!$voiture) {
        $this->addFlash('danger', 'Cette voiture n existe plus.');

        return $this->redirectToRoute('app_voiture');
    }

    if ($this->isCsrfTokenValid(
        'delete'.$voiture->getId(),
        $request->request->get('_token')
    )) {
        $em->remove($voiture);
        $em->flush();

        $this->addFlash('success', 'Voiture supprimée avec succès.');
    } else {
        $this->addFlash('danger', 'Requête de suppression invalide.');
    }

    return $this->redirectToRoute('app_voiture');
}
}