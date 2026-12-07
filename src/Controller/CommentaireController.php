<?php
namespace App\Controller;

use App\Entity\User;
use App\Entity\Voiture;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Commentaire;
use App\Entity\Historique;
final class CommentaireController extends AbstractController
{
    #[Route('/voiture/{id}/avis', name: 'app_commentaires', methods: ['GET', 'POST'])]
    public function index(Voiture $voiture, Request $request, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');
        $user = $this->getUser();
        if (!$user instanceof User) { throw $this->createAccessDeniedException(); }
        if ($request->isMethod('POST')) {
            if (!$this->isCsrfTokenValid('avis'.$voiture->getId(), $request->request->getString('_token'))) { throw $this->createAccessDeniedException(); }
            $note = $request->request->getInt('note');
            $contenu = trim($request->request->getString('contenu'));
            if ($note < 1 || $note > 5 || $contenu === '' || mb_strlen($contenu) > 1000) {
                $this->addFlash('danger', 'Note de 1 à 5 et commentaire de 1 à 1000 caractères requis.');
            } else {
                $em->persist(new Commentaire($user, $voiture, $note, $contenu));
                $em->flush();
                $this->addFlash('success', 'Avis publié.');
            }
            return $this->redirectToRoute('app_commentaires', ['id' => $voiture->getId()]);
        }
        return $this->render('commentaire/index.html.twig', ['voiture' => $voiture, 'avis' => $em->getRepository(Commentaire::class)->findBy(['voiture' => $voiture], ['id' => 'DESC'])]);
    }

    #[Route('/avis/{id}/supprimer', name: 'app_commentaire_delete', methods: ['POST'])]
    public function delete(Commentaire $commentaire, Request $request, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');
        $actor = $this->getUser();
        if (!$actor instanceof User || (!$this->isGranted('ROLE_ADMIN') && $actor->getId() !== $commentaire->getUser()->getId())) { throw $this->createAccessDeniedException(); }
        if (!$this->isCsrfTokenValid('avis_delete'.$commentaire->getId(), $request->request->getString('_token'))) { throw $this->createAccessDeniedException(); }
        $id = $commentaire->getVoiture()->getId();
        if ($this->isGranted('ROLE_ADMIN')) { $em->persist(new Historique($actor->getUserIdentifier(), 'SUPPRESSION', 'Avis #'.$commentaire->getId())); }
        $em->remove($commentaire); $em->flush();
        return $this->redirectToRoute('app_commentaires', ['id' => $id]);
    }
}
