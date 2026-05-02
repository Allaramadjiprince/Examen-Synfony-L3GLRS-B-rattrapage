<?php

namespace App\Entity;

use App\Repository\PosteRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: PosteRepository::class)]
#[ORM\Table(name: 'poste')]
class Poste
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 100)]
    #[Assert\NotBlank(message: 'L\'intitulé est obligatoire.')]
    private ?string $intitule = null;

    #[ORM\Column(type: 'integer')]
    #[Assert\NotBlank]
    #[Assert\Range(min: 1, max: 5, notInRangeMessage: 'Le niveau doit être entre 1 et 5.')]
    private ?int $niveauHierarchique = null;

    #[ORM\Column(type: 'float')]
    #[Assert\NotBlank]
    #[Assert\Positive]
    private ?float $salaireMin = null;

    #[ORM\Column(type: 'float')]
    #[Assert\NotBlank]
    #[Assert\Positive]
    private ?float $salaireMax = null;

    #[ORM\OneToMany(mappedBy: 'poste', targetEntity: Employe::class)]
    private Collection $employes;

    public function __construct()
    {
        $this->employes = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }

    public function getIntitule(): ?string { return $this->intitule; }
    public function setIntitule(string $intitule): static { $this->intitule = $intitule; return $this; }

    public function getNiveauHierarchique(): ?int { return $this->niveauHierarchique; }
    public function setNiveauHierarchique(int $n): static { $this->niveauHierarchique = $n; return $this; }

    public function getSalaireMin(): ?float { return $this->salaireMin; }
    public function setSalaireMin(float $s): static { $this->salaireMin = $s; return $this; }

    public function getSalaireMax(): ?float { return $this->salaireMax; }
    public function setSalaireMax(float $s): static { $this->salaireMax = $s; return $this; }

    public function getEmployes(): Collection { return $this->employes; }

    public function __toString(): string { return $this->intitule ?? ''; }
}