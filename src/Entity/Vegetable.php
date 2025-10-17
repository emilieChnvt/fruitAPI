<?php

namespace App\Entity;

use App\Repository\VegetableRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: VegetableRepository::class)]
class Vegetable
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups('vegetable')]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups('vegetable')]
    private ?string $name = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups('vegetable')]
    private ?string $description = null;

    #[ORM\ManyToOne(inversedBy: 'vegetable')]
    #[Groups('vegetable')]
    private ?Category $category = null;

    #[ORM\ManyToOne(inversedBy: 'vegetables')]
    #[Groups('vegetable')]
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
