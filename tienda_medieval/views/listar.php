<!DOCTYPE html>
<html>
<head>
    <title>listado de la tienda</title>
</head>
<body>
    <div >
       <h2 style="color: white;">Bienvenido a tu de armas favorita</h2>
    </div>

    <h1>armeria</h1>
<!-- Listado de todo el armamento -->
    <table border="1" cellpadding="10"> 
        <tr>
            <th>id</th>    
            <th>nombre</th>
            <th>tipo</th>
            <th>subtipo</th>
            <th>precio</th>
            <th>acciones</th>
            
        </tr>
        <?php foreach ($listado as $p): ?>
            <tr>
                <td><?php echo $p->getid(); ?></td>
                <td><?php echo $p->getnombre(); ?></td>
                <!-- enum tipo y subtipo -->
                <td><?php echo $p->gettipo(); ?></td>
                <td><?php echo $p->getsubtipo(); ?></td>
                <td><?php echo $p->getprecio(); ?></td>
                <td>
                    <a href="index.php?accion=editar&id=<?php echo $p->getid(); ?>">Editar</a>
                <a href="index.php?accion=eliminar&id=<?php echo $p->getid(); ?>" onclick="return confirm('¿Estás seguro de eliminar este armamento?');">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
