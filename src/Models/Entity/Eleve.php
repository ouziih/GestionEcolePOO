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

class Eleve{
    private ?int $id;
    private Responsable $responsable;
    private string $ref;
    private string $prenom;
    private string $nom;
    private string $numero;
    private string $adresse;
    private Statut $statut;
};