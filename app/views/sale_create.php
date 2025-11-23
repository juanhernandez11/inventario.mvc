<?php 
$title = 'Nueva Venta - InventarioPro';
$pageTitle = 'Registrar Nueva Venta';
include __DIR__ . '/header.php'; 
?>

<div class="row">
  <div class="col-md-8">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Datos de la Venta</h3>
      </div>
      
      <form method="POST">
        <div class="card-body">
          <div class="form-group">
            <label for="product_id">Producto</label>
            <select class="form-control" id="product_id" name="product_id" required onchange="updatePrice()">
              <option value="">Seleccionar producto...</option>
              <?php foreach ($products as $product): ?>
                <option value="<?= $product['id'] ?>" 
                        data-price="<?= $product['precio'] ?>" 
                        data-stock="<?= $product['stock'] ?>">
                  <?= $product['nombre'] ?> (Stock: <?= $product['stock'] ?>)
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          
          <div class="form-group">
            <label for="quantity">Cantidad</label>
            <input type="number" class="form-control" id="quantity" name="quantity" min="1" required onchange="calculateTotal()">
            <small class="text-muted">Stock disponible: <span id="available-stock">-</span></small>
          </div>
          
          <div class="form-group">
            <label for="unit_price">Precio Unitario</label>
            <input type="number" class="form-control" id="unit_price" name="unit_price" step="0.01" min="0" required onchange="calculateTotal()">
          </div>
          
          <div class="form-group">
            <label>Total de la Venta</label>
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">$</span>
              </div>
              <input type="text" class="form-control" id="total" readonly style="background: #f8f9fa; font-weight: bold;">
            </div>
          </div>
        </div>
        
        <div class="card-footer">
          <button type="submit" class="btn btn-success">
            <i class="fas fa-cash-register"></i> Registrar Venta
          </button>
          <a href="?url=Sale/index" class="btn btn-secondary">
            <i class="fas fa-times"></i> Cancelar
          </a>
        </div>
      </form>
    </div>
  </div>
  
  <div class="col-md-4">
    <div class="card bg-info">
      <div class="card-header">
        <h3 class="card-title">💡 Consejos</h3>
      </div>
      <div class="card-body">
        <ul class="list-unstyled">
          <li><i class="fas fa-check text-white"></i> Verifica el stock disponible</li>
          <li><i class="fas fa-check text-white"></i> El precio se actualiza automáticamente</li>
          <li><i class="fas fa-check text-white"></i> El stock se reduce automáticamente</li>
        </ul>
      </div>
    </div>
  </div>
</div>

<script>
function updatePrice() {
  const select = document.getElementById('product_id');
  const option = select.options[select.selectedIndex];
  const price = option.getAttribute('data-price');
  const stock = option.getAttribute('data-stock');
  
  document.getElementById('unit_price').value = price || '';
  document.getElementById('available-stock').textContent = stock || '-';
  document.getElementById('quantity').max = stock || '';
  calculateTotal();
}

function calculateTotal() {
  const quantity = parseFloat(document.getElementById('quantity').value) || 0;
  const price = parseFloat(document.getElementById('unit_price').value) || 0;
  const total = quantity * price;
  
  document.getElementById('total').value = total.toFixed(2);
}
</script>

<?php include __DIR__ . '/footer.php'; ?>