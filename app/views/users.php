<?php 
$title = 'Usuarios - InventarioPro';
$pageTitle = 'Gestión de Usuarios';
include __DIR__ . '/header.php'; 
?>

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Usuarios del Sistema</h3>
        <div class="card-tools">
          <a href="?url=User/create" class="btn btn-primary">
            <i class="fas fa-user-plus"></i> Nuevo Usuario
          </a>
        </div>
      </div>
      
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-striped">
            <thead>
              <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>Email</th>
                <th>Rol</th>
                <th>Creado</th>
                <th>Último Login</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($users as $user): ?>
                <tr>
                  <td><?= $user['id'] ?></td>
                  <td>
                    <strong><?= $user['username'] ?></strong>
                    <?= $user['id'] == $_SESSION['user_id'] ? '<span class="badge badge-info ml-1">Tú</span>' : '' ?>
                  </td>
                  <td><?= $user['email'] ?></td>
                  <td>
                    <span class="badge <?= $user['role'] === 'admin' ? 'badge-danger' : 'badge-success' ?>">
                      <?= ucfirst($user['role']) ?>
                    </span>
                  </td>
                  <td><?= date('d/m/Y', strtotime($user['created_at'])) ?></td>
                  <td>
                    <?= $user['last_login'] ? date('d/m/Y H:i', strtotime($user['last_login'])) : 'Nunca' ?>
                  </td>
                  <td>
                    <a href="?url=User/edit&id=<?= $user['id'] ?>" class="btn btn-sm btn-warning">
                      <i class="fas fa-edit"></i>
                    </a>
                    <?php if ($user['id'] != $_SESSION['user_id']): ?>
                      <a href="?url=User/delete&id=<?= $user['id'] ?>" class="btn btn-sm btn-danger" 
                         onclick="return confirm('¿Eliminar usuario <?= $user['username'] ?>?')">
                        <i class="fas fa-trash"></i>
                      </a>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>