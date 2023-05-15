<?php
defined('BASEPATH') or exit('No direct script access allowed');

	class Customer_report extends AdminController
	{
	    public function __construct()
	    {
	        parent::__construct();
	        $this->load->model('customer_report_model');
	        $this->load->helper('customer_report_helper');
	        $this->load->library('customer_report_lib');
	    }

	    public function index()
	    {
	    	$data['customer'] = $this->clients_model->get();
	    	$this->load->view('customer_report',$data);
	    }
	    
	    public function table()
		{
			if ($this->input->is_ajax_request()) {
				$params = [
					'customer_admins' => $this->input->post('customer_admins'),
					'customer' => $this->input->post('customer'),
					'startDate' => $this->input->post('startDate'),
					'endDate' => $this->input->post('endDate'),
				];

				$this->app->get_table_data(module_views_path('customer_report', 'tables/customer_report_table', $params));
			}
		}

		public function tickets()
	    {
	    	// $data['customer'] = $this->clients_model->get();
	    	$this->load->view('tickets');
	    }

		public function table2() 
		{
			if (!is_staff_member()) 
			{
				ajax_access_denied();
			}
			$params = [
				'clientid' => $this->input->get('clientid'),
				'from_date' => $this->input->get('from_date'),
				'to_date'   => $this->input->get('to_date'),
			];

			$this->app->get_table_data(module_views_path('customer_report', 'tables/tickets'), $params);
			
		}
	}





	/* End of file Customer_report.php */