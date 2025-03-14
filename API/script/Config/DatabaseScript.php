<?php

namespace Config;

use PDOException;

class DatabaseScript {

    private Connection $connection;
    public function __construct() {
        try{
            $this->connection = (new ConnectClass)->connect();
        }catch(PDOException $e){
            throw new PDOException($e->getMessage(), $e->getCode(), $e);
        }
    }

    public function executeScript(): void
    {
        $queryScript = '
CREATE TABLE `user` (
  `id` char(36) DEFAULT UUID(),
  `pseudo` varchar(100) NOT NULL,
  `password` varchar(400) NOT NULL,
  `email` varchar(200),
  `connected` varchar(10) NOT NULL DEFAULT \'none\'
)ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

 ';
        $this->connection->executeQuery($queryScript);
    }
}
