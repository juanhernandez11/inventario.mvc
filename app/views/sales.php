<?php 
$title = 'Ventas - InventarioPro';
$pageTitle = 'Gestión de Ventas';
include __DIR__ . '/header.php'; 
?>

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Historial de Ventas</h3>
        <div class="card-tools">
          <a href="?url=Sale/create" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nueva Venta
          </a>
        </div>
      </div>
      
      <div class="card-body">
        <?php if (empty($sales)): ?>
          <div class="alert alert-info" style="display: none;">
            No hay ventas registradas aún.
          </div>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-striped">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Producto</th>
                  <th>Cantidad</th>
                  <th>Precio Unit.</th>
                  <th>Total</th>
                  <th>Fecha</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($sales as $sale): ?>
                  <tr>
                    <td><?= $sale['id'] ?></td>
                    <td><?= $sale['product_name'] ?? 'Producto eliminado' ?></td>
                    <td><?= $sale['quantity'] ?></td>
                    <td>$<?= number_format($sale['unit_price'], 2) ?></td>
                    <td><strong>$<?= number_format($sale['total'], 2) ?></strong></td>
                    <td><?= date('d/m/Y H:i', strtotime($sale['sale_date'])) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
              <tfoot>
                <tr class="bg-light">
                  <th colspan="4">Total Ventas:</th>
                  <th>$<?= number_format(array_sum(array_column($sales, 'total')), 2) ?></th>
                  <th></th>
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