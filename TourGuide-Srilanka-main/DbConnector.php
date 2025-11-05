<?php

class DbConnector{
    
    private $hostname = "localhost";
    private $dbname = "tourism";
    private $dbuser = "root";
    private $dbpwd = "";
    
    public function getConnection() {
        $dsn = "mysql:host=".$this->hostname.";dbname=".$this->dbname;
        
        try {
            $con= new PDO($dsn, $this->dbuser, $this->dbpwd);
            return $con;
        } catch (PDOException $exc) {
            die("Connection failed".$exc->getMessage());
        }
        }
}

?>

