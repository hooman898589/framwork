<?php

namespace Conn;


class database{
    private static ?database $instance=null;
    private static  $backup=null;
    private function __construct(){
        $servername = "127.0.0.1";
        $username = "root";
        $password = "";
        $dbname = "framework";
        try {
            $conn = new \PDO(
                "mysql:host=$servername;dbname=$dbname",
                $username,
                $password
            );

            $conn->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
            self::$backup=$conn;
            $this->conn = $conn;

        } catch (\PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }

    }
    public static function getInstance(){
        if(is_null(self::$instance)){
            self::$instance = new database();
        }
        return self::$instance;
    }
    public function getConnection()
    {

        return $this->conn;

    }
    public function close()
    {
        $this->conn = null;
        $this->conn = self::$backup;
    }
}
?>