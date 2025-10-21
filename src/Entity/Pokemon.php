<?php

namespace App\Entity;

use App\Repository\PokemonRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Symfony\Component\Uid\Uuid;


#[ORM\Entity(repositoryClass: PokemonRepository::class)]
class Pokemon
{
    #[ORM\Id]
    #[ORM\Column(type: 'uuid', unique: true)]
    #[ORM\GeneratedValue(strategy: 'CUSTOM')]
    #[ORM\CustomIdGenerator(class: 'doctrine.uuid_generator')]
    private ?Uuid $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(length: 255)]
    private ?string $attaque = null;

    #[ORM\Column(length: 255)]
    private ?string $defense = null;

    #[ORM\ManyToMany(targetEntity: TypePokemon::class, inversedBy: 'pokemons')]
    private Collection $types;

    #[ORM\ManyToMany(targetEntity: Localisation::class, inversedBy: 'pokemons')]
    private Collection $localisations;

    public function __construct()
    {
        $this->types = new ArrayCollection();
        $this->localisations = new ArrayCollection();
    }

    public function getId(): ?Uuid
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getAttaque(): ?string
    {
        return $this->attaque;
    }

    public function setAttaque(string $attaque): static
    {
        $this->attaque = $attaque;

        return $this;
    }

    public function getDefense(): ?string
    {
        return $this->defense;
    }

    public function setDefense(string $defense): static
    {
        $this->defense = $defense;

        return $this;
    }

    /**
     * @return Collection|TypePokemon[]
     */
    public function getTypes(): Collection
    {
        return $this->types;
    }

    public function addType(TypePokemon $type): static
    {
        if (!$this->types->contains($type)) {
            $this->types->add($type);
            $type->addPokemon($this);
        }

        return $this;
    }

    public function removeType(TypePokemon $type): static
    {
        if ($this->types->removeElement($type)) {
            $type->removePokemon($this);
        }

        return $this;
    }


    public function addLocalisation(Localisation $localisation): static
    {
        if (!$this->localisations->contains($localisation)) {
            $this->localisations->add($localisation);
        }
        return $this;
    }

    public function removeLocalisation(Localisation $localisation): static
    {
        $this->localisations->removeElement($localisation);
        return $this;
    }

    public function getLocalisations(): Collection
    {
        return $this->localisations;
    }
}
