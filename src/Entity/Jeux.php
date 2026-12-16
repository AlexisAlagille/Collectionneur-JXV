<?php

namespace App\Entity;

use App\Repository\JeuxRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: JeuxRepository::class)]
class Jeux
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'idJeux')]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $titre = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    private ?string $prixBrocante = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    private ?string $prixMarche = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $dateMiseEnCollection = null;

    #[ORM\Column(type: 'date_immutable', nullable: true)]
    private ?\DateTimeImmutable $dateSortie = null;

    #[ORM\ManyToOne(targetEntity: TypeJeu::class, inversedBy: 'jeux')]
    #[ORM\JoinColumn(name: 'type_jeu_id', referencedColumnName: 'idType', nullable: false)]
    private ?TypeJeu $typeJeu = null;

    #[ORM\ManyToOne(targetEntity: Editeur::class, inversedBy: 'jeux')]
    #[ORM\JoinColumn(name: 'editeur_id', referencedColumnName: 'idEditeur', nullable: true)]
    private ?Editeur $editeur = null;

    #[ORM\OneToOne(targetEntity: Image::class)]
    #[ORM\JoinColumn(name: 'image_id', referencedColumnName: 'idImage', nullable: true, onDelete: 'SET NULL')]
    private ?Image $image = null;

    /**
     * @var Collection<int, Console>
     */
    #[ORM\ManyToMany(targetEntity: Console::class, inversedBy: 'jeux')]
    #[ORM\JoinTable(
        name: 'appartenir',
        joinColumns: [new ORM\JoinColumn(name: 'jeux_id', referencedColumnName: 'idJeux')],
        inverseJoinColumns: [new ORM\JoinColumn(name: 'console_id', referencedColumnName: 'idConsole')],
    )]
    private Collection $consoles;

    /**
     * @var Collection<int, Etat>
     */
    #[ORM\ManyToMany(targetEntity: Etat::class, inversedBy: 'jeux')]
    #[ORM\JoinTable(
        name: 'avoir_etat_jeu',
        joinColumns: [new ORM\JoinColumn(name: 'jeux_id', referencedColumnName: 'idJeux')],
        inverseJoinColumns: [new ORM\JoinColumn(name: 'etat_id', referencedColumnName: 'idEtat')],
    )]
    private Collection $etats;

    /**
     * @var Collection<int, User>
     */
    #[ORM\ManyToMany(targetEntity: User::class, mappedBy: 'jeux')]
    private Collection $collectionneurs;

    public function __construct()
    {
        $this->consoles = new ArrayCollection();
        $this->etats = new ArrayCollection();
        $this->collectionneurs = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitre(): ?string
    {
        return $this->titre;
    }

    public function setTitre(string $titre): static
    {
        $this->titre = $titre;

        return $this;
    }

    public function getPrixBrocante(): ?string
    {
        return $this->prixBrocante;
    }

    public function setPrixBrocante(string $prixBrocante): static
    {
        $this->prixBrocante = $prixBrocante;

        return $this;
    }

    public function getPrixMarche(): ?string
    {
        return $this->prixMarche;
    }

    public function setPrixMarche(string $prixMarche): static
    {
        $this->prixMarche = $prixMarche;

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

    public function getTypeJeu(): ?TypeJeu
    {
        return $this->typeJeu;
    }

    public function setTypeJeu(TypeJeu $typeJeu): static
    {
        $this->typeJeu = $typeJeu;

        return $this;
    }

    public function getEditeur(): ?Editeur
    {
        return $this->editeur;
    }

    public function setEditeur(?Editeur $editeur): static
    {
        if ($this->editeur === $editeur) {
            return $this;
        }

        $previousEditeur = $this->editeur;
        $this->editeur = $editeur;
        $previousEditeur?->removeJeu($this);
        $editeur?->addJeu($this);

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
            $console->addJeu($this);
        }

        return $this;
    }

    public function removeConsole(Console $console): static
    {
        if ($this->consoles->removeElement($console)) {
            $console->removeJeu($this);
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
            $etat->addJeu($this);
        }

        return $this;
    }

    public function removeEtat(Etat $etat): static
    {
        if ($this->etats->removeElement($etat)) {
            $etat->getJeux()->removeElement($this);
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
            $user->addJeu($this);
        }

        return $this;
    }

    public function removeCollectionneur(User $user): static
    {
        if ($this->collectionneurs->removeElement($user)) {
            $user->removeJeu($this);
        }

        return $this;
    }
}
