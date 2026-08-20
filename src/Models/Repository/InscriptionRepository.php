<?php

class InscriptionRepository
{

    public static function getAllInscriptionsAndEleves(int $idAnnee, int $page, string $recherche = "", string $classe = "", string $statut = "", int $elementsParPage = 4): array
    {
        $page = max(1, $page);
        $offset = ($page - 1) * $elementsParPage;

        $conditions = "WHERE i.id_annee = :id_annee";
        if ($recherche !== "") {
            $conditions .= " AND (e.prenom ILIKE :recherche OR e.nom ILIKE :recherche OR e.ref ILIKE :recherche OR r.prenom ILIKE :recherche OR r.nom ILIKE :recherche)";
        }
        if ($classe !== "") {
            $conditions .= " AND c.nom = :classe";
        }
        if ($statut !== "") {
            $conditions .= " AND s.nom = :statut";
        }

        $pagine = ["id_annee" => $idAnnee];
        if ($recherche !== "") {
            $pagine["recherche"] = "%$recherche%";
        }
        if ($classe !== "") {
            $pagine["classe"] = $classe;
        }
        if ($statut !== "") {
            $pagine["statut"] = $statut;
        }

        $sqlCount = "SELECT COUNT(*) as total
                     FROM inscriptions i
                     INNER JOIN eleves e ON e.id = i.id_eleve
                     INNER JOIN classes c ON c.id = i.id_classe
                     INNER JOIN responsables r ON r.id = e.id_responsable
                     INNER JOIN statuts s ON s.id = e.id_statut
                     $conditions";

        $resultCount = Database::select($sqlCount, $pagine, false);
        $totalElements = $resultCount[0]->total ?? 0;
        $totalPages = ceil($totalElements / $elementsParPage);

        if ($totalElements > 0) {
            $page = min($page, $totalPages);
            $offset = ($page - 1) * $elementsParPage;
        }

        $sql = "SELECT 
                    i.id AS id,
                    e.ref AS ref,
                    e.prenom AS prenom,
                    e.nom AS nom,
                    e.numero AS numero,
                    e.adresse AS adresse,
                    c.nom AS classe,
                    et.nom AS etablissement,
                    r.prenom AS prenom_responsable,
                    r.nom AS nom_responsable,
                    r.numero AS numero_responsable,
                    r.adresse AS adresse_responsable,
                    s.nom AS statut,
                    an.annee AS annee,
                    u.prenom AS prenom_utilisateur,
                    u.nom AS nom_utilisateur,
                    u.login AS login,
                    u.password AS password,
                    ro.role AS role
                FROM inscriptions i
                INNER JOIN eleves e ON e.id = i.id_eleve
                INNER JOIN classes c ON c.id = i.id_classe
                INNER JOIN etablissements et ON et.id = c.id_etablissement
                INNER JOIN responsables r ON r.id = e.id_responsable
                INNER JOIN statuts s ON s.id = e.id_statut
                INNER JOIN anneeScolaires an ON an.id = i.id_annee
                INNER JOIN utilisateurs u ON u.id = i.id_utilisateur
                INNER JOIN roles ro ON ro.id = u.role_id
                $conditions
                ORDER BY i.id ASC
                LIMIT :limit OFFSET :offset";

        $pagine["limit"] = $elementsParPage;
        $pagine["offset"] = $offset;

        $resultats = Database::select($sql, $pagine, false);

        $inscriptions = [];
        foreach ($resultats as $resultat) {
            $inscriptions[] = Inscription::toEntity($resultat);
        }

        return [
            'inscriptions' => $inscriptions,
            'totalElements' => $totalElements,
            'totalPages' => $totalPages,
            'currentPage' => (int)$page,
            'elementsParPage' => $elementsParPage
        ];
    }

}
