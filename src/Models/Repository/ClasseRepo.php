
<?php

require_once dirname(__DIR__)."/Entity/Statut.php";
require_once dirname(dirname(__DIR__))."/Core/Database.php";

class ClasseRepo
{

       public static function findAll():array{
        $sql = "SELECT c.id, c.nom as classe, e.id, e.nom as etablissement 
        FROM classes c inner join etablissements e on c.id_etablissement=e.id";
        $rows = Database::select($sql, [],false);
        $classes = [];
        
        foreach ($rows as $row) {
            
            $classes[]=Classe::toEntity($row);

        }
        return $classes;
    }
};
