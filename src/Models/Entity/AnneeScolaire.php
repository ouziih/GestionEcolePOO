<?php

// CREATE TABLE anneeScolaires(
//     id SERIAL PRIMARY KEY,
//     annee VARCHAR(50) 
// );

class AnneeScolaire {
    private ?int $id;
    private string $annee;

     public function __construct(string $annee) {
        $this->annee = $annee;
    }

    public function getId(): ?int {
        return $this->id;
    }

    public function setId(?int $id): self {
        $this->id = $id;
        return $this;
    }

    public function getAnnee(): string {
        return $this->annee;
    }

    public function setAnnee(string $annee): self {
        $this->annee = $annee;
        return $this;
    }

    public static function toEntity(stdClass $obj) : self {
        return new self(annee: $obj->annee);
    }
}
