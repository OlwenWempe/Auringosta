<?php

namespace App\Entity;

use App\Repository\WeddingRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Clock\DatePoint;

#[ORM\Entity(repositoryClass: WeddingRepository::class)]
class Wedding
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: 'date_point')]
    private ?DatePoint $date = null;

    #[ORM\OneToOne(inversedBy: 'wedding', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false)]
    private ?Dog $male_id = null;

    /**
     * @var Collection<int, Dog>
     */
    #[ORM\OneToMany(targetEntity: Dog::class, mappedBy: 'female_wedding', orphanRemoval: true)]
    private Collection $female_id;

    /**
     * @var Collection<int, Litter>
     */
    #[ORM\OneToMany(targetEntity: Litter::class, mappedBy: 'wedding_id')]
    private Collection $litters;

    public function __construct()
    {
        $this->female_id = new ArrayCollection();
        $this->litters = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDate(): ?DatePoint
    {
        return $this->date;
    }

    public function setDate(DatePoint $date): static
    {
        $this->date = $date;

        return $this;
    }

    public function getMaleId(): ?Dog
    {
        return $this->male_id;
    }

    public function setMaleId(Dog $male_id): static
    {
        $this->male_id = $male_id;

        return $this;
    }

    /**
     * @return Collection<int, Dog>
     */
    public function getFemaleId(): Collection
    {
        return $this->female_id;
    }

    public function addFemaleId(Dog $femaleId): static
    {
        if (!$this->female_id->contains($femaleId)) {
            $this->female_id->add($femaleId);
            $femaleId->setFemaleWedding($this);
        }

        return $this;
    }

    public function removeFemaleId(Dog $femaleId): static
    {
        if ($this->female_id->removeElement($femaleId)) {
            // set the owning side to null (unless already changed)
            if ($femaleId->getFemaleWedding() === $this) {
                $femaleId->setFemaleWedding(null);
            }
        }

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
            $litter->setWeddingId($this);
        }

        return $this;
    }

    public function removeLitter(Litter $litter): static
    {
        if ($this->litters->removeElement($litter)) {
            // set the owning side to null (unless already changed)
            if ($litter->getWeddingId() === $this) {
                $litter->setWeddingId(null);
            }
        }

        return $this;
    }
}
