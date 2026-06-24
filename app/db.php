<?php 
    class DataBase {
        //ПЕРЕМЕНЫЕ ДЛЯ ПОДКЛЮЧЕНИЯ К БД
        private $servername = "localhost";
        private $username = "root";
        private $password = "********";
        private $bdname = "sys";
        private $port = 3300;
        public $conn;
        function __construct(){
            $this->conn = new mysqli($this->servername, $this->username, $this->password,$this->bdname, $this->port);
            $this->conn->set_charset("utf8mb4");
            if($this->conn->connect_error){
                die("Connection failed " . $this->conn->connect_error);
            }
        }
        public function query($SQL){
            $result = $this->conn->query($SQL);
            return $result == false? 'not found': $result;
        }
        public function dissconnect(){
            $this->conn->close();
        }

    }
