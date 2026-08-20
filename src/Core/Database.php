<?php


class Database
{
    private function __construct() {}

    public static function getInstance(): ?PDO
    {
        try {
            $host = 'localhost';
            $dbname = 'gestionecole';
            $user = 'ousmanegn';
            $password = 'ousmaneGN';

            $dsnPostgres = "pgsql:host=$host;dbname=$dbname;";

            return new PDO($dsnPostgres, $user, $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ
            ]);
        } catch (\PDOException $e) {
            error_log("Connexion PostgreSQL échouée : " . $e->getMessage());
            return null;
        }
    }

    public static function select(string $sql, array $datas = [], bool $single = true): array
    {
        $pdo = self::getInstance();

        $statement = $pdo->prepare($sql);

        $statement->execute($datas);

        $result = $single ? $statement->fetch() : $statement->fetchAll();
        return $result;
    }

    public static function modify(string $sql, array $datas = []): int
    {
        $pdo = self::getInstance();

        $statement = $pdo->prepare($sql);
        $statement->execute($datas);

        if (str_starts_with(strtoupper(trim($sql)), 'INSERT')) {
            return (int) $pdo->lastInsertId();
        }

        return $statement->rowCount();
    }
}
