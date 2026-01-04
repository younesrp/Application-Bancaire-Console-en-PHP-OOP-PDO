<?php
namespace Config;

class Database
{
    private $host = "127.0.0.1"; 
    private $dbname = "LMBANK";
    private $username = "root";
    private $password = ""; 
    
    private $port = 3307;
    private $conn;

    public function creer_conn()
    {
        $this->conn = null;
        try 
        {
            $dsn = "mysql:host=" . $this->host . 
                   ";port=" . $this->port . 
                   ";dbname=" . $this->dbname . 
                   ";charset=utf8mb4";
            
            echo "Tentative de connexion à: " . $dsn . "\n"; // Debug
            
            $this->conn = new \PDO($dsn, $this->username, $this->password, [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                \PDO::ATTR_EMULATE_PREPARES => false,
                \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
            ]);
            
            echo "Connexion réussie!\n";
        } 
        catch(\PDOException $exception)
        {
            $message = "Erreur de connexion : " . $exception->getMessage() . "\n";
            $message .= "DSN: " . $dsn . "\n";
            $message .= "User: " . $this->username . "\n";
            throw new \Exception($message);
        }
        return $this->conn; 
    }
}
?>