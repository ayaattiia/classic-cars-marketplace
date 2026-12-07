<?php
namespace App\Controller;

use App\Entity\User;
use App\Entity\Voiture;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Reservation;
use App\Entity\Historique;
final class ReservationController extends AbstractController
{
    #[Route('/reservations', name: 'app_reservations', methods: ['GET'])]
    public function index(EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');
        return $this->render('reservation/index.html.twig', ['reservations' => $em->getRepository(Reservation::class)->findBy(['user' => $this->getUser()], ['id' => 'DESC'])]);
    }

    #[Route('/reservation/{id}', name: 'app_reservation_add', methods: ['GET', 'POST'])]
    public function add(Voiture $voiture, Request $request, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');
        $user = $this->getUser();
        if (!$user instanceof User) { throw $this->createAccessDeniedException(); }
        if ($request->isMethod('POST')) {
            if (!$this->isCsrfTokenValid('reservation'.$voiture->getId(), $request->request->getString('_token'))) { throw $this->createAccessDeniedException(); }
            $raw = $request->request->getString('date');
            $zone = new \DateTimeZone('Africa/Tunis');
            $date = \DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $raw, $zone);
            $type = $request->request->getString('type');
            if (!$date || $date->format('Y-m-d\TH:i') !== $raw || $date <= new \DateTimeImmutable('now', $zone) || !in_array($type, ['visite', 'essai'], true)) {
                $this->addFlash('danger', 'Choisissez une date future et un type valide.');
            } else {
                $em->persist(new Reservation($user, $voiture, $voiture->getNomVoiture(), $date, $type));
                $em->flush();
                $this->addFlash('success', 'Demande envoyée. En attente de validation.');
                return $this->redirectToRoute('app_reservations');
            }
        }
        return $this->render('reservation/add.html.twig', ['voiture' => $voiture]);
    }

    #[Route('/admin/reservations', name: 'app_admin_reservations', methods: ['GET'])]
    public function admin(EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        return $this->render('reservation/admin.html.twig', ['reservations' => $em->getRepository(Reservation::class)->findBy([], ['id' => 'DESC'])]);
    }

    #[Route('/admin/reservations/{id}/statut', name: 'app_reservation_statut', methods: ['POST'])]
    public function statut(Reservation $reservation, Request $request, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        if (!$this->isCsrfTokenValid('reservation_statut'.$reservation->getId(), $request->request->getString('_token'))) { throw $this->createAccessDeniedException(); }
        $statut = $request->request->getString('statut');
        if (!in_array($statut, ['acceptee', 'refusee'], true) || $reservation->getStatut() !== 'en_attente') { throw $this->createAccessDeniedException(); }
        if ($statut === 'acceptee' && (!$reservation->getVoiture() || $reservation->getDateVisite()->format('Y-m-d H:i:s') <= (new \DateTimeImmutable('now', new \DateTimeZone('Africa/Tunis')))->format('Y-m-d H:i:s'))) {
            $this->addFlash('danger', 'Voiture indisponible ou date passée.');
        } else {
            $reservation->setStatut($statut);
            $em->persist(new Historique($this->getUser()->getUserIdentifier(), 'RESERVATION', '#'.$reservation->getId().' : '.$statut));
            $em->flush();
        }
        return $this->redirectToRoute('app_admin_reservations');
    }

    #[Route('/reservations/{id}/annuler', name: 'app_reservation_cancel', methods: ['POST'])]
    public function cancel(Reservation $reservation, Request $request, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');
        $actor = $this->getUser();
        if (!$actor instanceof User || $reservation->getUser()->getId() !== $actor->getId() || !$this->isCsrfTokenValid('annuler'.$reservation->getId(), $request->request->getString('_token'))) { throw $this->createAccessDeniedException(); }
        if (in_array($reservation->getStatut(), ['en_attente', 'acceptee'], true)) { $reservation->setStatut('annulee'); $em->flush(); }
        return $this->redirectToRoute('app_reservations');
    }
}
