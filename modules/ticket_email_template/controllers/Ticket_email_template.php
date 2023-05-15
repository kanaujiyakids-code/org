<?php
defined('BASEPATH') or exit('No direct script access allowed');

	class Ticket_email_template extends AdminController
	{
	    public function __construct()
	    {
	        parent::__construct();
	        $this->load->model('ticket_email_template_model');
	        $this->load->helper('ticket_email_template_helper');
	        $this->load->library('ticket_email_template_lib');
	    }

	    public function index()
	    {
	    	
	    }

	    public function link1()
	    {
	        $this->load->view('link1');
	    }

	    public function link2()
	    {
	        $this->load->view('link2');
	    }
	    
	}





	/* End of file Ticket_email_template.php */