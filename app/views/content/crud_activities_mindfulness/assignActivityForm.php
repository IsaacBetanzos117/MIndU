<?php
// (Variables del ActivityController)
$studentData = $studentData ?? [];
$activities = $activities ?? [];
$mensaje = $mensaje ?? null;
$alertType = ($mensaje) ? 'danger' : 'success';
$alertIcon = ($mensaje) ? 'fa-exclamation-triangle' : 'fa-check-circle';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://kit.fontawesome.com/21b41c57da.js" crossorigin="anonymous"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Funnel+Sans:ital,wght@0,300..800;1,300..800&family=Lexend:wght@100..900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="public/css/form.css">
    <title>Asignar actividad.</title>
</head>
<body>
    <div class="container-lg py-4" style="max-width: 800px;">
        <h2 class="h4 fw-bold mb-1">Asignar actividad.</h2>
        <p class="text-muted mb-4">
            Asignando a: <strong><?php echo htmlspecialchars($studentData['name'] . ' ' . $studentData['paternal_last_name'] ?? 'N/A'); ?></strong>
        </p>
        <?php if($mensaje){ ?>
        <div class="alert alert-<?php echo $alertType; ?> shadow-sm" role="alert">
            <i class="fas <?php echo $alertIcon; ?> me-2"></i> <?php echo htmlspecialchars($mensaje); ?>
        </div>
        <?php } ?>
        <div class="card shadow-sm border-0">
            <div class="card-body p-4 p-md-5">
                <form action="index.php?action=assignActivity" method="POST">
                    <input type="hidden" name="matricula" value="<?php echo htmlspecialchars($studentData['matricula'] ?? ''); ?>">
                    <div class="mb-4">
                        <label for="mindfulness_activity_id" class="form-label">Actividad a Asignar <span class="text-danger">*</span></label>
                        <select name="mindfulness_activity_id" id="mindfulness_activity_id" class="form-select" required>
                            <option value="">-- Seleccione una actividad --</option>
                            <?php foreach($activities as $activity){ ?>
                                <option value="<?php echo htmlspecialchars($activity['mindfulness_activity_id']); ?>">
                                    (<?php echo htmlspecialchars($activity['duration']); ?> min) <?php echo htmlspecialchars($activity['activity_name']); ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <a href="index.php?action=view_students" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i> Regresar a alumnos.
                        </a>
                        <button type="submit" name="enviar" class="btn btn-primary">
                            <i class="fas fa-check me-2"></i> Asignar actividad.
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>