<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Equipo - LAPCOMTAB</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1 class="brand-title">LAPCOMTAB</h1>
        <p class="subtitle">Modificar información del equipo</p>

        <a href="index.php" class="btn-back">← Volver al listado</a>
        
        <form action="index.php?action=actualizar" method="POST">
            <input type="hidden" name="id" value="<?php echo $equipo['id']; ?>">
            
            <div class="form-group">
                <input type="text" name="marca" value="<?php echo htmlspecialchars($equipo['marca']); ?>" required>
                <input type="text" name="modelo" value="<?php echo htmlspecialchars($equipo['modelo']); ?>" required>
                <input type="number" step="0.01" name="precio" value="<?php echo $equipo['precio']; ?>" min="0" required>
                <input type="number" name="stock" value="<?php echo $equipo['stock']; ?>" min="0" required>
                <button type="submit" class="btn-submit">Guardar Cambios</button>
            </div>
        </form>
    </div>
</body>
</html>