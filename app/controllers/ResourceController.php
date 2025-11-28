<?php
include_once "config/ConnectionDB.php";
include_once "app/models/ResourceModel.php";
class ResourceController{
    private $resourceModel;
    
    public function __construct($connection){
        $this->resourceModel = new ResourceModel($connection);
    }

    public function handleResourceForm(){
        if(!in_array($_SESSION['role'] ?? 'guest', ['admin', 'teacher'])){
            header('Location: index.php?action=dashboard&status=denied');
            exit;
        }

        $mensaje = null;
        $resourceData = []; // Para retener datos si POST falla

        if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enviar'])){
            $this->resourceModel->type = trim(($_POST['type']));
            $this->resourceModel->title = trim($_POST['title'] ?? '');
            $this->resourceModel->url = trim($_POST['url'] ?? '');

            if(!empty($this->resourceModel->type) && !empty($this->resourceModel->title) && !empty($this->resourceModel->url)){
                if($this->resourceModel->save()){
                    header('Location: index.php?action=resourceForm&status=success_resource_added');
                    exit;
                }else{
                    $mensaje = "Error: Fallo al guardar el recurso en la base de datos.";
                }
            } else {
                $mensaje = "Error: Todos los campos (Título, URL, Tipo) son obligatorios.";
            }
            
            // Si hubo error, se guarda los datos para mostrarlos de nuevo
            $resourceData = (array)$this->resourceModel;
        }

        include "app/views/content/crud_resource/formResource.php";
    }

    public function consultRecurce(){
        if(!in_array($_SESSION['role'] ?? 'guest', ['admin', 'teacher'])){
            header('Location: index.php?action=dashboard&status=denied');
            exit;
        }

        $resources = $this->resourceModel->findAll();
        $return_dashboard_action = ($_SESSION['role'] === 'admin') ? 'dashboardAdmin' : 'dashboard';
        
        include "app/views/content/crud_resource/consultResource.php";
    }
    
    public function handleUpdateResource(){
        if(!in_array($_SESSION['role'] ?? 'guest', ['admin', 'teacher'])){
            header('Location: index.php?action=dashboard&status=denied');
            exit;
        }

        $id = $_GET['resource_id'] ?? $_POST['resource_id'] ?? null;
        if(!$id){
            header('Location: index.php?action=consultRecurces&status=error_no_id');
            exit;
        }

        $mensaje = null;

        if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enviar'])){
            $this->resourceModel->type = trim($_POST['type']);
            $this->resourceModel->title = trim($_POST['title']);
            $this->resourceModel->url = trim($_POST['url']);
            
            if($this->resourceModel->updateResource($id)){
                header('Location: index.php?action=consultRecurces&status=success_update');
                exit;
            }else{
                $mensaje = "Error: No se pudo actualizar el recurso.";
            }
        }

        // Si es GET (Cargar datos actuales para el formulario)
        // findById heredado de BaseModel
        $resourceData = $this->resourceModel->findById($id, 'resource_id');
        
        if(!$resourceData){
            die("Recurso no encontrado.");
        }
        include "app/views/content/crud_resource/updateResource.php";
    }
    public function deleteResource(){
        if(!in_array($_SESSION['role'] ?? 'guest', ['admin', 'teacher'])){
            header('Location: index.php?action=dashboard&status=denied');
            exit;
        }

        $id = $_GET['resource_id'] ?? null;
        
        if($id && $this->resourceModel->deleteResource($id)){
            header('Location: index.php?action=consultRecurces&status=success_delete');
        }else{
            header('Location: index.php?action=consultRecurces&status=error_delete');
        }
        exit;
    }
}
?>