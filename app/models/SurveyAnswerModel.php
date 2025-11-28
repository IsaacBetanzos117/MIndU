<?php
class SurveyAnswerModel{
    private $conn;
    private $table = 'survey_answer';

    public function __construct($connection){
        $this->conn = $connection;
    }

    // Guardar todas las respuestas de las preguntas
    public function saveStudentAnswers($survey_id, $matricula, $answers, $question_types){    
        $sqlQuery = "INSERT INTO " . $this->table . " (survey_id, question_id, matricula, numeric_value, text_value) 
                VALUES (:survey_id, :question_id, :matricula, :numeric_value, :text_value)";
        
        // Se usa una transacción.
        $this->conn->beginTransaction();
        
        try {
            $stmt = $this->conn->prepare($sqlQuery);
            
            foreach ($answers as $question_id => $value){
                if(empty($value) && $value !== '0') // Ignorar si no respondieron esta pregunta
                    continue;

                $numeric_val = null;
                $text_val = null;
                $type = $question_types[$question_id] ?? 'abierta';
                
                if(strtolower($type) == 'escala'){
                    $numeric_val = (float)$value;
                    $text_val = null; // Asegurarse de que el texto sea nulo
                }else{ // 'opcion' o 'abierta'
                    $numeric_val = null;
                    $text_val = htmlspecialchars(strip_tags($value));
                }
                
                $stmt->bindParam(':survey_id', $survey_id, PDO::PARAM_INT);
                $stmt->bindParam(':question_id', $question_id, PDO::PARAM_INT);
                $stmt->bindParam(':matricula', $matricula, PDO::PARAM_STR);
                $stmt->bindParam(':numeric_value', $numeric_val);
                $stmt->bindParam(':text_value', $text_val);
                
                $stmt->execute();
            }

            // Si el bucle terminó sin errores, confirmar todo
            $this->conn->commit();

            return true;
        }catch(PDOException $ex){
            // Si algo falló (ej. el UNIQUE), revertir todo
            $this->conn->rollBack();
            error_log("Error en SurveyAnswerModel en el método saveStudentAnswers(): " . $ex->getMessage());
            return false;
        }
    }

    // Agrupar y contar todas las respuestas de una encuesta para que el profesor pueda ver los resultados
    public function getSurveyResults($survey_id){
        /* Esta consulta agrupa los resultados, 'escala', calcula el promedio ,'opcion' cuenta
        cuántas veces se eligió cada 'text_value', 'abierta', lista las respuestas (text_value). */
        $sql = "SELECT
                    q.question_id,
                    q.question_text,
                    os.set_type,
                    AVG(COALESCE(a.numeric_value, 0)) AS average_rating,
                    a.text_value,
                    COUNT(a.answer_id) AS response_count
                FROM
                    " . $this->table . " a
                JOIN
                    survey_question q ON a.question_id = q.question_id
                JOIN
                    option_set os ON q.option_set_id = os.set_id
                WHERE
                    a.survey_id = :survey_id
                GROUP BY
                    q.question_id, q.question_text, os.set_type, a.text_value
                ORDER BY
                    q.question_id ASC, response_count DESC";
        
        try{
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':survey_id', $survey_id, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }catch(PDOException $ex){
            error_log("Error en SurveyAnswerModel en el método getSurveyResults(): " . $ex->getMessage());
            
            return [];
        }
    }
}
?>