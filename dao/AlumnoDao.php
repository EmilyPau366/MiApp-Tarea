<?php
require_once 'bd/conexion.php';

class AlumnoDAO {

    private $conexion;

    public function __construct() {
        $this->conexion = (new Conexion())->conectar();
    }

    public function listar() {
        $sql = "SELECT * FROM alumnos";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}