<?php

namespace App\Controller;

use App\Entity\FormationPublique;
use App\Entity\InscriptionFormation;
use App\Entity\Paiement;
use App\Repository\FormationPubliqueRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class GuestController extends AbstractController
{
    #[Route('/formations', name: 'guest_formations')]
    public function formations(FormationPubliqueRepository $repo): Response
    {
        $formations = $repo->findAll();
        return $this->render('guest/formations.html.twig', ['formations' => $formations]);
    }

    #[Route('/formation/{id}', name: 'guest_formation_detail')]
    public function formationDetail(FormationPublique $formation): Response
    {
        return $this->render('guest/formation_detail.html.twig', ['formation' => $formation]);
    }

    #[Route('/formation/{id}/inscrire', name: 'guest_inscrire')]
    public function inscrire(FormationPublique $formation, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('login');
        }

        $inscription = new InscriptionFormation();
        $inscription->setUtilisateur($user);
        $inscription->setFormationPublique($formation);
        $inscription->setDateInscription(new \DateTime());
        $inscription->setStatut('en_attente');

        $em->persist($inscription);
        $em->flush();

        $this->addFlash('success', 'Inscription enregistrée ! En attente de validation.');
        return $this->redirectToRoute('guest_formations');
    }

    #[Route('/formation/{id}/payer', name: 'guest_payer')]
    public function payer(FormationPublique $formation, Request $request, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('login');
        }

        if ($request->isMethod('POST')) {
            $inscription = new InscriptionFormation();
            $inscription->setUtilisateur($user);
            $inscription->setFormationPublique($formation);
            $inscription->setDateInscription(new \DateTime());
            $inscription->setStatut('en_attente');

            $paiement = new Paiement();
            $paiement->setUtilisateur($user);
            $paiement->setMontant($formation->getPrix());
            $paiement->setDatePaiement(new \DateTime());
            $paiement->setMethode($request->request->get('methode', 'carte'));
            $paiement->setStatut('valide');
            $paiement->setInscriptionFormation($inscription);

            $em->persist($inscription);
            $em->persist($paiement);
            $em->flush();

            $this->addFlash('success', 'Paiement effectué avec succès !');
            return $this->redirectToRoute('guest_formations');
        }

        return $this->render('guest/payer.html.twig', ['formation' => $formation]);
    }
}

