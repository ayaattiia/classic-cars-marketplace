<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Commentaire
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: "CASCADE")]
    private User $user;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: "CASCADE")]
    private Voiture $voiture;

    #[ORM\Column]
    private int $note;

    #[ORM\Column(type: "text")]
    private string $contenu;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    public function __construct(User $user, Voiture $voiture, int $note, string $contenu)
    {
        $this->user = $user;
        $this->voiture = $voiture;
        $this->note = $note;
        $this->contenu = $contenu;
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int { return $this->id; }
    public function getUser(): User { return $this->user; }
    public function getVoiture(): Voiture { return $this->voiture; }
    public function getNote(): int { return $this->note; }
    public function getContenu(): string { return $this->contenu; }
    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }
}
