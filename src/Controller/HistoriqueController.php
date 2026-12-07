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
final class HistoriqueController extends AbstractController
{
    #[Route('/admin/historique', name: 'app_historique', methods: ['GET'])]
    public function index(EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        return $this->render('historique/index.html.twig', ['logs' => $em->getRepository(Historique::class)->findBy([], ['id' => 'DESC'], 200)]);
    }
}
