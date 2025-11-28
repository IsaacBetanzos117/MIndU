<?php
class SurveyQuestionModel{
    private $conn;
    private $table = 'survey_question';
    public $question_id;
    public $survey_id;
    public $question_text;
    public $option_set_id;

    public function __construct($connection){
        $this->conn = $connection;
    }

    public function findById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE question_id = :id LIMIT 1";
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en SurveyQuestionModel::findById(): " . $e->getMessage());
            return false;
        }
    }
    
    public function findAllBySurveyID($survey_id){
        // Hacemos JOIN con el banco de opciones para saber el nombre del tipo
        $sqlQuery = "SELECT 
                    q.question_id, q.question_text, 
                    q.survey_id, q.option_set_id,
                    os.set_name as option_set_name,
                    os.set_type
                  FROM 
                    " . $this->table . " q
                  JOIN 
                    option_set os ON q.option_set_id = os.set_id
                  WHERE 
                    q.survey_id = :survey_id
                  ORDER BY 
                    q.question_id ASC";
        
        try {
            $stmt = $this->conn->prepare($sqlQuery);
            $stmt->bindParam(':survey_id', $survey_id, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en SurveyQuestionModel::findAllBySurveyID(): " . $e->getMessage());
            return [];
        }
    }

    public function save(){
        $sqlQuery = "INSERT INTO " . $this->table . " 
                    (survey_id, question_text, option_set_id) 
                  VALUES 
                    (:survey_id, :question_text, :option_set_id)";
        
        try{
            $stmt = $this->conn->prepare($sqlQuery);
            $this->question_text = htmlspecialchars(strip_tags($this->question_text));
            $stmt->bindParam(':survey_id', $this->survey_id, PDO::PARAM_INT);
            $stmt->bindParam(':question_text', $this->question_text);
            $stmt->bindParam(':option_set_id', $this->option_set_id, PDO::PARAM_INT);

            return $stmt->execute();
        }catch(PDOException $ex){
            error_log("Error en SurveyQuestionModel::save(): " . $ex->getMessage());
            
            return false;
        }
    }

    public function update($question_id){
        $sqlQuery = "UPDATE " . $this->table . " SET
                    question_text = :question_text,
                    option_set_id = :option_set_id
                  WHERE
                    question_id = :question_id";
        
        try {
            $stmt = $this->conn->prepare($sqlQuery);
            $this->question_text = htmlspecialchars(strip_tags($this->question_text));
            $stmt->bindParam(':question_text', $this->question_text);
            $stmt->bindParam(':option_set_id', $this->option_set_id, PDO::PARAM_INT);
            $stmt->bindParam(':question_id', $question_id, PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en SurveyQuestionModel::update(): " . $e->getMessage());
            return false;
        }
    }

    public function delete($question_id){
        $sqlQuery = "DELETE FROM " . $this->table . " WHERE question_id = :id";

        try {
            $stmt = $this->conn->prepare($sqlQuery);
            $stmt->bindParam(':id', $question_id, PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en SurveyQuestionModel::delete(): " . $e->getMessage());
            return false;
        }
    }
}
?>