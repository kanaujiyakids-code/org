<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Contacts extends AdminController
{
    public function index()
    {
        if (!has_permission('customers', '', 'view')) {
            if (!have_assigned_customers() && !has_permission('customers', '', 'create')) {
                access_denied('customers');
            }
        }
        $this->load->view('admin/contacts/contacts');
    }

    public function add_contact()
    {
        $this->load->model('Contacts_model');

        $firstname = $this->input->post('firstname');
        $lastname = $this->input->post('lastname');
        $phonenumbers = $this->input->post('phonenumber');
        $combined_phonenumbers = implode(' / ', $phonenumbers);
        $designation_location = $this->input->post('designation_location');
        $tag_industries = $this->input->post('tag_industries');

        $clientData = [
            'phonenumber' => $combined_phonenumbers,
            'datecreated' => date('Y-m-d H:i:s')
        ];

        $userid = $this->Contacts_model->add_client($clientData);
        
        if ($userid) {
            $contactData = [
                'userid' => $userid,
                'firstname' => $firstname,
                'lastname' => $lastname,
                'phonenumber' => $combined_phonenumbers,
                'designation_location' => $designation_location,
                'tag_industries' => $tag_industries,
                'datecreated' => date('Y-m-d H:i:s')
            ];

            $result = $this->Contacts_model->add_contact($contactData);
            
            if ($result) {
                $this->session->set_flashdata('success', 'Contact added successfully!');
            } else {
                $this->session->set_flashdata('error', 'Failed to add contact.');
            }
        } else {
            $this->session->set_flashdata('error', 'Failed to add client.');
        }

        redirect('admin/contacts','refresh');
    }

    public function get_data_from_contact(){
        $this->load->model('Leads_model');
         if ($this->input->post('name_id') && $this->input->post('firstname')) {
            $id = $this->input->post('name_id');  // Get selected name_id
            $firstname = $this->input->post('firstname');
            $contact_data = $this->Leads_model->add_from_contact_by_id($id, $firstname);

        // Return the combined data as a JSON response
        if ($contact_data) {
            echo json_encode($contact_data);  // Return as JSON
        } else {
            echo json_encode(['error' => 'No data found']);
        }
        }
    }
}


?>