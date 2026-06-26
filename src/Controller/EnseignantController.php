<?php
namespace App\Controller;

use App\Repository\SoutenanceRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class EnseignantController extends AbstractController
{
    #[Route('/enseignant', name: 'app_enseignant_dashboard')]
    public function index(SoutenanceRepository $soutenanceRepository): Response
    {
        $user = $this->getUser();
        $enseignant = $user?->getEnseignant();

        if (!$enseignant) {
            return $this->render('enseignant/index.html.twig', [
                'soutenances' => [],
                'sansFiche' => true,
            ]);
        }

        $soutenances = $soutenanceRepository->createQueryBuilder('s')
            ->where('s.president = :enseignant')
            ->orWhere('s.rapporteur = :enseignant')
            ->orWhere('s.examinateur = :enseignant')
            ->setParameter('enseignant', $enseignant)
            ->orderBy('s.date', 'ASC')
            ->getQuery()
            ->getResult();

        return $this->render('enseignant/index.html.twig', [
            'soutenances' => $soutenances,
            'sansFiche' => false,
        ]);
    }
}