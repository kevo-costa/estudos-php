<?php

namespace Kevin\Cursos\Entity;

/**
 * @Entity
 */
class Curso
{
    /**
     * @Id
     * @GeneratedValue
     * @Column(type="integer")
     */
    private int $id;

    /**
     * @Column(type="string")
    */
    private string $nomeCurso;

    /**
     * @Column(type="integer")
    */
    private int $ch;

    public function getId(): int
    {
        return $this->id;
    }


    public function setId($id): self
    {
        $this->id = $id;
        return $this;
    }

    public function getNomeCurso(): string
    {
        return $this->nomeCurso;
    }

    public function setNomeCurso($nome)
    {
        $this->nomeCurso = $nome;
    }

    public function getCh(): int
    {
        return $this->ch;
    }

    public function setCh($ch)
    {
        $this->ch = $ch;
    }

}
