<?php

namespace App\Entity;

use App\Repository\ConsoleRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ConsoleRepository::class)]
class Console
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'idConsole')]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $nomConsole = null;

    #[ORM\Column(length: 100)]
    private ?string $typeConsole = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $dateMiseEnCollection = null;

    #[ORM\Column(type: 'date_immutable', nullable: true)]
    private ?\DateTimeImmutable $dateSortie = null;

    #[ORM\ManyToOne(targetEntity: Fabricant::class, inversedBy: 'consoles')]
    #[ORM\JoinColumn(name: 'fabricant_id', referencedColumnName: 'idFabricant', nullable: false)]
    private ?Fabricant $fabricant = null;

    #[ORM\OneToOne(targetEntity: Image::class)]
    #[ORM\JoinColumn(name: 'image_id', referencedColumnName: 'idImage', nullable: true, onDelete: 'SET NULL')]
    private ?Image $image = null;

    /**
     * @var Collection<int, Jeux>
     */
    #[ORM\ManyToMany(targetEntity: Jeux::class, mappedBy: 'consoles')]
    private Collection $jeux;

    /**
     * @var Collection<int, Etat>
     */
    #[ORM\ManyToMany(targetEntity: Etat::class, inversedBy: 'consoles')]
    #[ORM\JoinTable(
        name: 'avoir_etat_console',
        joinColumns: [new ORM\JoinColumn(name: 'console_id', referencedColumnName: 'idConsole')],
        inverseJoinColumns: [new ORM\JoinColumn(name: 'etat_id', referencedColumnName: 'idEtat')],
    )]
    private Collection $etats;

    /**
     * @var Collection<int, User>
     */
    #[ORM\ManyToMany(targetEntity: User::class, mappedBy: 'consoles')]
    private Collection $collectionneurs;

    public function __construct()
    {
        $this->jeux = new ArrayCollection();
        $this->etats = new ArrayCollection();
        $this->collectionneurs = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomConsole(): ?string
    {
        return $this->nomConsole;
    }

    public function setNomConsole(string $nomConsole): static
    {
        $this->nomConsole = $nomConsole;

        return $this;
    }

    public function getTypeConsole(): ?string
    {
        return $this->typeConsole;
    }

    public function setTypeConsole(string $typeConsole): static
    {
        $this->typeConsole = $typeConsole;

        return $this;
    }

    public function getDateMiseEnCollection(): ?\DateTimeImmutable
    {
        return $this->dateMiseEnCollection;
    }

    public function setDateMiseEnCollection(\DateTimeImmutable $dateMiseEnCollection): static
    {
        $this->dateMiseEnCollection = $dateMiseEnCollection;

        return $this;
    }

    public function getDateSortie(): ?\DateTimeImmutable
    {
        return $this->dateSortie;
    }

    public function setDateSortie(?\DateTimeImmutable $dateSortie): static
    {
        $this->dateSortie = $dateSortie;

        return $this;
    }


    public function getFabricant(): ?Fabricant
    {
        return $this->fabricant;
    }

    public function setFabricant(Fabricant $fabricant): static
    {
        $this->fabricant = $fabricant;

        return $this;
    }

    public function getImage(): ?Image
    {
        return $this->image;
    }

    public function setImage(?Image $image): static
    {
        $this->image = $image;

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
            $jeu->addConsole($this);
        }

        return $this;
    }

    public function removeJeu(Jeux $jeu): static
    {
        if ($this->jeux->removeElement($jeu)) {
            $jeu->removeConsole($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, Etat>
     */
    public function getEtats(): Collection
    {
        return $this->etats;
    }

    public function addEtat(Etat $etat): static
    {
        if (!$this->etats->contains($etat)) {
            $this->etats->add($etat);
            $etat->addConsole($this);
        }

        return $this;
    }

    public function removeEtat(Etat $etat): static
    {
        if ($this->etats->removeElement($etat)) {
            $etat->getConsoles()->removeElement($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, User>
     */
    public function getCollectionneurs(): Collection
    {
        return $this->collectionneurs;
    }

    public function addCollectionneur(User $user): static
    {
        if (!$this->collectionneurs->contains($user)) {
            $this->collectionneurs->add($user);
            $user->addConsole($this);
        }

        return $this;
    }

    public function removeCollectionneur(User $user): static
    {
        if ($this->collectionneurs->removeElement($user)) {
            $user->removeConsole($this);
        }

        return $this;
    }
}
