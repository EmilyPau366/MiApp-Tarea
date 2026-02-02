<?php
require_once __DIR__ . '/../dao/UsuarioDao.php';

class UsuarioControlador{
    public function procesarLogin($usuario, $clave){
        $userDao=new usuarioDao();
        $userObj=$userDao->autenticar($usuario, $clave);

        if($userObj){
            session_start();
            $_SESSION['usuario']=$userObj->usuario;
            header("Location: index.php?accion=menu");

        }else{
            header("Location: index.php?accion=Login&error=1");
        }
        exit;
    }
}

?>