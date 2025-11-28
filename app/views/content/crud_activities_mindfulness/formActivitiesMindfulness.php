<?php
// Variables del controlador.
$resources = $resources ?? []; 
$mensaje = $mensaje ?? null;
$alertType = ($mensaje && strpos(strtolower($mensaje), 'error') !== false) ? 'danger' : 'success';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="public/css/form.css">
    <script src="https://kit.fontawesome.com/21b41c57da.js" crossorigin="anonymous"></script>
    <title>Actividades mindfulness.</title>
</head>
<body>
    <div class="container-lg py-4" style="max-width: 800px;">
        <h2 class="h4 fw-bold mb-4">
            <i class="fas fa-plus-circle me-2"></i>
            Crear nueva actividad.
        </h2>

        <?php if($mensaje){ ?>
        <div class="alert alert-<?php echo $alertType; ?> shadow-sm" role="alert">
            <i class="fas <?php echo $alertType === 'danger' ? 'fa-exclamation-triangle' : 'fa-check-circle'; ?> me-2"></i>
            <?php echo htmlspecialchars($mensaje); ?>
        </div>
        <?php } ?>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4 p-md-5">
                <form action="index.php?action=activityForm" method="POST">
                    <div class="mb-3">
                        <label for="activity_name" class="form-label">Nombre de la actividad <span class="text-danger">*</span></label>
                        <input type="text" name="activity_name" id="activity_name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Descripción <span class="text-danger">*</span></label>
                        <textarea name="description" id="description" class="form-control" rows="3" required></textarea>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="duration" class="form-label">Duración (min) <span class="text-danger">*</span></label>
                            <input type="number" name="duration" id="duration" class="form-control" value="10" required min="1">
                        </div>
                        <div class="col-md-8">
                            <label for="purpose" class="form-label">Propósito <span class="text-danger">*</span></label>
                            <input type="text" name="purpose" id="purpose" class="form-control" placeholder="Ej. Reducir la ansiedad" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="resource_id" class="form-label">Recurso de apoyo (Audio/Video) <span class="text-danger">*</span></label>
                        <select name="resource_id" id="resource_id" class="form-select" required>
                            <option value="">-- Seleccione un recurso --</option>
                            <?php foreach($resources as $resource){ // Este bucle asume que $resources es un array de recursos?>
                                <option value="<?= htmlspecialchars($resource['resource_id']) ?>">
                                    (<?= htmlspecialchars($resource['type']) ?>) <?= htmlspecialchars($resource['title']) ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <a href="index.php?action=dashboard" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>
                            Regresar al menú.
                        </a>
                        
                        <button type="submit" name="enviar" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            Guardar actividad.
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>