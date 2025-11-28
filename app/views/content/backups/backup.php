<?php
$status = $_GET['status'] ?? null;
$alertMessage = '';
$alertType = '';

if ($status === 'success_restore') {
    $alertType = 'success';
    $alertMessage = '¡Base de datos restaurada correctamente!';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Respaldo de la base de datos.</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="public/css/consult.css">
    <script src="https://kit.fontawesome.com/21b41c57da.js" crossorigin="anonymous"></script>
</head>
<body>
    <div class="container py-5">
        <h2 class="mb-4 fw-bold"><i class="fas fa-database me-2"></i>Respaldo  de la base de datos.</h2>
        
        <?php if($alertMessage){ ?>
            <div class="alert alert-<?= $alertType ?> alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($alertMessage) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php } ?>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-header bg-light py-3"><h5 class="mb-0">Generar respaldo.</h5></div>
                    <div class="card-body text-center p-5">
                        <i class="fas fa-download fa-3x text-primary mb-3"></i>
                        <p class="text-muted">Descarga una copia completa de la base de datos (formato .zip).</p>
                        <a href="index.php?action=backup_export" class="btn btn-primary btn-lg">
                            <i class="fas fa-file-archive me-2"></i> Descargar respaldo.
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-5">
             <a href="index.php?action=dashboardAdmin" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i> Regresar al menú
            </a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>