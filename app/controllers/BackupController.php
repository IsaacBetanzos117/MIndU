<?php
include_once "app/models/BackupModel.php";
class BackupController{
    private $backupModel;

    public function __construct(){
        $this->backupModel = new BackupModel();
        
        if(session_status() === PHP_SESSION_NONE)
            session_start();
    }
    
    public function showBackupPage(){
        if(($_SESSION['role'] ?? '') !== 'admin')
            die("Acceso denegado.");
        include "app/views/content/backups/backup.php";
    }

    public function showRestorePage(){
        if(($_SESSION['role'] ?? '') !== 'admin')
            die("Acceso denegado.");
        include "app/views/content/backups/restore.php";
    }

    public function generate(){
        if($_SESSION['role'] !== 'admin')
            die("Acceso denegado.");

        $host = "localhost";
        $user = "root";
        $pass = "";
        $name = "sistemaMindfulness";

        $zipPath = $this->backupModel->backupDatabase($host, $user, $pass, $name);
        
        if($zipPath && file_exists($zipPath)){
            // Forzar la descarga del archivo
            header('Content-Description: File Transfer');
            header('Content-Type: application/zip');
            header('Content-Disposition: attachment; filename="'.basename($zipPath).'"');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . filesize($zipPath));
            ob_clean(); // Limpiar buffer para no corromper el zip
            flush();
            readfile($zipPath);
            // header("Location: $zipPath");
            exit;
        }else{
            echo "Error al crear el respaldo";
        }
    }

    public function import(){
        if($_SESSION['role'] !== 'admin')
            die("Acceso denegado.");

        if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['backup_file'])){
            $file = $_FILES['backup_file'];
            $fileType = pathinfo($file['name'], PATHINFO_EXTENSION);
            
            // Validar que sea un archivo .sql o .zip
            if($file['error'] === UPLOAD_ERR_OK){
                $tempPath = $file['tmp_name'];
                $sqlFilePath = $tempPath;
                
                // Si es ZIP, se extrae primero.
                if(strtolower($fileType) === 'zip'){
                    $zip = new ZipArchive;
                    if ($zip->open($tempPath) === TRUE){
                        // Extrae el primer archivo del zip en la carpeta temporal
                        $sqlFileName = $zip->getNameIndex(0);
                        $extractPath = sys_get_temp_dir();
                        $zip->extractTo($extractPath, $sqlFileName);
                        $zip->close();
                        $sqlFilePath = $extractPath . '/' . $sqlFileName;
                    }else{
                        echo "Error: No se pudo abrir el archivo ZIP.";
                        
                        return;
                    }
                }
                
                $host = "localhost";
                $user = "root";
                $pass = ""; 
                $name   = "sistemaMindfulness";

                if($this->backupModel->restoreDatabase($host, $user, $pass, $name, $sqlFilePath)){
                    header('Location: index.php?action=backup&status=success_restore');
                }else{
                    echo "Error al restaurar la base de datos.";
                }
            }else{
                echo "Error al subir el archivo.";
            }
        }
    }
}
?>