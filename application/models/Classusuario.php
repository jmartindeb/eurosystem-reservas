<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of classusuario
 *
 * @author sebastiantroya
 */
class Classusuario extends CI_Model
{

    //put your code here


    function __construct()
    {
        parent::__construct();
        $this->load->model('classdb');
    }

    public function verTodosParaReserva()
    {
        $sql = "select id_usuario,nombre_usuario,iniciales_usuario from usuario where estado = 1 order by nombre_usuario";
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function verTodosConReserva()
    {
        $sql = "select id_usuario,nombre_usuario,iniciales_usuario from usuario where id_usuario in(select id_usuario_reserva from reserva group by id_usuario_reserva) order by nombre_usuario";
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function verificarUsuario($usuario, $password)
    {
        $sql = "select id_usuario,nombre_usuario,rol_usuario, correo from usuario where user_usuario='" . $usuario . "' and password_usuario='" . md5($password) . "' and estado=1";
        $result =  $this->classdb->select($sql);
        return $result;
    }

    public function verUnico($id)
    {
        $sql = "select nombre_usuario from usuario where id_susuario=" . $id;
        $result =  $this->classdb->select($sql);
        return $result;
    }
    public function verPorReserva($idReserva)
    {
        $sql = "select * from usuario where id_usuario=(select id_usuario_reserva from reserva where id_reserva=" . $idReserva . ")";
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function getUserByEmail($email)
    {
        $sql = "select id_usuario,nombre_usuario,rol_usuario, correo from usuario where correo='" . $email . "'";
        $result =  $this->classdb->select($sql);
        return $result;
    }
}
