<?php

require_once 'autoload.php';

class gestor {

    private $db;

    public function __construct() {
        $this->db = connection::getInstance()->getconn(); // Obtener la instancia de conexión a la base de datos
    }
// Listar todo el armamento
    public function listar() {
        $sql = "SELECT * FROM armamento";
        $stmt = $this->db->query($sql);
        $armamentos = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $armamentos[] = new armamento(
                $row['id'],
                $row['nombre'],
                $row['tipo'],
                $row['subtipo'],
                $row['precio']
            );
        }
        return $armamentos;
    }

// Crear nuevo armamento por post
    public function crear(armamento $armamento) {
        $sql = "INSERT INTO armamento(nombre, tipo, subtipo, precio) VALUES (:nombre, :tipo, :subtipo, :precio)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':nombre', $armamento->getnombre());
        $stmt->bindValue(':tipo', $armamento->gettipo());
        $stmt->bindValue(':subtipo', $armamento->getsubtipo());
        $stmt->bindValue(':precio', $armamento->getprecio());
        return $stmt->execute();
    }

    //Eliminar armamento por id
     public function eliminar($id) {
        $sql = "DELETE FROM armamento WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // Obtener armamento por id
    public function getbyid($id) {
        $sql = "SELECT * FROM armamento WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            return new armamento(
                $row['id'],
                $row['nombre'],
                $row['tipo'],
                $row['subtipo'],
                $row['precio']
            );
        }
        return null; // Si no se encuentra el armamento
    }
    
    // Editar armamento existente por post y id
     public function editar(armamento $armamento) {
        $sql = "UPDATE armamento SET nombre = :nombre, tipo = :tipo, subtipo = :subtipo, precio = :precio WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $armamento->getid(), PDO::PARAM_INT);
        $stmt->bindValue(':nombre', $armamento->getnombre());
        $stmt->bindValue(':tipo', $armamento->gettipo());
        $stmt->bindValue(':subtipo', $armamento->getsubtipo());
        $stmt->bindValue(':precio', $armamento->getprecio());
        return $stmt->execute();
    }

// Método para registrar un nuevo usuario
     public function registrarusuario(usuario $usuario) {
        $sql = "INSERT INTO usuarios(email, password) VALUES (:email, :password)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':email', $usuario->getemail());
        $stmt->bindValue(':password', $usuario->getpassword());
        return $stmt->execute();
    }  

    // Método para buscar un usuario por email
    public function buscarusuarioporemail($email) {
         $sql = "SELECT * FROM usuarios WHERE email = :email";
         $stmt = $this->db->prepare($sql);
         $stmt->bindValue(':email', $email);
         $stmt->execute();
         $row = $stmt->fetch(PDO::FETCH_ASSOC);
         if ($row) {
         return new usuario($row['email'], $row['password'], $row['id']);
         }
    return null;
  }
}

