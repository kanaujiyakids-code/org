<?php



use app\services\imap\Imap;

use app\services\imap\ConnectionErrorException;

use app\services\LeadProfileBadges;

use Ddeboer\Imap\Exception\MailboxDoesNotExistException;



header('Content-Type: text/html; charset=utf-8');

defined('BASEPATH') or exit('No direct script access allowed');



class Sales_pipeline extends AdminController

{

    public function __construct()

    {

        parent::__construct();

        $this->load->model('leads_model');

    }



    /* List all leads */

    public function index($id = '')

    {

        close_setup_menu();



        if (!is_staff_member()) {

            access_denied('Leads');

        }



        $data['switch_kanban'] = true;



        if ($this->session->userdata('leads_kanban_view') == 'true') {

            $data['switch_kanban'] = false;

            $data['bodyclass']     = 'kan-ban-body';

        }


        $logged_in_staff = get_staff(get_staff_user_id());
        $data['staff'] = $this->staff_model->get('', ['active' => 1, 'subadmin_id' => $logged_in_staff->subadmin_id] );

        if (is_gdpr() && get_option('gdpr_enable_consent_for_leads') == '1') {

            $this->load->model('gdpr_model');

            $data['consent_purposes'] = $this->gdpr_model->get_consent_purposes();

        }

        $data['summary']  = get_leads_summary();

        $data['statuses'] = $this->leads_model->get_status();

        $data['sources']  = $this->leads_model->get_source();

        $data['title']    = 'Sales Pipeline';

        // in case accesed the url leads/index/ directly with id - used in search

        $data['leadid'] = $id;

        $this->load->model('Leads_model');

        $data['get'] = $this->Leads_model->get($id=16);



        $this->load->view('admin/sales_pipeline/sales_pipeline', $data);

    }



    public function table()
    {
        if (!is_staff_member()) {
            ajax_access_denied();
        }

        $params = [
            'view_assigned' => $this->input->post('view_assigned'),
            'view_source' => $this->input->post('view_source'),
            'startDate' => $this->input->post('startDate'),
            'endDate' => $this->input->post('endDate'),
        ];

        $this->app->get_table_data('sales_pipeline',$params);
    }



    public function list_proposals($proposal_id = '')

    {

        $this->load->model('proposals_model');

        close_setup_menu();



        if (!has_permission('proposals', '', 'view') && !has_permission('proposals', '', 'view_own') && get_option('allow_staff_view_estimates_assigned') == 0) {

            access_denied('proposals');

        }



        $isPipeline = $this->session->userdata('proposals_pipeline') == 'true';



        if ($isPipeline && !$this->input->get('status')) {

            $data['title']           = _l('proposals_pipeline');

            $data['bodyclass']       = 'proposals-pipeline';

            $data['switch_pipeline'] = false;

            // Direct access

            if (is_numeric($proposal_id)) {

                $data['proposalid'] = $proposal_id;

            } else {

                $data['proposalid'] = $this->session->flashdata('proposalid');

            }



            $this->load->view('admin/proposals/pipeline/manage', $data);

        } else {



            // Pipeline was initiated but user click from home page and need to show table only to filter

            if ($this->input->get('status') && $isPipeline) {

                $this->pipeline(0, true);

            }



            $data['proposal_id']           = $proposal_id;

            $data['switch_pipeline']       = true;

            $data['title']                 = _l('proposals');

            $data['statuses']              = $this->proposals_model->get_statuses();

            $data['proposals_sale_agents'] = $this->proposals_model->get_sale_agents();

            $data['years']                 = $this->proposals_model->get_proposals_years();

            $this->load->view('admin/proposals/manage', $data);

        }

    }



    public function fetchData() {

       $data = $this->leads_model->get_leads_with_proposals();



        // Return the data as JSON

        echo json_encode($data);

    }

}



?>