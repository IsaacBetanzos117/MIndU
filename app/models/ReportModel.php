<?php
class ReportModel{
    private $conn;

    public function __construct($connection){
        $this->conn = $connection;
    }

    public function getTopRatedActivities(){
        try{
            $sql = "
                SELECT act.activity_name,
                       AVG(sa.student_rating) AS calificacion_promedio
                FROM studentactivity sa
                INNER JOIN mindfulnessactivity act 
                    ON sa.mindfulness_activity_id = act.mindfulness_activity_id
                WHERE sa.student_rating IS NOT NULL
                GROUP BY act.mindfulness_activity_id
                ORDER BY calificacion_promedio DESC
                LIMIT 3
            ";

            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        }catch(PDOException $e){
            error_log("Error ReportModel en el método getTopRatedActivities(): ".$e->getMessage());
            
            return [];
        }
    }
    
    public function getActivityCompletionStats(){
        try{
            $sql = "
                SELECT 
                    COUNT(*) AS total_asignadas,
                    SUM(CASE WHEN status = 'Completada' THEN 1 ELSE 0 END) AS total_completadas
                FROM studentactivity
            ";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if(!$result)
                return ["total_asignadas" => 0, "total_completadas" => 0, "porcentaje_completadas" => 0];

            $result['porcentaje_completadas'] = ($result['total_asignadas'] > 0) ? ($result['total_completadas'] / $result['total_asignadas']) * 100 : 0;

            return $result;
        }catch(PDOException $e){
            error_log("Error ReportModel::getActivityCompletionStats(): ".$e->getMessage());
            
            return ["total_asignadas" => 0, "total_completadas" => 0, "porcentaje_completadas" => 0];
        }
    }

    public function getSurveyResults($survey_id){
        try{
            $sql = "
                SELECT q.question_id, q.question_text, os.set_type,
                       a.text_value,
                       AVG(COALESCE(a.numeric_value,0)) AS average_rating,
                       COUNT(a.answer_id) AS response_count
                FROM survey_answer a
                INNER JOIN survey_question q ON a.question_id = q.question_id
                INNER JOIN option_set os ON q.option_set_id = os.set_id
                WHERE a.survey_id = :survey_id
                GROUP BY q.question_id, q.question_text, os.set_type, a.text_value
                ORDER BY q.question_id ASC, response_count DESC
            ";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':survey_id',$survey_id,PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }catch(PDOException $e){
            error_log("Error ReportModel en el método getSurveyResults(): ".$e->getMessage());
           
            return [];
        }
    }
}