<?php

namespace App\Entity;

use App\Repository\CastRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CastRepository::class)]
#[ORM\Table(name: '`cast`')]
class Cast
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(name: 'full_name', type: Types::STRING, length: 255)]
    private ?string $fullName = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $salary = null;

    #[ORM\Column(type: Types::STRING, length: 100)]
    private ?string $nationality = null;

    #[ORM\Column(type: Types::STRING, length: 100)]
    private ?string $specialty = null;

    #[ORM\Column(type: Types::STRING, length: 255, nullable: true)]
    private ?string $image = null;


    #[ORM\ManyToOne(targetEntity: Show::class, inversedBy: 'casts')]
    #[ORM\JoinColumn(name: 'show_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    private ?Show $show = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFullName(): ?string
    {
        return $this->fullName;
    }

    public function setFullName(string $fullName): static
    {
        $this->fullName = $fullName;

        return $this;
    }

    public function getSalary(): ?string
    {
        return $this->salary;
    }

    public function setSalary(string $salary): static
    {

        $this->salary = $salary;

        return $this;
    }

    public function getNationality(): ?string
    {
        return $this->nationality;
    }

    public function setNationality(string $nationality): static
    {
        $this->nationality = $nationality;

        return $this;
    }

    public function getSpecialty(): ?string
    {
        return $this->specialty;
    }

    public function setSpecialty(string $specialty): static
    {
        $this->specialty = $specialty;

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

    public function getShow(): ?Show
    {
        return $this->show;
    }

    public function setShow(?Show $show): static
    {
        $this->show = $show;

        return $this;
    }
}
