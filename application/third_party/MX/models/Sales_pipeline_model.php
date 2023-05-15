<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Sales_pipeline_model extends App_Model
{

    public function getdata() {
        $query = $this->db->get('tblcontacts');
        return $query->result(); // Return as array of objects
    }

}