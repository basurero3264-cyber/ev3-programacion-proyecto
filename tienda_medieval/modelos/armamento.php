<?php

class armamento {
    private $id;
    private $nombre;
    private $tipo;
    private $subtipo;
    private $precio;

    public function __construct($id, $nombre, $tipo, $subtipo, $precio) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->tipo = $tipo;
        $this->subtipo = $subtipo;
        $this->precio = $precio;
    }

    // Getters y setters
    public function getid() { return $this->id; }

    public function setid($id) { $this->id = $id; }

    public function getnombre() { return $this->nombre; }

    public function setnombre($nombre) { $this->nombre = $nombre; }

    public function gettipo() { return $this->tipo; }

    public function settipo($tipo) { $this->tipo = $tipo; }

    public function getsubtipo() { return $this->subtipo; }

    public function setsubtipo($subtipo) { $this->subtipo = $subtipo; }

    public function getprecio() { return $this->precio; }
    
    public function setprecio($precio) { $this->precio = $precio; }
}