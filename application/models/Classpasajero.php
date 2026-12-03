<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of classpasajero
 *
 * @author sebastiantroya
 */
class Classpasajero extends CI_Model
{

    //put your code here

    private $cedula;
    private $nombre;
    private $apellido;
    private $principal;
    private $habitacion;
    private $tipoHabitacion;
    private $observacion;
    private $tipoPax;
    private $visa;
    private $fechaNacimiento;
    private $fechaEnvioCarta;
    private $fechaCita;

    function __construct()
    {
        $this->cedula = "";
        $this->nombre = "";
        $this->apellido = "";
        $this->principal = 'NO';
        $this->habitacion = "";
        $this->observacion = "";
        $this->tipoPax = "";
        $this->tipoHabitacion = '';
        $this->visa = '';
        $this->fechaNacimiento = '';
        $this->fechaEnvioCarta = '';
        $this->fechaCita = '';

        parent::__construct();
        $this->load->model('classdb');
    }

    public function getCedula()
    {
        return $this->cedula;
    }

    public function setCedula($cedula)
    {
        $this->cedula = $cedula;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
    }

    public function getApellido()
    {
        return $this->apellido;
    }

    public function setApellido($apellido)
    {
        $this->apellido = $apellido;
    }

    public function getPrincipal()
    {
        return $this->principal;
    }

    public function setPrincipal($principal)
    {
        $this->principal = $principal;
    }

    public function getTipoHabitacion()
    {
        return $this->tipoHabitacion;
    }

    public function setTipoHabitacion($tipoHabitacion)
    {
        $this->tipoHabitacion = $tipoHabitacion;
    }

    public function getObservacion()
    {
        return $this->observacion;
    }

    public function setObservacion($observacion)
    {
        $this->observacion = $observacion;
    }

    public function getHabitacion()
    {
        return $this->habitacion;
    }

    public function setHabitacion($habitacion)
    {
        $this->habitacion = $habitacion;
    }

    public function getTipoPax()
    {
        return $this->tipoPax;
    }

    public function setTipoPax($tipoPax)
    {
        $this->tipoPax = $tipoPax;
    }

    public function getVisa()
    {
        return $this->visa;
    }

    public function setVisa($visa)
    {
        $this->visa = $visa;
    }
    public function getFechaNacimiento()
    {
        return $this->fechaNacimiento;
    }
    public function setFechaNacimiento($fechaNacimiento)
    {
        $this->fechaNacimiento = $fechaNacimiento;
    }
    public function getFechaEnvioCarta()
    {
        return $this->fechaEnvioCarta;
    }
    public function setFechaEnvioCarta($fechaEnvioCarta)
    {
        $this->fechaEnvioCarta = $fechaEnvioCarta;
    }
    public function getFechaCita()
    {
        return $this->fechaCita;
    }
    public function setFechaCita($fechaCita)
    {
        $this->fechaCita = $fechaCita;
    }

    public function ingresar($idReserva)
    {

        if ($this->principal == 'SI') {
            $this->actualizarPrincipalTodos($idReserva);
        }
        $datos = array(
            'cedula' => $this->cedula,
            'id_reserva' => $idReserva,
            'nombre' => $this->nombre,
            'apellido' => $this->apellido,
            'tipo_pax' => $this->tipoPax,
            'principal' => $this->principal,
            'habitacion' => $this->habitacion,
            'observaciones' => $this->observacion,
            'tipo_habitacion' => $this->tipoHabitacion,
            'visa' =>  $this->visa,
            'fecha_nacimiento' => $this->fechaNacimiento,
            'fecha_envio_carta' => $this->fechaEnvioCarta,
            'fecha_cita' => $this->fechaCita
        );
        $this->classdb->insert('pasajero', $datos);
    }

    public function actualizarPrincipalTodos($idReserva)
    {
        $datos = array('principal' => 'NO');
        $where = array('id_reserva' => $idReserva);
        $this->classdb->update('pasajero', $datos, $where);
    }

    public function actualizar($id, $idReserva)
    {
        if ($this->principal == 'SI') {
            $this->actualizarPrincipalTodos($idReserva);
        }
        $datos = array(
            'cedula' => $this->cedula,
            'id_reserva' => $idReserva,
            'nombre' => $this->nombre,
            'apellido' => $this->apellido,
            'tipo_pax' => $this->tipoPax,
            'principal' => $this->principal,
            'habitacion' => $this->habitacion,
            'observaciones' => $this->observacion,
            'tipo_habitacion' => $this->tipoHabitacion,
            'visa' =>  $this->visa,
            'fecha_nacimiento' => $this->fechaNacimiento,
            'fecha_envio_carta' => $this->fechaEnvioCarta,
            'fecha_cita' => $this->fechaCita
        );
        $where = array(
            'id' => $id
        );
        $this->classdb->update('pasajero', $datos, $where);
    }

    public function verTodosPorReserva($idReserva)
    {
        $sql = "select id, id_reserva,cedula,nombre,apellido,tipo_pax,principal,habitacion,observaciones,tipo_habitacion,
            visa, fecha_nacimiento, fecha_envio_carta, fecha_cita
            from pasajero where id_reserva=" . $idReserva;
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function verUnico($id)
    {
        $sql = "select id, id_reserva,cedula,nombre,apellido,tipo_pax,principal,habitacion,observaciones,tipo_habitacion,
            visa
            from pasajero where id=" . $id;
        $result = $this->classdb->select($sql);
        return $result;
    }

    public function eliminar($id)
    {
        $where = array(
            'id' => $id
        );
        $this->classdb->delete('pasajero', $where);
    }

    public function verNumeroHabitacionPorReserva($idReserva)
    {
        $sql = "select tipo_habitacion, count(distinct habitacion) as 'numero' from pasajero where id_reserva=" . $idReserva . " 
group by tipo_habitacion order by tipo_habitacion";
        $result = $this->classdb->select($sql);
        return $result;
    }
}
