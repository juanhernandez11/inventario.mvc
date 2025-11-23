<?php 
$title = 'Reporte Personalizado - InventarioPro';
$pageTitle = 'Reporte Personalizado';
include __DIR__ . '/header.php'; 
?>

<div class="row">
  <div class="col-md-4">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">📅 Seleccionar Período</h3>
      </div>
      <form method="POST">
        <div class="card-body">
          <div class="form-group">
            <label for="start_date">Fecha Inicio</label>
            <input type="date" class="form-control" id="start_date" name="start_date" value="<?= $startDate ?>" required>
          </div>
          
          <div class="form-group">
            <label for="end_date">Fecha Fin</label>
            <input type="date" class="form-control" id="end_date" name="end_date" value="<?= $endDate ?>" required>
          </div>
        </div>
        
        <div class="card-footer">
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-search"></i> Generar Reporte
          </button>
          <a href="?url=Report/index" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver
          </a>
        </div>
      </form>
    </div>
  </div>
  
  <div class="col-md-8">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">📊 Resultados del Período</h3>
      </div>
      <div class="card-body">
        <?php if (empty($salesByDate)): ?>
          <div class="alert alert-info" style="display: none;">
            <?= isset($_POST['start_date']) ? 'No hay ventas en el período seleccionado' : 'Selecciona un período para ver el reporte' ?>
          </div>
        <?php else: ?>
          <!-- Resumen -->
          <div class="row mb-4">
            <div class="col-md-3">
              <div class="info-box">
                <span class="info-box-icon bg-info"><i class="fas fa-calendar"></i></span>
                <div class="info-box-content">
                  <span class="info-box-text">Días</span>
                  <span class="info-box-number"><?= count($salesByDate) ?></span>
                </div>
              </div>
            </div>
            
            <div class="col-md-3">
              <div class="info-box">
                <span class="info-box-icon bg-success"><i class="fas fa-dollar-sign"></i></span>
                <div class="info-box-content">
                  <span class="info-box-text">Total</span>
                  <span class="info-box-number">$<?= number_format(array_sum(array_column($salesByDate, 'daily_total')), 0) ?></span>
                </div>
              </div>
            </div>
            
            <div class="col-md-3">
              <div class="info-box">
                <span class="info-box-icon bg-warning"><i class="fas fa-shopping-cart"></i></span>
                <div class="info-box-content">
                  <span class="info-box-text">Ventas</span>
                  <span class="info-box-number"><?= array_sum(array_column($salesByDate, 'sales_count')) ?></span>
                </div>
              </div>
            </div>
            
            <div class="col-md-3">
              <div class="info-box">
                <span class="info-box-icon bg-danger"><i class="fas fa-chart-line"></i></span>
                <div class="info-box-content">
                  <span class="info-box-text">Promedio</span>
                  <span class="info-box-number">$<?= number_format(array_sum(array_column($salesByDate, 'daily_total')) / count($salesByDate), 0) ?></span>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Detalle por días -->
          <div class="table-responsive">
            <table class="table table-striped">
              <thead>
                <tr>
                  <th>Fecha</th>
                  <th>Día</th>
                  <th>Ventas</th>
                  <th>Transacciones</th>
                  <th>Promedio por Venta</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($salesByDate as $day): ?>
                  <tr>
                    <td><?= date('d/m/Y', strtotime($day['date'])) ?></td>
                    <td><?= date('l', strtotime($day['date'])) ?></td>
                    <td><strong>$<?= number_format($day['daily_total'], 2) ?></strong></td>
                    <td><?= $day['sales_count'] ?></td>
                    <td>$<?= number_format($day['daily_total'] / $day['sales_count'], 2) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
              <tfoot>
                <tr class="bg-light">
                  <th colspan="2">TOTALES:</th>
                  <th>$<?= number_format(array_sum(array_column($salesByDate, 'daily_total')), 2) ?></th>
                  <th><?= array_sum(array_column($salesByDate, 'sales_count')) ?></th>
                  <th>-</th>
                </tr>
              </tfoot>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>