<?php
abstract class BaseModel{
    public $name;
    public $paternal_last_name;
    public $maternal_last_name;
    public $sex;
    public $username;
    public $password;

    protected $conn;
    protected $table;

    public function __construct($connection){
        $this->conn = $connection;
    }

    // Solo lo usara el docente y administrador para consultar a todos los alumnos(el administrador tambien a los maestros)
    public function findAll(){
        $stmt = $this->conn->prepare("SELECT * FROM " . $this->table);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function checkExistence($table, $username){
        $sqlQuery = "SELECT username FROM {$table} WHERE username = :username LIMIT 1";
        $stmt = $this->conn->prepare($sqlQuery);
        $stmt->execute([':username' => $username]);
        
        // Si fetch() encuentra una fila, el usuario existe (devuelve true)
        return $stmt->fetchColumn() !== false; 
    }

    public function checkFieldExistence($table, $fieldName, $value){
        $sqlQuery = "SELECT {$fieldName} FROM {$table} WHERE {$fieldName} = :value LIMIT 1";
        $stmt = $this->conn->prepare($sqlQuery);
        $stmt->bindValue(':value', $value); 
        $stmt->execute();
        
        // Si fetchColumn() encuentra una fila, el valor existe.
        return $stmt->fetchColumn() !== false; 
    }

    // Solo lo usara el alumno para consultarse
    public function consultStudent($matricula, $username){
        $sqlQuery = "SELECT * FROM " . $this->table . "WHERE matricula = :matricula AND username = :username LIMIT 1";
        $stmt = $this->conn->prepare($sqlQuery);
        $stmt->execute([':matricula' => $matricula,'username'=> $username]);

        return $stmt -> execute();
    }

    public function findById($id, $column){
        $sqlQuery = "SELECT * FROM " . $this->table . " WHERE {$column} = :id_value LIMIT 1";
        $stmt = $this->conn->prepare($sqlQuery);
        $stmt->execute([':id_value' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($column, $id){
        $fields = []; // campos
        $params = [":id_value" => $id];

        foreach($this as $key => $value){
            // Excluir propiedades internas y claves primarias
            if(in_array($key, ['conn', 'table', 'matricula', 'teacher_id']))
                continue;
            
            if($key === 'password' && !empty($value)){
                $hashedPassword = password_hash($value, PASSWORD_BCRYPT);
                $fields[] = "password = :password";
                $params[':password'] = $hashedPassword;
                continue; // Ir al siguiente campo
            }

            // Otros campos (name, sex, etc.)
            if($key !== 'password' && ($value === null || $value === ''))
                continue; // No incluir campos que no tienen 
            
            if($key !== 'password'){
                $fields[] = "{$key} = :{$key}";
                $params[":{$key}"] = $value;
            }
        }
        
        if(empty($fields)) // Si no hay campos para actualizar (solo se enviaron las claves)
            return false;

        $setClauses = implode(', ', $fields);
        $sqlQuery = "UPDATE {$this->table} SET {$setClauses} WHERE {$column} = :id_value";
        
        try{
            $stmt = $this->conn->prepare($sqlQuery);
            
            return $stmt->execute($params);
        }catch(PDOException $ex) {
            error_log("Error de actualización en {$this->table}: " . $ex->getMessage());
            
            return false;
        }
    }

    public function delete($id, $column){
        $sqlQuery = "DELETE FROM {$this->table} WHERE {$column} = :id_value";
        $stmt = $this->conn->prepare($sqlQuery);

        try{
            $result = $stmt->execute([':id_value' => $id]);
            
            return $result;    
        }catch(PDOException $ex){
            error_log("Error de DELETE en {$this->table} (ID: {$column}): " . $ex->getMessage());
            
            return false;
        }
    }

    public function searchByCriterium($table, $criterium){
        $search = "%{$criterium}%";
        $sqlQuery = "SELECT * FROM {$table} WHERE name LIKE :search OR paternal_last_name LIKE :search OR matricula LIKE :search"; 
        $stmt = $this->conn->prepare($sqlQuery);
        $stmt->execute([':search' => $search]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findByUsername($username): array|bool {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE username = :username LIMIT 1");
        $stmt->execute([':username' => $username]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    abstract function save(); // Esta función existe, pero no tiene implementación aquí. Las clases hijas deben sobrescribirla y definir su comportamiento.
}