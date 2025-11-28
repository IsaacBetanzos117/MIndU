<?php
// Variables del ActivityController
$assignment = $assignment ?? [];
$studentData = $studentData ?? [];
$activityData = $activityData ?? [];
$mensaje = $mensaje ?? null;
$alertType = ($mensaje) ? 'danger' : 'success';
$alertIcon = ($mensaje) ? 'fa-exclamation-triangle' : 'fa-check-circle';
$student_rating = $assignment['student_rating'] ?? 0;
$student_comments = $assignment['student_comments'] ?? 'El alumno no dejó comentarios.';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="public/css/form.css">
    <script src="https://kit.fontawesome.com/21b41c57da.js" crossorigin="anonymous"></script>
    <title>Calificar actividad</title>
    <style>
        .star-display {
            font-size: 1.5rem;
            color: #ffc107; /* Amarillo estrella */
        }
        .star-display .fa-star-o { /* Estrella vacía (si se usa) */
            color: #ddd;
        }
    </style>
</head>
<body>
    <div class="container-lg py-4" style="max-width: 800px;">
        
        <h2 class="h4 fw-bold mb-1">Revisar actividad.</h2>
        <p class="text-muted mb-4">
            Estás calificando a <strong><?php echo htmlspecialchars($studentData['name'] . ' ' . $studentData['paternal_last_name'] ?? 'N/A'); ?></strong>
            para la actividad "<?php echo htmlspecialchars($activityData['activity_name'] ?? 'N/A'); ?>".
        </p>

        <?php if($mensaje){ ?>
        <div class="alert alert-<?php echo $alertType; ?> shadow-sm" role="alert">
            <i class="fas <?php echo $alertIcon; ?> me-2"></i> <?php echo htmlspecialchars($mensaje); ?>
        </div>
        <?php } ?>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-light py-3">
                <h5 class="mb-0 fw-medium">Entrega del estudiante.</h5>
            </div>

            <div class="card-body p-4 p-md-5">
                <div class="mb-3">
                    <label class="form-label">Calificación del estudiante: </label>
                    <div class="star-display">
                        <?php for($i = 1; $i <= 5; $i++){ ?>
                            <i class="fas fa-star <?php echo ($i > $student_rating) ? 'text-muted' : ''; ?>"></i>
                        <?php } ?>
                        <span class="ms-2 fs-5 align-middle">(<?php echo htmlspecialchars($student_rating); ?>/5)</span>
                    </div>
                </div>
                <div>
                    <label class="form-label">Comentarios del estudiante: </label>
                    <blockquote class="blockquote bg-light p-3 rounded">
                        <p class="mb-0 fst-italic">"<?php echo htmlspecialchars($student_comments); ?>"</p>
                    </blockquote>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header py-3">
                <h5 class="mb-0 fw-medium">Tu calificación (Docente)</h5>
            </div>

            <div class="card-body p-4 p-md-5">
                <form action="index.php?action=teacher_rate_form" method="POST">
                    <input type="hidden" name="student_activity_id" value="<?php echo htmlspecialchars($assignment['student_activity_id'] ?? ''); ?>">

                    <div class="mb-3">
                        <label for="teacher_rating" class="form-label">Calificación (0 - 10) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="teacher_rating" name="teacher_rating" 
                               min="0" max="10" step="0.5" 
                               value="<?php echo htmlspecialchars($assignment['teacher_rating'] ?? ''); ?>" required>
                    </div>

                    <div class="mb-4">
                        <label for="comments_teacher" class="form-label">Comentarios para el estudiante (Opcional)</label>
                        <textarea name="comments_teacher" id="comments_teacher" class="form-control" rows="3" 
                                  placeholder="Ej. Buen trabajo en tu reflexión..."><?php echo htmlspecialchars($assignment['comments_teacher'] ?? ''); ?></textarea>
                    </div>

                    <hr>
                    
                    <div class="d-flex justify-content-between">
                        <a href="index.php?action=view_students" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i> Cancelar
                        </a>
                        <button type="submit" name="enviar" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i> Guardar Calificación
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>