<?php
class BackupModel{
    // Vacio por que se usa mysqldump que es externo.
    public function __construct(){}

    // GENERAR BACKUP COMPLETO
    public function backupDatabase($host, $user, $pass, $name, $tables = '*'){
        $folder = "public/backups/";

        if(!file_exists($folder))
            mkdir($folder, 0777, true);

        $date = date('Ymd-His');
        $filenameBase = $name . '-Backup-' . $date;
        $fileBackupSql = $folder . $filenameBase . '.sql';
        $fileBackupZip = $folder . $filenameBase . '.zip';
        $dump = "C:\\xampp\\mysql\\bin\\mysqldump.exe";
        // Si hay pass, ponemos -pCONTRASEÑA. Si no, no se pone nada.
        $passPart = !empty($pass) ? "--password=\"$pass\"" : "";
        $command = "\"$dump\" --host=$host --user=$user $passPart --opt --routines $name > \"$fileBackupSql\"";
        $output = [];
        $resultCode = null;
        exec($command, $output, $resultCode);

        if(!file_exists($fileBackupSql) || filesize($fileBackupSql) == 0){
            return false; // Falló el mysqldump
        }

        $zip = new ZipArchive();
        if($zip->open($fileBackupZip, ZipArchive::CREATE) === true){
            $zip->addFile($fileBackupSql, basename($fileBackupSql));
            $zip->close();
            unlink($fileBackupSql); 
            
            return $fileBackupZip;
        }else{
            return false;
        }
    }

    // RESTAURAR DESDE ARCHIVO
    public function restoreDatabase($host, $user, $pass, $name, $filePath){
        $mysql = "C:\\xampp\\mysql\\bin\\mysql.exe";
        $passPart = empty($pass) ? "" : "-p$pass";
        
        // "cmd /c" para asegurar que la redirección de entrada funcione.
        $command = "cmd /c \"\"$mysql\" -h $host -u $user $passPart $name < \"$filePath\"\"";
        $output = [];
        $resultCode = null;
        exec($command, $output, $resultCode);
        
        // Código 0 significa éxito
        return $resultCode === 0;
    }
}
