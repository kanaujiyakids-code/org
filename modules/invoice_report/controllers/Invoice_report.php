<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Invoice_report extends AdminController
{
    public function __construct()
    {
        parent::__construct();    
        $this->load->model('invoices_model');    
    }

    public function index()
    {
    	$data['title']= _l('invoice_report');    
        $data['staff'] = $this->staff_model->get();  
        $data['customer'] = $this->clients_model->get();
        $data['status'] = $this->invoices_model->get_statuses();
    	$this->load->view('manage',$data);
    }

    public function table()
    {
    	if ($this->input->is_ajax_request()) {
    	    $this->app->get_table_data(module_views_path('invoice_report','tables/invoice_report'));
    	}
    }
}





/* End of file Invoice_report.php */