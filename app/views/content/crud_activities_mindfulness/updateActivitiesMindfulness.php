<?php
// Variables del controlador.
$current = $activityData ?? [];
$mensaje = $mensaje ?? null;
$resources = $resources ?? [];
$alertType = ''; 
$alertMessage = '';
$alertIcon = '';
$status = $_GET['status'] ?? null;

if ($status === 'success_update') {
    $alertType = 'success';
    $alertMessage = '¡Actividad actualizada correctamente!';
    $alertIcon = 'fa-check-circle';
}elseif(!empty($mensaje)){
    $alertType = 'danger';
    $alertMessage = $mensaje;
    $alertIcon = 'fa-exclamation-triangle';
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="public/css/update.css"> 
    <script src="https://kit.fontawesome.com/21b41c57da.js" crossorigin="anonymous"></script>
    <title>Actualizar a.ctividad</title>
</head>
<body>
    <div class="container-lg py-4" style="max-width: 800px;">
        <h2 class="h4 fw-bold mb-4">
            <i class="fas fa-pencil-alt me-2"></i>
            Actualizar actividad.
        </h2>

        <?php if($alertMessage){ ?>
            <div class="alert alert-<?php echo $alertType; ?> shadow-sm" role="alert">
                <i class="fas <?php echo $alertIcon; ?> me-2"></i>
                <?php echo htmlspecialchars($alertMessage); ?>
            </div>
        <?php } ?>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4 p-md-5">
                <form action="index.php?action=updateActivitiesMindfulness" method="POST">
                    <input type="hidden" name="mindfulness_activity_id_hidden" value="<?= htmlspecialchars($current['mindfulness_activity_id'] ?? '') ?>">
                    <div class="row g-3 mb-3">
                        <div class="col-md-3">
                            <label for="mindfulness_activity_id" class="form-label">ID actividad</label>
                            <input type="text" id="mindfulness_activity_id" class="form-control"
                                   value="<?= htmlspecialchars($current['mindfulness_activity_id'] ?? '') ?>" disabled>
                        </div>

                        <div class="col-md-9">
                            <label for="activity_name" class="form-label">Nombre de la actividad <span class="text-danger">*</span></label>
                            <input type="text" name="activity_name" id="activity_name" class="form-control" 
                                   value="<?= htmlspecialchars($current['activity_name'] ?? '') ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Descripción <span class="text-danger">*</span></label>
                        <textarea name="description" id="description" class="form-control" rows="3" required><?= htmlspecialchars($current['description'] ?? '') ?></textarea>
                    </div>
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="duration" class="form-label">Duración (min) <span class="text-danger">*</span></label>
                            <input type="number" name="duration" id="duration" class="form-control" 
                                   value="<?= htmlspecialchars($current['duration'] ?? 10) ?>" required min="1">
                        </div>

                        <div class="col-md-8">
                            <label for="purpose" class="form-label">Propósito <span class="text-danger">*</span></label>
                            <input type="text" name="purpose" id="purpose" class="form-control" 
                                   value="<?= htmlspecialchars($current['purpose'] ?? '') ?>" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="resource_id" class="form-label">Recurso de apoyo <span class="text-danger">*</span></label>
                        <select name="resource_id" id="resource_id" class="form-select" required>
                            <option value="">-- Seleccione un recurso --</option>
                            <?php foreach ($resources as $resource){ ?>
                                <option value="<?= htmlspecialchars($resource['resource_id']) ?>"
                                    <?= (isset($current['resource_id']) && $current['resource_id'] == $resource['resource_id']) ? 'selected' : '' ?>>
                                    (<?= htmlspecialchars($resource['type']) ?>) <?= htmlspecialchars($resource['title']) ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <a href="index.php?action=view_activities" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>
                            Regresar a la lista.
                        </a>

                        <button type="submit" name="enviar" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            Guardar cambios.
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>