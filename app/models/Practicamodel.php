<?php

class Persona {
    private $cedula;
    private $nombre;
    private $apellido;

    public function __construct($cedula, $nombre, $apellido) {
        $this->cedula   = $cedula;
        $this->nombre   = $nombre;
        $this->apellido = $apellido;
    }

    public function getCedula()   { return $this->cedula; }
    public function getNombre()   { return $this->nombre; }
    public function getApellido() { return $this->apellido; }
}

class PracticaModel {

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['personas']) || !is_array($_SESSION['personas'])) {
            $_SESSION['personas'] = [];
        }
    }

    /**
     * Agrega una persona. Retorna false si la cédula ya existe.
     */
    public function agregar(Persona $persona) {
        foreach ($_SESSION['personas'] as $p) {
            if ($p['cedula'] === $persona->getCedula()) {
                return false;
            }
        }

        $_SESSION['personas'][] = [
            'cedula'   => $persona->getCedula(),
            'nombre'   => $persona->getNombre(),
            'apellido' => $persona->getApellido()
        ];
        return true;
    }

    public function eliminar($indice) {
        if (isset($_SESSION['personas'][$indice])) {
            unset($_SESSION['personas'][$indice]);
            $_SESSION['personas'] = array_values($_SESSION['personas']);
        }
    }

    public function obtenerTodas() {
        return $_SESSION['personas'];
    }

    public function total() {
        return count($_SESSION['personas']);
    }
}