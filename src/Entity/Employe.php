<?php

namespace App\Entity;

use App\Repository\EmployeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: EmployeRepository::class)]
#[ORM\Table(name: 'employe')]
#[UniqueEntity(fields: ['matricule'], message: 'Ce matricule existe déjà.')]
#[UniqueEntity(fields: ['email'], message: 'Cet email existe déjà.')]
class Employe
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 20, unique: true)]
    #[Assert\NotBlank(message: 'Le matricule est obligatoire.')]
    private ?string $matricule = null;

    #[ORM\Column(type: 'string', length: 100)]
    #[Assert\NotBlank(message: 'Le nom est obligatoire.')]
    private ?string $nom = null;

    #[ORM\Column(type: 'string', length: 100)]
    #[Assert\NotBlank(message: 'Le prénom est obligatoire.')]
    private ?string $prenom = null;

    #[ORM\Column(type: 'string', length: 180, unique: true)]
    #[Assert\NotBlank(message: 'L\'email est obligatoire.')]
    #[Assert\Email(message: 'Email invalide.')]
    private ?string $email = null;

    #[ORM\Column(type: 'date')]
    #[Assert\NotBlank(message: 'La date de naissance est obligatoire.')]
    #[Assert\LessThanOrEqual('-18 years', message: 'L\'employé doit avoir au moins 18 ans.')]
    private ?\DateTimeInterface $dateNaissance = null;

    #[ORM\Column(type: 'string', length: 10)]
    #[Assert\NotBlank]
    #[Assert\Choice(choices: ['M', 'F'], message: 'Genre invalide.')]
    private ?string $genre = null;

    #[ORM\ManyToOne(targetEntity: Departement::class, inversedBy: 'employes')]
    #[Assert\NotNull(message: 'Le département est obligatoire.')]
    private ?Departement $departement = null;

    #[ORM\ManyToOne(targetEntity: Poste::class, inversedBy: 'employes')]
    #[Assert\NotNull(message: 'Le poste est obligatoire.')]
    private ?Poste $poste = null;

    #[ORM\OneToMany(mappedBy: 'employe', targetEntity: Contrat::class)]
    private Collection $contrats;

    #[ORM\OneToMany(mappedBy: 'employe', targetEntity: Evaluation::class)]
    private Collection $evaluations;

    #[ORM\OneToMany(mappedBy: 'employe', targetEntity: Conge::class)]
    private Collection $conges;

    public function __construct()
    {
        $this->contrats = new ArrayCollection();
        $this->evaluations = new ArrayCollection();
        $this->conges = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }

    public function getMatricule(): ?string { return $this->matricule; }
    public function setMatricule(string $m): static { $this->matricule = $m; return $this; }

    public function getNom(): ?string { return $this->nom; }
    public function setNom(string $n): static { $this->nom = $n; return $this; }

    public function getPrenom(): ?string { return $this->prenom; }
    public function setPrenom(string $p): static { $this->prenom = $p; return $this; }

    public function getEmail(): ?string { return $this->email; }
    public function setEmail(string $e): static { $this->email = $e; return $this; }

    public function getDateNaissance(): ?\DateTimeInterface { return $this->dateNaissance; }
    public function setDateNaissance(\DateTimeInterface $d): static { $this->dateNaissance = $d; return $this; }

    public function getGenre(): ?string { return $this->genre; }
    public function setGenre(string $g): static { $this->genre = $g; return $this; }

    public function getDepartement(): ?Departement { return $this->departement; }
    public function setDepartement(?Departement $d): static { $this->departement = $d; return $this; }

    public function getPoste(): ?Poste { return $this->poste; }
    public function setPoste(?Poste $p): static { $this->poste = $p; return $this; }

    public function getContrats(): Collection { return $this->contrats; }
    public function getEvaluations(): Collection { return $this->evaluations; }
    public function getConges(): Collection { return $this->conges; }

    public function __toString(): string { return $this->prenom . ' ' . $this->nom; }
}