<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Contact_management_email_template extends App_mail_template
{
    protected $for = 'customer';

    protected $contact_id;

    protected $client_id;

    protected $email;

    public $slug = 'contact-management-email-template';

    public $rel_type = 'contact';

    public function __construct($client_id, $contact_id,$email)
    {
        parent::__construct();
        $this->skipQueue  = true;
        $this->client_id  = $client_id;
        $this->contact_id = $contact_id;
        $this->email = $email;
        // For SMS
        $this->set_merge_fields('client_merge_fields', $this->client_id, $this->contact_id);        
    }

    public function build()
    {
        $this->to($this->email)
        ->set_rel_id($this->contact_id);
    }
}
