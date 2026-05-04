<!DOCTYPE html>
<html>
<head>
    <title>Editar armamento</title>
</head>
<body>
    <h1>Editar armamento</h1>

    <form method="POST">
        <!-- nombre -->
        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" value="<?php echo isset($armamento) ? $armamento->getnombre() : ''; ?>" required><br><br>
        <!-- tipo -->
        <label for="tipo">Tipo:</label>
        <select id="tipo" name="tipo" required>
            <option value="arma" <?php echo (isset($armamento) && $armamento->gettipo() === 'arma') ? 'selected' : ''; ?>>Arma</option>
            <option value="armadura" <?php echo (isset($armamento) && $armamento->gettipo() === 'armadura') ? 'selected' : ''; ?>>Armadura</option>
        </select><br><br>
        <!-- subtipo -->
        <label for="subtipo">Subtipo:</label>
        <select id="subtipo" name="subtipo" required>
            <option value="cortante" <?php echo (isset($armamento) && $armamento->getsubtipo() === 'cortante') ? 'selected' : ''; ?>>Cortante</option>
            <option value="contundente" <?php echo (isset($armamento) && $armamento->getsubtipo() === 'contundente') ? 'selected' : ''; ?>>Contundente</option>
            <option value="distancia" <?php echo (isset($armamento) && $armamento->getsubtipo() === 'distancia') ? 'selected' : ''; ?>>Distancia</option>
            <option value="ligero" <?php echo (isset($armamento) && $armamento->getsubtipo() === 'ligero') ? 'selected' : ''; ?>>Ligero</option>
            <option value="medio" <?php echo (isset($armamento) && $armamento->getsubtipo() === 'medio') ? 'selected' : ''; ?>>Medio</option>
            <option value="pesado" <?php echo (isset($armamento) && $armamento->getsubtipo() === 'pesado') ? 'selected' : ''; ?>>Pesado</option>
        </select><br><br>
        <!-- precio -->
        <label for="precio">Precio:</label>
        <input type="number" step="0.01" id="precio" name="precio" value="<?php echo isset($armamento) ? $armamento->getprecio() : ''; ?>" required><br><br>

        <button type="submit">Guardar cambios</button>
    </form>

    <br>
<a href="index.php">Volver</a>
</body>
</html>
