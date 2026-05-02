<?php

namespace App\Entity;

use App\Repository\ContratRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ContratRepository::class)]
#[ORM\Table(name: 'contrat')]
class Contrat
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 20)]
    #[Assert\NotBlank]
    #[Assert\Choice(choices: ['CDI', 'CDD', 'Stage'], message: 'Type de contrat invalide.')]
    private ?string $typeContrat = null;

    #[ORM\Column(type: 'date')]
    #[Assert\NotBlank(message: 'La date de début est obligatoire.')]
    private ?\DateTimeInterface $dateDebut = null;

    #[ORM\Column(type: 'date', nullable: true)]
    private ?\DateTimeInterface $dateFin = null;

    #[ORM\Column(type: 'float')]
    #[Assert\NotBlank]
    #[Assert\Positive(message: 'Le salaire doit être positif.')]
    private ?float $salaireBase = null;

    #[ORM\Column(type: 'boolean')]
    private bool $periodeEssai = false;

    #[ORM\Column(type: 'boolean')]
    private bool $actif = true;

    #[ORM\ManyToOne(targetEntity: Employe::class, inversedBy: 'contrats')]
    #[Assert\NotNull]
    private ?Employe $employe = null;

    public function getId(): ?int { return $this->id; }

    public function getTypeContrat(): ?string { return $this->typeContrat; }
    public function setTypeContrat(string $t): static { $this->typeContrat = $t; return $this; }

    public function getDateDebut(): ?\DateTimeInterface { return $this->dateDebut; }
    public function setDateDebut(\DateTimeInterface $d): static { $this->dateDebut = $d; return $this; }

    public function getDateFin(): ?\DateTimeInterface { return $this->dateFin; }
    public function setDateFin(?\DateTimeInterface $d): static { $this->dateFin = $d; return $this; }

    public function getSalaireBase(): ?float { return $this->salaireBase; }
    public function setSalaireBase(float $s): static { $this->salaireBase = $s; return $this; }

    public function isPeriodeEssai(): bool { return $this->periodeEssai; }
    public function setPeriodeEssai(bool $p): static { $this->periodeEssai = $p; return $this; }

    public function isActif(): bool { return $this->actif; }
    public function setActif(bool $a): static { $this->actif = $a; return $this; }

    public function getEmploye(): ?Employe { return $this->employe; }
    public function setEmploye(?Employe $e): static { $this->employe = $e; return $this; }
}