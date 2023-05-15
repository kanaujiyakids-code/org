<?php
header('Content-Type: text/html; charset=utf-8');
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property Clients_report_model $Clients_report_model
 */
class Client_report extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Clients_report_model');
    }

    public function index()
    {
        $this->load->view('admin/client_report/client_report');
    }

    public function get_summary()
    {
        $staffId      = $this->input->get('staffid');
        // $contractType = $this->input->get('contracts_types');
        $dateFrom     = $this->input->get('from_date');
        $dateTo       = $this->input->get('to_date');
        // log_message('error', 'AJAX Selected Contract Type: ' . json_encode($contractType));
    
        $summary['visits_done']     = $this->Clients_report_model->get_visit_count($staffId, $dateFrom, $dateTo);
        $summary['proposals_sent']  = $this->Clients_report_model->get_proposals_count($staffId, $dateFrom, $dateTo);
        $summary['reminders_done']  = $this->Clients_report_model->get_reminders_count($staffId, $dateFrom, $dateTo);
        $summary['ticket_done']    = $this->Clients_report_model->get_tickets_count($staffId, $dateFrom, $dateTo);
        $summary['engaged_customers']   = $this->Clients_report_model->engaged_customers($staffId, $dateFrom, $dateTo);
        $summary['clients_total']   = $this->Clients_report_model->get_total_clients($staffId);
        echo json_encode([
            'summary' => $summary,   // counts only
            'data'    => []          // rows for DataTables
        ]);
        exit;
    }
    
    public function table()
    {
        if (!has_permission('customers', '', 'view')) {
            if (!have_assigned_customers() && !has_permission('customers', '', 'create')) {
                ajax_access_denied();
            }
        }
       
        $this->app->get_table_data('client_report');
    }
}