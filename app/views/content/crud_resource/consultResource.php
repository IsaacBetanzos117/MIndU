<?php
// Variables del controlador
$resources = $resources ?? [];
$return_dashboard_action = $return_dashboard_action ?? 'dashboard';
$alertType = '';
$alertMessage = '';
$status = $_GET['status'] ?? null;

if($status === 'success_resource_added'){
    $alertType = 'success';
    $alertMessage = '¡Recurso añadido correctamente!';
}
// (Aquí puedes añadir más alertas para update/delete)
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
    <link rel="stylesheet" href="public/css/consult.css">
    <script src="https://kit.fontawesome.com/21b41c57da.js" crossorigin="anonymous"></script>
    <title>Gestión de recursos</title>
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
                <i class="fas fa-photo-video me-2"></i>
                Gestión de recursos.
            </h2>

            <a href="index.php?action=resourceForm" class="btn btn-primary shadow-sm">
                <i class="fas fa-plus me-2"></i>
                Añadir nuevo recurso.
            </a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Tipo</th>
                                <th scope="col">Título</th>
                                <th scope="col" class="d-none d-lg-table-cell">URL</th>
                                <th scope="col" class="d-none d-lg-table-cell">Fecha de carga</th>
                                <th scope="col" class="text-end text-nowrap">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($resources)){ ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        <i class="fas fa-info-circle me-2"></i>
                                        No hay recursos registrados.
                                    </td>
                                </tr>
                            <?php }else{
                                foreach($resources as $row){
                            ?>
                                <tr>
                                    <th scope="row" class="fw-bold"><?php echo htmlspecialchars($row['resource_id']); ?></th>
                                    <td>
                                        <span class="badge bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle rounded-pill">
                                            <?php echo htmlspecialchars($row['type']); ?>
                                        </span>
                                    </td>
                                    <td class="fw-medium"><?php echo htmlspecialchars($row['title']); ?></td>
                                    <td class="d-none d-lg-table-cell">
                                        <a href="<?php echo htmlspecialchars($row['url']); ?>" target="_blank">
                                            <?php echo htmlspecialchars(substr($row['url'], 0, 40)); ?>
                                        </a>
                                    </td>
                                    <td class="d-none d-lg-table-cell">
                                        <?php echo htmlspecialchars(date('d/m/Y', strtotime($row['uploaded_resources']))); ?>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <a href="index.php?action=updateResource&resource_id=<?= $row['resource_id'] ?>" 
                                           class="btn btn-sm btn-outline-primary mx-1" 
                                           title="Editar Recurso">
                                            <i class="fas fa-pencil-alt me-1"></i> Editar
                                        </a>

                                        <a href="index.php?action=deleteResource&resource_id=<?= $row['resource_id'] ?>" 
                                           class="btn btn-sm btn-outline-danger" 
                                           title="Eliminar Recurso"
                                           onclick="return confirm('¿Estás seguro de eliminar el recurso \'<?= htmlspecialchars(addslashes($row['title'])) ?>\'?');">
                                            <i class="fas fa-trash-alt me-1"></i> Eliminar
                                        </a>
                                    </td>
                                </tr>
                            <?php
                               }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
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