<?php

class UtilisateurRepo
{

    public static function findConnecte(): ?Utilisateur
    {
        $sql = "SELECT u.prenom, u.nom, u.login, u.password, r.role AS role
                FROM utilisateurs u
                INNER JOIN roles r ON r.id = u.role_id
                LIMIT 1";
        $rows = Database::select($sql, [], false);
        if (!empty($rows)) {
        
            return Utilisateur::toEntity($rows[0]);
            
        }
        return null;
    }

}
