<?php

namespace App\Entity;

use App\Repository\PostRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: PostRepository::class)]
class Post
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, type: Types::STRING, nullable: false)]
    #[Assert\NotBlank(normalizer: 'trim', message: 'Title is requiered.')]
    #[Assert\Length(
        min: 1,
        max: 255,
        minMessage: 'The title must be at least one character long.',
        maxMessage: 'The title may be a maximum of 255 characters long.',
    )]
    private ?string $title = null;

    #[ORM\Column(type: Types::TEXT, nullable: false)]
    private ?string $content = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $imageName = null;

    #[Assert\Range(
        min: 0,
        max: 100,
        notInRangeMessage: 'Invalid focus value for the image on the x-axis.',
    )]
    #[ORM\Column(nullable: true)]
    private ?int $imageFocusX = null;

    #[Assert\Range(
        min: 0,
        max: 100,
        notInRangeMessage: 'Invalid focus value for the image on the y-axis.',
    )]
    #[ORM\Column(nullable: true)]
    private ?int $imageFocusY = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function setContent(?string $content): static
    {
        $this->content = $content;

        return $this;
    }

    public function getImageName(): ?string
    {
        return $this->imageName;
    }

    public function setImageName(?string $imageName): static
    {
        $this->imageName = $imageName;

        return $this;
    }

    public function getImageFocusX(): ?int
    {
        return $this->imageFocusX;
    }

    public function setImageFocusX(?int $imageFocusX): static
    {
        $this->imageFocusX = $imageFocusX;

        return $this;
    }

    public function getImageFocusY(): ?int
    {
        return $this->imageFocusY;
    }

    public function setImageFocusY(?int $imageFocusY): static
    {
        $this->imageFocusY = $imageFocusY;

        return $this;
    }
}
