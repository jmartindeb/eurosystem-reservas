<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of classdb
 *
 * @author sebastiantroya
 */
class Classdb extends CI_Model {

    //put your code here
    public function __construct() {
        parent::__construct();
    }

    public function select($sql) {

        $this->load->database();
        $bandera = 1;
        if (strpos($sql, "insert") === false) {
            if (strpos($sql, "update") === false) {
                if (strpos($sql, "delete") === false) {
                    $bandera = 0;
                }
            }
        }


        if ($bandera == 1) {
            return $this->db->query($sql);
        } else {
            return $this->db->query($sql)->result_array();
        }
    }

    public function insert($tabla, $values) {
        $this->load->database();
        $this->db->insert($tabla, $values);
    }

    function update($tabla, $values, $where) {
        $this->load->database();
        $this->db->update($tabla, $values, $where);
    }

    function delete($tabla, $where) {
        $this->load->database();
        $this->db->delete($tabla, $where);
    }

}

?>
