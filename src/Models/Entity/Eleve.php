<?php

// CREATE TABLE eleves(
//     id SERIAL PRIMARY KEY,
//     id_responsable int REFERENCES responsables(id),
//     ref VARCHAR(50) not NULL,
//     prenom VARCHAR(50) not NULL,
//     nom VARCHAR(50) not NULL,
//     numero VARCHAR(50) not NULL,
//     adresse VARCHAR(50) DEFAULT null,
//     id_statut int REFERENCES statuts(id)
// );

class Eleve {
    private ?int $id;
    private Responsable $responsable;
    private string $ref;
    private string $prenom;
    private string $nom;
    private string $numero;
    private string $adresse;
    private StatutInscription $statut;


    public function __construct( Responsable $responsable, string $ref, string $prenom, string $nom, string $numero, string $adresse, StatutInscription $statut) {
        
        $this->responsable = $responsable;
        $this->ref = $ref;
        $this->prenom = $prenom;
        $this->nom = $nom;
        $this->numero = $numero;
        $this->adresse = $adresse;
        $this->statut = $statut;
    }

    public function getId(): ?int {
        return $this->id;
    }

    public function setId(?int $id): self {
        $this->id = $id;
        return $this;
    }

    public function getResponsable(): Responsable {
        return $this->responsable;
    }

    public function setResponsable(Responsable $responsable): self {
        $this->responsable = $responsable;
        return $this;
    }

    public function getRef(): string {
        return $this->ref;
    }

    public function setRef(string $ref): self {
        $this->ref = $ref;
        return $this;
    }

    public function getPrenom(): string {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): self {
        $this->prenom = $prenom;
        return $this;
    }

    public function getNom(): string {
        return $this->nom;
    }

    public function setNom(string $nom): self {
        $this->nom = $nom;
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

    public function getStatut(): StatutInscription {
        return $this->statut;
    }

    public function setStatut(StatutInscription $statut): self {
        $this->statut = $statut;
        return $this;
    }

    public static function toEntity(stdClass $obj) : self {
        return new self(
            responsable: Responsable::toEntity($obj),
            ref:$obj->ref,
            prenom: $obj->prenom,
            nom: $obj->nom,
            numero: $obj->numero,
            adresse: $obj->adresse,
            statut: StatutInscription::EN_ATTENTE
        );
    }
}
