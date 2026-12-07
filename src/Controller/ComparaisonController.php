<?php
namespace App\Controller;

use App\Entity\User;
use App\Entity\Voiture;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\VoitureRepository;
final class ComparaisonController extends AbstractController
{
    #[Route('/comparaison', name: 'app_comparaison', methods: ['GET'])]
    public function index(Request $request, VoitureRepository $repo): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');
        $a = $request->query->getInt('a', 0);
        $b = $request->query->getInt('b', 0);
        return $this->render('comparaison/index.html.twig', [
            'voitures' => $repo->findBy([], ['nomVoiture' => 'ASC']),
            'a' => $a, 'b' => $b,
            'premiere' => $a > 0 ? $repo->find($a) : null,
            'seconde' => $b > 0 && $a !== $b ? $repo->find($b) : null,
        ]);
    }
}
