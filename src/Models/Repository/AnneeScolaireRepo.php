<?php

class AnneeScolaireRepo
{

    public static function findById(int $id): ?AnneeScolaire
    {
        $sql = "SELECT * FROM anneeScolaires WHERE id = :id";
        $rows = Database::select($sql, ["id" => $id], false);
        if (!empty($rows)) {
            return AnneeScolaire::toEntity($rows[0]);
        }
        return null;
    }

}
