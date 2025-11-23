<!DOCTYPE html>
<html>
<head>
    <title>Editar Producto</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="number"] { width: 300px; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        .btn { padding: 10px 20px; margin: 5px; text-decoration: none; border-radius: 4px; border: none; cursor: pointer; }
        .btn-primary { background: #007bff; color: white; }
        .btn-secondary { background: #6c757d; color: white; }
    </style>
</head>
<body>
    <h1>Editar Producto</h1>
    
    <form method="POST">
        <div class="form-group">
            <label for="name">Nombre del Producto:</label>
            <input type="text" id="name" name="name" value="<?= $productData['nombre'] ?>" required>
        </div>
        
        <div class="form-group">
            <label for="category_id">Categoría:</label>
            <select id="category_id" name="category_id" style="width: 316px; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $productData['category_id'] ? 'selected' : '' ?>>
                        <?= $cat['name'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label for="price">Precio:</label>
            <input type="number" id="price" name="price" step="0.01" min="0" value="<?= $productData['precio'] ?>" required>
        </div>
        
        <div class="form-group">
            <label for="stock">Stock:</label>
            <input type="number" id="stock" name="stock" min="0" value="<?= $productData['stock'] ?>" required>
        </div>
        
        <button type="submit" class="btn btn-primary">Actualizar Producto</button>
        <a href="?url=Product/index" class="btn btn-secondary">Cancelar</a>
    </form>
</body>
</html>