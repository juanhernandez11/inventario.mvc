<?php 
$title = 'Editar Usuario - InventarioPro';
$pageTitle = 'Editar Usuario';
include __DIR__ . '/header.php'; 
?>

<div class="row">
  <div class="col-md-8">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Editar Usuario: <?= $userData['username'] ?></h3>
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
            <input type="text" class="form-control" id="username" name="username" 
                   value="<?= $userData['username'] ?>" required>
          </div>
          
          <div class="form-group">
            <label for="email">Email</label>
            <input type="email" class="form-control" id="email" name="email" 
                   value="<?= $userData['email'] ?>" required>
          </div>
          
          <div class="form-group">
            <label for="role">Rol</label>
            <select class="form-control" id="role" name="role" required>
              <option value="employee" <?= $userData['role'] === 'employee' ? 'selected' : '' ?>>
                Empleado
              </option>
              <option value="admin" <?= $userData['role'] === 'admin' ? 'selected' : '' ?>>
                Administrador
              </option>
            </select>
          </div>
          
          <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> 
            Para cambiar la contraseña, usa la función "Cambiar Contraseña" por separado.
          </div>
        </div>
        
        <div class="card-footer">
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Actualizar Usuario
          </button>
          <a href="?url=User/index" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver
          </a>
        </div>
      </form>
    </div>
  </div>
  
  <div class="col-md-4">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Información del Usuario</h3>
      </div>
      <div class="card-body">
        <p><strong>ID:</strong> <?= $userData['id'] ?></p>
        <p><strong>Creado:</strong> <?= date('d/m/Y H:i', strtotime($userData['created_at'])) ?></p>
        <p><strong>Último Login:</strong> 
          <?= $userData['last_login'] ? date('d/m/Y H:i', strtotime($userData['last_login'])) : 'Nunca' ?>
        </p>
        <p><strong>Rol Actual:</strong> 
          <span class="badge <?= $userData['role'] === 'admin' ? 'badge-danger' : 'badge-success' ?>">
            <?= ucfirst($userData['role']) ?>
          </span>
        </p>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>