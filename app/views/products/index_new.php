<?php 
$title = 'Productos - InventarioPro';
$pageTitle = 'Gestión de Productos';
include __DIR__ . '/../header.php'; 
?>

<div class="row">
  <div class="col-12">
    <!-- Filtros de búsqueda -->
    <div class="card collapsed-card">
      <div class="card-header">
        <h3 class="card-title">
          <i class="fas fa-search"></i> Búsqueda y Filtros
        </h3>
        <div class="card-tools">
          <button type="button" class="btn btn-tool" data-card-widget="collapse">
            <i class="fas fa-plus"></i>
          </button>
        </div>
      </div>
      <div class="card-body" style="display: none;">
        <form method="GET">
          <input type="hidden" name="url" value="Product/index">
          <div class="row">
            <div class="col-md-3">
              <div class="form-group">
                <label>Buscar producto:</label>
                <input type="text" class="form-control" name="search" 
                       value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" 
                       placeholder="Nombre del producto...">
              </div>
            </div>
            
            <div class="col-md-2">
              <div class="form-group">
                <label>Categoría:</label>
                <select class="form-control" name="category">
                  <option value="">Todas</option>
                  <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= ($_GET['category'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
                      <?= $cat['name'] ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            
            <div class="col-md-2">
              <div class="form-group">
                <label>Ordenar por:</label>
                <select class="form-control" name="order_by">
                  <option value="id" <?= ($_GET['order_by'] ?? 'id') == 'id' ? 'selected' : '' ?>>ID</option>
                  <option value="nombre" <?= ($_GET['order_by'] ?? '') == 'nombre' ? 'selected' : '' ?>>Nombre</option>
                  <option value="precio" <?= ($_GET['order_by'] ?? '') == 'precio' ? 'selected' : '' ?>>Precio</option>
                  <option value="stock" <?= ($_GET['order_by'] ?? '') == 'stock' ? 'selected' : '' ?>>Stock</option>
                </select>
              </div>
            </div>
            
            <div class="col-md-2">
              <div class="form-group">
                <label>Dirección:</label>
                <select class="form-control" name="order_dir">
                  <option value="ASC" <?= ($_GET['order_dir'] ?? '') == 'ASC' ? 'selected' : '' ?>>Ascendente</option>
                  <option value="DESC" <?= ($_GET['order_dir'] ?? 'DESC') == 'DESC' ? 'selected' : '' ?>>Descendente</option>
                </select>
              </div>
            </div>
            
            <div class="col-md-3">
              <div class="form-group">
                <label>&nbsp;</label><br>
                <div class="form-check">
                  <input type="checkbox" class="form-check-input" name="low_stock" id="low_stock" 
                         <?= isset($_GET['low_stock']) ? 'checked' : '' ?>>
                  <label class="form-check-label" for="low_stock">
                    Solo stock bajo (≤ 5)
                  </label>
                </div>
                <button type="submit" class="btn btn-primary btn-sm">
                  <i class="fas fa-search"></i> Buscar
                </button>
                <a href="?url=Product/index" class="btn btn-secondary btn-sm">
                  <i class="fas fa-times"></i> Limpiar
                </a>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
    
    <!-- Listado de productos -->
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">
          Listado de Productos 
          <?php if (!empty($_GET['search']) || !empty($_GET['category']) || isset($_GET['low_stock'])): ?>
            <small class="text-muted">(<?= count($products) ?> resultados)</small>
          <?php endif; ?>
        </h3>
        <div class="card-tools">
          <a href="?url=Product/create" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nuevo Producto
          </a>
        </div>
      </div>
      
      <div class="card-body">
        <?php if (isset($_GET['error'])): ?>
          <?php if ($_GET['error'] === 'cannot_delete'): ?>
            <div class="alert alert-warning" style="display: none;">
              No se puede eliminar el producto porque tiene ventas registradas.
            </div>
          <?php elseif ($_GET['error'] === 'delete_failed'): ?>
            <div class="alert alert-danger" style="display: none;">
              Error al eliminar el producto. Inténtalo nuevamente.
            </div>
          <?php endif; ?>
        <?php endif; ?>
        
        <?php if (isset($_GET['success']) && $_GET['success'] === 'deleted'): ?>
          <div class="alert alert-success" style="display: none;">
            Producto eliminado exitosamente.
          </div>
        <?php endif; ?>
        
        <?php if (empty($products)): ?>
          <div class="alert alert-info" style="display: none;">
            <?php if (!empty($_GET['search']) || !empty($_GET['category']) || isset($_GET['low_stock'])): ?>
              No se encontraron productos con los filtros aplicados.
            <?php else: ?>
              No hay productos registrados aún.
            <?php endif; ?>
          </div>
        <?php else: ?>
        <div class="table-responsive">
          <table class="table table-striped">
            <thead>
              <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Código</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($products as $p): ?>
                <tr <?= $p['stock'] <= 5 ? 'class="table-danger"' : '' ?>>
                  <td><?= $p['id'] ?></td>
                  <td><?= $p['nombre'] ?></td>
                  <td>
                    <small class="text-muted"><?= $p['barcode'] ?? 'INV' . str_pad($p['id'], 6, '0', STR_PAD_LEFT) ?></small>
                  </td>
                  <td>
                    <span class="badge badge-info"><?= $p['category_name'] ?? 'Sin categoría' ?></span>
                  </td>
                  <td>$<?= number_format($p['precio'], 2) ?></td>
                  <td>
                    <?php if ($p['stock'] <= 5): ?>
                      <span class="badge badge-danger"><?= $p['stock'] ?> ⚠️</span>
                    <?php else: ?>
                      <span class="badge badge-success"><?= $p['stock'] ?></span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <a href="?url=Barcode/generate&id=<?= $p['id'] ?>" class="btn btn-sm btn-info" target="_blank" title="Ver código de barras">
                      <i class="fas fa-barcode"></i>
                    </a>
                    <a href="?url=Product/edit&id=<?= $p['id'] ?>" class="btn btn-sm btn-warning">
                      <i class="fas fa-edit"></i>
                    </a>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                      <?php 
                      // Verificar si se puede eliminar (sin ventas)
                      $product = new Product();
                      $canDelete = $product->canDelete($p['id']);
                      ?>
                      <?php if ($canDelete): ?>
                        <a href="?url=Product/delete&id=<?= $p['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar producto?')">
                          <i class="fas fa-trash"></i>
                        </a>
                      <?php else: ?>
                        <span class="btn btn-sm btn-secondary disabled" title="No se puede eliminar: tiene ventas">
                          <i class="fas fa-ban"></i>
                        </span>
                      <?php endif; ?>
                    <?php endif; ?>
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

<?php include __DIR__ . '/../footer.php'; ?>