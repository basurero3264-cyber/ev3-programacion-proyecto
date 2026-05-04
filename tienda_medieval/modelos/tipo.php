<?php

class tipo extends armamento {
    private $arma
    private $armadura

    public function __construct($arma, $armadura) {
        parent::__construct($id, $nombre, $precio);
        $this->arma = $arma;
        $this->armadura = $armadura;
    }

    // Getters y setters para arma
    public function getArma() { return $this->arma; }

    public function setArma($arma) { $this->arma = $arma; }

    // Getters y setters para armadura
    public function getArmadura() { return $this->armadura; }

    public function setArmadura($armadura) { $this->armadura = $armadura; }
}