<?php
class SurveyModel{
    protected $table = 'survey';
    public $survey_id;
    public $title;
    public $description;
    public $closing_date;
    public $state;
    public $teacher_id;
    private $conn;

    public function __construct($connection){
        $this->conn = $connection;
    }

    public function save(){
        $sqlQuery = "INSERT INTO " . $this->table . " (title, description, closing_date, teacher_id)
                      VALUES (:title, :description, :closing_date, :teacher_id)";
        
        try{
            $stmt = $this->conn->prepare($sqlQuery);
            
            $this->title = htmlspecialchars(strip_tags($this->title));
            $this->description = htmlspecialchars(strip_tags($this->description));

            $stmt->bindParam(':title', $this->title);
            $stmt->bindParam(':description', $this->description);
            $stmt->bindParam(':closing_date', $this->closing_date);
            $stmt->bindParam(':teacher_id', $this->teacher_id, PDO::PARAM_INT);

            if ($stmt->execute()) {
                // Devuelve el último ID insertado (para la redirección)
                return $this->conn->lastInsertId();
            } else {
                return false;
            }
        }catch(PDOException $ex){
            error_log("Error en SurveyModel en el método save(): " . $ex->getMessage());
            return false;
        }
    }

    public function update($id){
        $fields = [];
        $params = [':survey_id' => $id]; 

        foreach($this as $key => $value){
            // Excluir propiedades internas
            if(in_array($key, ['conn', 'table', 'survey_id', 'creation_date'])) {
                continue;
            }
            if (!isset($value)) {
                continue;
            }
            
            $cleaned_value = ($key === 'teacher_id') ? $value : htmlspecialchars(strip_tags($value));
            $fields[] = "{$key} = :{$key}";
            $params[":{$key}"] = $cleaned_value;
        }
        
        if(empty($fields)) { return true; }

        $setClauses = implode(', ', $fields);
        $sqlQuery = "UPDATE " . $this->table . " SET {$setClauses} WHERE survey_id = :survey_id";
        
        try{
            $stmt = $this->conn->prepare($sqlQuery);
            return $stmt->execute($params);
        }catch(PDOException $ex){
            error_log("Error en SurveyModel::update(): " . $ex->getMessage());
            return false;
        }
    }

    public function delete($id){
        $sqlQuery = "DELETE FROM " . $this->table . " WHERE survey_id = :id";
        
        try {
            $stmt = $this->conn->prepare($sqlQuery);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch(PDOException $ex) {
            error_log("Error en SurveyModel::delete(): " . $ex->getMessage());
            return false;
        }
    }

    public function findAll($teacher_id = null){
        $sqlQuery = "SELECT 
                        s.survey_id, s.title, s.description, s.type, 
                        s.creation_date, s.closing_date, s.state,
                        CONCAT(t.name, ' ', t.paternal_last_name) as teacher_name
                      FROM 
                        " . $this->table . " s
                      JOIN 
                        teaching t ON s.teacher_id = t.teacher_id";
        
        $params = [];

        if($teacher_id !== null){
            $sqlQuery .= " WHERE s.teacher_id = :teacher_id";
            $params[':teacher_id'] = $teacher_id;
        }
        
        $sqlQuery .= " ORDER BY s.creation_date DESC";
        
        try{
            $stmt = $this->conn->prepare($sqlQuery);
            $stmt->execute($params);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }catch(PDOException $ex){
            error_log("Error en SurveyModel::findAll(): " . $ex->getMessage());
            
            return [];
        }
    }

    public function findActiveSurveys($matricula = null){
        $sqlQuery = "SELECT
                        s.survey_id, s.title, s.description, s.type, 
                        s.creation_date, s.closing_date, s.state,
                        CONCAT(t.name, ' ', t.paternal_last_name) as teacher_name
                      FROM
                        " . $this->table . " s
                      JOIN
                        teaching t ON s.teacher_id = t.teacher_id
                      LEFT JOIN
                        survey_answer sa ON s.survey_id = sa.survey_id AND sa.matricula = :matricula
                      WHERE
                        s.state = 'Activa' 
                        AND s.closing_date >= CURDATE()
                        AND sa.answer_id IS NULL
                      GROUP BY
                        s.survey_id
                      ORDER BY
                        s.closing_date ASC";
        
        try{
            $stmt = $this->conn->prepare($sqlQuery);
            $stmt->bindParam(':matricula', $matricula, PDO::PARAM_STR);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }catch(PDOException $ex){
            error_log("Error en SurveyModel en el método findActiveSurveys(): " . $ex->getMessage());
            return [];
        }
    }
    
    public function searchSurvey($criterium, $teacher_id = null){
        $search = "%{$criterium}%";
        $sqlQuery = "SELECT 
                        s.survey_id, s.title, s.description, s.type, 
                        s.creation_date, s.closing_date, s.state,
                        CONCAT(t.name, ' ', t.paternal_last_name) as teacher_name
                      FROM 
                        " . $this->table . " s
                      JOIN 
                        teaching t ON s.teacher_id = t.teacher_id
                      WHERE
                        (s.title LIKE :search OR s.description LIKE :search)";
        $params = [':search' => $search];
        
        if($teacher_id !== null){
            $sqlQuery .= " AND s.teacher_id = :teacher_id";
            $params[':teacher_id'] = $teacher_id;
        }
        
        $sqlQuery .= " ORDER BY s.creation_date DESC";

        try{
            $stmt = $this->conn->prepare($sqlQuery);
            $stmt->execute($params);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }catch(PDOException $ex) {
            error_log("Error en SurveyModel::search(): " . $ex->getMessage());
            
            return [];
        }
    }
    
    public function findById($id) {
        $sqlQuery = "SELECT * FROM " . $this->table . " WHERE survey_id = :id LIMIT 1";

        try{
            $stmt = $this->conn->prepare($sqlQuery);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }catch(PDOException $ex) {
            error_log("Error en SurveyModel en el método findById(): " . $ex->getMessage());
            return false;
        }
    }
}
?>