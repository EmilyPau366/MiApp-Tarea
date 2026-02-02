<?php
require_once 'dao/AlumnoDAO.php';

class AlumnoControlador {

    private $dao;

    public function __construct() {
        $this->dao = new AlumnoDAO();
    }

    public function consultar() {
        $alumnos = $this->dao->listar();
        $cantidad = count($alumnos);
        include 'vista/alumno/consultar.php';
    }
}