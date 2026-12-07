<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Reservation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: "CASCADE")]
    private User $user;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: true, onDelete: "SET NULL")]
    private ?Voiture $voiture;

    #[ORM\Column(length: 100)]
    private string $nomVoiture;

    #[ORM\Column]
    private \DateTimeImmutable $dateVisite;

    #[ORM\Column(length: 20)]
    private string $type;

    #[ORM\Column(length: 20)]
    private string $statut;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    public function __construct(User $user, ?Voiture $voiture, string $nomVoiture, \DateTimeImmutable $dateVisite, string $type)
    {
        $this->user = $user;
        $this->voiture = $voiture;
        $this->nomVoiture = $nomVoiture;
        $this->dateVisite = $dateVisite;
        $this->type = $type;
        $this->statut = 'en_attente';
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int { return $this->id; }
    public function getUser(): User { return $this->user; }
    public function getVoiture(): ?Voiture { return $this->voiture; }
    public function getNomVoiture(): string { return $this->nomVoiture; }
    public function getDateVisite(): \DateTimeImmutable { return $this->dateVisite; }
    public function getType(): string { return $this->type; }
    public function getStatut(): string { return $this->statut; }
    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }
    public function setStatut(string $statut): void { $this->statut = $statut; }
}
