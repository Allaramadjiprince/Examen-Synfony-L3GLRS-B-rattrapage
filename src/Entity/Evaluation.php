<?php

namespace App\Entity;

use App\Repository\EvaluationRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: EvaluationRepository::class)]
#[ORM\Table(name: 'evaluation')]
class Evaluation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 50)]
    #[Assert\NotBlank(message: 'La période est obligatoire.')]
    private ?string $periode = null;

    #[ORM\Column(type: 'float')]
    #[Assert\NotBlank]
    #[Assert\Range(min: 0, max: 20, notInRangeMessage: 'La note doit être entre 0 et 20.')]
    private ?float $note = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $commentaire = null;

    #[ORM\Column(type: 'date')]
    #[Assert\NotBlank]
    private ?\DateTimeInterface $dateEvaluation = null;

    #[ORM\ManyToOne(targetEntity: Employe::class, inversedBy: 'evaluations')]
    #[Assert\NotNull]
    private ?Employe $employe = null;

    public function getId(): ?int { return $this->id; }

    public function getPeriode(): ?string { return $this->periode; }
    public function setPeriode(string $p): static { $this->periode = $p; return $this; }

    public function getNote(): ?float { return $this->note; }
    public function setNote(float $n): static { $this->note = $n; return $this; }

    public function getCommentaire(): ?string { return $this->commentaire; }
    public function setCommentaire(?string $c): static { $this->commentaire = $c; return $this; }

    public function getDateEvaluation(): ?\DateTimeInterface { return $this->dateEvaluation; }
    public function setDateEvaluation(\DateTimeInterface $d): static { $this->dateEvaluation = $d; return $this; }

    public function getEmploye(): ?Employe { return $this->employe; }
    public function setEmploye(?Employe $e): static { $this->employe = $e; return $this; }
}