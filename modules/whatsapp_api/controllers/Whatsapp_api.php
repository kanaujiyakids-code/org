<?php

defined('BASEPATH') || exit('No direct script access allowed');
if (!class_exists('Requests')) {
    require_once __DIR__.'/../third_party/Requests.php';
}

use Requests as Requests;

Requests::register_autoloader();

    class Whatsapp_api extends AdminController
    {
        public function __construct()
        {
            parent::__construct();
            $this->load->helper('whatsapp_api');
        }

        public function index()
        {
            $data['title']                 = _l('whatsapp_template_details');
            $this->load->view('template_list', $data);
        }

        public function datatable()
        {
            if ($this->input->is_ajax_request()) {
                $this->app->get_table_data(module_views_path('whatsapp_api', 'tables/template_list_table'));
            }
        }

        public function get_business_information()
        {
            $whatsapp_business_account_id = get_option('whatsapp_business_account_id');
            $whatsapp_access_token        = get_option('whatsapp_access_token');
            $request                      = Requests::get(
                'https://graph.facebook.com/v14.0/'.$whatsapp_business_account_id.'?fields=id,name,message_templates,phone_numbers&access_token='.$whatsapp_access_token
            );

            $response = json_decode($request->body);

            // if there is any error from api then display appropriate message
            if (property_exists($response, 'error')) {
                echo json_encode([
                    'success' => false,
                    'type'    => 'danger',
                    'message' => $response->error->message,
                ]);
                exit();
            }
            $data        = $response->message_templates->data;
            $insert_data = [];

            foreach ($data as $key => $template_data) {
                //only consider "APPROVED" templates
                if ('APPROVED' == $template_data->status) {
                    $insert_data[$key]['template_id']   = $template_data->id;
                    $insert_data[$key]['template_name'] = $template_data->name;
                    $insert_data[$key]['language']      = $template_data->language;

                    $insert_data[$key]['status']   = $template_data->status;
                    $insert_data[$key]['category'] = $template_data->category;

                    $components = array_column($template_data->components, null, 'type');

                    $insert_data[$key]['header_data_format'] 	= $components['HEADER']->format ?? '';
                    $insert_data[$key]['header_data_text'] 		 = $components['HEADER']->text ?? null;
                    $insert_data[$key]['header_params_count'] = preg_match_all('/{{(.*?)}}/i', $components['HEADER']->text ?? '', $matches);

                    $insert_data[$key]['body_data'] 	       = $components['BODY']->text ?? null;
                    $insert_data[$key]['body_params_count'] = preg_match_all('/{{(.*?)}}/i', $components['BODY']->text, $matches);

                    $insert_data[$key]['footer_data'] 	       = $components['FOOTER']->text ?? null;
                    $insert_data[$key]['footer_params_count'] = preg_match_all('/{{(.*?)}}/i', $components['FOOTER']->text ?? null, $matches);

                    $insert_data[$key]['buttons_data'] 	= json_encode($components['BUTTONS'] ?? []);
                }
            }
            $insert_data_id    = array_column($insert_data, 'template_id');
            $existing_template = $this->db->where_in(array_column($insert_data, 'template_id'))->get(db_prefix().'whatsapp_templates')->result();

            $existing_data_id = array_column($existing_template, 'template_id');

            $new_template_id = array_diff($insert_data_id, $existing_data_id);
            $new_template    = array_filter($insert_data, function ($val) use ($new_template_id) {
                return in_array($val['template_id'], $new_template_id);
            });

            //No need to update template data in db because you can't edit template in meta dashboard
            \modules\whatsapp_api\core\Apiinit::parse_module_url('whatsapp_api');
            if (!empty($new_template)) {
                $this->db->query("SET NAMES 'utf8mb4' COLLATE 'utf8mb4_general_ci'");
                $this->db->insert_batch(db_prefix().'whatsapp_templates', $new_template);
            }

            // GET TEMPLATE: END
            echo json_encode([
                    'success' => true,
                    'type'    => 'success',
                    'message' => _l('template_data_loaded'),
                ]);
        }
    }

    /* End of file Whatsapp_api.php */
