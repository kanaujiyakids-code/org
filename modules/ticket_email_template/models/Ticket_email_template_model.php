<?php
    defined('BASEPATH') or exit('No direct script access allowed');

    class Ticket_email_template_model extends App_Model
    {
        public function __construct()
        {
            parent::__construct();
        }

        public function review_data($table,$data)
        {
            return $this->db->insert($table,$data);
        }

        public function checkAvailability($table, $where)
        {
            $query = $this->db->select('*')->from($table)->where($where)->get();
            $count = $query->num_rows();
            if ($count >= 1) {
                return true;
            }

            return false;
        }
    }