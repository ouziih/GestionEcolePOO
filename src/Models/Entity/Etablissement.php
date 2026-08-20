<?php

// CREATE Table etablissements(
//     id SERIAL PRIMARY KEY,
//     nom VARCHAR(50) NOT null unique
// );

class Etablissement {
    private ?int $id = null;
    private string $etablissement; 

    public function __construct(?int $id,string $etablissement) {
        $this->id = $id;
        $this->etablissement = $etablissement;
    }

    public function getId(): ?int {
        return $this->id;
    }

    public function setId(?int $id): self {
        $this->id = $id;
        return $this;
    }

    public function getEtablissement(): string {
        return $this->etablissement;
    }

    public function setEtablissement(string $etablissement): self {
        $this->etablissement = $etablissement;
        return $this;
    }

     public static function toEntity(stdClass $obj): self
    {   
        return new self(id:$obj->id,etablissement: $obj->etablissement);
    }
}
