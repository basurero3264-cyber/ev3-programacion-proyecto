<!DOCTYPE html>
<html>
<head>
    <title>Crear armamento</title>
</head>
<body>
    <h1>Crear armamento</h1>

    <form method="POST">
        Nombre:<br>
        <input type="text" name="nombre" required><br><br>

        Tipo:<br>
        <select name="tipo" required>
            <option value="arma">Arma</option>
            <option value="armadura">Armadura</option>
        </select><br><br>

        Subtipo:<br>
        <select name="subtipo" required>
            <option value="cortante">Cortante</option>
            <option value="contundente">Contundente</option>
            <option value="distancia">Distancia</option>
            <option value="ligero">Ligero</option>
            <option value="medio">Medio</option>
            <option value="pesado">Pesado</option><br><br><br>
        </select><br><br>
        
        Precio:<br>
        <input type="number" step="0.01" name="precio" required><br><br>
        
        <button type="submit">Guardar</button>
    </form>

    <br>
    <a href="../index.php">Volver</a>
</body>
</html>
