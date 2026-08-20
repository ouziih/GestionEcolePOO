<?php

class Router{
    private static array $routes = [
        '/' => [
            'controller' => 'EleveController.php',
            'classe'      => 'EleveController',
            'methode'    => 'liste'
        ],
        '/filtre' => [
            'controller' => 'EleveController.php',
            'classe'      => 'EleveController',
            'methode'    => 'filtre'
        ]

    ];

    private function __construct() {}

    private static function getUri():string{
        return parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
    } 

    

    public static function route():void{
        $uri = self::getUri();
        if(isset(self::$routes[$uri])){
            $controller = self::$routes[$uri]['controller'];
            $classe = self::$routes[$uri]['classe'];
            require_once dirname(__DIR__)."/Controllers/$controller";
            $action = self::$routes[$uri]['methode'];
            $classe::$action(); 
        }
        else {
            echo "PAGE 404";
        }
    }

};