<?php
class DatabaseComidApp
{
    private $host = "localhost";
    private $dbName = "comidapp";
    private $username = "root";
    private $password = "";
    private $connB;

    public function __construct()
    {
        //  DSN correcto + charset (evita problemas de acentos y mejora compatibilidad)
        $dsnB = "mysql:host={$this->host};dbname={$this->dbName};charset=utf8mb4";
        try {
            $this->connB = new PDO(
                $dsnB,
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                ]
            );
        } catch (PDOException $e) {
            echo "Error de conexión: " . $e->getMessage();
        }
    }

    public function getConnection()
    {
        // (Compatibilidad) Si por alguna razón no quedó seleccionado el schema, lo forzamos.
        if ($this->connB) {
            $this->connB->exec("USE {$this->dbName}");
        }
        return $this->connB;
    }
}
?>
