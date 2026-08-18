<?php

// CREATE TABLE responsables(
//     id SERIAL PRIMARY KEY,
//     prenom VARCHAR(50) not NULL,
//     nom VARCHAR(50) not NULL,
//     numero VARCHAR(50) not NULL,
//     adresse VARCHAR(50) NOT NULL
// );

class Responsable {
    private ?int $id;
    private string $prenom;
    private string $numero;
    private string $adresse;

    public function __construct(?int $id, string $prenom, string $numero, string $adresse) {
        $this->id = $id;
        $this->prenom = $prenom;
        $this->numero = $numero;
        $this->adresse = $adresse;
    }

    public function getId(): ?int {
        return $this->id;
    }

    public function setId(?int $id): self {
        $this->id = $id;
        return $this;
    }

    public function getPrenom(): string {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): self {
        $this->prenom = $prenom;
        return $this;
    }

    public function getNumero(): string {
        return $this->numero;
    }

    public function setNumero(string $numero): self {
        $this->numero = $numero;
        return $this;
    }

    public function getAdresse(): string {
        return $this->adresse;
    }

    public function setAdresse(string $adresse): self {
        $this->adresse = $adresse;
        return $this;
    }
}
