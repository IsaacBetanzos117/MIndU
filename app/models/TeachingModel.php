<?php
require_once 'BaseModel.php';
class TeachingModel extends BaseModel{
    public $table = "teaching";

    public function __construct($connection){
        parent::__construct($connection);
    }

    public function save(){
        if(empty($this->name) || empty($this->password)){
            error_log("Faltan datos requeridos para la inserción del estudiante.");
            return false;
        }

        $sqlQuery = "INSERT INTO " . $this->table . " (name, paternal_last_name, maternal_last_name, sex, username, password)
                    VALUES (:name, :paternal_last_name, :maternal_last_name, :sex, :username, :password)";
        $stmt = $this->conn->prepare($sqlQuery);
        
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':paternal_last_name', $this->paternal_last_name);
        $stmt->bindParam(':maternal_last_name', $this->maternal_last_name);
        $stmt->bindParam(':sex', $this->sex);
        $stmt->bindParam(':username', $this->username);
        $stmt->bindParam(':password', $this->password);
        
        try{
            $insert = $stmt->execute();
            return $insert;
        }catch(PDOException $e){
            error_log("Execute fallido: " . $e->getMessage());
            return false;
        }
    }
}
?>