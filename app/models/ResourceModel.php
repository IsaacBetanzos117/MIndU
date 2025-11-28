<?php
require_once 'BaseModel.php';
class ResourceModel extends BaseModel{
    protected $table = 'resource';
    public $resource_id;
    public $type;
    public $title;
    public $url;

    public function __construct($connection){
        parent::__construct($connection);
    }

    public function save(){
        if(empty($this->title) || empty($this->url) || empty($this->type)){
            error_log("Faltan datos obligatorios: título, URL o tipo.");
            return false;
        }

        $sql = "INSERT INTO {$this->table} (type, title, url) VALUES (:type, :title, :url)";
        $stmt = $this->conn->prepare($sql);
        
        try{
            $insert = $stmt->execute([':type' => $this->type, ':title' => $this->title, ':url' => $this->url]);
            
            return $insert;
        }catch(PDOException $ex){
            error_log("Error al insertar recurso: " . $ex->getMessage());
            
            return false;
        }
    }

    public function updateResource($id){
        $sql = "UPDATE {$this->table} SET type = :type, title = :title, url = :url WHERE resource_id = :id";
        $stmt = $this->conn->prepare($sql);
        
        try{
            return $stmt->execute([':type' => $this->type, ':title' => $this->title, ':url' => $this->url, ':id' => $id]);
        }catch(PDOException $ex){
            error_log("Error al actualizar recurso: " . $ex->getMessage());

            return false;
        }
    }

    public function deleteResource($id){
        $sql = "DELETE FROM {$this->table} WHERE resource_id = :id";
        $stmt = $this->conn->prepare($sql);

        try{
            return $stmt->execute([':id' => $id]);
        }catch(PDOException $ex){
            error_log("Error al eliminar recurso: " . $ex->getMessage());

            return false;
        }
    }
}
?>