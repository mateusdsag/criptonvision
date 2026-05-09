<?php

/*
|--------------------------------------------------------------------------
| CLASSE DE CONEXÃO PDO
|--------------------------------------------------------------------------
| Responsável por conectar o sistema ao MySQL
| usando PDO com tratamento de erros.
|--------------------------------------------------------------------------
*/

class Database
{
    /*
    |--------------------------------------------------------------------------
    | CONFIGURAÇÕES DO BANCO
    |--------------------------------------------------------------------------
    */

    private $host = "localhost";

    private $database_name = "cryptovision";

    private $username = "root";

    private $password = "";

    /*
    |--------------------------------------------------------------------------
    | CONEXÃO PDO
    |--------------------------------------------------------------------------
    */

    public $connection;

    /*
    |--------------------------------------------------------------------------
    | MÉTODO DE CONEXÃO
    |--------------------------------------------------------------------------
    */

    public function connect()
    {
        $this->connection = null;

        try {

            $this->connection = new PDO(

                "mysql:host=" . $this->host .
                ";dbname=" . $this->database_name .
                ";charset=utf8",

                $this->username,

                $this->password
            );

            /*
            |--------------------------------------------------------------------------
            | CONFIGURAÇÕES IMPORTANTES PDO
            |--------------------------------------------------------------------------
            */

            $this->connection->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            $this->connection->setAttribute(
                PDO::ATTR_DEFAULT_FETCH_MODE,
                PDO::FETCH_ASSOC
            );

        } catch (PDOException $exception) {

            die(

                json_encode([

                    "success" => false,

                    "message" => "Erro na conexão com banco de dados.",

                    "error" => $exception->getMessage()

                ])
            );
        }

        return $this->connection;
    }
}