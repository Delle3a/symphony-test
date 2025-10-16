<?php

namespace App\Entity;

use App\Repository\CoffeeShopRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\UX\Turbo\Attribute\Broadcast;

#[ORM\Entity(repositoryClass: CoffeeShopRepository::class)]
#[Broadcast]
class CoffeeShop
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    private ?string $location = null;

    #[ORM\Column]
    private ?int $numberofpeople = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLocation(): ?string
    {
        return $this->location;
    }

    public function setLocation(string $location): static
    {
        $this->location = $location;

        return $this;
    }

    public function getNumberofpeople(): ?int
    {
        return $this->numberofpeople;
    }

    public function setNumberofpeople(int $numberofpeople): static
    {
        $this->numberofpeople = $numberofpeople;

        return $this;
    }
}
