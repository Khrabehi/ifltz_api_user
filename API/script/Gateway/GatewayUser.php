<?php

namespace Gateway;

use Config\ConnectClass;
use Config\Connection;
use PDO;
use PDOException;

class GatewayUser
{
    /**
     * @var Connection
     */
    private Connection $connection;

    public function __construct()
    {
        try{
            $this->connection = (new ConnectClass)->connect();
        }catch(PDOException $e){
            throw new PDOException($e->getMessage(), $e->getCode(), $e);
        }
    }

    public function getUserPassword(string $pseudo,string $password, string $idComputer): array
    {
        $query = "SELECT password,connected FROM `user` WHERE pseudo = :pseudo";
        $this->connection->executeQuery($query, array(
            ':pseudo' => array($pseudo, PDO::PARAM_STR)
        ));
        $result = $this->connection->getResults();
        if(empty($result)) {
            return array("no user");
        }else if ($result[0]['connected']!='none'){
            return array("already connected");
        }else{
            $parts = explode('$', $result[0]['password']);
                if (count($parts) !== 2) {
                    return array("wrong password"); 
                }
                $salt = $parts[0];
                $storedHash = $parts[1];
                $saltedPassword = mb_convert_encoding($password . $salt, 'UTF-8');
                $hash = hash('sha256', $saltedPassword);
                if($hash === $storedHash) {
                    if($idComputer != 'none'){
                        $query = "UPDATE `user` SET connected = :idComputer WHERE pseudo = :pseudo";
                        $this->connection->executeQuery($query, array(
                            ':idComputer'=> array($idComputer, PDO::PARAM_STR),
                            ':pseudo' => array($pseudo, PDO::PARAM_STR)
                        ));
                    }
                    $query = "SELECT id,pseudo,email FROM `user` WHERE pseudo = :pseudo";
                    $this->connection->executeQuery($query, array(
                        ':pseudo' => array($pseudo, PDO::PARAM_STR)
                    ));
                    return $this->connection->getResults();
                }else{
                    return array("wrong password");
            }
        }
    }

    public function getUserById(String $id,String $pseudo, String $idComputer): array
    {
        $query = "SELECT id,pseudo,email,connected FROM `user` WHERE id = :id";
        $this->connection->executeQuery($query, array(
            ':id' => array($id, PDO::PARAM_STR)
        ));
        $result = $this->connection->getResults();
        if(empty($result)) {
            return array("error");
        }else if ($result[0]['pseudo']==$pseudo){
            if($result[0]['connected']!=$idComputer){
                return array("already connected");
            }else{
                $query = "UPDATE `user` SET connected = :idComputer WHERE id = :id";
                $this->connection->executeQuery($query, array(
                    ':idComputer'=> array($idComputer, PDO::PARAM_STR),
                    ':id' => array($id, PDO::PARAM_STR)
                ));
                return $result;
            }
        }else{
            return array("wrong id/pseudo couple");
        }
    }

    public function addUser(String $email,String $pseudo, String $password): int
    {
        $query = "SELECT pseudo FROM `user` WHERE pseudo = :pseudo";
        $this->connection->executeQuery($query, array(
            ':pseudo' => array($pseudo, PDO::PARAM_STR)
        ));
        $result1=$this->connection->getResults();
        $query = "SELECT email FROM `user` WHERE email = :email";
        $this->connection->executeQuery($query, array(
            ':email' => array($email, PDO::PARAM_STR)
        ));
        $result2=$this->connection->getResults();
        if (empty($result1[0]) && empty($result2[0])){
            $query = "INSERT INTO `user`(email,pseudo,password) VALUES(:email, :pseudo, :password)";
            $this->connection->executeQuery($query, array(
                ':email' => array($email,PDO::PARAM_STR),
                ':pseudo' => array($pseudo, PDO::PARAM_STR),
                ':password' => array($password, PDO::PARAM_STR)
            ));
        }else if(!empty($result1[0])){
            return 475;
        }else if(!empty($result2[0])){
            return 476;
        }
        return 200;
    }

    public function getAllUsers(): ?array
    {
        $query = "SELECT pseudo FROM `user`";
        $this->connection->executeQuery($query);
        $result = $this->connection->getResults();
        if(empty($result))
            return null;
        return $result;
    }

    public function disconnected(String $pseudo): String
    {
        $query = "UPDATE `user` SET connected = 'none' WHERE pseudo = :pseudo";
        $this->connection->executeQuery($query, array(
            ':pseudo' => array($pseudo, PDO::PARAM_STR)
        ));
        $query = "SELECT connected FROM `user` WHERE pseudo = :pseudo";
        $this->connection->executeQuery($query, array(
            ':pseudo' => array($pseudo, PDO::PARAM_STR)
        ));
        $result = $this->connection->getResults();
        if(empty($result))
            return 'error';
        else if($result[0]['connected']!='none'){
            return 'notWorking';
        }else{
            return "OK";
        }
    }
}
