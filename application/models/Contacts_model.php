<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Contacts_model extends App_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function get_names_from_contact() {
    $this->db->select('*');  // Select all columns using '*'
    $this->db->from('tblcontacts');  // Specify the table
    $query = $this->db->get();
    return $query->result_array();  // Return the result as an array
    }

    public function add_from_contact_by_id($id, $firstname){
        $this->db->where('userid', $id); 
        $this->db->where('firstname', $firstname); 
        $query = $this->db->get('tblcontacts');
        return $query->row(); // This will return an object instead of an array
    }

    public function add_client($data)
    {
        $this->db->insert(db_prefix().'clients',$data);
		return $this->db->insert_id();
    }

    public function add_contact($data)
    {
        // Insert into tblcontacts
        $result = $this->db->insert('tblcontacts', $data);
        return $result ? true : false;
    }
    
    public function get_contact_name_by_id($contact_id)
    {
        $this->db->select('firstname, lastname');
        $this->db->where('id', $contact_id);
        $query = $this->db->get('tblcontacts');

        if ($query->num_rows() > 0) {
            $row = $query->row();
            return $row->firstname . ' ' . $row->lastname;
        }

        return null;
    }

}

?>