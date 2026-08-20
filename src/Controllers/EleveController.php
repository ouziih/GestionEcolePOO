<?php
require_once dirname(__DIR__)."/Models/Repository/ClasseRepo.php";
require_once dirname(__DIR__)."/Models/Repository/EtablissementRepo.php";
require_once dirname(__DIR__)."/Models/Repository/InscriptionRepository.php";
require_once dirname(__DIR__)."/Models/Repository/AnneeScolaireRepo.php";
require_once dirname(__DIR__)."/Models/Repository/UtilisateurRepo.php";
require_once dirname(__DIR__)."/Models/Entity/AnneeScolaire.php";
require_once dirname(__DIR__)."/Models/Entity/Classe.php";
require_once dirname(__DIR__)."/Models/Entity/Eleve.php";
require_once dirname(__DIR__)."/Models/Entity/Etablissement.php";
require_once dirname(__DIR__)."/Models/Entity/Inscription.php";
require_once dirname(__DIR__)."/Models/Entity/Responsable.php";
require_once dirname(__DIR__)."/Models/Entity/Role.php";
require_once dirname(__DIR__)."/Models/Entity/Statut.php";
require_once dirname(__DIR__)."/Models/Entity/StatutInscription.php";
require_once dirname(__DIR__)."/Models/Entity/StatutTransfert.php";
require_once dirname(__DIR__)."/Models/Entity/Transfert.php";
require_once dirname(__DIR__)."/Models/Entity/Utilisateur.php";


class EleveController{
    public static function liste() : void {
        $page = (int)($_GET['page'] ?? 1);
        $recherche = $_GET['search'] ?? "";
        $classe = $_GET['classe'] ?? "";
        $statut = $_GET['statut'] ?? "";

        if ($page < 1) {
            $page = 1;
        }

        $datas = [
            "donnees" => InscriptionRepository::getAllInscriptionsAndEleves(1, $page, $recherche, $classe, $statut),
            "classes" => ClasseRepo::findAll(),
            "recherche" => $recherche,
            "classeSelectionnee" => $classe,
            "statutSelectionne" => $statut,
            "anneeActuelle" => AnneeScolaireRepo::findById(1),
            "utilisateurConnecte" => UtilisateurRepo::findConnecte(),
        ];
        require_once dirname(__DIR__)."/Views/NOTESVIEWS.html.php";
    }
};
