<?php

namespace App\Entity;

use App\Repository\DogClassRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DogClassRepository::class)]
class DogClass
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\OneToOne(mappedBy: 'DogClass', cascade: ['persist', 'remove'])]
    private ?Dog $dog = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getDog(): ?Dog
    {
        return $this->dog;
    }

    public function setDog(?Dog $dog): static
    {
        // unset the owning side of the relation if necessary
        if ($dog === null && $this->dog !== null) {
            $this->dog->setDogClass(null);
        }

        // set the owning side of the relation if necessary
        if ($dog !== null && $dog->getDogClass() !== $this) {
            $dog->setDogClass($this);
        }

        $this->dog = $dog;

        return $this;
    }
}
