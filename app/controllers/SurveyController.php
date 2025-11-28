<?php
include_once "config/ConnectionDB.php";
include_once "app/models/SurveyModel.php";
include_once "app/models/SurveyQuestionModel.php";
include_once "app/models/OptionSetModel.php";
include_once "app/models/SurveyAnswerModel.php";

class SurveyController{
    private $surveyModel;
    private $questionModel;
    private $optionSetModel;
    private $answerModel;
    private $session;

    public function __construct($connection) {
        $this->surveyModel = new SurveyModel($connection);
        $this->questionModel = new SurveyQuestionModel($connection);
        $this->optionSetModel = new OptionSetModel($connection);
        $this->answerModel = new SurveyAnswerModel($connection);
        
        if(session_status() === PHP_SESSION_NONE){
            session_start();
        }

        $this->session = $_SESSION ?? [];
    }

    private function checkAuth($roles = ['teacher', 'admin']){
        if(!isset($this->session['login']) || $this->session['login'] !== true){
            header('Location: index.php?action=login');
            exit;
        }
        if(!in_array($this->session['role'], $roles)){
            header('Location: index.php?action=dashboard&status=denied');
            exit;
        }
    }

    public function consultSurveys(){
        $this->checkAuth();
        $role = $this->session['role'] ?? 'guest';
        $teacher_id = $this->session['teacher_id'] ?? 0;
        $teacher_id_to_filter = ($role !== 'admin') ? $teacher_id : null;
        $surveys = [];
        $criterium = $_POST['search_term'] ?? null; 

        if($criterium)
            $surveys = $this->surveyModel->searchSurvey($criterium, $teacher_id_to_filter);
        else
            $surveys = $this->surveyModel->findAll($teacher_id_to_filter);
        
        $return_dashboard_action = ($this->session['role'] === 'admin') ? 'dashboardAdmin' : 'dashboard';
        
        include 'app/views/content/crud_surveys/consultSurvey.php';
    }

    public function handleSurveyForm(){
        $this->checkAuth();
        $mensaje = null;

        if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enviar'])){
            $this->surveyModel->title = trim($_POST['title'] ?? '');
            $this->surveyModel->description = trim($_POST['description'] ?? '');
            $this->surveyModel->closing_date = trim($_POST['closing_date'] ?? '');
            $this->surveyModel->teacher_id = $this->session['user_id'] ?? 0;

            if(!empty($this->surveyModel->title) && !empty($this->surveyModel->closing_date) && !empty($this->surveyModel->teacher_id)){
                $newSurveyId = $this->surveyModel->save();
                if($newSurveyId){
                    header('Location: index.php?action=manageQuestions&survey_id=' . $newSurveyId . '&status=survey_created');
                    exit;
                }else{
                    $mensaje = "Error: No se pudo crear la encuesta.";
                }
            }else
                $mensaje = "Error: Faltan campos obligatorios.";
        }

        include 'app/views/content/crud_surveys/formSurvey.php';
    }

    public function handleUpdateSurvey(){
        $this->checkAuth();
        $mensaje = null;
        $surveyData = null;
        $survey_id = $_GET['survey_id'] ?? $_POST['survey_id_hidden'] ?? null;

        if(!$survey_id){
            header('Location: index.php?action=view_surveys&status=error_no_id');
            exit;
        }

        if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enviar'])){
            $this->surveyModel->title = trim($_POST['title'] ?? null);
            $this->surveyModel->description = trim($_POST['description'] ?? null);
            $this->surveyModel->closing_date = trim($_POST['closing_date'] ?? null);
            $this->surveyModel->state = trim($_POST['state'] ?? null);
            $this->surveyModel->teacher_id = $this->session['user_id'];

            if($this->surveyModel->update($survey_id)){
                header('Location: index.php?action=view_surveys&status=success_update');
                exit;
            }else{
                $mensaje = "Error: No se pudo actualizar la encuesta.";
                $surveyData = (array) $this->surveyModel;
            }
        }else{
            $surveyData = $this->surveyModel->findById($survey_id);
            if(!$surveyData)
                $mensaje = "Error: Encuesta no encontrada.";
        }

        include 'app/views/content/crud_surveys/updateSurveyForm.php';
    }

    public function deleteSurvey(){
        $this->checkAuth();
        $survey_id = $_GET['survey_id'] ?? null;

        if(!$survey_id){
            header('Location: index.php?action=view_surveys&status=error_no_id');
            exit;
        }

        if($this->surveyModel->delete($survey_id)){
            header('Location: index.php?action=view_surveys&status=success_delete');
        }else{
            header('Location: index.php?action=view_surveys&status=error_delete');
        }

        exit;
    }

    // MÉTODOS DE GESTIÓN DE PREGUNTAS (CRUD Question)
    public function manageQuestions(){
        $this->checkAuth();
        $survey_id = $_GET['survey_id'] ?? null;
        if (!$survey_id) {
            header('Location: index.php?action=view_surveys&status=error_no_id');
            exit;
        }

        $survey = $this->surveyModel->findById($survey_id);
        $questions = $this->questionModel->findAllBySurveyID($survey_id);

        include 'app/views/content/crud_surveys/manageQuestions.php';
    }

    public function handleCreateQuestion(){
        $this->checkAuth();
        
        $survey_id = $_GET['survey_id'] ?? $_POST['survey_id'] ?? null;
        $mensaje = null;

        if(!$survey_id){
            header('Location: index.php?action=view_surveys&status=error_no_id');
            exit;
        }

        if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enviar'])){
            $this->questionModel->survey_id = $survey_id;
            $this->questionModel->question_text = trim($_POST['question_text'] ?? '');
            $this->questionModel->option_set_id = $_POST['option_set_id'] ?? null;

            if(empty($this->questionModel->question_text) || empty($this->questionModel->option_set_id)){
                $mensaje = "Error: El texto de la pregunta y el tipo de respuesta son obligatorios.";
            }else{
                if($this->questionModel->save()){
                    header('Location: index.php?action=manageQuestions&survey_id=' . $survey_id . '&status=success_question');
                    exit;
                }else
                    $mensaje = "Error: No se pudo guardar la pregunta.";
            }
        }

        $survey = $this->surveyModel->findById($survey_id);
        $option_sets = $this->optionSetModel->findAllSets(); 

        include 'app/views/content/crud_surveys/createQuestionForm.php';
    }

    public function handleUpdateQuestion(){
        $this->checkAuth();
        $survey_id = $_GET['survey_id'] ?? $_POST['survey_id'] ?? null;
        $question_id = $_GET['question_id'] ?? $_POST['question_id'] ?? null;
        $mensaje = null;
        $questionData = null;

        if(!$survey_id || !$question_id){
            header('Location: index.php?action=view_surveys&status=error_no_id');
            exit;
        }

        if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enviar'])){
            $this->questionModel->question_text = trim($_POST['question_text'] ?? '');
            $this->questionModel->option_set_id = $_POST['option_set_id'] ?? null;

            if(empty($this->questionModel->question_text) || empty($this->questionModel->option_set_id)){
                $mensaje = "Error: El texto de la pregunta y el tipo de respuesta son obligatorios.";
                $questionData = (array) $this->questionModel;
                $questionData['question_id'] = $question_id;
                $questionData['survey_id'] = $survey_id;
            }else{
                if($this->questionModel->update($question_id)){
                    header('Location: index.php?action=manageQuestions&survey_id=' . $survey_id . '&status=success_question');
                    exit;
                }else{
                    $mensaje = "Error: No se pudo actualizar la pregunta.";
                    $questionData = (array) $this->questionModel;
                    $questionData['question_id'] = $question_id;
                    $questionData['survey_id'] = $survey_id;
                }
            }
        
        }else{
            $questionData = $this->questionModel->findById($question_id);
            if(!$questionData)
                $mensaje = "Error: Pregunta no encontrada.";
        }

        $survey = $this->surveyModel->findById($survey_id);
        $option_sets = $this->optionSetModel->findAllSets();

        include 'app/views/content/crud_surveys/updateQuestionForm.php';
    }
    
    public function deleteQuestion() {
        $this->checkAuth();
        $question_id = $_GET['question_id'] ?? null;
        $survey_id = $_GET['survey_id'] ?? null; // Importante para redirigir

        if (!$question_id || !$survey_id) {
            header('Location: index.php?action=view_surveys&status=error_no_id');
            exit;
        }

        // (Tu BD usa ON DELETE SET NULL, así que las respuestas no se borran)
        if ($this->questionModel->delete($question_id)) {
            header('Location: index.php?action=manageQuestions&survey_id=' . $survey_id . '&status=success_delete');
        } else {
            header('Location: index.php?action=manageQuestions&survey_id=' . $survey_id . '&status=error_delete');
        }
        exit;
    }

    public function showSurveyResults(){
        $this->checkAuth();
        $survey_id = $_GET['survey_id'] ?? null;

        if(!$survey_id){
            header('Location: index.php?action=view_surveys&status=error_no_id');
            exit;
        }

        $survey = $this->surveyModel->findById($survey_id);
        $results = $this->answerModel->getSurveyResults($survey_id);
        $groupedResults = [];

        if($results){
            foreach($results as $row){
                $groupedResults[$row['question_id']]['text'] = $row['question_text'];
                $groupedResults[$row['question_id']]['type'] = $row['set_type']; // 'escala', 'opcion', 'abierta'
                if(strtolower($row['set_type']) == 'escala')
                    $groupedResults[$row['question_id']]['average'] = $row['average_rating'];
                
                $groupedResults[$row['question_id']]['answers'][] = $row;
            }
        }
        
        include 'app/views/content/crud_surveys/viewSurveyResults.php';
    }
}
?>