<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Message
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'idMessage')]
    private ?int $id = null;

    #[ORM\Column(type: 'text')]
    private ?string $description = null;

    #[ORM\ManyToOne(targetEntity: Client::class, inversedBy: 'messagesEnvoyes')]
    #[ORM\JoinColumn(name: 'client_id', referencedColumnName: 'idUtilisateur', nullable: false)]
    private ?Client $client = null;

    #[ORM\ManyToOne(targetEntity: Administrateur::class, inversedBy: 'messagesRecus')]
    #[ORM\JoinColumn(name: 'administrateur_id', referencedColumnName: 'idUtilisateur', nullable: false)]
    private ?Administrateur $administrateur = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getClient(): ?Client
    {
        return $this->client;
    }

    public function setClient(Client $client): static
    {
        $this->client = $client;

        return $this;
    }

    public function getAdministrateur(): ?Administrateur
    {
        return $this->administrateur;
    }

    public function setAdministrateur(Administrateur $administrateur): static
    {
        $this->administrateur = $administrateur;

        return $this;
    }
}
