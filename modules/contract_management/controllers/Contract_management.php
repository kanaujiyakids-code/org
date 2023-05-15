<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Contract_management extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('contract_management_helper');
        $this->load->model('contracts_model');
        $this->load->model('contract_management_model');
    }

    public function index()
    {
        
    }  

    public function contract_bulk_mail_send()
    {
        $ids = $this->input->post('cid');
        
        if (!empty($ids)) {
            foreach ($ids as $id) {
                $this->contract_management_model->send_contract_to_client($id);
            }
        }
    } 
}





/* End of file Contract_management.php */