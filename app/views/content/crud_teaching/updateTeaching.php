<?php
// Variables del controlador
$current = $teachingData ?? [];
$mensaje = $mensaje ?? null;
$alertType = ($mensaje && strpos(strtolower($mensaje), 'error') !== false) ? 'danger' : 'success';
$alertIcon = ($mensaje && strpos(strtolower($mensaje), 'error') !== false) ? 'fa-exclamation-triangle' : 'fa-check-circle';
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
    <link rel="stylesheet" href="public/css/update.css">
    <script src="https://kit.fontawesome.com/21b41c57da.js" crossorigin="anonymous"></script>
    
    <title>Actualizar docente.</title>
</head>
<body>
    <div class="container-lg py-4" style="max-width: 900px;">
        <h2 class="h4 fw-bold mb-4">
            <i class="fas fa-chalkboard-teacher me-2"></i>
            Actualizar docente.
        </h2>
        <?php if($mensaje){ ?>
        <div class="alert alert-<?php echo $alertType; ?> shadow-sm" role="alert">
            <i class="fas <?php echo $alertIcon; ?> me-2"></i>
            <?php echo htmlspecialchars($mensaje); ?>
        </div>
        <?php } ?>
        <div class="card shadow-sm border-0">
            <div class="card-body p-4 p-md-5">
                <form action="index.php?action=updateTeaching" method="POST">
                    <input type="hidden" name="teacher_id_hidden" value="<?= htmlspecialchars($current['teacher_id'] ?? '') ?>">
                    <div class="row g-3 mb-3">
                        <div class="col-md-3">
                            <label for="teacher_id" class="form-label fw-bold">ID Docente</label>
                            <input type="text" id="teacher_id" class="form-control bg-light" value="<?= htmlspecialchars($current['teacher_id'] ?? '') ?>" disabled>
                        </div>
                        <div class="col-md-9">
                            <label for="name" class="form-label fw-bold">Nombre</label>
                            <input type="text" name="name" id="name" class="form-control" value="<?= htmlspecialchars($current['name'] ?? '') ?>" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="paternal_last_name" class="form-label fw-bold">Apellido paterno</label>
                            <input type="text" name="paternal_last_name" id="paternal_last_name" class="form-control" value="<?= htmlspecialchars($current['paternal_last_name'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="maternal_last_name" class="form-label fw-bold">Apellido materno</label>
                            <input type="text" name="maternal_last_name" id="maternal_last_name" class="form-control" value="<?= htmlspecialchars($current['maternal_last_name'] ?? '') ?>" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold d-block">Sexo</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="sex" id="sex_hombre" value="Hombre" 
                                       <?= (isset($current['sex']) && $current['sex'] === 'Hombre') ? 'checked' : '' ?>>
                                <label class="form-check-label" for="sex_hombre">Hombre</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="sex" id="sex_mujer" value="Mujer" 
                                       <?= (isset($current['sex']) && $current['sex'] === 'Mujer') ? 'checked' : '' ?>>
                                <label class="form-check-label" for="sex_mujer">Mujer</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="username" class="form-label fw-bold">Usuario</label>
                            <input type="text" name="username" id="username" class="form-control" value="<?= htmlspecialchars($current['username'] ?? '') ?>" required>
                        </div>
                    </div>

                    <hr class="my-4">
                    
                    <div class="alert alert-light border" role="alert">
                        <i class="fas fa-info-circle me-2 text-muted"></i>
                        <small class="text-muted">Solo llene los campos de contraseña si desea cambiarla.</small>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="password" class="form-label fw-bold">Nueva contraseña</label>
                            <input type="password" name="password" id="password" class="form-control" placeholder="Dejar en blanco para mantener">
                        </div>
                        <div class="col-md-6">
                            <label for="password_confirm" class="form-label fw-bold">Confirmar contraseña</label>
                            <input type="password" name="password_confirm" id="password_confirm" class="form-control" placeholder="Repita la nueva contraseña">
                            <div id="password_error" class="invalid-feedback"></div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-5">
                        <a href="index.php?action=view_teachers" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>
                            Regresar a la lista.
                        </a>
                        <button type="submit" name="update_teaching" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            Guardar cambios.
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