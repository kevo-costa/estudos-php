<?php

namespace Kevin\Cursos\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'cursos')]
class Curso
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private int $id;

    #[ORM\Column(type: 'string')]
    private string $nomeCurso;

    #[ORM\Column(type: 'integer')]
    private int $ch;

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function getNomeCurso(): string
    {
        return $this->nomeCurso;
    }

    public function setNomeCurso(string $nome): void
    {
        $this->nomeCurso = $nome;
    }

    public function getCh(): int
    {
        return $this->ch;
    }

    public function setCh(int $ch): void
    {
        $this->ch = $ch;
    }
}