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
    private string $nom;
    private string $numero;
    private string $adresse;

    public function __construct(string $prenom, string $nom ,string $numero, string $adresse) {
        $this->prenom = $prenom;
        $this->nom = $nom;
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


    public function setNom(string $nom): self {
        $this->nom = $nom;
        return $this;
    }

    public function getNom(): string {
        return $this->nom;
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

    public static function toEntity(stdClass $obj): self
    {
        return new self(
            prenom: $obj->prenom_responsable,
            nom: $obj->nom_responsable,
            numero: $obj->numero,
            adresse: $obj->adresse
        );
    }
}
