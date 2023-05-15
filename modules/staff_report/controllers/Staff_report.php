<?php
defined('BASEPATH') or exit('No direct script access allowed');

	class Staff_report extends AdminController
	{
	    public function __construct()
	    {
	        parent::__construct();
	        /*$this->load->model('staff_report_model');
	        $this->load->helper('staff_report_helper');
	        $this->load->library('staff_report_lib');*/
	    }

	    public function index()
	    {
	    	$data['staff'] = $this->staff_model->get();
	    	$data['title'] = _l('staff_report');
	    	$this->load->view('staff_report',$data);
	    }

	    public function table()
	    {
	    	if ($this->input->is_ajax_request()) {
	    	    $this->app->get_table_data(module_views_path('staff_report','tables/table'));
	    	}	
	    }

	    public function link2()
	    {
	        $this->load->view('link2');
	    }
	    
	}





	/* End of file Staff_report.php */