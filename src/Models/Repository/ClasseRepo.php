
<?php

require_once dirname(__DIR__)."/Entity/Statut.php";
require_once dirname(dirname(__DIR__))."/Core/Database.php";

class ClasseRepo
{

       public static function findAll():array{
        $sql = "SELECT * FROM statuts";
        $rows = Database::select($sql, [],false);
        $statuts = [];
        foreach ($rows as $row) {
            $statuts[]=new Statut($row['id'],  $row['nom']);
        }
        return $statuts;
    }
};
