<?php

namespace App\Entity;

use App\Repository\MatiereRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MatiereRepository::class)]
class Matiere
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\ManyToMany(targetEntity: Utilisateur::class, mappedBy: 'matieresEnseignees')]
    private Collection $professeurs;

    #[ORM\ManyToMany(targetEntity: Utilisateur::class, mappedBy: 'matieresSuivies')]
    private Collection $etudiants;

    #[ORM\OneToMany(mappedBy: 'matiere', targetEntity: Cours::class, orphanRemoval: true)]
    private Collection $cours;

    #[ORM\OneToMany(mappedBy: 'matiere', targetEntity: SeanceEnLigne::class, orphanRemoval: true)]
    private Collection $seancesEnLigne;

    #[ORM\ManyToMany(targetEntity: Annonce::class, mappedBy: 'matieres')]
    private Collection $annonces;

    public function __construct()
    {
        $this->professeurs = new ArrayCollection();
        $this->etudiants = new ArrayCollection();
        $this->cours = new ArrayCollection();
        $this->seancesEnLigne = new ArrayCollection();
        $this->annonces = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;
        return $this;
    }

    /**
     * @return Collection<int, Utilisateur>
     */
    public function getProfesseurs(): Collection
    {
        return $this->professeurs;
    }

    public function addProfesseur(Utilisateur $professeur): static
    {
        if (!$this->professeurs->contains($professeur)) {
            $this->professeurs->add($professeur);
            $professeur->addMatiereEnseignee($this);
        }
        return $this;
    }

    public function removeProfesseur(Utilisateur $professeur): static
    {
        if ($this->professeurs->removeElement($professeur)) {
            $professeur->removeMatiereEnseignee($this);
        }
        return $this;
    }

    /**
     * @return Collection<int, Utilisateur>
     */
    public function getEtudiants(): Collection
    {
        return $this->etudiants;
    }

    public function addEtudiant(Utilisateur $etudiant): static
    {
        if (!$this->etudiants->contains($etudiant)) {
            $this->etudiants->add($etudiant);
            $etudiant->addMatiereSuivie($this);
        }
        return $this;
    }

    public function removeEtudiant(Utilisateur $etudiant): static
    {
        if ($this->etudiants->removeElement($etudiant)) {
            $etudiant->removeMatiereSuivie($this);
        }
        return $this;
    }

    /**
     * @return Collection<int, Cours>
     */
    public function getCours(): Collection
    {
        return $this->cours;
    }

    public function addCour(Cours $cour): static
    {
        if (!$this->cours->contains($cour)) {
            $this->cours->add($cour);
            $cour->setMatiere($this);
        }
        return $this;
    }

    public function removeCour(Cours $cour): static
    {
        if ($this->cours->removeElement($cour)) {
            if ($cour->getMatiere() === $this) {
                $cour->setMatiere(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, SeanceEnLigne>
     */
    public function getSeancesEnLigne(): Collection
    {
        return $this->seancesEnLigne;
    }

    public function addSeanceEnLigne(SeanceEnLigne $seanceEnLigne): static
    {
        if (!$this->seancesEnLigne->contains($seanceEnLigne)) {
            $this->seancesEnLigne->add($seanceEnLigne);
            $seanceEnLigne->setMatiere($this);
        }
        return $this;
    }

    public function removeSeanceEnLigne(SeanceEnLigne $seanceEnLigne): static
    {
        if ($this->seancesEnLigne->removeElement($seanceEnLigne)) {
            if ($seanceEnLigne->getMatiere() === $this) {
                $seanceEnLigne->setMatiere(null);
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
            $annonce->addMatiere($this);
        }
        return $this;
    }

    public function removeAnnonce(Annonce $annonce): static
    {
        if ($this->annonces->removeElement($annonce)) {
            $annonce->removeMatiere($this);
        }
        return $this;
    }
}

