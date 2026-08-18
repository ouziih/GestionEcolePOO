<?php

// CREATE Table statuts(
//     id SERIAL PRIMARY KEY,
//     nom VARCHAR(50) NOT NULL
// );

class Statut {
    private ?int $id = null;
    private string $statut; 

    public function __construct(?int $id, string $statut) {
        $this->id = $id;
        $this->statut = $statut;
    }

    public function getId(): ?int {
        return $this->id;
    }

    public function setId(?int $id): self {
        $this->id = $id;
        return $this;
    }

    public function getStatut(): string {
        return $this->statut;
    }

    public function setStatut(string $statut): self {
        $this->statut = $statut;
        return $this;
    }
}

