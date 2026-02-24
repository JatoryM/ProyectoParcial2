<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inventario LAPCOMTAB</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1 class="brand-title">LAPCOMTAB</h1>
        <p class="subtitle">Sistema de Gestión de Inventario</p>
        
        <form action="index.php?action=guardar" method="POST" id="equipoForm">
            <div class="form-group">
                <input type="text" name="marca" id="marca" placeholder="Marca (ej. Lenovo, Xiaomi)" required>
                <input type="text" name="modelo" id="modelo" placeholder="Modelo" required>
                <input type="number" step="0.01" name="precio" id="precio" placeholder="Precio ($)" min="0" required>
                <input type="number" name="stock" id="stock" placeholder="Stock" min="0" required>
                <button type="submit" class="btn-submit">Registrar Equipo</button>
            </div>
            <p id="error-msg" style="color:#e74c3c; display:none; margin-top:-10px; margin-bottom:15px;">Por favor, completa todos los campos correctamente.</p>
        </form>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Marca</th>
                    <th>Modelo</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($equipos as $eq): ?>
                <tr>
                    <td><?php echo $eq['id']; ?></td>
                    <td><?php echo htmlspecialchars($eq['marca']); ?></td>
                    <td><?php echo htmlspecialchars($eq['modelo']); ?></td>
                    <td>$<?php echo number_format($eq['precio'], 2); ?></td>
                    <td><?php echo $eq['stock']; ?></td>
                    <td>
                        <a href="index.php?action=editar&id=<?php echo $eq['id']; ?>" class="btn-action btn-edit">Editar</a>
                        <a href="index.php?action=eliminar&id=<?php echo $eq['id']; ?>" class="btn-action btn-delete" onclick="return confirm('¿Estás seguro de eliminar este equipo?');">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <script src="js/validation.js"></script>
</body>
</html>