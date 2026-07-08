<?php

class Database{

    private $host = "localhost";
    private $dbname = "wfm_system";
    private $username = "root";
    private $password = "fb_123";

    public $conn;

    public function connect(){

        $this->conn = null;

        try{

            $this->conn = new PDO(
                "mysql:host=".$this->host.";dbname=".$this->dbname,
                $this->username,
                $this->password
            );

            $this->conn->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            $this->conn->exec("SET NAMES utf8");

        }catch(PDOException $e){

            die("Database Connection Failed : ".$e->getMessage());

        }

        return $this->conn;

    }

}
?>