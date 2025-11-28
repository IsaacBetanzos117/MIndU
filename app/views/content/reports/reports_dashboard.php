<?php
// Variables del controlador.
$top_activities = $top_activities ?? [];
$completion_stats = $completion_stats ?? [];
$surveys = $surveys ?? []; // Lista de todas las encuestas
$return_dashboard_action = $return_dashboard_action ?? 'dashboard';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="public/css/consult.css">
    <link rel="stylesheet" href="public/css/form.css">
    <script src="https://kit.fontawesome.com/21b41c57da.js" crossorigin="anonymous"></script>
    <title>Reportes del sistema.</title>
</head>
<body>
    <div class="container-lg py-4">
        <h2 class="h4 fw-bold mb-4">
            <i class="fas fa-file-pdf me-2"></i>
            Reportes del sistema.
        </h2>
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-light py-3">
                        <h5 class="mb-0 fw-medium">Estadísticas de actividades.</h5>
                    </div>
                    <div class="card-body p-4">
                        <?php
                            // 1. RECUPERAMOS LOS DATOS (Esto es lo que calcula el porcentaje)
                            $total = $completion_stats['total_asignadas'] ?? 0;
                            $completadas = $completion_stats['total_completadas'] ?? 0;
                            $porcentaje = number_format($completion_stats['porcentaje_completadas'] ?? 0, 1);
                        ?>
                        
                        <h6 class="text-muted">Porcentaje de completadas</h6>
                        <div class="display-4 fw-bold text-primary"><?php echo $porcentaje; ?>%</div>
                        <p class="text-muted">
                            (<?php echo $completadas; ?> de <?php echo $total; ?> actividades asignadas)
                        </p>

                        <div class="text-end mt-3">
                            <a href="index.php?action=export_completion_pdf" target="_blank" class="btn btn-sm btn-outline-danger">
                                <i class="fas fa-file-pdf me-1"></i> Exportar PDF
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-light py-3">
                        <h5 class="mb-0 fw-medium">Top 3 actividades.</h5>
                    </div>

                    <div class="card-body p-4">
                        <?php if(empty($top_activities)){ ?>
                            <p class="text-muted">Aún no hay suficientes calificaciones de alumnos para generar este reporte.</p>
                        <?php }else{ ?>
                            <ul class="list-group list-group-flush">
                                <?php foreach($top_activities as $index => $act){ ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                        <span>
                                            <span class="fw-bold">#<?php echo $index + 1; ?>:</span>
                                            <?php echo htmlspecialchars($act['activity_name']); ?>
                                        </span>
                                        <span class="badge bg-warning text-dark rounded-pill">
                                            <i class="fas fa-star"></i>
                                            <?php echo number_format($act['calificacion_promedio'], 1); ?> / 5
                                        </span>
                                    </li>
                                <?php } ?>
                            </ul>
                        <?php } ?>
                        <div class="text-end mt-3">
                            <a href="index.php?action=export_top_activities_pdf" target="_blank" class="btn btn-sm btn-outline-danger">
                                <i class="fas fa-file-pdf me-1"></i> Exportar PDF.
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-light py-3">
                <h5 class="mb-0 fw-medium">Resultados de encuestas.</h5>
            </div>

            <div class="card-body p-4 p-md-5">
                <form action="index.php" method="GET" target="_blank">
                    <input type="hidden" name="action" value="export_survey_pdf">
                    <div class="mb-3">
                        <label for="survey_id" class="form-label">Selecciona una encuesta para ver sus resultados:</label>
                        <select name="survey_id" id="survey_id" class="form-select" required>
                            <option value="">-- Elige una encuesta --</option>
                            <?php foreach($surveys as $survey){ ?>
                                <option value="<?php echo htmlspecialchars($survey['survey_id']); ?>">
                                    <?php echo htmlspecialchars($survey['title']); ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                    
                    <div class="text-end">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-file-pdf me-2"></i> Generar reporte de encuesta (PDF).
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="text-center mt-4">
             <a href="index.php?action=<?php echo htmlspecialchars($return_dashboard_action); ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>
                Regresar al menú.
            </a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>