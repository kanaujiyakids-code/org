<?php defined('BASEPATH') or exit('No direct script access allowed');

class Custom_email_settings_model extends App_Model
{
    private $table;
    public function __construct()
    {
        parent::__construct();
        $this->table = db_prefix().'custom_email_settings';
    }

    public function add($data)
    {
        $query = $this->db->insert($this->table,$data);
        if($query){
            return true;
        }
        return false;
    }

    public function update($data,$where)
    {
        $query = $this->db->update($this->table,$data,$where);
        if($query){
            return true;
        }
        return false;
    }

    public function delete($id)
    {
        if($this->db->delete($this->table,['id'=>$id])){
            return true;
        }
        return false;
    }

    public function get_setting($id='',$default=false)
    {
        if($default){
            $this->db->where('is_default',1);
        }if(is_numeric($id)){
            $this->db->where('id',$id);
        }
        $query = $this->db->get($this->table);
        if($query->num_rows()>0){
            return $query->row();
        }
        return false;
    }

    public function detach_defaults()
    {
        $this->db->update($this->table,['is_default'=>0]);
    }

}