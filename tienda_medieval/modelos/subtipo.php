<?php

class subtipo extends armamento {
    private $cortante;
    private $contundente;
    private $distancia;
    private $ligero;
    private $medio;
    private $pesado;

    public function __construct($cortante, $contundente, $distancia, $ligero, $medio, $pesado) {
        parent::__construct($id, $nombre, $precio);
        $this->cortante = $cortante;
        $this->contundente = $contundente;
        $this->distancia = $distancia;
        $this->ligero = $ligero;
        $this->medio = $medio;
        $this->pesado = $pesado;
    }

    // Getters y setters
    public function getCortante() { return $this->cortante; }

    public function setCortante($cortante) { $this->cortante = $cortante;}

    public function getContundente() { return $this->contundente; }

    public function setContundente($contundente) { $this->contundente = $contundente; }

    public function getDistancia() { return $this->distancia; }

    public function setDistancia($distancia) { $this->distancia = $distancia; }

    public function getLigero() {return $this->ligero; }

    public function setLigero($ligero) { $this->ligero = $ligero;}

    public function getMedio() { return $this->medio; }

    public function setMedio($medio) { $this->medio = $medio; }

    public function getPesado() { return $this->pesado; } 

    public function setPesado($pesado) { $this->pesado = $pesado; }
}
    

 