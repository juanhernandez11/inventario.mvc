<?php 
$title = 'Crear Usuario - InventarioPro';
$pageTitle = 'Crear Nuevo Usuario';
include __DIR__ . '/header.php'; 
?>

<div class="row">
  <div class="col-md-6">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Datos del Usuario</h3>
      </div>
      
      <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
        <div class="card-body">
          <?php if (isset($error)): ?>
            <div class="alert alert-danger" style="display: none;">
              <?= $error ?>
            </div>
          <?php endif; ?>
          
          <div class="form-group">
            <label for="username">Nombre de Usuario</label>
            <input type="text" class="form-control" id="username" name="username" required>
          </div>
          
          <div class="form-group">
            <label for="email">Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
          </div>
          
          <div class="form-group">
            <label for="password">Contraseña</label>
            <input type="password" class="form-control" id="password" name="password" required>
          </div>
          
          <div class="form-group">
            <label for="role">Rol</label>
            <select class="form-control" id="role" name="role" required>
              <option value="employee">Empleado</option>
              <option value="admin">Administrador</option>
            </select>
          </div>
        </div>
        
        <div class="card-footer">
          <button type="submit" class="btn btn-success">
            <i class="fas fa-save"></i> Crear Usuario
          </button>
          <a href="?url=User/index" class="btn btn-secondary">
            <i class="fas fa-times"></i> Cancelar
          </a>
        </div>
      </form>
    </div>
  </div>
  
  <div class="col-md-6">
    <div class="card bg-info">
      <div class="card-header">
        <h3 class="card-title">💡 Información de Roles</h3>
      </div>
      <div class="card-body">
        <h5><i class="fas fa-user-shield text-white"></i> Administrador</h5>
        <ul class="text-white">
          <li>Acceso completo al sistema</li>
          <li>Gestión de usuarios</li>
          <li>Todos los reportes</li>
          <li>Configuración del sistema</li>
        </ul>
        
        <h5><i class="fas fa-user text-white"></i> Empleado</h5>
        <ul class="text-white">
          <li>Gestión de productos</li>
          <li>Registro de ventas</li>
          <li>Reportes básicos</li>
          <li>Sin acceso a usuarios</li>
        </ul>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>