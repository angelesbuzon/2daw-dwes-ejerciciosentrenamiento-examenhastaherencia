<?php

abstract class Persona {
    public int $id;
    public string $nombre;
    public string $email;

    function __construct($id, $nombre, $email) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->email = $email;
    }

    abstract function getRol(): string;
    function getInfoCompleta(): string {
        return $this->getRol() . " " . $this->nombre . " (" . $this->email . ")";
    }

}