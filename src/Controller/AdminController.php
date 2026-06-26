<?php
namespace App\Controller;

use App\Entity\User;
use App\Form\UserCreationType;
use App\Form\UserEditType;
use App\Repository\EnseignantRepository;
use App\Repository\EtudiantRepository;
use App\Repository\SalleRepository;
use App\Repository\SoutenanceRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

final class AdminController extends AbstractController
{
    #[Route('/admin', name: 'app_admin_dashboard')]
    public function index(
        EtudiantRepository $etudiantRepository,
        EnseignantRepository $enseignantRepository,
        SalleRepository $salleRepository,
        SoutenanceRepository $soutenanceRepository
    ): Response {
        return $this->render('admin/index.html.twig', [
            'nbEtudiants' => $etudiantRepository->count([]),
            'nbEnseignants' => $enseignantRepository->count([]),
            'nbSalles' => $salleRepository->count([]),
            'nbSoutenances' => $soutenanceRepository->count([]),
        ]);
    }

    #[Route('/admin/comptes', name: 'app_admin_users_index', methods: ['GET'])]
    public function usersIndex(UserRepository $userRepository): Response
    {
        return $this->render('admin/users_index.html.twig', [
            'users' => $userRepository->findAll(),
        ]);
    }

    #[Route('/admin/comptes/nouveau', name: 'app_admin_users_new', methods: ['GET', 'POST'])]
    public function usersNew(
        Request $request,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher
    ): Response {
        $user = new User();
        $form = $this->createForm(UserCreationType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $plainPassword = $form->get('plainPassword')->getData();
            $role = $form->get('role')->getData();
            $specialite = $form->get('specialite')->getData();

            $user->setRoles([$role]);
            $user->setPassword($passwordHasher->hashPassword($user, $plainPassword));

            if ($role === 'ROLE_ENSEIGNANT') {
                $enseignant = new \App\Entity\Enseignant();
                $enseignant->setNom($user->getNom());
                $enseignant->setPrenom($user->getPrenom());
                $enseignant->setEmail($user->getEmail());
                $enseignant->setSpecialite($specialite ?? 'Non definie');
                $entityManager->persist($enseignant);
                $user->setEnseignant($enseignant);
            }

            $entityManager->persist($user);
            $entityManager->flush();

            $this->addFlash('success', 'Le compte a ete cree avec succes.');
            return $this->redirectToRoute('app_admin_users_index');
        }

        return $this->render('admin/users_new.html.twig', [
            'form' => $form,
        ]);
    }
    #[Route('/admin/comptes/{id}/edit', name: 'app_admin_users_edit', methods: ['GET', 'POST'])]
    public function usersEdit(
        Request $request,
        User $user,
        EntityManagerInterface $entityManager
    ): Response {
        $form = $this->createForm(UserEditType::class, $user, [
            'data' => $user,
        ]);

        $form->get('role')->setData($user->getRoles()[0] ?? 'ROLE_ENSEIGNANT');

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $role = $form->get('role')->getData();
            $user->setRoles([$role]);

            $entityManager->flush();

            $this->addFlash('success', 'Le compte a ete modifie avec succes.');

            return $this->redirectToRoute('app_admin_users_index');
        }

        return $this->render('admin/users_edit.html.twig', [
            'form' => $form,
            'user' => $user,
        ]);
    }
}