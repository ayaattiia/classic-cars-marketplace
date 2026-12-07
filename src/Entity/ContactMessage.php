<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class ContactMessage
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private string $nom;

    #[ORM\Column(length: 180)]
    private string $email;

    #[ORM\Column(length: 150)]
    private string $sujet;

    #[ORM\Column(type: "text")]
    private string $message;

    #[ORM\Column(length: 20)]
    private string $statut;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    public function __construct(string $nom, string $email, string $sujet, string $message)
    {
        $this->nom = $nom;
        $this->email = $email;
        $this->sujet = $sujet;
        $this->message = $message;
        $this->statut = 'nouveau';
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int { return $this->id; }
    public function getNom(): string { return $this->nom; }
    public function getEmail(): string { return $this->email; }
    public function getSujet(): string { return $this->sujet; }
    public function getMessage(): string { return $this->message; }
    public function getStatut(): string { return $this->statut; }
    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }
    public function setStatut(string $statut): void { $this->statut = $statut; }
}
