<?php
class Database
{
    private $host;
    private $username;
    private $password;
    private $dbname;
    private $conn;

    public function __construct($config, $dbname = null)
    {
        $this->host = $config['host'];
        $this->username = $config['username'];
        $this->password = $config['password'];
        $this->dbname = $dbname;
    }
    public function connect($withDB = true)
    {
        $dns = $withDB ? "mysql:host={$this->host};dbname={$this->dbname};charset=utf8" : "mysql:host={$this->host};charset=utf8";
        try {
            $this->conn = new PDO($dns, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $this->conn;
        } catch (PDOException $e) {
            die("Conection failed: " . $e->getMessage());
        }
    }
}
