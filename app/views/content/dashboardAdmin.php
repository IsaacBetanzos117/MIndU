<?php
// Verificamos la sesión (aunque el index.php ya lo hace, es buena práctica)
$username = $_SESSION['username'] ?? 'Administrador';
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
    <link rel="stylesheet" href="public/css/dashboard.css">
    <script src="https://kit.fontawesome.com/21b41c57da.js" crossorigin="anonymous"></script>
    <title>Panel de administración - Mindfulness</title>
</head>
<body>
    <div class="container-lg py-5">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h1 class="h3 fw-bold mb-1">Panel de administración.</h1>
                <p class="text-muted mb-0">¡Hola! Te damos la bienvenida, <?php echo htmlspecialchars($username); ?>.</p>
            </div>
            <a href="index.php?action=logout" class="btn btn-outline-danger">
                <i class="fas fa-sign-out-alt me-1"></i> Cerrar sesión.
            </a>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <a href="index.php?action=view_students" class="dashboard-card">
                    <div class="card-icon"><i class="fas fa-user-graduate"></i></div>
                    <h5 class="card-title">Estudiantes.</h5>
                    <p class="card-text">Administrar cuentas de alumnos.</p>
                </a>
            </div>

            <div class="col-md-6 col-lg-4">
                <a href="index.php?action=view_teachers" class="dashboard-card">
                    <div class="card-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                    <h5 class="card-title">Docentes.</h5>
                    <p class="card-text">Administrar cuentas de profesores.</p>
                </a>
            </div>

            <div class="col-md-6 col-lg-4">
                <a href="index.php?action=view_surveys" class="dashboard-card">
                    <div class="card-icon"><i class="fas fa-poll-h"></i></div>
                    <h5 class="card-title">Encuestas.</h5>
                    <p class="card-text">Gestionar todas las encuestas del sistema.</p>
                </a>
            </div>

            <div class="col-md-6 col-lg-4">
                <a href="index.php?action=view_activities" class="dashboard-card">
                    <div class="card-icon"><i class="fas fa-brain"></i></div>
                    <h5 class="card-title">Actividades.</h5>
                    <p class="card-text">Supervisar el catálogo de actividades.</p>
                </a>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <a href="index.php?action=consultRecurces" class="dashboard-card">
                    <div class="card-icon" style="color: #0dcaf0;"> <i class="fas fa-photo-video"></i>                        </div>
                    <h5 class="card-title">Gestionar Recursos</h5>
                    <p class="card-text">Administrar audios, videos y archivos.</p>
                </a>
            </div>
            
            <div class="col-12 col-md-6 col-lg-4">
                <a href="index.php?action=reports" class="dashboard-card">
                    <div class="card-icon" style="color: #c53f16ff;"> <i class="fas fa-file-pdf"></i></div>
                    <h5 class="card-title">Generar reportes.</h5>
                    <p class="card-text">Ver estadísticas y exportar reportes en PDF.</p>
                </a>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <a href="index.php?action=view_backup" class="dashboard-card">
                    <div class="card-icon"><i class="fas fa-download"></i></div>
                    <h5 class="card-title">Generar respaldo.</h5>
                    <p class="card-text">Descargar copia de seguridad.</p>
                </a>
            </div>

            <div class="col-12 col-md-6 col-lg-4">
                <a href="index.php?action=view_restore" class="dashboard-card">
                    <div class="card-icon"><i class="fas fa-upload"></i></div>
                    <h5 class="card-title">Restaurar BD.</h5>
                    <p class="card-text">Subir archivo para restaurar.</p>
                </a>
</div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>