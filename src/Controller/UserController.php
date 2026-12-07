<?php
namespace App\Controller;

use App\Entity\User;
use App\Entity\Voiture;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Historique;
final class UserController extends AbstractController
{
    #[Route('/admin/utilisateurs', name: 'app_users', methods: ['GET'])]
    public function index(EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        return $this->render('user/index.html.twig', ['utilisateurs' => $em->getRepository(User::class)->findBy([], ['id' => 'DESC'])]);
    }

    #[Route('/admin/utilisateurs/{id}/role', name: 'app_user_role', methods: ['POST'])]
    public function role(User $user, Request $request, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        if (!$this->isCsrfTokenValid('role'.$user->getId(), $request->request->getString('_token'))) { throw $this->createAccessDeniedException(); }
        $actor = $this->getUser();
        if (!$actor instanceof User || $actor->getId() === $user->getId()) { throw $this->createAccessDeniedException('Vous ne pouvez pas modifier votre propre rôle.'); }
        $role = $request->request->getString('role');
        if (!in_array($role, ['ROLE_USER', 'ROLE_ADMIN'], true)) { throw $this->createNotFoundException(); }
        $user->setRoles([$role]);
        $em->persist(new Historique($actor->getUserIdentifier(), 'ROLE', 'Compte #'.$user->getId().' : '.$role));
        $em->flush();
        $this->addFlash('success', 'Rôle modifié.');
        return $this->redirectToRoute('app_users');
    }
}
