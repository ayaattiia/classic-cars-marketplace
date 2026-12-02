<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\MarqueRepository;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Marque;
use App\Form\MarqueType;
use App\Repository\VoitureRepository;


final class MarqueController extends AbstractController
{
    #[Route('/marque', name: 'app_marque')]
    public function index(MarqueRepository $repository): Response
    {
        return $this->render('marque/index.html.twig', [
            'marques' => $repository->findAll(),
        ]);
    }

    #[Route('/marque/add', name: 'add_marque')]
    public function addM(Request $request, EntityManagerInterface $em): Response
    {
        $marque = new Marque();

        $form = $this->createForm(MarqueType::class, $marque);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($marque);
            $em->flush();

            return $this->redirectToRoute('app_marque');
        }

        return $this->render('marque/add.html.twig', [
            'form' => $form->createView(),
        ]);
    }



    #[Route('/marque/edit/{id}', name: 'edit_marque')]
public function editAll(Marque $marque, Request $request, EntityManagerInterface $em): Response
{
    $form = $this->createForm(MarqueType::class, $marque);

    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {

        $em->flush();

        return $this->redirectToRoute('app_marque');
    }

    return $this->render('marque/edit.html.twig', [
        'form' => $form->createView(),
    ]);
}




#[Route('/marque/delete/{id}', name: 'delete_marque', methods: ['POST'])]
public function delete(Marque $marque, Request $request, EntityManagerInterface $em): Response
{
    if ($this->isCsrfTokenValid(
        'delete'.$marque->getId(),
        $request->request->get('_token')
    )) {
        if ($marque->getVoitures()->isEmpty()) {
            $em->remove($marque);
            $em->flush();

            $this->addFlash('success', 'Marque supprimée avec succès.');
        } else {
            $this->addFlash('danger', 'Cette marque contient encore des voitures.');
        }
    }

    return $this->redirectToRoute('app_marque');
}
}