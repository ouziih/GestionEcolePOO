<?php

// CREATE Table classes(
//     id SERIAL PRIMARY KEY,
//     id_etablissement int REFERENCES etablissements(id),
//     nom VARCHAR(50) NOT null unique
// );

class Classe{
    private ?int $id = null;
    private Etablissement $etablissement;
    private string $classe; 
};