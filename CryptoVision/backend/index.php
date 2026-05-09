<?php

/*
|--------------------------------------------------------------------------
| HEADERS CORS
|--------------------------------------------------------------------------
*/

header("Access-Control-Allow-Origin: *");

header("Access-Control-Allow-Headers: *");

header("Access-Control-Allow-Methods: *");

header("Content-Type: application/json");

/*
|--------------------------------------------------------------------------
| IMPORTAÇÕES
|--------------------------------------------------------------------------
*/

require_once "config/database.php";

require_once "helpers/Response.php";

/*
|--------------------------------------------------------------------------
| TESTE DA API
|--------------------------------------------------------------------------
*/

try {

    /*
    |--------------------------------------------------------------------------
    | TESTA CONEXÃO
    |--------------------------------------------------------------------------
    */

    $database = new Database();

    $connection = $database->connect();

    /*
    |--------------------------------------------------------------------------
    | RESPOSTA
    |--------------------------------------------------------------------------
    */

    Response::success(

        "CryptoVision API funcionando corretamente.",

        [

            "server" => "online",

            "database" => "connected"

        ]
    );

} catch (Exception $e) {

    Response::error(

        "Erro ao iniciar sistema.",

        500,

        [

            $e->getMessage()

        ]
    );
}