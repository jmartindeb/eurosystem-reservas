<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of login
 *
 * @author sebastiantroya
 */
class Login extends CI_Controller
{

    //put your code here
    function __construct()
    {
        parent::__construct();
        $this->load->model('integraciones');
        $this->load->model('classusuario');
    }

    public function index()
    {
        $this->load->view('login');
    }

    public function verificarLogin()
    {
        $res = $this->integraciones->login($_POST['usuario'], $_POST['password']);

        if (!is_object($res) || !isset($res->user)) {
            $_SESSION["error"] = 'Usuario o password incorrectos';
            redirect('login');
        }
        $result = $this->classusuario->getUserByEmail($res->user->email);

        if (!count($result)) {
            $_SESSION["error"] = 'Usuario no registrado en el sistema';
            redirect('login');
        }

        $rol = 'usuario';

        if ($res->user->is_admin == 1) $rol = 'administrador';
        if ($res->user->is_super == 1) $rol = 'superAdministrador';

        $dataSession['usuario'] = $res->user->name;
        $dataSession['correo'] = $res->user->email;
        $dataSession['rol'] = $rol;


        foreach ($result as $row) {
            $dataSession['id'] = $row['id_usuario'];
        }

        $this->session->set_userdata($dataSession);

        redirect('reserva?id=0');
    }

    public function cerrarSesion()
    {
        $this->session->sess_destroy();

        redirect('login');
    }
}
