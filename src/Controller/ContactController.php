<?php
namespace App\Controller;

use App\Entity\User;
use App\Entity\Voiture;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\ContactMessage;
final class ContactController extends AbstractController
{
    #[Route('/contact', name: 'app_contact', methods: ['GET', 'POST'])]
    public function index(Request $request, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST')) {
            if (!$this->isCsrfTokenValid('contact', $request->request->getString('_token'))) { throw $this->createAccessDeniedException(); }
            $nom = trim($request->request->getString('nom'));
            $email = trim($request->request->getString('email'));
            $sujet = trim($request->request->getString('sujet'));
            $message = trim($request->request->getString('message'));
            if ($nom === '' || mb_strlen($nom) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 180 || $sujet === '' || mb_strlen($sujet) > 150 || $message === '' || mb_strlen($message) > 5000) {
                $this->addFlash('danger', 'Vérifiez les champs du formulaire.');
            } else {
                $em->persist(new ContactMessage($nom, $email, $sujet, $message)); $em->flush();
                $this->addFlash('success', 'Message enregistré.');
            }
            return $this->redirectToRoute('app_contact');
        }
        return $this->render('contact/index.html.twig');
    }

    #[Route('/admin/messages', name: 'app_admin_messages', methods: ['GET'])]
    public function admin(EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        return $this->render('contact/admin.html.twig', ['messages' => $em->getRepository(ContactMessage::class)->findBy([], ['id' => 'DESC'])]);
    }

    #[Route('/admin/messages/{id}/lu', name: 'app_message_read', methods: ['POST'])]
    public function read(ContactMessage $message, Request $request, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        if (!$this->isCsrfTokenValid('message'.$message->getId(), $request->request->getString('_token'))) { throw $this->createAccessDeniedException(); }
        $message->setStatut('lu'); $em->flush();
        return $this->redirectToRoute('app_admin_messages');
    }
}
