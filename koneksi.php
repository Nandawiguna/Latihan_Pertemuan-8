<?php

class database
{
    protected $conn;

    public function __construct()
    {
        $this->connect();
    }

    public function connect()
    {
        $this->conn = new mysqli('localhost', 'root', '', 'weeb_db');

        if ($this->conn->connect_error) {
            die('Connect failed: ' . $this->conn->connect_error);
        }

        $this->conn->set_charset('utf8mb4');
    }

    public function getConnection()
    {
        return $this->conn;
    }
}

$db = new database();
$conn = $db->getConnection();