<?php

// CREATE TABLE utilisateurs(
//     id SERIAL PRIMARY KEY,
//     prenom VARCHAR(50) not NULL,
//     nom VARCHAR(50) not NULL,
//     login VARCHAR(50) UNIQUE NOT NULL,
//     password VARCHAR(50) NOT NULL,
//     role_id int REFERENCES roles(id)
// );

class Utilisateur {
    private ?int $id = null;
    private string $prenom;
    private string $nom;
    private string $login;
    private string $password;
    private Role $role;

    public function __construct(string $prenom, string $nom, string $login, string $password, Role $role) {
        $this->prenom = $prenom;
        $this->nom = $nom;
        $this->login = $login;
        $this->password = $password;
        $this->role = $role;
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

    public function getNom(): string {
        return $this->nom;
    }

    public function setNom(string $nom): self {
        $this->nom = $nom;
        return $this;
    }

    public function getLogin(): string {
        return $this->login;
    }

    public function setLogin(string $login): self {
        $this->login = $login;
        return $this;
    }

    public function getPassword(): string {
        return $this->password;
    }

    public function setPassword(string $password): self {
        $this->password = $password;
        return $this;
    }

    public function getRole(): Role {
        return $this->role;
    }

    public function setRole(Role $role): self {
        $this->role = $role;
        return $this;
    }

     public static function toEntity(stdClass $obj): self
    {
        return new self(
            prenom: $obj->prenom,
            nom: $obj->nom,
            login: $obj->login,
            password: $obj->password,
            role: Role::toEntity($obj)
        );
    }
}


