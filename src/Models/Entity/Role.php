<?php

// CREATE TABLE roles(
//     id SERIAL PRIMARY KEY,
//     role VARCHAR(50) NOT null
// );

class Role {
    private ?int $id = null;
    private string $role; 

    public function __construct(string $role) {
        $this->role = $role;
    }

    public function getId(): ?int {
        return $this->id;
    }

    public function setId(?int $id): self {
        $this->id = $id;
        return $this;
    }

    public function getRole(): string {
        return $this->role;
    }

    public function setRole(string $role): self {
        $this->role = $role;
        return $this;
    }


    public static function toEntity(stdClass $obj) : self {
        return new self(role: $obj->role);
    }    
}
