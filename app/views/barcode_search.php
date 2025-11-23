<?php 
$title = 'Códigos de Barras - InventarioPro';
$pageTitle = 'Búsqueda por Código de Barras';
include __DIR__ . '/header.php'; 
?>

<div class="row">
  <div class="col-md-6">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">🔍 Buscar Producto</h3>
      </div>
      
      <form method="POST">
        <div class="card-body">
          <?php if (isset($error)): ?>
            <div class="alert alert-danger" style="display: none;">
              <?= $error ?>
            </div>
          <?php endif; ?>
          
          <div class="form-group">
            <label for="barcode">Código de Barras:</label>
            <input type="text" class="form-control" id="barcode" name="barcode" 
                   placeholder="Escanea o escribe el código..." required autofocus>
          </div>
        </div>
        
        <div class="card-footer">
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-search"></i> Buscar Producto
          </button>
        </div>
      </form>
    </div>
  </div>
  
  <div class="col-md-6">
    <div class="card bg-info">
      <div class="card-header">
        <h3 class="card-title">💡 Cómo usar</h3>
      </div>
      <div class="card-body text-white">
        <h5><i class="fas fa-mobile-alt"></i> Con celular:</h5>
        <ul>
          <li>Usa una app de escaneo de códigos</li>
          <li>Copia el código y pégalo aquí</li>
        </ul>
        
        <h5><i class="fas fa-keyboard"></i> Manual:</h5>
        <ul>
          <li>Escribe el código directamente</li>
          <li>Formato: INV000001, INV000002, etc.</li>
        </ul>
        
        <h5><i class="fas fa-magic"></i> Resultado:</h5>
        <ul>
          <li>Te llevará directo al producto</li>
          <li>Podrás editarlo inmediatamente</li>
        </ul>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>