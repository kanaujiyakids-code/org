<?php defined('BASEPATH') or exit('No direct script access allowed');

class Contact_management_model extends App_Model
{
    public function __construct()
    {
        parent::__construct();
    }
         
    public function get_distinct_title()
    {
        $query = $this->db->distinct('title')->get_where(db_prefix().'contacts',['title!='=>""]);
        if($query){
            return $query->result_array();
        }
        return [];
    }   

    public function get_supplier()
    {
        return $this->db->get_where(db_prefix().'clients',['is_supplier!='=>""])->result_array(); 
    } 
}