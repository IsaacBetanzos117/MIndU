<?php
require_once 'BaseModel.php'; 

class ActivityModel extends BaseModel{
    protected $table = 'mindfulnessactivity';
    public $activity_name;
    public $description;
    public $duration;
    public $purpose;
    public $difficulty_level;
    public $resource_id; // FK
    
    public function __construct($connection){
        parent::__construct($connection);
    }

    public function save(){
        if(empty($this->activity_name) || empty($this->description) || empty($this->resource_id) || empty($this->purpose)){
            error_log("Faltan datos obligatorios para la inserción de la actividad.");
            return false;
        }
        
        // SENTENCIA SQL (Omitimos el ID, created_date y updated_date por ser AUTO)
        $sqlQuery = "INSERT INTO {$this->table} 
                (activity_name, description, duration, purpose, resource_id)
                VALUES (:name, :desc, :duration, :purpose, :resource_id)";
        
        $stmt = $this->conn->prepare($sqlQuery);
        
        try{
            $result = $stmt->execute([
                ':name' => $this->activity_name,
                ':desc' => $this->description,
                ':duration' => $this->duration,
                ':purpose' => $this->purpose,
                ':resource_id' => $this->resource_id,
            ]);
            
            return $result;
        }catch(PDOException $e){
            error_log("Error al insertar actividad: " . $e->getMessage());
            
            return false;
        }
    }

    public function searchActivities($criterium): array {
        $search = "%{$criterium}%";
        $sqlQuery = "SELECT * FROM {$this->table} WHERE activity_name LIKE :search OR purpose LIKE :search";           
        $stmt = $this->conn->prepare($sqlQuery);
        $stmt->execute([':search' => $search]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
}