<?php
// Variables del controlador
$teachers = $teachers ?? [];
$return_dashboard_action = 'dashboardAdmin';
$alertType = '';
$alertMessage = '';
$status = $_GET['status'] ?? null;

if($status === 'success_delete'){
    $alertType = 'success';
    $alertMessage = '¡Docente eliminado correctamente!';
}elseif($status === 'error_delete'){
    $alertType = 'danger';
    $alertMessage = 'Error: No se pudo eliminar al docente. Es posible que tenga clases asignadas.';
}elseif($status === 'success_update'){
    $alertType = 'success';
    $alertMessage = '¡Datos del docente actualizados con éxito!';
}elseif($status === 'success_create'){
    $alertType = 'success';
    $alertMessage = '¡Docente registrado con éxito!';
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Docentes</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@100..900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="public/css/consult.css"> 
    <script src="https://kit.fontawesome.com/21b41c57da.js" crossorigin="anonymous"></script>
</head>
<body>
    <div class="container-lg py-4">
        <?php if ($alertMessage){ ?>
        <div class="alert alert-<?php echo $alertType; ?> alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas <?php echo $alertType === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle'; ?> me-2"></i>
            <?php echo htmlspecialchars($alertMessage); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php } ?>

        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <h2 class="h4 fw-bold mb-0">
                <i class="fas fa-chalkboard-teacher me-2"></i>
                Gestión de docentes.
            </h2>
            <a href="index.php?action=teachingForm" class="btn btn-primary shadow-sm">
                <i class="fas fa-user-plus me-2"></i>
                Registrar docente.
            </a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Nombre</th>
                                <th scope="col" class="d-none d-lg-table-cell">Apellidos</th>
                                <th scope="col" class="d-none d-lg-table-cell">Sexo</th>
                                <th scope="col" class="d-none d-md-table-cell">Usuario</th>
                                <th scope="col">Fecha de alta</th>
                                <th scope="col" class="text-end text-nowrap">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($teachers)){ ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        <i class="fas fa-info-circle me-2"></i>
                                        No hay docentes registrados en el sistema.
                                    </td>
                                </tr>
                            <?php }else{ ?>
                                <?php foreach($teachers as $row){ ?>
                                <tr>
                                    <th scope="row" class="fw-bold text-muted">#<?= htmlspecialchars($row['teacher_id']) ?></th>
                                    
                                    <td class="fw-medium"><?= htmlspecialchars($row['name']) ?></td>
                                    
                                    <td class="d-none d-lg-table-cell">
                                        <?= htmlspecialchars($row['paternal_last_name'] . ' ' . $row['maternal_last_name']) ?>
                                    </td>
                                    
                                    <td class="d-none d-lg-table-cell"><?= htmlspecialchars($row['sex']) ?></td>
                                    
                                    <td class="d-none d-md-table-cell">
                                        <span class="badge bg-light text-dark border">
                                            <?= htmlspecialchars($row['username']) ?>
                                        </span>
                                    </td>
                                    
                                    <td>
                                        <?= htmlspecialchars(date('d/m/Y', strtotime($row['hire_date']))) ?>
                                    </td>
                                    
                                    <td class="text-end text-nowrap">
                                        <a href="index.php?action=updateTeaching&teacher_id=<?= urlencode($row['teacher_id']) ?>"
                                           class="btn btn-sm btn-outline-primary mx-1" title="Editar Datos">
                                            <i class="fas fa-pencil-alt me-1"></i> Actualizar
                                        </a>
                                        
                                        <a href="index.php?action=deleteTeaching&teacher_id=<?= urlencode($row['teacher_id']) ?>" 
                                           class="btn btn-sm btn-outline-danger" title="Eliminar Docente"
                                           onclick="return confirm('¿Seguro que desea eliminar al docente <?= htmlspecialchars(addslashes($row['name'])) ?>? Esta acción puede afectar a los grupos asignados.');">
                                            <i class="fas fa-trash-alt me-1"></i> Eliminar
                                        </a>
                                    </td>
                                </tr>
                                <?php } ?>
                            <?php } ?>
                        </tbody>
                    </table>
                </div> 
            </div> 
        </div>

        <div class="text-center mt-4">
             <a href="index.php?action=<?= htmlspecialchars($return_dashboard_action) ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>
                Regresar al dashboard.
            </a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>