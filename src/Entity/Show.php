<?php

namespace App\Entity;

use App\Repository\ShowRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ShowRepository::class)]
#[ORM\Table(name: '`show`')]
class Show
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'film_name', type: Types::STRING, length: 255)]
    private ?string $filmName = null;

    #[ORM\Column(type: Types::STRING, length: 255, nullable: true)]
    private ?string $image = null;

    #[ORM\Column(name: 'appeared_at', type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $appearedAt = null;

    #[ORM\Column(type: Types::STRING, length: 255)]
    private ?string $genre = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $story = null;

    #[ORM\Column(type: Types::STRING, length: 50)]
    private ?string $type = null;

    /**
     * One Show has many Cast members.
     * @var Collection<int, Cast>
     */
    #[ORM\OneToMany(mappedBy: 'show', targetEntity: Cast::class, cascade: ['remove'], orphanRemoval: true)]
    private Collection $casts;

    public function __construct()
    {
        $this->casts = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFilmName(): ?string
    {
        return $this->filmName;
    }

    public function setFilmName(string $filmName): static
    {
        $this->filmName = $filmName;

        return $this;
    }

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function setImage(?string $image): static
    {
        $this->image = $image;

        return $this;
    }

    public function getAppearedAt(): ?\DateTimeInterface
    {
        return $this->appearedAt;
    }

    public function setAppearedAt(\DateTimeInterface $appearedAt): static
    {
        $this->appearedAt = $appearedAt;

        return $this;
    }

    public function getGenre(): ?string
    {
        return $this->genre;
    }

    public function setGenre(string $genre): static
    {
        $this->genre = $genre;

        return $this;
    }

    public function getStory(): ?string
    {
        return $this->story;
    }

    public function setStory(string $story): static
    {
        $this->story = $story;

        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(string $type): static
    {
        $this->type = $type;

        return $this;
    }

    /**
     * @return Collection<int, Cast>
     */
    public function getCasts(): Collection
    {
        return $this->casts;
    }

    public function addCast(Cast $cast): static
    {
        if (!$this->casts->contains($cast)) {
            $this->casts->add($cast);
            $cast->setShow($this);
        }

        return $this;
    }

    public function removeCast(Cast $cast): static
    {
        if ($this->casts->removeElement($cast)) {
            if ($cast->getShow() === $this) {
                $cast->setShow(null);
            }
        }

        return $this;
    }

    public function __toString(): string
    {
        return (string) $this->filmName;
    }
}