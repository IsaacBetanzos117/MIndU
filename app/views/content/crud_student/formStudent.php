<?php
// Variables del controlador y Sesión
$mensaje = $mensaje ?? null;
$alertType = ($mensaje && strpos(strtolower($mensaje), 'error') !== false) ? 'danger' : 'success';
$alertIcon = ($mensaje && strpos(strtolower($mensaje), 'error') !== false) ? 'fa-exclamation-triangle' : 'fa-check-circle';

// Lógica para el botón de "Regresar"
// Si hay sesión (Admin/Docente), regresa a la lista. Si no (Registro público), al login.
$is_logged_in = isset($_SESSION['login']) && $_SESSION['login'] === true;

if($is_logged_in){
    $back_action = 'index.php?action=view_students';
    $back_text = 'Regresar a la lista';
}else{
    $back_action = 'index.php?action=login';
    $back_text = 'Regresar al login';
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@100..900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="public/css/form.css">
    <script src="https://kit.fontawesome.com/21b41c57da.js" crossorigin="anonymous"></script>
    <title>Registrar estudiante.</title>
</head>
<body>
    <div class="container-lg py-4" style="max-width: 800px;">
        
        <h2 class="h4 fw-bold mb-4">
            <i class="fas fa-user-graduate me-2"></i>
            Registrar estudiante.
        </h2>

        <?php if(!empty($mensaje)){ ?>
        <div class="alert alert-<?php echo $alertType; ?> shadow-sm" role="alert">
            <i class="fas <?php echo $alertIcon; ?> me-2"></i>
            <?php echo htmlspecialchars($mensaje); ?>
        </div>
        <?php } ?>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4 p-md-5">
                <form action="index.php?action=studentForm" method="POST">
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="matricula" class="form-label">Matrícula <span class="text-danger">*</span></label>
                            <input type="text" name="matricula" id="matricula" class="form-control" required>
                        </div>

                        <div class="col-md-8">
                            <label for="name" class="form-label">Nombre <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" class="form-control" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="paternal_last_name" class="form-label">Apellido paterno <span class="text-danger">*</span></label>
                            <input type="text" name="paternal_last_name" id="paternal_last_name" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label for="maternal_last_name" class="form-label">Apellido materno <span class="text-danger">*</span></label>
                            <input type="text" name="maternal_last_name" id="maternal_last_name" class="form-control" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label d-block">Sexo <span class="text-danger">*</span></label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="sex" id="sex_hombre" value="Hombre" required>
                                <label class="form-check-label" for="sex_hombre">Hombre</label>
                            </div>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="sex" id="sex_mujer" value="Mujer" required>
                                <label class="form-check-label" for="sex_mujer">Mujer</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="username" class="form-label">Usuario <span class="text-danger">*</span></label>
                            <input type="text" name="username" id="username" class="form-control" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="password" class="form-label">Contraseña <span class="text-danger">*</span></label>
                            <input type="password" name="password" id="password" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label for="password_confirm" class="form-label">Confirmar contraseña <span class="text-danger">*</span></label>
                            <input type="password" name="password_confirm" id="password_confirm" class="form-control" required>
                            <div id="password_error" class="invalid-feedback"></div>
                        </div>
                    </div>
                    
                    <hr>

                    <div class="d-flex justify-content-between">
                        <a href="<?php echo $back_action; ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>
                            <?php echo $back_text; ?>
                        </a>
                        
                        <button type="submit" name="enviar" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            Registrar estudiante.
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="public/javascript/passwordValidation.js"></script>
</body>
</html>