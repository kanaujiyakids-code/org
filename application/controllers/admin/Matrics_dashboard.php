<?php

header('Content-Type: text/html; charset=utf-8');
defined('BASEPATH') or exit('No direct script access allowed');

class Matrics_dashboard extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Leads_model');
        $this->load->model('Proposals_model');
        $this->load->model('staff_model');
        $this->load->model('staff_model');
    }

    public function index()
    {
        $from_date = $this->input->get('from_date');
        $to_date   = $this->input->get('to_date');

        $selected_staff_id = $this->input->get('staff_id');
        $logged_in_staff_id = get_staff_user_id();

        if (!$selected_staff_id) {
            $selected_staff_id = $logged_in_staff_id;
        }
        $data['total_visits'] = $this->Leads_model->get_total_visits($selected_staff_id, $logged_in_staff_id);
        $data['staff'] = $this->staff_model->get('', ['active' => 1]);
        $data['stats'] = $this->Leads_model->get_customer_stats($selected_staff_id, $logged_in_staff_id, $from_date, $to_date);
        $data['daily_calls'] = $this->Leads_model->get_daily_visits($logged_in_staff_id, $logged_in_staff_id);
        log_message('error', 'Daily Calls Raw: ' . print_r($data['daily_calls'], true));
    
        $this->load->view('admin/matrics_dashboard/matrics_dashboard', $data);
    }
    
    public function get_daily_visits_ajax()
    {
        $selected_staff_id = $this->input->get('staff_id');
        $logged_in_staff_id = get_staff_user_id();

        if (!$selected_staff_id) {
            $selected_staff_id = $logged_in_staff_id;
        }
    
        $this->load->model('Leads_model');
        $daily_calls = $this->Leads_model->get_daily_visits($selected_staff_id, $logged_in_staff_id);
    
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($daily_calls));
    }
    
    public function get_total_visits_ajax()
    {
        $selected_staff_id  = $this->input->get('staff_id');
        $logged_in_staff_id = get_staff_user_id();
    
        if (!$selected_staff_id) {
            $selected_staff_id = $logged_in_staff_id;
        }
        $this->load->model('Leads_model');
    
        $total_visits = $this->Leads_model->get_total_visits($selected_staff_id, $logged_in_staff_id);
    
        echo json_encode(['total_visits' => $total_visits]);
    }


    public function get_leads_by_staff()
    {
        $selected_staff_id = $this->input->get('staff_id');
        $logged_in_staff_id = get_staff_user_id();

        $from_date = $this->input->get('from_date');
        $to_date   = $this->input->get('to_date');
        log_message('error', 'From Date: ' . $from_date . ' | To Date: ' . $to_date);

        if (!$selected_staff_id) {
            $selected_staff_id = $logged_in_staff_id;
        }
        $data['sources'] = $this->Leads_model->get_leads_by_source($selected_staff_id, $logged_in_staff_id, $from_date, $to_date);
        $data['summary'] = $this->Leads_model->get_leads_summary($selected_staff_id, $logged_in_staff_id, $from_date, $to_date);

        $data['current_user'] = (object)['staffid' => $selected_staff_id];
        
        
        $this->load->view('admin/matrics_dashboard/partials/leads_block', $data);
    }

    public function proposals_summary()
    {
        $selected_staff_id = $this->input->get('staff_id');
        $logged_in_staff_id = get_staff_user_id();

        $from_date = $this->input->get('from_date');
        $to_date   = $this->input->get('to_date');
        log_message('error', 'From Date: ' . $from_date . ' | To Date: ' . $to_date);

        if (!$selected_staff_id) {
            $selected_staff_id = $logged_in_staff_id;
        }
        $data['proposal_summary'] = $this->Proposals_model->get_proposals_summary($selected_staff_id, $logged_in_staff_id, $from_date, $to_date);

        $this->load->view('admin/matrics_dashboard/partials/proposal_block', $data);
    }

    public function visit_to_amc_customer()
    {
        $selected_staff_id  = $this->input->get('staff_id');
        $logged_in_staff_id = get_staff_user_id();
    
        $from_date = $this->input->get('from_date');
        $to_date   = $this->input->get('to_date');
    
        if (!$selected_staff_id) {
            $selected_staff_id = $logged_in_staff_id;
        }
    
        $data = $this->Leads_model->get_customer_stats($selected_staff_id, $logged_in_staff_id, $from_date, $to_date);
    
        echo json_encode($data);
    }


    public function lead_table(){
        if (!is_staff_member()) {
            ajax_access_denied();
        }
        $this->app->get_table_data('lead_matrics');
    }

    public function proposal_table(){
        if (!is_staff_member()) {
            ajax_access_denied();
        }
        $this->app->get_table_data('proposal_matrics');
    }

    public function visit_table(){
        if (!is_staff_member()) {
            ajax_access_denied();
        }
        $this->app->get_table_data('visit_matrics');
    }

    public function inactive_table(){
        if (!is_staff_member()) {
            ajax_access_denied();
        }
        $this->app->get_table_data('inactive_matrics');
    }
}