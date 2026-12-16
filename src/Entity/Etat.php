<?php

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Etat
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'idEtat')]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $libelleEtat = null;

    /**
     * @var Collection<int, Jeux>
     */
    #[ORM\ManyToMany(targetEntity: Jeux::class, mappedBy: 'etats')]
    private Collection $jeux;

    /**
     * @var Collection<int, Console>
     */
    #[ORM\ManyToMany(targetEntity: Console::class, mappedBy: 'etats')]
    private Collection $consoles;

    public function __construct()
    {
        $this->jeux = new ArrayCollection();
        $this->consoles = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLibelleEtat(): ?string
    {
        return $this->libelleEtat;
    }

    public function setLibelleEtat(string $libelleEtat): static
    {
        $this->libelleEtat = $libelleEtat;

        return $this;
    }

    /**
     * @return Collection<int, Jeux>
     */
    public function getJeux(): Collection
    {
        return $this->jeux;
    }

    public function addJeu(Jeux $jeu): static
    {
        if (!$this->jeux->contains($jeu)) {
            $this->jeux->add($jeu);
            $jeu->addEtat($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, Console>
     */
    public function getConsoles(): Collection
    {
        return $this->consoles;
    }

    public function addConsole(Console $console): static
    {
        if (!$this->consoles->contains($console)) {
            $this->consoles->add($console);
            $console->addEtat($this);
        }

        return $this;
    }
}
