<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

require_once 'vendor/autoload.php';
require_once "config/ConnectionDB.php";
require_once "app/controllers/LoginController.php";
require_once "app/controllers/UserController.php";
require_once "app/controllers/ResourceController.php";
require_once "app/controllers/ActivityController.php";
require_once "app/controllers/SurveyController.php";
require_once "app/controllers/ReportController.php";
require_once "app/controllers/BackupController.php";
require_once "app/models/SurveyModel.php";
require_once "app/models/SurveyQuestionModel.php";
require_once "app/models/SurveyAnswerModel.php";
require_once "app/models/OptionSetModel.php";
require_once "app/models/ReportModel.php";
require_once "app/models/BackupModel.php";

$connector = new ConnectionDB();
$connection = $connector->openConnection();

$loginController = new LoginController($connection);
$userController = new UserController($connection);
$resourceController = new ResourceController($connection);
$activityController = new ActivityController($connection);
$surveyController = new SurveyController($connection);
$reportController = new ReportController($connection);
$backupController = new BackupController();

$action = $_GET['action'] ?? 'login';

// Mapa de enrutamiento (Diccionario de acciones, cerebro de la app)
$routes = [
    // --- Autenticación y Dashboards ---
    'login' => [$loginController, 'index'],
    'logout' => [$loginController, 'logout'],
    'dashboard' => ['view_auth', 'app/views/content/dashboard.php'],
    'dashboardAdmin' => ['view_auth', 'app/views/content/dashboardAdmin.php'],

    // USUARIOS
    // Enlaces desde el dashboard
    'studentForm' => [$userController, 'handleStudentForm'], 
    'teachingForm' => [$userController, 'handleTeachingForm'],
    'view_students' => [$userController, 'consultStudent'],
    'consultStudent' => [$userController, 'consultStudent'],
    'view_teachers' => [$userController, 'consultTeacher'],
    'consultTeaching' => [$userController, 'consultTeacher'],
    'updateStudent' => [$userController, 'updateStudent'],
    'updateTeaching' => [$userController, 'updateTeaching'],
    'deleteStudent' => [$userController, 'deleteStudent'],
    'deleteTeaching' => [$userController, 'deleteTeaching'],

    // RECURSOS
    'resourceForm' => [$resourceController, 'handleResourceForm'],
    'consultRecurces'=> [$resourceController, 'consultRecurce'],
    'updateResource' => [$resourceController, 'handleUpdateResource'],
    'deleteResource' => [$resourceController, 'deleteResource'],
    
    // ACTIVIDADES
    'activityForm'=> [$activityController, 'handleActivitiesForm'],
    'view_activities' => [$activityController, 'consultActivities'],
    'updateActivitiesMindfulness' => [$activityController, 'updateActivity'],
    'deleteActivitiesMindfulness' => [$activityController, 'deleteActivity'],

    // Asignación de actividades a alumnos.
    'assignActivity' => [$activityController, 'handleAssignActivity'],
    'list_student_activities' => [$userController, 'listActivitiesForStudent'],
    'rate_activity_form' => [$userController, 'rateActivityForm'],
    'submit_activity_rating' => [$userController, 'submitActivityRating'],

    // Calificación de actividades por parte del profesor.
    'list_pending_ratings' => [$activityController, 'listPendingRatings'],
    'teacher_rate_form' => [$activityController, 'handleTeacherRating'],
    
    // FORO DE COMENTARIOS.
    'forum_index' => [$activityController, 'showForumIndex'],
    'activity_forum' => [$activityController, 'showActivityForum'],
    'post_comment' => [$activityController, 'postNewComment'],

    // ENCUESTAS (gestión del profesor)
    'surveyForm' => [$surveyController, 'handleSurveyForm'],
    'view_surveys'=> [$surveyController, 'consultSurveys'],
    'updateSurvey' => [$surveyController, 'handleUpdateSurvey'],
    'deleteSurvey' => [$surveyController, 'deleteSurvey'],

    // GESTIÓN DE PREGUNTAS (Del profesor)
    'manageQuestions' => [$surveyController, 'manageQuestions'],
    'questionForm' => [$surveyController, 'handleCreateQuestion'],
    'updateQuestion' => [$surveyController, 'handleUpdateQuestion'],
    'deleteQuestion' => [$surveyController, 'deleteQuestion'],

    // Ver respuestas a la encuesta.
    'view_results' => [$surveyController, 'showSurveyResults'],

    // ENCUESTAS (Parte del estudiante)
    'student_surveys' => [$userController, 'listSurveysForStudent'],
    'take_survey' => [$userController, 'takeSurveyForm'],
    'submitSurvey' => [$userController, 'submitSurvey'],

    // REPORTES.
    'reports' => [$reportController, 'showReportDashboard'],
    'export_top_activities_pdf' => [$reportController, 'exportTopActivitiesPDF'],
    'export_survey_pdf' => [$reportController, 'exportSurveyResultsPDF'],
    'export_completion_pdf' => [$reportController, 'exportCompletionStatsPDF'],

    // RESPALDO Y RESTAURACIÓN DE LA BASE DE DATOS.
    'view_backup'    => [$backupController, 'showBackupPage'],
    'view_restore'   => [$backupController, 'showRestorePage'],
    'backup_export'  => [$backupController, 'generate'],         // Acción: Generar ZIP
    'backup_import'  => [$backupController, 'import'],
];

// Ejecutar acción.
if(array_key_exists($action, $routes)){
    $target = $routes[$action];
    if($target[0] === 'view_auth'){
        if(!empty($_SESSION['login'])){
            include $target[1];
        }else{
            header('Location: index.php?action=login');
            exit;
        }
    }elseif(is_array($target) && is_callable([$target[0], $target[1]])){
        $controller = $target[0];
        $method = $target[1];
        $controller->$method();
    }else{
        header('Location: index.php?action=login');
        exit;
    }
}else{  
    header('Location: index.php?action=login');
    exit;
}
?>