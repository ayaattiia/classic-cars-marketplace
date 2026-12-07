<?php
namespace App\Controller;

use App\Entity\User;
use App\Entity\Voiture;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
final class ProfileController extends AbstractController
{
    #[Route('/profil', name: 'app_profile', methods: ['GET', 'POST'])]
    public function index(Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $hasher): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');
        $user = $this->getUser();
        if (!$user instanceof User) { throw $this->createAccessDeniedException(); }
        if ($request->isMethod('POST')) {
            if (!$this->isCsrfTokenValid('profil', $request->request->getString('_token'))) { throw $this->createAccessDeniedException(); }
            $email = trim($request->request->getString('email'));
            $current = $request->request->getString('current');
            $password = $request->request->getString('password');
            $confirmation = $request->request->getString('confirmation');
            $other = $em->getRepository(User::class)->findOneBy(['email' => $email]);
            if (!$hasher->isPasswordValid($user, $current)) {
                $this->addFlash('danger', 'Mot de passe actuel incorrect.');
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 180 || ($other && $other->getId() !== $user->getId())) {
                $this->addFlash('danger', 'Adresse email invalide ou déjà utilisée.');
            } elseif ($password !== $confirmation || ($password !== '' && (strlen($password) < 8 || strlen($password) > 4096))) {
                $this->addFlash('danger', 'Le nouveau mot de passe doit contenir au moins 8 caractères et être confirmé.');
            } else {
                $user->setEmail($email);
                if ($password !== '') { $user->setPassword($hasher->hashPassword($user, $password)); }
                try { $em->flush(); } catch (UniqueConstraintViolationException) {
                    $this->addFlash('danger', 'Cette adresse email est déjà utilisée.');
                    return $this->redirectToRoute('app_login');
                }
                $this->addFlash('success', 'Profil enregistré. Reconnectez-vous si nécessaire.');
            }
            return $this->redirectToRoute('app_profile');
        }
        return $this->render('profile/index.html.twig');
    }
}
