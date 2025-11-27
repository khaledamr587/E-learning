<?php

namespace App\Entity;

use App\Repository\UtilisateurRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: UtilisateurRepository::class)]
#[ORM\Table(name: '`utilisateur`')]
class Utilisateur implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 180, unique: true)]
    private ?string $email = null;

    #[ORM\Column]
    private ?string $motDePasse = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(length: 255)]
    private ?string $prenom = null;

    #[ORM\Column(type: 'string', enumType: RoleUtilisateur::class)]
    private RoleUtilisateur $role;

    #[ORM\ManyToMany(targetEntity: Matiere::class, inversedBy: 'professeurs')]
    #[ORM\JoinTable(name: 'utilisateur_enseigne_matiere')]
    private Collection $matieresEnseignees;

    #[ORM\ManyToMany(targetEntity: Matiere::class, inversedBy: 'etudiants')]
    #[ORM\JoinTable(name: 'utilisateur_suit_matiere')]
    private Collection $matieresSuivies;

    #[ORM\OneToMany(mappedBy: 'utilisateur', targetEntity: Absence::class, orphanRemoval: true)]
    private Collection $absences;

    #[ORM\OneToMany(mappedBy: 'auteur', targetEntity: Annonce::class, orphanRemoval: true)]
    private Collection $annonces;

    #[ORM\OneToMany(mappedBy: 'utilisateur', targetEntity: Paiement::class, orphanRemoval: true)]
    private Collection $paiements;

    #[ORM\ManyToMany(targetEntity: Message::class, inversedBy: 'expediteurs')]
    #[ORM\JoinTable(name: 'utilisateur_message')]
    private Collection $messagesEnvoyes;

    #[ORM\OneToMany(mappedBy: 'utilisateur', targetEntity: InscriptionFormation::class, orphanRemoval: true)]
    private Collection $inscriptionsFormation;

    public function __construct()
    {
        $this->matieresEnseignees = new ArrayCollection();
        $this->matieresSuivies = new ArrayCollection();
        $this->absences = new ArrayCollection();
        $this->annonces = new ArrayCollection();
        $this->paiements = new ArrayCollection();
        $this->messagesEnvoyes = new ArrayCollection();
        $this->inscriptionsFormation = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;
        return $this;
    }

    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    public function getRoles(): array
    {
        return [$this->role->value];
    }

    public function getPassword(): string
    {
        return $this->motDePasse;
    }

    public function setMotDePasse(string $motDePasse): static
    {
        $this->motDePasse = $motDePasse;
        return $this;
    }

    public function eraseCredentials(): void
    {
        // If you store any temporary, sensitive data on the user, clear it here
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;
        return $this;
    }

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): static
    {
        $this->prenom = $prenom;
        return $this;
    }

    public function getRole(): RoleUtilisateur
    {
        return $this->role;
    }

    public function setRole(RoleUtilisateur $role): static
    {
        $this->role = $role;
        return $this;
    }

    /**
     * @return Collection<int, Matiere>
     */
    public function getMatieresEnseignees(): Collection
    {
        return $this->matieresEnseignees;
    }

    public function addMatiereEnseignee(Matiere $matiere): static
    {
        if (!$this->matieresEnseignees->contains($matiere)) {
            $this->matieresEnseignees->add($matiere);
        }
        return $this;
    }

    public function removeMatiereEnseignee(Matiere $matiere): static
    {
        $this->matieresEnseignees->removeElement($matiere);
        return $this;
    }

    /**
     * @return Collection<int, Matiere>
     */
    public function getMatieresSuivies(): Collection
    {
        return $this->matieresSuivies;
    }

    public function addMatiereSuivie(Matiere $matiere): static
    {
        if (!$this->matieresSuivies->contains($matiere)) {
            $this->matieresSuivies->add($matiere);
        }
        return $this;
    }

    public function removeMatiereSuivie(Matiere $matiere): static
    {
        $this->matieresSuivies->removeElement($matiere);
        return $this;
    }

    /**
     * @return Collection<int, Absence>
     */
    public function getAbsences(): Collection
    {
        return $this->absences;
    }

    public function addAbsence(Absence $absence): static
    {
        if (!$this->absences->contains($absence)) {
            $this->absences->add($absence);
            $absence->setUtilisateur($this);
        }
        return $this;
    }

    public function removeAbsence(Absence $absence): static
    {
        if ($this->absences->removeElement($absence)) {
            if ($absence->getUtilisateur() === $this) {
                $absence->setUtilisateur(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, Annonce>
     */
    public function getAnnonces(): Collection
    {
        return $this->annonces;
    }

    public function addAnnonce(Annonce $annonce): static
    {
        if (!$this->annonces->contains($annonce)) {
            $this->annonces->add($annonce);
            $annonce->setAuteur($this);
        }
        return $this;
    }

    public function removeAnnonce(Annonce $annonce): static
    {
        if ($this->annonces->removeElement($annonce)) {
            if ($annonce->getAuteur() === $this) {
                $annonce->setAuteur(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, Paiement>
     */
    public function getPaiements(): Collection
    {
        return $this->paiements;
    }

    public function addPaiement(Paiement $paiement): static
    {
        if (!$this->paiements->contains($paiement)) {
            $this->paiements->add($paiement);
            $paiement->setUtilisateur($this);
        }
        return $this;
    }

    public function removePaiement(Paiement $paiement): static
    {
        if ($this->paiements->removeElement($paiement)) {
            if ($paiement->getUtilisateur() === $this) {
                $paiement->setUtilisateur(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, Message>
     */
    public function getMessagesEnvoyes(): Collection
    {
        return $this->messagesEnvoyes;
    }

    public function addMessageEnvoye(Message $message): static
    {
        if (!$this->messagesEnvoyes->contains($message)) {
            $this->messagesEnvoyes->add($message);
        }
        return $this;
    }

    public function removeMessageEnvoye(Message $message): static
    {
        $this->messagesEnvoyes->removeElement($message);
        return $this;
    }

    /**
     * @return Collection<int, InscriptionFormation>
     */
    public function getInscriptionsFormation(): Collection
    {
        return $this->inscriptionsFormation;
    }

    public function addInscriptionFormation(InscriptionFormation $inscriptionFormation): static
    {
        if (!$this->inscriptionsFormation->contains($inscriptionFormation)) {
            $this->inscriptionsFormation->add($inscriptionFormation);
            $inscriptionFormation->setUtilisateur($this);
        }
        return $this;
    }

    public function removeInscriptionFormation(InscriptionFormation $inscriptionFormation): static
    {
        if ($this->inscriptionsFormation->removeElement($inscriptionFormation)) {
            if ($inscriptionFormation->getUtilisateur() === $this) {
                $inscriptionFormation->setUtilisateur(null);
            }
        }
        return $this;
    }
}

