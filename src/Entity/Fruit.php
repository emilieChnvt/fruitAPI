<?php

namespace App\Entity;

use App\Repository\FruitRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: FruitRepository::class)]
class Fruit
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups('fruits')]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups('fruits')]
    private ?string $name = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups('fruits')]
    private ?string $description = null;

    #[ORM\ManyToOne(inversedBy: 'fruit')]
    #[Groups('fruits')]
    private ?Category $category = null;

    #[ORM\ManyToOne(inversedBy: 'fruits')]
    #[Groups('fruits')]

    private ?Profile $ofProfile = null;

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

    public function getCategory(): ?Category
    {
        return $this->category;
    }

    public function setCategory(?Category $category): static
    {
        $this->category = $category;

        return $this;
    }

    public function getOfProfile(): ?Profile
    {
        return $this->ofProfile;
    }

    public function setOfProfile(?Profile $ofProfile): static
    {
        $this->ofProfile = $ofProfile;

        return $this;
    }
}
