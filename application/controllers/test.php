<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

class test extends CI_Controller {

    public function __construct() {
        parent::__construct();
    }
    
    public function index(){
        $html="hotla";
        $this->load->library('PdfClass');
        $this->pdfclass->index($html);
        
    }

    public function cargarUsuario(){
	   $sql="select * from contacto where cliente_contacto<>0 and proveedor_contacto=0 and nombre_contacto<>'datos' and apellido_contacto<>'generales' and email_contacto<>'ne'";
	   
	   $result=$this->db->query($sql)->result();
	   
	   foreach($result as $res){
		   $correoArray=explode(';',$res->email_contacto);
		   $usuario=$correoArray[0];
		   $passArray=explode('@',$correoArray[0]);
		   $pass=md5($passArray[0].".2018");
		   
		   $datos=array(
			'usuario'=>$usuario,
			'password'=>$pass
		   );
		   $where=array('id_contacto'=>$res->id_contacto);
		   
		   $this->db->update('contacto',$datos,$where);
		   
		   
		   
	   }
   }
   
   public function cargarMargen(){
	   $proveedor=array(
			'284'=>array(
				2,9,10
			),
			'590'=>array(
				10
			),
			'44'=>array(
				7
			)
	   );
	   
	   $sql="select *,(select porcentaje_producto_porcentaje from producto_x_porcentaje where id_producto_porcentaje=condicion.porcentaje_producto_condicion)as 'comision', (select porcentaje_bono_porcentaje from bono_x_porcentaje where id_bono_porcentaje=condicion.porcentaje_bono_condicion)as 'bono' from condicion where producto_condicion=2 and cliente_condicion in(select id_cliente from cliente where prioridad_cliente in (select id_prioridad from prioridad where numero_prioridad in(100,110,111,116,120,130)))";
	   $result=$this->db->query($sql)->result();
	   foreach($result as $res){
		   foreach($proveedor as $key=>$value){
			   foreach($value as $val){
				   $datos=array(
					'proveedor_id'=>$key,
					'cliente_id'=>$res->cliente_condicion,
					'tipo_servicio_id'=>$val,
					'valor'=>$res->comision,
					'estado'=>1,
					'bono'=>$res->bono
				   );
				   
				 // $this->db->insert('condicion_online',$datos);
			   }
		   }
	   }
	   
   }

}
