<?php

// CREATE TABLE transferts(
//     id SERIAL PRIMARY KEY,
//     id_inscription int REFERENCES inscriptions(id),
//     type type 
// );


class Transfert {
    private int $id;
    private Inscription $inscription;
    private string $type;

    public function __construct(int $id, Inscription $inscription, string $type) {
        $this->id = $id;
        $this->inscription = $inscription;
        $this->type = $type;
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

    public function getType(): string {
        return $this->type;
    }

    public function setType(string $type): self {
        $this->type = $type;
        return $this;
    }
}
