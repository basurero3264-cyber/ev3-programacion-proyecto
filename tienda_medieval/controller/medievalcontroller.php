<?php
require_once 'autoload.php';

class medievalcontroller {
    private $gestor; 
  
    public function __construct(gestor $gestor) {
        $this->gestor = $gestor;
    }

    // Listar todo el armamento
    public function listar() {
        $listado = $this->gestor->listar();
        include 'views/listar.php';
    }

    // Crear nuevo armamento
    public function crear() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$armamento = new armamento(
                null,
                $_POST['nombre'],
                $_POST['tipo'],
                $_POST['subtipo'],
                $_POST['precio']
            );
            $this->gestor->crear($armamento);
            header('Location: index.php');
            exit;
        } else {
            include 'views/crear.php';
        }
    }
// Eliminar armamento por ID
    public function eliminar($id) {
        $this->gestor->eliminar($id);
        header('Location: index.php');
        exit;
    }

    public function editar($id = null) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $armamento = new armamento(
                $id,
                $_POST['nombre'],
                $_POST['tipo'],
                $_POST['subtipo'],
                $_POST['precio']
            );
            $this->gestor->editar($armamento);
            header('Location: index.php');
            exit;
        } else {
            if ($id) {
                $armamento = $this->gestor->getbyid($id);
            }
            include 'views/editar.php';
        }
    }
}

