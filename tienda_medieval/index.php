<?php
session_start();
require_once "autoload.php";

$gestor = new gestor(); 
$controller = new medievalcontroller($gestor);
$usuarioController = new usucontroller($gestor);

$accion = $_GET['accion'] ?? 'index';

// --- LÓGICA DE COOKIES: RE-AUTENTICACIÓN AUTOMÁTICA ---
if (!isset($_SESSION['usuario_id']) && isset($_COOKIE['usuario_login'])) {
    
    $emailrecuperado = base64_decode($_COOKIE['usuario_login']);
    
    $usuario = $gestor->buscarusuarioporemail($emailrecuperado);
    
    if ($usuario) {
        $_SESSION['usuario_id'] = $usuario->getid();
        $_SESSION['usuarioEmail'] = $usuario->getemail();
    } else {
        setcookie('usuario_login', '', time() - 3600, '/');
    }
}

switch ($accion) {
    case 'login':
        $usuarioController->login();
        break;
    case 'alta':
        $usuarioController->alta();
        break;
    case 'logout':
        $usuarioController->logout();
        break;
    case 'crear':
    case 'editar':
    case 'eliminar':
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: index.php?accion=login');
            exit;
        }
        if ($accion === 'crear') $controller->crear();
        if ($accion === 'editar') $controller->editar($_GET['id'] ?? null);
        if ($accion === 'eliminar') $controller->eliminar($_GET['id'] ?? 0);
        break;
    default:
        $controller->listar();
        break;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>tienda medieval</title>
    <style> 
        body {
            background-color: rgb(74, 94, 78);
            font-family: Arial, sans-serif;
        }
        .header {
            background-color: rgb(50, 51, 50);
            padding: 10px;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            background-color: rgb(17, 98, 12);
            border: 2px solid black;
            padding: 10px;
            text-align: center;
        }
        th { 
            background-color: rgb(17, 98, 12);
        }
    </style>
</head>
<body>
<?php if (isset($_SESSION['usuario_id'])): ?>
    <p>Bienvenido, <?php echo $_SESSION['usuarioemail']; ?>! <a href="index.php?accion=logout">Cerrar sesión</a></p>
<?php else: ?>
    <p><a href="index.php?accion=login">Iniciar sesión</a> | <a href="index.php?accion=alta">Registrarse</a></p>
<?php endif; ?>

<?php if (isset($_SESSION['usuario_id'])): ?>
    <p><a href="index.php?accion=crear">Crear</a></p>
<?php endif; ?>
</body>
</html>
