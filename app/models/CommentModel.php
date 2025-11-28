<?php
include_once 'BaseModel.php';

class CommentModel extends BaseModel{
    protected $table = 'comments';

    public function __construct($connection){
        parent::__construct($connection);
    }

    /* Busca todos los comentarios de una actividad, se une con student y
    teaching para obtener el nombre del autor. */
    public function findByActivity($activity_id){
        $sqlQuery = "SELECT 
                    c.comment_text, c.created_at,
                    COALESCE(s.name, t.name) AS author_name
                FROM " . $this->table . " c
                LEFT JOIN student s ON c.matricula = s.matricula
                LEFT JOIN teaching t ON c.teacher_id = t.teacher_id
                WHERE c.mindfulness_activity_id = :activity_id
                ORDER BY c.created_at DESC";
        
        try{
            $stmt = $this->conn->prepare($sqlQuery);
            $stmt->execute([':activity_id' => $activity_id]);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }catch(PDOException $ex){
            error_log("Error en CommentModel en el método findByActivity(): " . $ex->getMessage());
            
            return [];
        }
    }

    public function saveComment($activity_id, $comment_text, $matricula, $teacher_id){
        $sqlQuery = "INSERT INTO " . $this->table . " (mindfulness_activity_id, matricula, teacher_id, comment_text) 
                VALUES (:activity_id, :matricula, :teacher_id, :comment_text)";
        
        $stmt = $this->conn->prepare($sqlQuery);
        
        try{
            return $stmt->execute([':activity_id' => $activity_id, ':matricula' => $matricula,
                ':teacher_id' => $teacher_id, ':comment_text' => htmlspecialchars(strip_tags($comment_text))]);
        }catch(PDOException $ex) {
            error_log("Error en CommentModel en el método saveComment(): " . $ex->getMessage());

            return false;
        }
    }
    
    // El 'save()' de BaseModel no aplica aquí, así que lo dejamos vacío.
    public function save() {}
}
?>