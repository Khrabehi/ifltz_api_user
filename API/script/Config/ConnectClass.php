<?php

namespace Config;

use ExceptionHandle\PDOError;
use PDOException;

require_once __DIR__ ."/Connection.php";

class ConnectClass{

    private string $dsn;
    private string $login;
    private string $password;

    function __construct(){
        if (getenv("HOST") == null || getenv("DATABASE") == null || getenv("USER") == null || getenv("PASSWORD") == null){
            throw new PDOException("ENV variable not found");
        }
        $this->dsn = "mysql:host=".getenv("HOST").";dbname=".getenv("DATABASE").";charset=UTF8";
        $this->login = getenv("USER");
        $this->password = getenv("PASSWORD");
    }

    function connect(): int|Connection
    {
        try {
            echo "  ";
            $connection = new Connection($this->dsn,$this->login,$this->password);
        }catch (PDOException $e){
            throw new PDOException($e->getMessage(), $e->getCode(), $e);
        }
        return $connection;
    }


}
