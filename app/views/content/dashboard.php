<?php
// (Asumimos que el LoginController ya ha iniciado la sesión)
$username = $_SESSION['username'] ?? 'Usuario';
$role = $_SESSION['role'] ?? 'guest';

// Para la alerta de "Encuesta enviada"
$alertType = '';
$alertMessage = '';
$status = $_GET['status'] ?? null;

if ($status === 'survey_success') {
    $alertType = 'success';
    $alertMessage = '¡Gracias por tu tiempo! Encuesta enviada correctamente.';
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="public/css/dashboard.css">
    <script src="https://kit.fontawesome.com/21b41c57da.js" crossorigin="anonymous"></script>
    <title>Dashboard</title>
</head>
<body>
    <div class="container-lg py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 fw-bold mb-0">¡Hola! <?php echo htmlspecialchars($username); ?>! ¡Te damos la bienvenida, nos alegra tenerte con nosotros.</h1>
            <a href="index.php?action=logout" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-sign-out-alt me-1"></i>
                Cerrar sesión.
            </a>
        </div>

        <!-- Alerta de Éxito (si viene de enviar encuesta) -->
        <?php if($alertMessage){ ?>
        <div class="alert alert-<?php echo $alertType; ?> alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <?php echo htmlspecialchars($alertMessage); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php } ?>

        <!-- VISTA DEL ESTUDIANTE. -->
        <?php if($role === 'student'){ ?>
            <p class="text-muted mb-4">Selecciona una opción para continuar.</p>
            <div class="row g-3">
                
                <div class="col-12 col-md-6 col-lg-4">
                    <a href="index.php?action=list_student_activities" class="dashboard-card">
                        <div class="card-icon"><i class="fas fa-tasks"></i></div>
                        <h5 class="card-title">Mis actividades.</h5>
                        <p class="card-text">Ver las actividades de mindfulness que me han asignado.</p>
                    </a>
                </div>
                
                <div class="col-12 col-md-6 col-lg-4">
                    <a href="index.php?action=student_surveys" class="dashboard-card">
                        <div class="card-icon"><i class="fas fa-poll"></i></div>
                        <h5 class="card-title">Responder encuestas.</h5>
                        <p class="card-text">Ver y responder las encuestas de bienestar activas.</p>
                    </a>
                </div>

                <div class="col-12 col-md-6 col-lg-4">
                    <a href="index.php?action=forum_index" class="dashboard-card">
                        <div class="card-icon"><i class="fas fa-comments"></i></div>
                        <h5 class="card-title">Foros de actividades.</h5>
                        <p class="card-text">Discute las actividades con compañeros y maestros.</p>
                    </a>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-4">

            </div>

        <!-- VISTA DEL DOCENTE. -->
        <?php }elseif($role === 'teacher'){ ?>
            <p class="text-muted mb-4">Selecciona un módulo para gestionar.</p>
            <div class="row g-3">
                <div class="col-12 col-md-6 col-lg-4">
                    <a href="index.php?action=view_students" class="dashboard-card">
                        <div class="card-icon"><i class="fas fa-user-graduate"></i></div>
                        <h5 class="card-title">Gestionar estudiantes.</h5>
                        <p class="card-text">Consultar, actualizar y eliminar estudiantes.</p>
                    </a>
                </div>

                <div class="col-12 col-md-6 col-lg-4">
                    <a href="index.php?action=consultRecurces" class="dashboard-card">
                        <div class="card-icon"><i class="fas fa-photo-video"></i></div>
                        <h5 class="card-title">Gestionar recursos.</h5>
                        <p class="card-text">Crear y ver audios, videos y otros recursos.</p>
                    </a>
                </div>

                <div class="col-12 col-md-6 col-lg-4">
                    <a href="index.php?action=view_activities" class="dashboard-card">
                        <div class="card-icon"><i class="fas fa-brain"></i></div>
                        <h5 class="card-title">Gestionar actividades.</h5>
                        <p class="card-text">Crear y gestionar actividades de mindfulness.</p>
                    </a>
                </div>
                
                <div class="col-12 col-md-6 col-lg-4">
                    <a href="index.php?action=list_pending_ratings" class="dashboard-card">
                        <div class="card-icon" style="color: #10B981;"> <i class="fas fa-user-check"></i>
                        </div>
                        <h5 class="card-title">Calificar entregas</h5>
                        <p class="card-text">Revisar las actividades completadas por los estudiantes.</p>
                    </a>
                </div>
                
                <div class="col-12 col-md-6 col-lg-4">
                    <a href="index.php?action=view_surveys" class="dashboard-card">
                        <div class="card-icon"><i class="fas fa-poll-h"></i></div>
                        <h5 class="card-title">Gestionar encuestas.</h5>
                        <p class="card-text">Crear encuestas, añadir preguntas y ver resultados.</p>
                    </a>
                </div>

                <div class="col-12 col-md-6 col-lg-4">
                    <a href="index.php?action=forum_index" class="dashboard-card">
                        <div class="card-icon"><i class="fas fa-comments"></i></div>
                        <h5 class="card-title">Foros de actividades.</h5>
                        <p class="card-text">Ver los foros de cada actividad mindfulness.</p>
                    </a>
                </div>

                <div class="col-12 col-md-6 col-lg-4">
                    <a href="index.php?action=reports" class="dashboard-card">
                        <div class="card-icon" style="color: #b80909b2;"><i class="fas fa-file-pdf"></i></div>
                        <h5 class="card-title">Generar reportes.</h5>
                        <p class="card-text">Ver estadísticas y exportar reportes en PDF.</p>
                    </a>
                </div>
            </div>
        <?php } ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>