<?php

namespace App\Controller;

use App\Entity\RoleUtilisateur;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'dashboard')]
    public function index(): Response
    {
        $user = $this->getUser();
        
        if (!$user) {
            return $this->redirectToRoute('login');
        }

        $role = $user->getRole();

        return match($role) {
            RoleUtilisateur::ADMINISTRATEUR => $this->redirectToRoute('admin_dashboard'),
            RoleUtilisateur::PROFESSEUR => $this->redirectToRoute('professeur_dashboard'),
            RoleUtilisateur::ETUDIANT => $this->redirectToRoute('etudiant_dashboard'),
            RoleUtilisateur::INVITE => $this->redirectToRoute('guest_formations'),
            default => $this->redirectToRoute('login'),
        };
    }
}

