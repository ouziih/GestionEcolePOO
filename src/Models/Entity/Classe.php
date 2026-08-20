<?php

// CREATE Table classes(
//     id SERIAL PRIMARY KEY,
//     id_etablissement int REFERENCES etablissements(id),
//     nom VARCHAR(50) NOT null unique
// );



class Classe {
    private ?int $id = null;
    private Etablissement $etablissement;
    private string $classe; 

    public function __construct(?int $id,Etablissement $etablissement, string $classe) {
        $this->id = $id;
        $this->etablissement = $etablissement;
        $this->classe = $classe;
    }

    public function getId(): ?int {
        return $this->id;
    }

    public function setId(?int $id): self {
        $this->id = $id;
        return $this;
    }

    public function getEtablissement(): Etablissement {
        return $this->etablissement;
    }

    public function setEtablissement(Etablissement $etablissement): self {
        $this->etablissement = $etablissement;
        return $this;
    }

    public function getClasse(): string {
        return $this->classe;
    }

    public function setClasse(string $classe): self {
        $this->classe = $classe;
        return $this;
    }

    public static function toEntity(stdClass $obj) : self {
         $res = new self(id: $obj->id,etablissement: Etablissement::toEntity($obj),classe: $obj->classe);
         return $res;
    }
}
