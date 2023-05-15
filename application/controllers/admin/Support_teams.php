<?php







defined('BASEPATH') or exit('No direct script access allowed');







class Support_teams extends AdminController



{



    /**



     * Codeigniter Instance



     * Expenses detailed report filters use $ci



     * @var object



     */



    private $ci;







    public function __construct()



    {



        parent::__construct();





        $this->ci = &get_instance();



        $this->load->model('reports_model');

        $this->load->model('tickets_model');



    }



    public function index()

    {

        $this->load->view('admin/support_teams/support_teams');

    }



    public function table4() {

        

        $params = [

            'from_date' => $this->input->post('from_date'),

            'to_date' => $this->input->post('to_date'),

        ];



        $this->app->get_table_data('support_team', $params);

    }



    public function support_teams_tickets()

    {

        if (!is_staff_member()) {

            ajax_access_denied();

        }

        $data['support_staff'] = $this->tickets_model->get_support_staff();

        $this->load->view('admin/support_teams/support_teams_tickets', $data);

    }



    public function table5() {

        if (!is_staff_member()) {

            ajax_access_denied();

        }



        $params = [

            'type'      => $this->input->get('type'),

            'staffid'   => $this->input->get('staffid'),

            'clientid'   => $this->input->get('clientid'),

            'from_date' => $this->input->get('from_date'),

            'to_date'   => $this->input->get('to_date'),

        ];



        $this->app->get_table_data('support_teams_tickets', $params);

    }



    public function support_team_contracts()

    {

        if (!is_staff_member()) {

            ajax_access_denied();

        }

        

        $this->load->view('admin/support_teams/support_team_contracts');

    }



    public function table6() {

        if (!is_staff_member()) {

            ajax_access_denied();

        }



        $params = [

            'type'      => $this->input->get('type'),

            'staffid'   => $this->input->get('staffid'),

            'from_date' => $this->input->get('from_date'),

            'to_date'   => $this->input->get('to_date'),

        ];



        $this->app->get_table_data('support_team_contracts', $params);

    }



    // Support Teams end......................

}