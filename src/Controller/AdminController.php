<?php

namespace App\Controller;

use App\Entity\Annonce;
use App\Entity\FormationPublique;
use App\Entity\InscriptionFormation;
use App\Entity\Matiere;
use App\Entity\RoleUtilisateur;
use App\Entity\Utilisateur;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

class AdminController extends AbstractController
{
    #[Route('/admin', name: 'admin_dashboard')]
    public function dashboard(EntityManagerInterface $em): Response
    {
        $stats = [
            'etudiants' => $em->getRepository(Utilisateur::class)->count(['role' => RoleUtilisateur::ETUDIANT]),
            'professeurs' => $em->getRepository(Utilisateur::class)->count(['role' => RoleUtilisateur::PROFESSEUR]),
            'matieres' => $em->getRepository(Matiere::class)->count([]),
            'formations' => $em->getRepository(FormationPublique::class)->count([]),
            'cours' => $em->getRepository(\App\Entity\Cours::class)->count([]),
            'inscriptions' => $em->getRepository(InscriptionFormation::class)->count(['statut' => 'en_attente']),
        ];
        return $this->render('admin/dashboard.html.twig', ['stats' => $stats]);
    }

    #[Route('/admin/matieres', name: 'admin_matieres')]
    public function matieres(Request $request, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST') && $request->request->get('action') === 'ajouter') {
            $matiere = new Matiere();
            $matiere->setNom($request->request->get('nom'));
            $matiere->setDescription($request->request->get('description'));
            $em->persist($matiere);
            $em->flush();
            $this->addFlash('success', 'Matière ajoutée !');
        }

        if ($request->isMethod('POST') && $request->request->get('action') === 'supprimer') {
            $matiere = $em->getRepository(Matiere::class)->find($request->request->get('id'));
            $em->remove($matiere);
            $em->flush();
            $this->addFlash('success', 'Matière supprimée !');
        }

        $matieres = $em->getRepository(Matiere::class)->findAll();
        return $this->render('admin/matieres.html.twig', ['matieres' => $matieres]);
    }

    #[Route('/admin/etudiants', name: 'admin_etudiants')]
    public function etudiants(Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $passwordHasher): Response
    {
        if ($request->isMethod('POST') && $request->request->get('action') === 'ajouter') {
            $user = new Utilisateur();
            $user->setEmail($request->request->get('email'));
            $user->setNom($request->request->get('nom'));
            $user->setPrenom($request->request->get('prenom'));
            $user->setRole(RoleUtilisateur::ETUDIANT);
            $user->setMotDePasse($passwordHasher->hashPassword($user, $request->request->get('password')));
            $em->persist($user);
            $em->flush();
            $this->addFlash('success', 'Étudiant ajouté !');
        }

        if ($request->isMethod('POST') && $request->request->get('action') === 'supprimer') {
            $user = $em->getRepository(Utilisateur::class)->find($request->request->get('id'));
            $em->remove($user);
            $em->flush();
            $this->addFlash('success', 'Étudiant supprimé !');
        }

        $etudiants = $em->getRepository(Utilisateur::class)->findBy(['role' => RoleUtilisateur::ETUDIANT]);
        return $this->render('admin/etudiants.html.twig', ['etudiants' => $etudiants]);
    }

    #[Route('/admin/professeurs', name: 'admin_professeurs')]
    public function professeurs(Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $passwordHasher): Response
    {
        if ($request->isMethod('POST') && $request->request->get('action') === 'ajouter') {
            $user = new Utilisateur();
            $user->setEmail($request->request->get('email'));
            $user->setNom($request->request->get('nom'));
            $user->setPrenom($request->request->get('prenom'));
            $user->setRole(RoleUtilisateur::PROFESSEUR);
            $user->setMotDePasse($passwordHasher->hashPassword($user, $request->request->get('password')));
            $em->persist($user);
            $em->flush();
            $this->addFlash('success', 'Professeur ajouté !');
        }

        if ($request->isMethod('POST') && $request->request->get('action') === 'supprimer') {
            $user = $em->getRepository(Utilisateur::class)->find($request->request->get('id'));
            $em->remove($user);
            $em->flush();
            $this->addFlash('success', 'Professeur supprimé !');
        }

        $professeurs = $em->getRepository(Utilisateur::class)->findBy(['role' => RoleUtilisateur::PROFESSEUR]);
        return $this->render('admin/professeurs.html.twig', ['professeurs' => $professeurs]);
    }

    #[Route('/admin/affecter', name: 'admin_affecter')]
    public function affecter(Request $request, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST')) {
            $professeur = $em->getRepository(Utilisateur::class)->find($request->request->get('professeur_id'));
            $matiere = $em->getRepository(Matiere::class)->find($request->request->get('matiere_id'));
            $professeur->addMatiereEnseignee($matiere);
            $em->flush();
            $this->addFlash('success', 'Professeur affecté !');
            return $this->redirectToRoute('admin_affecter');
        }

        $professeurs = $em->getRepository(Utilisateur::class)->findBy(['role' => RoleUtilisateur::PROFESSEUR]);
        $matieres = $em->getRepository(Matiere::class)->findAll();
        return $this->render('admin/affecter.html.twig', ['professeurs' => $professeurs, 'matieres' => $matieres]);
    }

    #[Route('/admin/formations', name: 'admin_formations')]
    public function formations(Request $request, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST') && $request->request->get('action') === 'ajouter') {
            $formation = new FormationPublique();
            $formation->setTitre($request->request->get('titre'));
            $formation->setDescription($request->request->get('description'));
            $formation->setPrix((float)$request->request->get('prix'));
            $formation->setImage($request->request->get('image'));
            $em->persist($formation);
            $em->flush();
            $this->addFlash('success', 'Formation ajoutée !');
        }

        if ($request->isMethod('POST') && $request->request->get('action') === 'supprimer') {
            $formation = $em->getRepository(FormationPublique::class)->find($request->request->get('id'));
            $em->remove($formation);
            $em->flush();
            $this->addFlash('success', 'Formation supprimée !');
        }

        $formations = $em->getRepository(FormationPublique::class)->findAll();
        return $this->render('admin/formations.html.twig', ['formations' => $formations]);
    }

    #[Route('/admin/inscriptions', name: 'admin_inscriptions')]
    public function inscriptions(Request $request, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST')) {
            $inscription = $em->getRepository(InscriptionFormation::class)->find($request->request->get('id'));
            $statut = $request->request->get('statut');
            $inscription->setStatut($statut);
            $em->flush();
            $this->addFlash('success', 'Inscription ' . $statut . ' !');
        }

        $inscriptions = $em->getRepository(InscriptionFormation::class)->findAll();
        return $this->render('admin/inscriptions.html.twig', ['inscriptions' => $inscriptions]);
    }

    #[Route('/admin/annonces', name: 'admin_annonces')]
    public function annonces(Request $request, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST')) {
            $annonce = new Annonce();
            $annonce->setTitre($request->request->get('titre'));
            $annonce->setContenu($request->request->get('contenu'));
            $annonce->setDatePublication(new \DateTime());
            $annonce->setType('globale');
            $annonce->setAuteur($this->getUser());
            $em->persist($annonce);
            $em->flush();
            $this->addFlash('success', 'Annonce globale publiée !');
        }

        $annonces = $em->getRepository(Annonce::class)->findBy(['type' => 'globale'], ['datePublication' => 'DESC']);
        return $this->render('admin/annonces.html.twig', ['annonces' => $annonces]);
    }
}

