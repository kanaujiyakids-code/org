<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Ticket_closed_mail extends App_mail_template
{ 
    public $email;    
    public $ticket;    
    public $slug = 'ticket-email-template';
    public $rel_type = 'ticket';
    public function __construct($email,$ticket)
    {
        parent::__construct();
        $this->email = $email;
        $this->ticket=$ticket;        
    }
    public function build()
    {
        $this->set_merge_fields('ticket_merge_fields', $this->slug, $this->ticket->ticketid);
        $this->set_merge_fields('client_merge_fields',$this->ticket->userid,$this->ticket->contactid);
        $this->to($this->email);
    }
}
