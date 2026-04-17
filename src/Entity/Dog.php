<?php

namespace App\Entity;

use App\Repository\DogRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DogRepository::class)]
class Dog
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(length: 255)]
    private ?string $gender = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\OneToOne(targetEntity: self::class, inversedBy: 'father', cascade: ['persist', 'remove'])]
    private ?self $father_id = null;

    #[ORM\OneToOne(targetEntity: self::class, mappedBy: 'father_id', cascade: ['persist', 'remove'])]
    private ?self $father = null;

    #[ORM\OneToOne(targetEntity: self::class, inversedBy: 'mother', cascade: ['persist', 'remove'])]
    private ?self $mother_id = null;

    #[ORM\OneToOne(targetEntity: self::class, mappedBy: 'mother_id', cascade: ['persist', 'remove'])]
    private ?self $mother = null;

    #[ORM\Column]
    private ?bool $for_sale = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $status = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $price = null;

    #[ORM\Column]
    private ?bool $allowed_to_display = null;

    #[ORM\OneToOne(mappedBy: 'male_id', cascade: ['persist', 'remove'])]
    private ?Wedding $wedding = null;

    #[ORM\ManyToOne(inversedBy: 'female_id')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Wedding $female_wedding = null;

    /**
     * @var Collection<int, Litter>
     */
    #[ORM\OneToMany(targetEntity: Litter::class, mappedBy: 'dog_id')]
    private Collection $litters;

    #[ORM\OneToOne(inversedBy: 'dog', cascade: ['persist', 'remove'])]
    private ?DogClass $DogClass = null;

    public function __construct()
    {
        $this->litters = new ArrayCollection();
    }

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

    public function getGender(): ?string
    {
        return $this->gender;
    }

    public function setGender(string $gender): static
    {
        $this->gender = $gender;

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

    public function getFatherId(): ?self
    {
        return $this->father_id;
    }

    public function setFatherId(?self $father_id): static
    {
        $this->father_id = $father_id;

        return $this;
    }

    public function getFather(): ?self
    {
        return $this->father;
    }

    public function setFather(?self $father): static
    {
        // unset the owning side of the relation if necessary
        if (null === $father && null !== $this->father) {
            $this->father->setFatherId(null);
        }

        // set the owning side of the relation if necessary
        if (null !== $father && $father->getFatherId() !== $this) {
            $father->setFatherId($this);
        }

        $this->father = $father;

        return $this;
    }

    public function getMotherId(): ?self
    {
        return $this->mother_id;
    }

    public function setMotherId(?self $mother_id): static
    {
        $this->mother_id = $mother_id;

        return $this;
    }

    public function getMother(): ?self
    {
        return $this->mother;
    }

    public function setMother(?self $mother): static
    {
        // unset the owning side of the relation if necessary
        if (null === $mother && null !== $this->mother) {
            $this->mother->setMotherId(null);
        }

        // set the owning side of the relation if necessary
        if (null !== $mother && $mother->getMotherId() !== $this) {
            $mother->setMotherId($this);
        }

        $this->mother = $mother;

        return $this;
    }

    public function isForSale(): ?bool
    {
        return $this->for_sale;
    }

    public function setForSale(bool $for_sale): static
    {
        $this->for_sale = $for_sale;

        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(?string $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getPrice(): ?string
    {
        return $this->price;
    }

    public function setPrice(?string $price): static
    {
        $this->price = $price;

        return $this;
    }

    public function isAllowedToDisplay(): ?bool
    {
        return $this->allowed_to_display;
    }

    public function setAllowedToDisplay(bool $allowed_to_display): static
    {
        $this->allowed_to_display = $allowed_to_display;

        return $this;
    }

    public function getWedding(): ?Wedding
    {
        return $this->wedding;
    }

    public function setWedding(Wedding $wedding): static
    {
        // set the owning side of the relation if necessary
        if ($wedding->getMaleId() !== $this) {
            $wedding->setMaleId($this);
        }

        $this->wedding = $wedding;

        return $this;
    }

    public function getFemaleWedding(): ?Wedding
    {
        return $this->female_wedding;
    }

    public function setFemaleWedding(?Wedding $female_wedding): static
    {
        $this->female_wedding = $female_wedding;

        return $this;
    }

    /**
     * @return Collection<int, Litter>
     */
    public function getLitters(): Collection
    {
        return $this->litters;
    }

    public function addLitter(Litter $litter): static
    {
        if (!$this->litters->contains($litter)) {
            $this->litters->add($litter);
            $litter->setDogId($this);
        }

        return $this;
    }

    public function removeLitter(Litter $litter): static
    {
        if ($this->litters->removeElement($litter)) {
            // set the owning side to null (unless already changed)
            if ($litter->getDogId() === $this) {
                $litter->setDogId(null);
            }
        }

        return $this;
    }

    public function getDogClass(): ?DogClass
    {
        return $this->DogClass;
    }

    public function setDogClass(?DogClass $DogClass): static
    {
        $this->DogClass = $DogClass;

        return $this;
    }
}
