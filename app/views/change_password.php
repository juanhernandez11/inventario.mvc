<?php 
$title = 'Cambiar Contraseña - InventarioPro';
$pageTitle = 'Cambiar Contraseña';
include __DIR__ . '/header.php'; 
?>

<div class="row">
  <div class="col-md-6">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Cambiar Contraseña</h3>
      </div>
      
      <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
        <div class="card-body">
          <?php if (isset($error)): ?>
            <div class="alert alert-danger" style="display: none;">
              <?= $error ?>
            </div>
          <?php endif; ?>
          
          <?php if (isset($success)): ?>
            <div class="alert alert-success" style="display: none;">
              <?= $success ?>
            </div>
          <?php endif; ?>
          
          <div class="form-group">
            <label for="current_password">Contraseña Actual</label>
            <input type="password" class="form-control" id="current_password" name="current_password" required>
          </div>
          
          <div class="form-group">
            <label for="new_password">Nueva Contraseña</label>
            <input type="password" class="form-control" id="new_password" name="new_password" required>
          </div>
          
          <div class="form-group">
            <label for="confirm_password">Confirmar Nueva Contraseña</label>
            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
          </div>
        </div>
        
        <div class="card-footer">
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-key"></i> Cambiar Contraseña
          </button>
          <a href="?url=Dashboard/index" class="btn btn-secondary">
            <i class="fas fa-times"></i> Cancelar
          </a>
        </div>
      </form>
    </div>
  </div>
  
  <div class="col-md-6">
    <div class="card bg-info">
      <div class="card-header">
        <h3 class="card-title">💡 Consejos de Seguridad</h3>
      </div>
      <div class="card-body text-white">
        <ul>
          <li>Usa al menos 8 caracteres</li>
          <li>Combina letras, números y símbolos</li>
          <li>No uses información personal</li>
          <li>Cambia tu contraseña regularmente</li>
        </ul>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>