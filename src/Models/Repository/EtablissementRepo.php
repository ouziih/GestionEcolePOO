<?php

class EtablissementRepo{
     public static function findById(int $id): ?Etablissement
    {

        $sql = "SELECT * FROM etablissements where id = :id";
        $row = Database::select($sql, ["id" => $id]);
        if (!empty($row)) {
            $etablissement = new Etablissement($row['id'], $row['nom']);
            return $etablissement;
        }
        return null;
    }
}