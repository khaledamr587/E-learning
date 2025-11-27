<?php

namespace App\Controller;

use App\Entity\Message;
use App\Repository\AnnonceRepository;
use App\Repository\PaiementRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class EtudiantController extends AbstractController
{
    #[Route('/etudiant', name: 'etudiant_dashboard')]
    public function dashboard(): Response
    {
        $user = $this->getUser();
        return $this->render('etudiant/dashboard.html.twig', ['user' => $user]);
    }

    #[Route('/etudiant/profil', name: 'etudiant_profil')]
    public function profil(): Response
    {
        return $this->render('etudiant/profil.html.twig', ['user' => $this->getUser()]);
    }

    #[Route('/etudiant/matieres', name: 'etudiant_matieres')]
    public function matieres(): Response
    {
        $user = $this->getUser();
        $matieres = $user->getMatieresSuivies();
        return $this->render('etudiant/matieres.html.twig', ['matieres' => $matieres]);
    }

    #[Route('/etudiant/absences', name: 'etudiant_absences')]
    public function absences(): Response
    {
        $user = $this->getUser();
        $absences = $user->getAbsences();
        return $this->render('etudiant/absences.html.twig', ['absences' => $absences]);
    }

    #[Route('/etudiant/annonces', name: 'etudiant_annonces')]
    public function annonces(AnnonceRepository $repo): Response
    {
        $annonces = $repo->findBy([], ['datePublication' => 'DESC']);
        return $this->render('etudiant/annonces.html.twig', ['annonces' => $annonces]);
    }

    #[Route('/etudiant/paiements', name: 'etudiant_paiements')]
    public function paiements(PaiementRepository $repo): Response
    {
        $user = $this->getUser();
        $paiements = $repo->findBy(['utilisateur' => $user], ['datePaiement' => 'DESC']);
        return $this->render('etudiant/paiements.html.twig', ['paiements' => $paiements]);
    }

    #[Route('/etudiant/messages', name: 'etudiant_messages')]
    public function messages(Request $request, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();

        if ($request->isMethod('POST')) {
            $contenu = $request->request->get('contenu');
            $coursId = $request->request->get('cours_id');

            $message = new Message();
            $message->setContenu($contenu);
            $message->setDateEnvoi(new \DateTime());
            $message->addExpediteur($user);
            if ($coursId) {
                $cours = $em->getRepository(\App\Entity\Cours::class)->find($coursId);
                $message->setCours($cours);
            }

            $em->persist($message);
            $em->flush();

            $this->addFlash('success', 'Message envoyé !');
            return $this->redirectToRoute('etudiant_messages');
        }

        $messages = $user->getMessagesEnvoyes();
        return $this->render('etudiant/messages.html.twig', ['messages' => $messages]);
    }
}

