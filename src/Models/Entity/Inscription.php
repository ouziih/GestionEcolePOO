<?php

// CREATE Table inscriptions(
//     id SERIAL PRIMARY KEY,
//     id_eleve int REFERENCES eleves(id),
//     id_annee int REFERENCES anneeScolaires(id),
//     id_classe int REFERENCES classes(id),
//     id_utilisateur int REFERENCES utilisateurs(id)

// );

class Inscription {
    private ?int $id;
    private Eleve $eleve;
    private AnneeScolaire $annee;
    private Classe $classe;
    private Utilisateur $utilisateur;

     public function __construct(?int $id, Eleve $eleve, AnneeScolaire $annee, Classe $classe, Utilisateur $utilisateur) {
        $this->id = $id;
        $this->eleve = $eleve;
        $this->annee = $annee;
        $this->classe = $classe;
        $this->utilisateur = $utilisateur;
    }

    public function getId(): ?int {
        return $this->id;
    }

    public function setId(?int $id): self {
        $this->id = $id;
        return $this;
    }

    public function getEleve(): Eleve {
        return $this->eleve;
    }

    public function setEleve(Eleve $eleve): self {
        $this->eleve = $eleve;
        return $this;
    }

    public function getAnnee(): AnneeScolaire {
        return $this->annee;
    }

    public function setAnnee(AnneeScolaire $annee): self {
        $this->annee = $annee;
        return $this;
    }

    public function getClasse(): Classe {
        return $this->classe;
    }

    public function setClasse(Classe $classe): self {
        $this->classe = $classe;
        return $this;
    }

    public function getUtilisateur(): Utilisateur {
        return $this->utilisateur;
    }

    public function setUtilisateur(Utilisateur $utilisateur): self {
        $this->utilisateur = $utilisateur;
        return $this;
    }
}
