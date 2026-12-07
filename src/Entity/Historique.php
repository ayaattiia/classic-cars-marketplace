<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Historique
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 180)]
    private string $acteur;

    #[ORM\Column(length: 30)]
    private string $action;

    #[ORM\Column(length: 255)]
    private string $cible;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    public function __construct(string $acteur, string $action, string $cible)
    {
        $this->acteur = $acteur;
        $this->action = $action;
        $this->cible = $cible;
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int { return $this->id; }
    public function getActeur(): string { return $this->acteur; }
    public function getAction(): string { return $this->action; }
    public function getCible(): string { return $this->cible; }
    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }
}
