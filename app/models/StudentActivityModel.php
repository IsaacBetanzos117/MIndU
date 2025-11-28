<?php
require_once 'BaseModel.php'; 

class StudentActivityModel extends BaseModel{
    protected $table = 'studentactivity';
    
    // Propiedades de la tabla
    public $matricula;
    public $teacher_id;
    public $mindfulness_activity_id;
    public $status = 'Pendiente'; // Valor por defecto

    public function __construct($connection){
        parent::__construct($connection);
    }

    // Guarda la ASIGNACIÓN que hace el MAESTRO
    public function save(){
        if(empty($this->matricula) || empty($this->teacher_id) || empty($this->mindfulness_activity_id)){
            error_log("Faltan datos para asignar la actividad.");
            return false;
        }

        $sqlQuery = "INSERT INTO " . $this->table . " (assignment_date, change_date, status, matricula, teacher_id, mindfulness_activity_id)
                     VALUES (NOW(), NOW(), :status, :matricula, :teacher_id, :activity_id)";
        
        $stmt = $this->conn->prepare($sqlQuery);

        try{
            $result = $stmt->execute([':status' => $this->status, ':matricula' => $this->matricula,
                                ':teacher_id' => $this->teacher_id, ':activity_id' => $this->mindfulness_activity_id]);
            
            return $result;
        }catch(PDOException $ex){
            error_log("Error en StudentActivityModel en el método save(): " . $ex->getMessage());
            
            return false;
        }
    }
    
    // (Aquí irían otros métodos, como 'updateStatus', 'findByStudent', etc.)
    // LEFT JOIN a la tabla resource para obtener la url y el title del recurso.
    public function findActivitiesByStudent($matricula){
        $sqlQuery = "SELECT
                        sa.student_activity_id, sa.status, sa.student_rating,
                        sa.student_comments, sa.assignment_date,
                        act.activity_name, act.description,
                        r.url AS resource_url, r.title AS resource_title, r.type AS resource_type,
                        sa.teacher_rating, 
                        sa.comments_teacher
                      FROM
                        " . $this->table . " sa
                      JOIN
                        mindfulnessactivity act ON sa.mindfulness_activity_id = act.mindfulness_activity_id
                      LEFT JOIN 
                        resource r ON act.resource_id = r.resource_id
                      WHERE
                        sa.matricula = :matricula
                      ORDER BY
                        sa.assignment_date DESC";
        
        try{
            $stmt = $this->conn->prepare($sqlQuery);
            $stmt->bindParam(':matricula', $matricula, PDO::PARAM_STR);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }catch(PDOException $ex) {
            error_log("Error en StudentActivityModel en el método findActivitiesByStudent(): " . $ex->getMessage());
            
            return [];
        }
    }

    public function findStudentActivityById($student_activity_id, $matricula){
        $sqlQuery = "SELECT
                        sa.student_activity_id, sa.status, sa.student_rating,
                        sa.student_comments, act.activity_name, act.description,
                        r.url AS resource_url, r.title AS resource_title, r.type AS resource_type
                      FROM
                        " . $this->table . " sa
                      JOIN
                        mindfulnessactivity act ON sa.mindfulness_activity_id = act.mindfulness_activity_id
                      LEFT JOIN 
                        resource r ON act.resource_id = r.resource_id
                      WHERE
                        sa.student_activity_id = :student_activity_id AND sa.matricula = :matricula
                      LIMIT 1";
        
        try{
            $stmt = $this->conn->prepare($sqlQuery);
            $stmt->bindParam(':student_activity_id', $student_activity_id, PDO::PARAM_INT);
            $stmt->bindParam(':matricula', $matricula, PDO::PARAM_STR);
            $stmt->execute();
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }catch(PDOException $ex){
            error_log("Error en StudentActivityModel en el método findStudentActivityById(): " . $ex->getMessage());
            
            return false;
        }
    }

    // Guarda la calificación y el comentario del estudiante en la base de datos.
    public function saveStudentRating($student_activity_id, $matricula, $rating, $comment){
        if(empty($rating))
            return false;

        $sqlQuery = "UPDATE " . $this->table . " SET student_rating = :rating, student_comments = :comment,
                        status = 'Completada', change_date = NOW()
                      WHERE student_activity_id = :student_activity_id AND matricula = :matricula";
        
        try{
            $stmt = $this->conn->prepare($sqlQuery);
            $comment_clean = htmlspecialchars(strip_tags($comment));
            $stmt->bindParam(':rating', $rating);
            $stmt->bindParam(':comment', $comment_clean);
            $stmt->bindParam(':student_activity_id', $student_activity_id, PDO::PARAM_INT);
            $stmt->bindParam(':matricula', $matricula, PDO::PARAM_STR);

            return $stmt->execute();
        }catch(PDOException $ex){
            error_log("Error en StudentActivityModel::saveStudentRating(): " . $ex->getMessage());
            
            return false;
        }
    }

    // Guarda la calificación y el comentario del maestro.
    public function saveTeacherRating($student_activity_id, $teacher_id, $rating, $comment){
        if(empty($rating)) // La calificación del maestro es obligatoria
            return false;
        
        $sqlQuery = "UPDATE " . $this->table . " SET teacher_rating = :rating, comments_teacher = :comment
                      WHERE student_activity_id = :student_activity_id AND teacher_id = :teacher_id";
        
        try{
            $stmt = $this->conn->prepare($sqlQuery);
            $comment_clean = htmlspecialchars(strip_tags($comment));
            $stmt->bindParam(':rating', $rating);
            $stmt->bindParam(':comment', $comment_clean);
            $stmt->bindParam(':student_activity_id', $student_activity_id, PDO::PARAM_INT);
            $stmt->bindParam(':teacher_id', $teacher_id, PDO::PARAM_INT);

            return $stmt->execute();
        }catch(PDOException $ex){
            error_log("Error en StudentActivityModel::saveTeacherRating(): " . $ex->getMessage());
            
            return false;
        }
    }

    /* Busca todas las actividades que los alumnos marcaron como 'Completada'
    pero que el maestro aún no ha calificado. */
    public function findPendingRatings($teacher_id){
        $sqlQuery = "SELECT
                        sa.student_activity_id,
                        sa.assignment_date,
                        sa.student_rating,
                        sa.student_comments,
                        s.name AS student_name,
                        s.paternal_last_name AS student_lastname,
                        act.activity_name
                      FROM
                        " . $this->table . " sa
                      JOIN
                        student s ON sa.matricula = s.matricula
                      JOIN
                        mindfulnessactivity act ON sa.mindfulness_activity_id = act.mindfulness_activity_id
                      WHERE
                        sa.teacher_id = :teacher_id
                        AND sa.status = 'Completada'
                        AND sa.teacher_rating = 0.0
                      ORDER BY
                        sa.change_date ASC";
        
        try{
            $stmt = $this->conn->prepare($sqlQuery);
            $stmt->bindParam(':teacher_id', $teacher_id, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }catch(PDOException $ex){
            error_log("Error en StudentActivityModel::findPendingRatings(): " . $ex->getMessage());
            
            return [];
        }
    }
}
?>