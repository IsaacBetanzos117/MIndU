<?php
include_once "config/ConnectionDB.php";
include_once "app/models/ActivityModel.php";
include_once "app/models/ResourceModel.php";
include_once "app/models/StudentActivityModel.php";
include_once "app/models/StudentModel.php";
include_once "app/models/CommentModel.php";

class ActivityController{
    private $activityModel;
    private $resourceModel;
    private $studentModel;
    private $studentActivityModel;
    private $commentModel;
    
    public function __construct($connection) {
        $this->activityModel = new ActivityModel($connection);
        $this->resourceModel = new ResourceModel($connection);
        $this->studentModel = new StudentModel($connection);
        $this->studentActivityModel = new StudentActivityModel($connection);
        $this->commentModel = new CommentModel($connection);
    }
    
    public function handleActivitiesForm() {
        if(!in_array($_SESSION['role'] ?? 'guest', ['admin', 'teacher'])){
            header('Location: index.php?action=dashboard&status=denied');
            exit;
        }

        $mensaje = null;

        if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enviar'])){
            $this->activityModel->activity_name = trim($_POST['activity_name'] ?? '');
            $this->activityModel->description = trim($_POST['description'] ?? '');
            $this->activityModel->duration = (int)($_POST['duration'] ?? $_POST['duration_minutes'] ?? 0);
            $this->activityModel->purpose = trim($_POST['purpose'] ?? '');
            $this->activityModel->resource_id = $_POST['resource_id'] ?? null;
            $this->activityModel->created_by_teacher_id = $_SESSION['user_id'] ?? 0;
            
            if(!empty($this->activityModel->activity_name) && !empty($this->activityModel->description) && 
                $this->activityModel->duration > 0 && !empty($this->activityModel->purpose) && !empty($this->activityModel->resource_id)){
                if($this->activityModel->save()){
                    $status_msg = 'success_update';
                    header('Location: index.php?action=view_activities&status=' . $status_msg);
                    exit;
                }else{
                    $mensaje = "Error: No se pudo guardar la actividad. Verifique la selección de recursos o el servidor.";
                }
                
            }else{
                $mensaje = "Error: Faltan campos obligatorios (nombre, descripción, duración, propósito o recurso).";
            }
        }
        $activityData = (array)$this->activityModel; 
        $resources = $this->resourceModel->findAll();
        
        include "app/views/content/crud_activities_mindfulness/formActivitiesMindfulness.php";
    }

    public function consultActivities(){
        $role = $_SESSION['role'] ?? 'guest';
        
        if(!in_array($role, ['admin', 'teacher'])){
            header('Location: index.php?action=dashboard&status=denied'); 
            exit;
        }
        
        $return_dashboard_action = ($role === 'admin') ? 'dashboardAdmin' : 'dashboard';
        $criterium = $_POST['search_term'] ?? null;
        $activities = [];
        $mensaje = null;

        // Lógica de Búsqueda vs. Consulta General
        if(!empty($criterium)){
            $activities = $this->activityModel->searchActivities($criterium);
            if(empty($activities)){
                $mensaje = "No se encontraron actividades con el criterio: " . htmlspecialchars($criterium);
            }
        }else{
            $activities = $this->activityModel->findAll();
        }
        include "app/views/content/crud_activities_mindfulness/consultActivitiesMindfulness.php";
    }

    public function updateActivity(){
        $mensaje = null;
        $activityData = [];
        $resources = [];
        $column = 'mindfulness_activity_id';
        $redirect = "index.php?action=updateActivitiesMindfulness";
        $update_id = $_POST['mindfulness_activity_id_hidden'] ?? $_REQUEST['mindfulness_activity_id'] ?? null;

        if($_SERVER['REQUEST_METHOD'] === 'GET' && $update_id){
            $activityData = $this->activityModel->findById($update_id, $column);
            if(!$activityData)
                $mensaje = "Error: Actividad no encontrada.";
        }elseif($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enviar'])){
            $this->activityModel->activity_name = trim($_POST['activity_name'] ?? '');
            $this->activityModel->description = trim($_POST['description'] ?? '');
            $this->activityModel->duration = (int)($_POST['duration'] ?? 0);
            $this->activityModel->purpose = trim($_POST['purpose'] ?? '');
            $this->activityModel->resource_id = $_POST['resource_id'] ?? null;

            if($update_id){
                $ok = $this->activityModel->update($column, $update_id); //
                
                if($ok){
                    header("Location: {$redirect}&status=success_update");
                    exit;
                }else{
                    $mensaje = "Error: Fallo al actualizar los datos. Verifique los logs.";
                }
            }else{
                $mensaje = "Error: No se encontró el ID de identificación.";
            }
            $activityData = (array)$this->activityModel;
        }
        $resources = $this->resourceModel->findAll();
        include "app/views/content/crud_activities_mindfulness/updateActivitiesMindfulness.php";
    }

    public function deleteActivity(){
        if(!in_array($_SESSION['role'] ?? 'guest', ['admin', 'teacher'])){
            header('Location: index.php?action=dashboard&status=denied');
            exit;
        }

        $activityIdToDelete = $_GET['mindfulness_activity_id'] ?? null;
        $redirect = 'index.php?action=view_activities'; // Definir la columna PK y la redirección
        $column = 'mindfulness_activity_id';

        if($activityIdToDelete){
            if($this->activityModel->delete($activityIdToDelete, $column)){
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

    public function handleAssignActivity(){
        if(!in_array($_SESSION['role'] ?? 'guest', ['admin', 'teacher'])){
            header('Location: index.php?action=dashboard&status=denied');
            exit;
        }

        $mensaje = null;
        $matricula = $_GET['matricula'] ?? $_POST['matricula'] ?? null;
        $teacher_id = $_SESSION['user_id'] ?? 0;

        if(!$matricula){
            header('Location: index.php?action=view_students&status=error_no_id');
            exit;
        }

        if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enviar'])){
            $activity_id = $_POST['mindfulness_activity_id'] ?? null;

            if($activity_id && $matricula && $teacher_id){
                $this->studentActivityModel->matricula = $matricula;
                $this->studentActivityModel->mindfulness_activity_id = $activity_id;
                $this->studentActivityModel->teacher_id = $teacher_id;
                
                if($this->studentActivityModel->save()){
                    header('Location: index.php?action=view_students&status=assign_success');
                    exit;
                }else{
                    $mensaje = "Error: No se pudo asignar la actividad.";
                }
            }else{
                $mensaje = "Error: Faltan datos obligatorios.";
            }
        }

        $studentData = $this->studentModel->findById($matricula, 'matricula');
        $activities = $this->activityModel->findAll();

        if(!$studentData)
            $mensaje = "Error: Alumno no encontrado.";

        include "app/views/content/crud_activities_mindfulness/assignActivityForm.php";
    }

    // Muestra el formulario para que el maestro califique.
    public function handleTeacherRating(){
        if(!in_array($_SESSION['role'] ?? 'guest', ['admin', 'teacher'])){
            header('Location: index.php?action=dashboard&status=denied');
            exit;
        }

        $student_activity_id = $_GET['id'] ?? $_POST['student_activity_id'] ?? null;
        $teacher_id = $_SESSION['user_id'] ?? 0;
        $mensaje = null;

        if(!$student_activity_id){
            header('Location: index.php?action=view_students&status=error_no_id');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enviar'])) {
            $teacher_rating = $_POST['teacher_rating'] ?? null;
            $comments_teacher = $_POST['comments_teacher'] ?? '';
            
            $success = $this->studentActivityModel->saveTeacherRating($student_activity_id, $teacher_id,
                $teacher_rating, $comments_teacher);

            if($success){
                header('Location: index.php?action=view_students&status=teacher_rate_success');
                exit;
            }else
                $mensaje = "Error: No se pudo guardar la calificación del docente.";
        }

        $assignment = $this->studentActivityModel->findById($student_activity_id, 'student_activity_id');
        
        if(!$assignment){
            header('Location: index.php?action=view_students&status=error_not_found');
            exit;
        }

        $studentData = $this->studentModel->findById($assignment['matricula'], 'matricula');
        $activityData = $this->activityModel->findById($assignment['mindfulness_activity_id'], 'mindfulness_activity_id');

        include "app/views/content/crud_activities_mindfulness/teacherRateForm.php";
    }

    /* Muestra al maestro la lista de actividades que los alumnos han completado
    y que están pendientes de calificar. */
    public function listPendingRatings() {
        if(!in_array($_SESSION['role'] ?? 'guest', ['admin', 'teacher'])){
            header('Location: index.php?action=dashboard&status=denied');
            exit;
        }

        $teacher_id = $_SESSION['user_id'] ?? 0;
        $pending_activities = $this->studentActivityModel->findPendingRatings($teacher_id);
        $return_dashboard_action = ($_SESSION['role'] === 'admin') ? 'dashboardAdmin' : 'dashboard';

        include "app/views/content/crud_activities_mindfulness/listPendingRatings.php";
    }

    // Muestra el foro de una actividad
    public function showActivityForum(){
        if(!isset($_SESSION['login']) || $_SESSION['login'] !== true){
            header('Location: index.php?action=login');
            exit;
        }

        $activity_id = $_GET['id'] ?? null;

        if(!$activity_id) {
            header('Location: index.php?action=dashboard&status=error_no_id');
            exit;
        }

        $activity = $this->activityModel->findById($activity_id, 'mindfulness_activity_id');
        $comments = $this->commentModel->findByActivity($activity_id);

        include "app/views/content/forum/activity_forum.php";
    }

    // Guarda un nuevo comentario en el foro
    public function postNewComment(){
        if(!isset($_SESSION['login']) || $_SESSION['login'] !== true){
            header('Location: index.php?action=login');
            exit;
        }

        $activity_id = $_POST['activity_id'] ?? null;
        $comment_text = $_POST['comment_text'] ?? '';
        $matricula = ($_SESSION['role'] == 'student') ? $_SESSION['matricula'] : null;
        $teacher_id = ($_SESSION['role'] == 'teacher') ? $_SESSION['teacher_id'] : null;

        if($activity_id && !empty($comment_text) && ($matricula || $teacher_id))
            $this->commentModel->saveComment($activity_id, $comment_text, $matricula, $teacher_id);

        header('Location: index.php?action=activity_forum&id=' . $activity_id);
        exit;
    }

    /* Muestra el "lobby" del foro. Carga una lista de todas las actividades
    que el usuario elija a qué foro entrar */
    public function showForumIndex() {
        if(!isset($_SESSION['login']) || $_SESSION['login'] !== true){
            header('Location: index.php?action=login');
            exit;
        }

        $activities = $this->activityModel->findAll();
        $return_dashboard_action = ($_SESSION['role'] === 'admin') ? 'dashboardAdmin' : 'dashboard';

        include "app/views/content/forum/forum_index.php";
    }
}
?>