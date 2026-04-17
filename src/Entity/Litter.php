<?php

namespace App\Entity;

use App\Repository\LitterRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Clock\DatePoint;

#[ORM\Entity(repositoryClass: LitterRepository::class)]
class Litter
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'litters')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Wedding $wedding_id = null;

    #[ORM\ManyToOne(inversedBy: 'litters')]
    private ?Dog $dog_id = null;

    #[ORM\Column(type: 'date_point')]
    private ?DatePoint $date = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getWeddingId(): ?Wedding
    {
        return $this->wedding_id;
    }

    public function setWeddingId(?Wedding $wedding_id): static
    {
        $this->wedding_id = $wedding_id;

        return $this;
    }

    public function getDogId(): ?Dog
    {
        return $this->dog_id;
    }

    public function setDogId(?Dog $dog_id): static
    {
        $this->dog_id = $dog_id;

        return $this;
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
}
