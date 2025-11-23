<?php 
$title = 'Dashboard - InventarioPro';
$pageTitle = 'Dashboard - ' . ucfirst($_SESSION['role'] ?? 'Usuario');
include __DIR__ . '/header.php'; 
?>

<?php if (($_SESSION['role'] ?? '') !== 'admin'): ?>
<div class="alert alert-info">
  <i class="fas fa-info-circle"></i> 
  <strong>Bienvenido, <?= $_SESSION['username'] ?>!</strong> 
  Tienes permisos de <strong><?= ucfirst($_SESSION['role'] ?? 'employee') ?></strong>.
  Algunas funciones están limitadas.
</div>
<?php endif; ?>

<!-- Stats Cards -->
<div class="row">
  <div class="col-lg-3 col-6">
    <div class="small-box bg-info">
      <div class="inner">
        <h3><?= $totalProducts ?></h3>
        <p>Total Productos</p>
      </div>
      <div class="icon">
        <i class="ion ion-bag"></i>
      </div>
      <a href="?url=Product/index" class="small-box-footer">Ver más <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
  
  <div class="col-lg-3 col-6">
    <div class="small-box bg-danger">
      <div class="inner">
        <h3><?= count($lowStockProducts) ?></h3>
        <p>Stock Bajo</p>
      </div>
      <div class="icon">
        <i class="ion ion-alert"></i>
      </div>
      <a href="#" class="small-box-footer">Alertas <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
  
  <div class="col-lg-3 col-6">
    <div class="small-box bg-success">
      <div class="inner">
        <h3>$<?= number_format($totalValue, 0) ?></h3>
        <p>Valor Inventario</p>
      </div>
      <div class="icon">
        <i class="ion ion-stats-bars"></i>
      </div>
      <a href="#" class="small-box-footer">Detalles <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
  
  <div class="col-lg-3 col-6">
    <div class="small-box bg-warning">
      <div class="inner">
        <h3>$<?= number_format($todaySales, 0) ?></h3>
        <p>Ventas Hoy</p>
      </div>
      <div class="icon">
        <i class="ion ion-cash"></i>
      </div>
      <a href="?url=Sale/index" class="small-box-footer">Ver ventas <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
</div>

<!-- Alertas de Stock - Solo mostrar si hay productos -->
<?php if ($totalProducts > 0): ?>
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">⚠️ Alertas de Stock Bajo</h3>
      </div>
      <div class="card-body">
        <?php if (empty($lowStockProducts)): ?>
          <div class="alert alert-success alert-dismissible">
            <i class="fas fa-check"></i> Todos los productos tienen stock suficiente
          </div>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-striped">
              <thead>
                <tr>
                  <th>Producto</th>
                  <th>Stock Actual</th>
                  <th>Acción</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($lowStockProducts as $product): ?>
                  <tr>
                    <td><strong><?= $product['nombre'] ?></strong></td>
                    <td><span class="badge badge-danger"><?= $product['stock'] ?> unidades</span></td>
                    <td>
                      <a href="?url=Product/edit&id=<?= $product['id'] ?>" class="btn btn-sm btn-primary">
                        <i class="fas fa-edit"></i> Reabastecer
                      </a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<?php include __DIR__ . '/footer.php'; ?>