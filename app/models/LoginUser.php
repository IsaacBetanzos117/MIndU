<?php
require_once 'BaseModel.php';
class LoginUser extends BaseModel{
    public function __construct($connection){
        parent::__construct($connection);
    }

    public function login($role, $username, $password){
        $table = match($role){
            'student' => 'student',
            'teacher', 'admin' => 'teaching', // Si es 'teacher' O 'admin', busca en 'teaching'
            default => 'student', 
        };
        $sqlQuery = "SELECT * FROM $table WHERE username = :username LIMIT 1";
        $stmt = $this->conn->prepare($sqlQuery);
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($user && password_verify($password, $user['password']))
            return $user;
        return false;
    }

    public function save(){} // Vacío porque se hereda de Users
}
?>