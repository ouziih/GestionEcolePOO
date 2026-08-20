<?php

// CREATE TABLE transferts(
//     id SERIAL PRIMARY KEY,
//     id_inscription int REFERENCES inscriptions(id),
//     type type 
// );

require_once dirname(__DIR__)."/Entity/StatutTransfert.php";


class Transfert {
    private int $id;
    private string $etablissement_sortant;
    private string $etablissement_entrant;
    private Inscription $inscription;
    private StatutTransfert $statut;

    public function __construct(int $id, string $etablissement_sortant,
                                string $etablissement_entrant,
                                Inscription $inscription, StatutTransfert $statut) {
        $this->id = $id;
        $this->etablissement_sortant = $etablissement_sortant;
        $this->etablissement_entrant = $etablissement_entrant;
        $this->inscription = $inscription;
        $this->statut = $statut;
    }

    public function getId(): int {
        return $this->id;
    }

    public function setId(int $id): self {
        $this->id = $id;
        return $this;
    }

    public function getInscription(): Inscription {
        return $this->inscription;
    }

    public function setInscription(Inscription $inscription): self {
        $this->inscription = $inscription;
        return $this;
    }

    public function getEtablissemententrant(): string
    {
        return $this->etablissement_entrant;
    }

    public function getEtablissementSortant(): string
    {
        return $this->etablissement_sortant;
    }

    public function setEtablissemententrant(string $etablissement_entrant): void
    {
        $this->etablissement_entrant = $etablissement_entrant;
    }

    public function setEtablissementSortant(string $etablissement_sortant): void
    {
        $this->etablissement_sortant = $etablissement_sortant;
    }


     public function getStatut(): StatutTransfert
    {
        return $this->statut;
    }

     public function setStatut(StatutTransfert $statut): void
    {
        $this->statut = $statut;
    }


}
