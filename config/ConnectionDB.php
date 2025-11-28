<?php
class ConnectionDB{
    private $server = "localhost";
    private $user = "root";
    private $password = "";
    private $db = "sistemaMindfulness";
    private $conn;

    public function __construct(){
        $cadenaConexion = "mysql:host=".$this->server.";dbname=".$this->db."; charset=utf8";
        try{
            $this->conn = new PDO($cadenaConexion, $this->user, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
        }catch(Exception $e){
            $this->conn = "Error de conexión";
            echo "Error: " . $e->getMessage();
            die("Error de conexión a la base de datos '$this->db': " . $e->getMessage());
        }
    }

    public function openConnection(){
        return $this->conn;
    }
    /*
    // Crear conexión a la base de datos.
    try {
        $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        echo "Conectado exitosamente a $dbname en $host.";
    } catch (PDOException $pe) {
        die("No se pudo conectar a la base de datos $dbname :" . $pe->getMessage());
    }*/
}
?>