<?php

namespace App\Controller;

use App\Entity\Absence;
use App\Entity\Annonce;
use App\Entity\Cours;
use App\Entity\Message;
use App\Entity\SeanceEnLigne;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ProfesseurController extends AbstractController
{
    #[Route('/professeur', name: 'professeur_dashboard')]
    public function dashboard(): Response
    {
        $user = $this->getUser();
        $matieres = $user->getMatieresEnseignees();
        return $this->render('professeur/dashboard.html.twig', ['matieres' => $matieres]);
    }

    #[Route('/professeur/profil', name: 'professeur_profil')]
    public function profil(Request $request, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();

        if ($request->isMethod('POST')) {
            $user->setNom($request->request->get('nom'));
            $user->setPrenom($request->request->get('prenom'));
            $em->flush();
            $this->addFlash('success', 'Profil mis à jour !');
            return $this->redirectToRoute('professeur_profil');
        }

        return $this->render('professeur/profil.html.twig', ['user' => $user]);
    }

    #[Route('/professeur/matieres/{id}/etudiants', name: 'professeur_etudiants')]
    public function etudiants($id, EntityManagerInterface $em): Response
    {
        $matiere = $em->getRepository(\App\Entity\Matiere::class)->find($id);
        $etudiants = $matiere->getEtudiants();
        return $this->render('professeur/etudiants.html.twig', ['matiere' => $matiere, 'etudiants' => $etudiants]);
    }

    #[Route('/professeur/cours/ajouter', name: 'professeur_cours_ajouter')]
    public function ajouterCours(Request $request, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST')) {
            $cours = new Cours();
            $cours->setTitre($request->request->get('titre'));
            $cours->setDescription($request->request->get('description'));
            $cours->setFichier($request->request->get('fichier'));
            $cours->setDatePublication(new \DateTime());
            $matiere = $em->getRepository(\App\Entity\Matiere::class)->find($request->request->get('matiere_id'));
            $cours->setMatiere($matiere);

            $em->persist($cours);
            $em->flush();

            $this->addFlash('success', 'Cours ajouté !');
            return $this->redirectToRoute('professeur_dashboard');
        }

        $user = $this->getUser();
        $matieres = $user->getMatieresEnseignees();
        return $this->render('professeur/ajouter_cours.html.twig', ['matieres' => $matieres]);
    }

    #[Route('/professeur/cours/{id}/supprimer', name: 'professeur_cours_supprimer')]
    public function supprimerCours(Cours $cours, EntityManagerInterface $em): Response
    {
        $em->remove($cours);
        $em->flush();
        $this->addFlash('success', 'Cours supprimé !');
        return $this->redirectToRoute('professeur_dashboard');
    }

    #[Route('/professeur/absences/marquer', name: 'professeur_absences_marquer')]
    public function marquerAbsence(Request $request, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST')) {
            $absence = new Absence();
            $absence->setDate(new \DateTime($request->request->get('date')));
            $absence->setMotif($request->request->get('motif'));
            $user = $em->getRepository(\App\Entity\Utilisateur::class)->find($request->request->get('etudiant_id'));
            $absence->setUtilisateur($user);

            $em->persist($absence);
            $em->flush();

            $this->addFlash('success', 'Absence marquée !');
            return $this->redirectToRoute('professeur_dashboard');
        }

        $user = $this->getUser();
        $matieres = $user->getMatieresEnseignees();
        $etudiants = [];
        foreach ($matieres as $matiere) {
            foreach ($matiere->getEtudiants() as $etudiant) {
                $etudiants[] = $etudiant;
            }
        }
        return $this->render('professeur/marquer_absence.html.twig', ['etudiants' => $etudiants]);
    }

    #[Route('/professeur/seance/creer', name: 'professeur_seance_creer')]
    public function creerSeance(Request $request, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST')) {
            $seance = new SeanceEnLigne();
            $seance->setLien($request->request->get('lien'));
            $seance->setDateHeure(new \DateTime($request->request->get('date_heure')));
            $seance->setDureeMinutes((int)$request->request->get('duree'));
            $matiere = $em->getRepository(\App\Entity\Matiere::class)->find($request->request->get('matiere_id'));
            $seance->setMatiere($matiere);

            $em->persist($seance);
            $em->flush();

            $this->addFlash('success', 'Séance créée !');
            return $this->redirectToRoute('professeur_dashboard');
        }

        $user = $this->getUser();
        $matieres = $user->getMatieresEnseignees();
        return $this->render('professeur/creer_seance.html.twig', ['matieres' => $matieres]);
    }

    #[Route('/professeur/annonces', name: 'professeur_annonces')]
    public function annonces(Request $request, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST')) {
            $annonce = new Annonce();
            $annonce->setTitre($request->request->get('titre'));
            $annonce->setContenu($request->request->get('contenu'));
            $annonce->setDatePublication(new \DateTime());
            $annonce->setType($request->request->get('type', 'matiere'));
            $annonce->setAuteur($this->getUser());

            $em->persist($annonce);
            $em->flush();

            $this->addFlash('success', 'Annonce publiée !');
            return $this->redirectToRoute('professeur_annonces');
        }

        $annonces = $this->getUser()->getAnnonces();
        return $this->render('professeur/annonces.html.twig', ['annonces' => $annonces]);
    }

    #[Route('/professeur/messages', name: 'professeur_messages')]
    public function messages(Request $request, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST')) {
            $message = new Message();
            $message->setContenu($request->request->get('contenu'));
            $message->setDateEnvoi(new \DateTime());
            $message->addExpediteur($this->getUser());

            $em->persist($message);
            $em->flush();

            $this->addFlash('success', 'Message envoyé !');
            return $this->redirectToRoute('professeur_messages');
        }

        return $this->render('professeur/messages.html.twig');
    }
}

