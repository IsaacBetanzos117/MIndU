<?php
include_once "config/ConnectionDB.php";
require_once "app/models/BaseModel.php";
include_once "app/models/StudentModel.php";
include_once "app/models/TeachingModel.php";
include_once "app/models/StudentActivityModel.php";
include_once "app/models/SurveyModel.php";

class UserController{
    private $session;
    private $studentModel;
    private $teachingModel;
    private $surveyModel;
    private $questionModel;
    private $answerModel;
    private $optionSetModel;
    private $studentActivityModel;

    public function __construct($connection){
        if(session_status() === PHP_SESSION_NONE){
            session_start();
        }
        $this->session = $_SESSION ?? [];
        $this->studentModel = new StudentModel($connection);
        $this->teachingModel = new TeachingModel($connection);
        $this->studentActivityModel = new StudentActivityModel($connection);
        $this->surveyModel = new SurveyModel($connection);
        $this->questionModel = new SurveyQuestionModel($connection);
        $this->answerModel = new SurveyAnswerModel($connection);
        $this->optionSetModel = new OptionSetModel($connection);
    }

    public function handleStudentForm(){
        $mensaje = null;

        if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enviar'])){
            $this->studentModel->matricula = trim($_POST['matricula'] ?? '');
            $this->studentModel->name = trim($_POST['name'] ?? '');
            $this->studentModel->paternal_last_name = trim($_POST['paternal_last_name'] ?? '');
            $this->studentModel->maternal_last_name = trim($_POST['maternal_last_name'] ?? '');
            $this->studentModel->sex = trim($_POST['sex'] ?? '');
            $this->studentModel->username = trim($_POST['username'] ?? '');
            $passwd = $_POST['password'] ?? '';
            
            if(!empty($this->studentModel->matricula) && !empty($this->studentModel->name)
                && !empty($this->studentModel->paternal_last_name) && !empty($this->studentModel->maternal_last_name)
                && !empty($this->studentModel->sex) && !empty($this->studentModel->username) && !empty($passwd)){
                
                $tableName = $this->studentModel->table;
                $matricula = $this->studentModel->matricula;
                $username = $this->studentModel->username;
                
                if($this->studentModel->checkFieldExistence($tableName, 'matricula', $matricula)){
                    $mensaje = "Error: La matrícula '{$matricula}' ya está registrada.";
                    
                }elseif($this->studentModel->checkExistence($tableName, $this->studentModel->username)){
                    $mensaje = "Error: El nombre de usuario '" . htmlspecialchars($username) . "' ya está registrado.";
                }else{
                    $this->studentModel->password = password_hash($passwd, PASSWORD_BCRYPT);
                    $ok = $this->studentModel->save();   
                    if($ok){
                        $mensaje = "Registro exitoso.";
                    }else{
                        $mensaje = "Error: Desconocido al intentar registrar. Verifique los logs.";
                    }
                }
            }else{
                $mensaje = "Error: Por favor, completa todos los campos requeridos.";
            }
        }
        include "app/views/content/crud_student/formStudent.php";
    }

    public function handleTeachingForm(){
        $mensaje = null;

        if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enviar'])){
            $this->teachingModel->name = trim($_POST['name'] ?? '');
            $this->teachingModel->paternal_last_name = trim($_POST['paternal_last_name'] ?? '');
            $this->teachingModel->maternal_last_name = trim($_POST['maternal_last_name'] ?? '');
            $this->teachingModel->sex = trim($_POST['sex'] ?? '');
            $this->teachingModel->username = trim($_POST['username'] ?? '');
            $passwd = $_POST['password'] ?? '';
            
            if(!empty($this->teachingModel->name) && !empty($this->teachingModel->paternal_last_name)
                && !empty($this->teachingModel->maternal_last_name) && !empty($this->teachingModel->sex)
                && !empty($this->teachingModel->username) && !empty($passwd)){
                
                $tableName = $this->teachingModel->table;
                
                if($this->teachingModel->checkExistence($tableName, $this->teachingModel->username)){
                    $mensaje = "Error: El nombre de usuario '" . htmlspecialchars($this->teachingModel->username) . "' ya está registrado.";
                }else{
                    $this->teachingModel->password = password_hash($passwd, PASSWORD_ARGON2ID);
                    $ok = $this->teachingModel->save();
                    if($ok)
                        $mensaje = "Registro exitoso.";
                    else
                        $mensaje = "Error en el registro: el usuario ya existe.";
                }
            }else
                $mensaje = "Por favor, completa todos los campos requeridos.";
        } 
        include "app/views/content/crud_teaching/formTeaching.php";
    }

    public function consultStudent(){
        $role = $_SESSION['role'] ?? 'guest';
        
        if($role !== 'admin' && $role !== 'teacher'){
            header('Location: index.php?action=dashboard'); 
            exit;
        }
        $return_dashboard_action = ($role === 'admin') ? 'dashboardAdmin' : 'dashboard';
        $criterium = $_POST['search_term'] ?? null;
        $students = [];
        $mensaje = null;

        // Lógica de Búsqueda vs. Consulta General
        if(!empty($criterium)){
            $students = $this->studentModel->searchByCriterium($this->studentModel->table, $criterium);
            if(empty($students)){
                $mensaje = "No se encontraron estudiantes con el criterio: " . htmlspecialchars($criterium);
            }
        }else{
            $students = $this->studentModel->findAll();
        }
        include "app/views/content/crud_student/consultStudent.php";
    }

    public function consultTeacher(){
        $role = $_SESSION['role'] ?? 'guest';
        
        if($role !== 'admin' && $role !== 'teacher'){
            header('Location: index.php?action=dashboard'); 
            exit;
        }
        
        $criterium = $_POST['search_term'] ?? null;
        $teachers = [];
        $mensaje = null;

        // Lógica de Búsqueda vs. Consulta General
        if(!empty($criterium)){
            $teachers = $this->teachingModel->searchByCriterium($this->teachingModel->table, $criterium);
            if(empty($teachers)){
                $mensaje = "No se encontraron maestros con el criterio: " . htmlspecialchars($criterium);
            }
        }else{
            $teachers = $this->teachingModel->findAll();
        }
        include "app/views/content/crud_teaching/consultTeaching.php";
    }

    public function updateTeaching(){
        $mensaje = null;
        $teachingData = [];
        $column = 'teacher_id';
        $redirect = "index.php?action=view_teachers";
        
        $update_id = $_POST['teacher_id_hidden'] ?? $_REQUEST['teacher_id'] ?? null;

        if($_SERVER['REQUEST_METHOD'] === 'GET' && $update_id){
            $teachingData = $this->teachingModel->findById($update_id, $column);
            if(!$teachingData)
                $mensaje = "Error: Docente no encontrado.";
        }elseif($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_teaching'])){
            $new_password = $_POST['password'] ?? '';
            $confirm_password = $_POST['password_confirm'] ?? '';
            $this->teachingModel->name = trim($_POST['name'] ?? '');
            $this->teachingModel->paternal_last_name = trim($_POST['paternal_last_name'] ?? '');
            $this->teachingModel->maternal_last_name = trim($_POST['maternal_last_name'] ?? '');
            $this->teachingModel->sex = trim($_POST['sex'] ?? '');
            $this->teachingModel->username = trim($_POST['username'] ?? '');

            if(!empty($new_password) && $new_password !== $confirm_password){
                $mensaje = "Error: La nueva contraseña y la confirmación no coinciden.";    
                // Recargar datos ingresados y saltar a la vista.
                $teachingData = (array)$this->teachingModel; 
                goto end_update_teaching;
            }
            $this->teachingModel->password = $new_password;
            if($update_id){
                $ok = $this->teachingModel->update($column, $update_id);
                if($ok){
                    header("Location: {$redirect}&status=success_update");
                    exit;
                }else{
                    $mensaje = "Error: Fallo al actualizar los datos.";
                }
            }else{
                $mensaje = "Error: No se encontró el ID de identificación.";
            }
            $teachingData = (array)$this->teachingModel;
        }
        end_update_teaching:
        include "app/views/content/crud_teaching/updateTeaching.php";
    }

    public function updateStudent(){
        $mensaje = null;
        $studentData = [];
        $matricula = $_REQUEST['matricula'] ?? null; // REQUEST para capturar GET/POST
        $column = 'matricula';
        $redirect = "index.php?action=view_students";

        $update_id = $_POST['matricula_hidden'] ?? $_REQUEST['matricula'] ?? null;
        
        if($_SERVER['REQUEST_METHOD'] === 'GET' && $update_id){
            $studentData = $this->studentModel->findById($update_id, $column);
            if(!$studentData)
                $mensaje = "Error: Estudiante no encontrado.";
        }elseif($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_student'])){
            $new_password = $_POST['password'] ?? '';
            $confirm_password = $_POST['password_confirm'] ?? '';
            $this->studentModel->matricula = $update_id;
            $this->studentModel->name = trim($_POST['name'] ?? '');
            $this->studentModel->paternal_last_name = trim($_POST['paternal_last_name'] ?? '');
            $this->studentModel->maternal_last_name = trim($_POST['maternal_last_name'] ?? '');
            $this->studentModel->sex = trim($_POST['sex'] ?? '');
            $this->studentModel->username = trim($_POST['username'] ?? '');
            
            if(!empty($new_password) && $new_password !== $confirm_password){
                $mensaje = "Error: La nueva contraseña y la confirmación no coinciden.";
                // Si hay error de contraseña, no hay UPDATE; solo recarga la vista.
                $studentData = (array)$this->studentModel; // Recargar datos si falló el UPDATE
                goto end_update; // Saltamos a la recarga de la vista
            }
            $this->studentModel->password = $new_password;
            if($update_id){
                $ok = $this->studentModel->update($column, $update_id);
                if($ok){
                    header("Location: {$redirect}&status=success_update");
                    exit;
                }else{
                    $mensaje = "Error: Fallo al actualizar los datos.";
                }
            }else{
                $mensaje = "Error: No se encontró la matrícula de identificación.";
            }
            $studentData = (array)$this->studentModel;
        }
        end_update: // Salto
        include "app/views/content/crud_student/updateStudent.php";
    }

    public function deleteStudent(){
        if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
            header('Location: index.php?action=dashboard&status=denied');
            exit;
        }

        // Se captura la 'matricula' que viene en la URL (index.php?action=deleteStudent&matricula=...)
        $matriculaToDelete = $_GET['matricula'] ?? null;
        $redirect = 'index.php?action=view_students';
        $column = 'matricula';

        if($matriculaToDelete){
            if($this->studentModel->delete($matriculaToDelete, $column)){
                header("Location: {$redirect}&status=success_delete");
                exit;
            }else{
                header("Location: {$redirect}&status=error_delete");
                exit;
            }
        }
        // Si no se pasa la matricula o hubo algún error, redirige a la lista
        header("Location: {$redirect}");
        exit;
    }

    public function deleteTeaching(){
        if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
            header('Location: index.php?action=dashboard&status=denied');
            exit;
        }

        $teacherIdToDelete = $_GET['teacher_id'] ?? null;
        $redirect = 'index.php?action=view_teachers';
        $column = 'teacher_id';

        if($teacherIdToDelete){
            if($this->teachingModel->delete($teacherIdToDelete, $column)){
                header("Location: {$redirect}&status=success_delete");
                exit;
            }else{
                header("Location: {$redirect}&status=error_delete");
                exit;
            }
        }
        header("Location: {$redirect}");
        exit;
    }

    private function checkStudentAuth(){
        if (!isset($this->session['login']) || $this->session['login'] !== true || $this->session['role'] !== 'student') {
            header('Location: index.php?action=login&status=denied');
            exit;
        }
    }

    public function listSurveysForStudent(){
        $this->checkStudentAuth();
        $matricula = $this->session['matricula'] ?? null;
        $surveys = $this->surveyModel->findActiveSurveys($matricula);
        
        include 'app/views/content/student_surveys/listSurveys.php';
    }

    public function takeSurveyForm() {
        $this->checkStudentAuth();
        
        $survey_id = $_GET['survey_id'] ?? null;
        if (!$survey_id) {
            header('Location: index.php?action=student_surveys&status=no_id');
            exit;
        }
        $survey = $this->surveyModel->findById($survey_id);
        $questions = $this->questionModel->findAllBySurveyID($survey_id);
        $all_choices = $this->optionSetModel->findAllChoices();

        if(!$survey || empty($questions)){
            header('Location: index.php?action=student_surveys&status=not_found');
            exit;
        }
        
        include 'app/views/content/student_surveys/takeSurvey.php';
    }

    public function submitSurvey(){
        $this->checkStudentAuth();
        $survey_id = $_POST['survey_id'] ?? null;
        $matricula = $this->session['matricula'] ?? null; 
        $answers = $_POST['q'] ?? [];

        if(!$survey_id || !$matricula || empty($answers)){
            header('Location: index.php?action=student_surveys&status=error_submit');
            exit;
        }

        $questions = $this->questionModel->findAllBySurveyID($survey_id);
        $question_types_map = [];

        foreach($questions as $q)
            $question_types_map[$q['question_id']] = $q['set_type'];
        
        $success = $this->answerModel->saveStudentAnswers($survey_id, $matricula,
                $answers, $question_types_map);

        if($success){
            header('Location: index.php?action=dashboard&status=survey_success');
            exit;
        }else{
            header('Location: index.php?action=take_survey&survey_id=' . $survey_id . '&status=error_duplicate');
            exit;
        }
    }

    // Muestra el dashboard del estudiante con datos reales.
    public function showStudentDashboard(){
        $this->checkStudentAuth();
        
        $matricula = $this->session['matricula'] ?? null;
        $proximas_actividades = [];
        $encuestas_disponibles = $this->surveyModel->findActiveSurveys();
        $username = $this->session['username'] ?? 'Estudiante';

        include 'app/views/content/dashboard.php';
    }

    public function listActivitiesForStudent(){
        $this->checkStudentAuth(); 
        $matricula = $this->session['matricula'] ?? null;
        $activities = [];

        if($matricula)
            $activities = $this->studentActivityModel->findActivitiesByStudent($matricula);

        include 'app/views/content/student_activities/listStudentActivities.php';
    }

    public function rateActivityForm(){
        $this->checkStudentAuth();
        $student_activity_id = $_GET['id'] ?? null;
        $matricula = $this->session['matricula'] ?? null;
        $mensaje = null;

        if (!$student_activity_id || !$matricula) {
            header('Location: index.php?action=list_student_activities&status=error_no_id');
            exit;
        }
        
        $activity = $this->studentActivityModel->findStudentActivityById($student_activity_id, $matricula);

        if(!$activity){
            // Error: La actividad no existe o no pertenece a este estudiante
            header('Location: index.php?action=list_student_activities&status=error_not_found');
            exit;
        }

        include 'app/views/content/student_activities/rateActivityForm.php';
    }

    public function submitActivityRating(){
        $this->checkStudentAuth();
        $student_activity_id = $_POST['student_activity_id'] ?? null;
        $matricula = $this->session['matricula'] ?? null;
        $rating = $_POST['rating'] ?? null;
        $comment = $_POST['comment'] ?? '';

        if(!$student_activity_id || !$matricula || !$rating){
            header('Location: index.php?action=list_student_activities&status=error_submit');
            exit;
        }

        $success = $this->studentActivityModel->saveStudentRating($student_activity_id, $matricula, $rating, $comment);

        if($success){
            header('Location: index.php?action=list_student_activities&status=success_rating');
            exit;
        }else{
            header('Location: index.php?action=rate_activity_form&id=' . $student_activity_id . '&status=error_save');
            exit;
        }
    }
    
/*
    public function backupdatabase(){
        $server = "localhost";
        $user = "root";
        $pass = "";
        $db = "sistemamindfulness";

        $backup = $this->model->backup_tables($server, $user, $pass, $db);

        echo $backup;

        $dates = date("Y-m-d");

        // Creación del archivo SQL para Script.
        header("Content-disposition: attachment; filename=db-backup-" . $dates . ".sql");
        // Indicar que el archivo será descargdo en el navegador.
        header("Content-type: MINE");
        // Agregar el contenido del archivo del Script
        readfile("config/backups/db-backup-" . $dates . ".sql");

    }*/
}
?>