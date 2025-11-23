<?php 
$title = 'Reportes - InventarioPro';
$pageTitle = 'Reportes y Análisis';
include __DIR__ . '/header.php'; 
?>

<!-- Resumen de métricas -->
<div class="row">
  <div class="col-lg-3 col-6">
    <div class="small-box bg-primary">
      <div class="inner">
        <h3><?= count($salesByDate) ?></h3>
        <p>Días con Ventas</p>
      </div>
      <div class="icon">
        <i class="ion ion-calendar"></i>
      </div>
    </div>
  </div>
  
  <div class="col-lg-3 col-6">
    <div class="small-box bg-success">
      <div class="inner">
        <h3>$<?= number_format(array_sum(array_column($salesByDate, 'daily_total')), 0) ?></h3>
        <p>Ventas (30 días)</p>
      </div>
      <div class="icon">
        <i class="ion ion-cash"></i>
      </div>
    </div>
  </div>
  
  <div class="col-lg-3 col-6">
    <div class="small-box bg-warning">
      <div class="inner">
        <h3><?= array_sum(array_column($salesByDate, 'sales_count')) ?></h3>
        <p>Total Transacciones</p>
      </div>
      <div class="icon">
        <i class="ion ion-bag"></i>
      </div>
    </div>
  </div>
  
  <div class="col-lg-3 col-6">
    <div class="small-box bg-info">
      <div class="inner">
        <h3>$<?= !empty($salesByDate) ? number_format(array_sum(array_column($salesByDate, 'daily_total')) / count($salesByDate), 0) : '0' ?></h3>
        <p>Promedio Diario</p>
      </div>
      <div class="icon">
        <i class="ion ion-stats-bars"></i>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <!-- Ventas por día -->
  <div class="col-md-8">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">📈 Ventas Diarias (Últimos 30 días)</h3>
        <div class="card-tools">
          <a href="?url=Report/custom" class="btn btn-sm btn-primary">Reporte Personalizado</a>
        </div>
      </div>
      <div class="card-body">
        <?php if (empty($salesByDate)): ?>
          <div class="alert alert-info" style="display: none;">No hay ventas en el período seleccionado</div>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-sm">
              <thead>
                <tr>
                  <th>Fecha</th>
                  <th>Ventas</th>
                  <th>Transacciones</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach (array_slice($salesByDate, 0, 10) as $day): ?>
                  <tr>
                    <td><?= date('d/m/Y', strtotime($day['date'])) ?></td>
                    <td><strong>$<?= number_format($day['daily_total'], 2) ?></strong></td>
                    <td><?= $day['sales_count'] ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
  
  <!-- Top productos -->
  <div class="col-md-4">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">🏆 Top Productos</h3>
      </div>
      <div class="card-body">
        <?php if (empty($topProducts)): ?>
          <div class="alert alert-info" style="display: none;">No hay datos de productos</div>
        <?php else: ?>
          <?php foreach ($topProducts as $product): ?>
            <div class="d-flex justify-content-between align-items-center mb-2">
              <div>
                <strong><?= $product['nombre'] ?></strong><br>
                <small class="text-muted"><?= $product['total_sold'] ?> vendidos</small>
              </div>
              <span class="badge badge-success">$<?= number_format($product['revenue'], 0) ?></span>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<!-- Análisis de ganancias - Solo para admins -->
<?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">💰 Análisis de Rentabilidad por Producto</h3>
      </div>
      <div class="card-body">
        <?php if (empty($profitAnalysis)): ?>
          <div class="alert alert-info" style="display: none;">No hay datos de rentabilidad disponibles</div>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-striped">
              <thead>
                <tr>
                  <th>Producto</th>
                  <th>Precio Costo</th>
                  <th>Precio Venta Prom.</th>
                  <th>Unidades Vendidas</th>
                  <th>Ingresos</th>
                  <th>Ganancia</th>
                  <th>Margen</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($profitAnalysis as $item): ?>
                  <tr>
                    <td><strong><?= $item['nombre'] ?></strong></td>
                    <td>$<?= number_format($item['cost_price'], 2) ?></td>
                    <td>$<?= number_format($item['avg_sell_price'], 2) ?></td>
                    <td><?= $item['units_sold'] ?></td>
                    <td>$<?= number_format($item['total_revenue'], 2) ?></td>
                    <td class="<?= $item['profit'] > 0 ? 'text-success' : 'text-danger' ?>">
                      <strong>$<?= number_format($item['profit'], 2) ?></strong>
                    </td>
                    <td>
                      <?php 
                      $margin = $item['total_revenue'] > 0 ? ($item['profit'] / $item['total_revenue']) * 100 : 0;
                      ?>
                      <span class="badge <?= $margin > 20 ? 'badge-success' : ($margin > 10 ? 'badge-warning' : 'badge-danger') ?>">
                        <?= number_format($margin, 1) ?>%
                      </span>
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
<?php else: ?>
<div class="row">
  <div class="col-12">
    <div class="alert alert-warning" style="display: none;">
      Análisis de Rentabilidad: Esta sección está disponible solo para administradores.
    </div>
  </div>
</div>
<?php endif; ?>

<?php include __DIR__ . '/footer.php'; ?>