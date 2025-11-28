<?php
require_once "config/ConnectionDB.php";
require_once "app/models/BaseModel.php";
require_once "app/models/LoginUser.php";

class LoginController{
    private $loginModel;

    public function __construct($connection){
        $this->loginModel = new LoginUser($connection);
    }

    public function index(){
        $error = null;
        
        // Verifica si existe un tiempo de bloqueo en la sesión.
        if(isset($_SESSION['lockout_time']) && time() < $_SESSION['lockout_time']){
            $time_left = ceil(($_SESSION['lockout_time'] - time()) / 60); // Minutos restantes
            $error = "Has excedido el límite de intentos. Intenta de nuevo en $time_left minutos.";

            include "app/views/auth/login.php";
            return; // Detiene el código aquí.
        }

        if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['role'], $_POST['username'], $_POST['password'])){
            $role = trim($_POST['role']);
            $username = trim($_POST['username']);
            $password = $_POST['password'];

            $user = $this->loginModel->login($role, $username, $password);

            if($user){
                // Si hay exito borra el bloqueo y los intentos
                // Olvida y destruye el registro de que se equivocó antes. Empieza de cero".
                unset($_SESSION['failed_attempts']);
                unset($_SESSION['lockout_time']);
                
                $_SESSION['login'] = true;
                $_SESSION['role'] = $role;
                $_SESSION['username'] = $user['username'];
                
                if($role === 'student'){
                    $_SESSION['matricula'] = $user['matricula'];
                }elseif($role === 'teacher' || $role === 'admin'){
                    $_SESSION['teacher_id'] = $user['teacher_id'];
                    $_SESSION['user_id'] = $user['teacher_id']; 
                }
                if($role === 'admin'){
                    header('Location: index.php?action=dashboardAdmin');
                    exit;
                }else{
                    header('Location: index.php?action=dashboard');
                    exit;
                }
            }else{
                if(!isset($_SESSION['failed_attempts'])){
                    $_SESSION['failed_attempts'] = 0;
                }

                $_SESSION['failed_attempts']++;
                $attempts = $_SESSION['failed_attempts'];
                $limit = 3;
                
                if($attempts >= $limit){
                    $_SESSION['lockout_time'] = time() + (5 * 60); // Bloquea por 5 minutos (300 segundos)
                    $error = "Demasiados intentos fallidos. Tu cuenta ha sido bloqueada temporalmente por 5 minutos.";
                }else{
                    $remaining = $limit - $attempts;
                    $error = "Usuario o contraseña incorrectos. Te quedan " . $remaining . " intentos.";
                }
            }
        }

        include "app/views/auth/login.php";
    }

    // Cierra la sesión del usuario.
    public function logout(){
        session_unset();
        session_destroy();
        // Redirigir al router principal con la acción 'login'
        header('Location: index.php?action=login'); 
        exit;
    }
}
?>