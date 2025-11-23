<!DOCTYPE html>
<html>
<head>
    <title>Inventario - Productos</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; text-align: left; border: 1px solid #ddd; }
        th { background-color: #f2f2f2; }
        .btn { padding: 5px 10px; margin: 2px; text-decoration: none; border-radius: 3px; }
        .btn-primary { background: #007bff; color: white; }
        .btn-warning { background: #ffc107; color: black; }
        .btn-danger { background: #dc3545; color: white; }
        .low-stock { background-color: #ffebee; }
    </style>
</head>
<body>
    <h1>Sistema de Inventario</h1>
    
    <div style="margin-bottom: 20px;">
        <a href="?url=Dashboard/index" class="btn btn-secondary">← Dashboard</a>
        <a href="?url=Product/create" class="btn btn-primary">+ Nuevo Producto</a>
    </div>
    
    <h2>Listado de Productos</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Categoría</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Acciones</th>
        </tr>

        <?php foreach ($products as $p): ?>
            <tr <?= $p['stock'] <= 5 ? 'class="low-stock"' : '' ?>>
                <td><?= $p['id'] ?></td>
                <td><?= $p['nombre'] ?></td>
                <td><?= $p['category_name'] ?? 'Sin categoría' ?></td>
                <td>$<?= number_format($p['precio'], 2) ?></td>
                <td><?= $p['stock'] ?> <?= $p['stock'] <= 5 ? '⚠️' : '' ?></td>
                <td>
                    <a href="?url=Product/edit&id=<?= $p['id'] ?>" class="btn btn-warning">Editar</a>
                    <a href="?url=Product/delete&id=<?= $p['id'] ?>" class="btn btn-danger" onclick="return confirm('¿Eliminar producto?')">Eliminar</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

</body>
</html>