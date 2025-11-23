<?php 
$title = 'Exportar Datos - InventarioPro';
$pageTitle = 'Exportar y Respaldar Datos';
include __DIR__ . '/header.php'; 
?>

<div class="row">
  <!-- Exportar Productos -->
  <div class="col-md-6">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">📦 Exportar Productos</h3>
      </div>
      <div class="card-body">
        <p>Exporta la lista completa de productos con toda su información.</p>
        
        <div class="btn-group w-100" role="group">
          <a href="?url=Export/products" class="btn btn-success">
            <i class="fas fa-file-excel"></i> Excel (CSV)
          </a>
          <a href="?url=Export/pdf&type=products" class="btn btn-danger" target="_blank">
            <i class="fas fa-file-pdf"></i> PDF
          </a>
        </div>
        
        <small class="text-muted">
          <br>Incluye: ID, nombre, código de barras, categoría, precio, stock y fecha de creación.
        </small>
      </div>
    </div>
  </div>

  <!-- Exportar Ventas -->
  <div class="col-md-6">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">💰 Exportar Ventas</h3>
      </div>
      <div class="card-body">
        <p>Exporta el historial de ventas completo o por fechas específicas.</p>
        
        <form method="GET" class="mb-3">
          <input type="hidden" name="url" value="Export/sales">
          <div class="row">
            <div class="col-6">
              <input type="date" class="form-control form-control-sm" name="start_date" 
                     value="<?= date('Y-m-01') ?>" title="Fecha inicio">
            </div>
            <div class="col-6">
              <input type="date" class="form-control form-control-sm" name="end_date" 
                     value="<?= date('Y-m-d') ?>" title="Fecha fin">
            </div>
          </div>
          <button type="submit" class="btn btn-success btn-sm mt-2 w-100">
            <i class="fas fa-file-excel"></i> Descargar por Fechas
          </button>
        </form>
        
        <a href="?url=Export/sales" class="btn btn-success">
          <i class="fas fa-file-excel"></i> Todas las Ventas
        </a>
        
        <small class="text-muted">
          <br>Incluye: ID, producto, cantidad, precio unitario, total y fecha.
        </small>
      </div>
    </div>
  </div>
</div>

<div class="row mt-4">
  <!-- Backup Completo -->
  <div class="col-md-8">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">🔒 Backup de Seguridad</h3>
      </div>
      <div class="card-body">
        <div class="alert alert-warning">
          <i class="fas fa-exclamation-triangle"></i>
          <strong>Importante:</strong> El backup incluye TODA la información del sistema: usuarios, productos, categorías y ventas.
        </div>
        
        <p>Genera un archivo SQL completo para restaurar el sistema en caso de emergencia.</p>
        
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
          <a href="?url=Export/backup" class="btn btn-warning">
            <i class="fas fa-database"></i> Descargar Backup Completo (.sql)
          </a>
        <?php else: ?>
          <div class="alert alert-info">
            <i class="fas fa-info-circle"></i>
            Solo los administradores pueden generar backups completos del sistema.
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Información -->
  <div class="col-md-4">
    <div class="card bg-info">
      <div class="card-header">
        <h3 class="card-title">💡 Consejos</h3>
      </div>
      <div class="card-body text-white">
        <h6><i class="fas fa-file-excel"></i> Archivos Excel (CSV):</h6>
        <ul class="small">
          <li>Se abren en Excel/Google Sheets</li>
          <li>Perfectos para análisis</li>
          <li>Fáciles de compartir</li>
        </ul>
        
        <h6><i class="fas fa-file-pdf"></i> Archivos PDF:</h6>
        <ul class="small">
          <li>Ideales para imprimir</li>
          <li>Formato profesional</li>
          <li>No se pueden modificar</li>
        </ul>
        
        <h6><i class="fas fa-database"></i> Backup SQL:</h6>
        <ul class="small">
          <li>Restaura todo el sistema</li>
          <li>Guárdalo en lugar seguro</li>
          <li>Hazlo regularmente</li>
        </ul>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>