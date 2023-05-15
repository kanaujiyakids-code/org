<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Contact_management extends AdminController
{
    public function __construct()
    {
        parent::__construct();        
        $this->load->model('contact_management_model');
        $this->load->model('emails_model');
    }

    public function index()
    {
    	$data['title']= _l('contact_management');
        $data['company'] = $this->clients_model->get();
        $data['fullname'] = $this->clients_model->get_contacts();
        $data['role_position'] = $this->contact_management_model->get_distinct_title();
        $data['active'] = ["Yes","No"];
        $data['email_templates'] = $this->emails_model->get(['slug'=>'contact-management-email-template']);
    	$this->load->view('manage',$data);

    }

    public function table()
    {
    	if ($this->input->is_ajax_request()) {
    	    $this->app->get_table_data(module_views_path('contact_management','tables/contact_management'));
    	}
    }

    public function send_mail()
    {
        $posted_data = $this->input->post();
        foreach ($posted_data['contact_ids'] as $key => $value) {
            $contact = $this->clients_model->get_contact($value);
            $client_id = $contact->userid;
            $contact_id = $contact->id;
            $email = $contact->email;
            send_mail_template('contact_management_email_template',CONTACT_MANAGEMENT_MODULE,$client_id,$contact_id,$email);
        }
        echo json_encode(['success'=>true,'message'=>_l('email_sent_successfully')]);
    }
}





/* End of file Contact_management.php */