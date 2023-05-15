<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Feedback extends ClientsController {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('ticket_email_template_model');
	}

	public function review($key,$ticketid)
	{
		$data['key']=$key;
		$data['id']=$ticketid;
		if($this->check_feedback($ticketid)){
			redirect(site_url('ticket_email_template/feedback/table/'.$ticketid));
		}
		$this->load->view('ticket_feedback_form',$data);
	}

	public function review_data()
	{
		$table="ticket_feedback";
		$data=array(
			"ticket_key" => $this->input->post('key'),
			"ticket_id" => $this->input->post('id'),
			"communication_rate" => $this->input->post('com_rate'),
			"understanding_issue" => $this->input->post('understanding_issue'),
			"tally_support" => $this->input->post('tally_support'),
			"remarks" => $this->input->post('remarks')
		);
		$result=$this->ticket_email_template_model->review_data($table,$data);
		echo json_encode($result);
	}

	public function check_feedback($ticketid)
	{
		$table="ticket_feedback";
		$where['ticket_id']=$ticketid;
		$check=$this->ticket_email_template_model->checkAvailability($table,$where);
		if ($check > 0) {
			return true;
		}
		return false;
	}

	public function table($ticketid)
	{		
		$data['ticket'] = $this->tickets_model->get_ticket_by_id($ticketid);
		$this->load->view('already_exist',$data);
	}

}

/* End of file Feedback.php */
/* Location: ./application/controllers/Feedback.php */