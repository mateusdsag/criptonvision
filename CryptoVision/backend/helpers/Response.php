<?php

/*
|--------------------------------------------------------------------------
| CLASSE DE RESPOSTA JSON PADRONIZADA
|--------------------------------------------------------------------------
*/

class Response
{
    /*
    |--------------------------------------------------------------------------
    | RESPOSTA DE SUCESSO
    |--------------------------------------------------------------------------
    */

    public static function success(
        $message = "Sucesso",
        $data = [],
        $status = 200
    ) {

        http_response_code($status);

        echo json_encode([

            "success" => true,

            "message" => $message,

            "data" => $data,

            "timestamp" => date("Y-m-d H:i:s")

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | RESPOSTA DE ERRO
    |--------------------------------------------------------------------------
    */

    public static function error(
        $message = "Erro interno",
        $status = 500,
        $errors = []
    ) {

        http_response_code($status);

        echo json_encode([

            "success" => false,

            "message" => $message,

            "errors" => $errors,

            "timestamp" => date("Y-m-d H:i:s")

        ]);
    }
}