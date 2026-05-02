<?php

namespace App\Entity;

use App\Repository\CongeRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: CongeRepository::class)]
#[ORM\Table(name: 'conge')]
class Conge
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 30)]
    #[Assert\NotBlank]
    #[Assert\Choice(choices: ['Annuel', 'Maladie', 'Maternité', 'Sans solde'], message: 'Type de congé invalide.')]
    private ?string $typeConge = null;

    #[ORM\Column(type: 'date')]
    #[Assert\NotBlank(message: 'La date de début est obligatoire.')]
    private ?\DateTimeInterface $dateDebut = null;

    #[ORM\Column(type: 'date')]
    #[Assert\NotBlank(message: 'La date de fin est obligatoire.')]
    #[Assert\GreaterThan(propertyPath: 'dateDebut', message: 'La date de fin doit être après la date de début.')]
    private ?\DateTimeInterface $dateFin = null;

    #[ORM\Column(type: 'string', length: 20)]
    #[Assert\Choice(choices: ['En attente', 'Approuvé', 'Refusé'], message: 'Statut invalide.')]
    private string $statut = 'En attente';

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $motif = null;

    #[ORM\ManyToOne(targetEntity: Employe::class, inversedBy: 'conges')]
    #[Assert\NotNull]
    private ?Employe $employe = null;

    public function getId(): ?int { return $this->id; }

    public function getTypeConge(): ?string { return $this->typeConge; }
    public function setTypeConge(string $t): static { $this->typeConge = $t; return $this; }

    public function getDateDebut(): ?\DateTimeInterface { return $this->dateDebut; }
    public function setDateDebut(\DateTimeInterface $d): static { $this->dateDebut = $d; return $this; }

    public function getDateFin(): ?\DateTimeInterface { return $this->dateFin; }
    public function setDateFin(\DateTimeInterface $d): static { $this->dateFin = $d; return $this; }

    public function getStatut(): string { return $this->statut; }
    public function setStatut(string $s): static { $this->statut = $s; return $this; }

    public function getMotif(): ?string { return $this->motif; }
    public function setMotif(?string $m): static { $this->motif = $m; return $this; }

    public function getEmploye(): ?Employe { return $this->employe; }
    public function setEmploye(?Employe $e): static { $this->employe = $e; return $this; }
}