<?php
class OptionSetModel{
    private $conn;
    private $table_sets = 'option_set';
    private $table_choices = 'option_choice';

    public function __construct($connection){
        $this->conn = $connection;
    }

    // Obtiene la lista de "Tipos de respuesta" (ej. "Escala 1-5", "Frecuencia")
    public function findAllSets(){
        $sqlQuery = "SELECT * FROM " . $this->table_sets . " ORDER BY set_id ASC";

        try{
            $stmt = $this->conn->prepare($sqlQuery);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }catch(PDOException $ex){
            error_log("Error en OptionSetModel en el método findAllSets(): " . $ex->getMessage());
            
            return [];
        }
    }

    /* Obtiene las opciones específicas para un tipo (ej. "Mañana", "Tarde", "Noche")
    (Este lo usaremos después, en el formulario del ESTUDIANTE)  */
    public function findChoicesBySetID($set_id) {
        $slqQuery = "SELECT * FROM " . $this->table_choices . " 
                  WHERE set_id = :set_id 
                  ORDER BY choice_value ASC"; // Ordena 1, 2, 3...
        try {
            $stmt = $this->conn->prepare($slqQuery);
            $stmt->bindParam(':set_id', $set_id, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }catch(PDOException $ex){
            error_log("Error en OptionSetModel::findChoicesBySetID(): " . $ex->getMessage());
            
            return [];
        }
    }

    // Busca todas las "Opciones" (ej. "Mañana", "Tarde", "Noche")
    /*Selecciona 'choice_text' y se renombra a 'choice_label'
        Ordenamos por 'choice_value' */
    public function findAllChoices(){
        $sqlQuery = "SELECT set_id, choice_value, choice_text AS choice_label 
                     FROM " . $this->table_choices . " 
                     ORDER BY set_id, choice_value ASC";
        
        try{
            $stmt = $this->conn->prepare($sqlQuery);
            $stmt->execute();
            $choicesBySet = [];

            while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
                $choicesBySet[$row['set_id']][] = $row;
            }

            return $choicesBySet;
        }catch(PDOException $ex){
            error_log("Error en OptionSetModel en el método findAllChoices(): " . $ex->getMessage());
            return [];
        }
    }
}
?>