<?php

defined('BASEPATH') || exit('No direct script access allowed');
/*
    Module Name: WhatsApp Cloud API Business Integration module
    Description: Keep your Customers & Staff updated in real-time about New Invoices, Project's Tasks and more!
    Version: 1.0
    Requires at least: 2.3.*
*/

/*
* Define module name
* Module Name Must be in CAPITAL LETTERS
*/
define('WHATSAPP_API_MODULE', 'whatsapp_api');

//get codeigniter instance
$CI = &get_instance();

/*
 *  Register activation module hook
 */
register_activation_hook(WHATSAPP_API_MODULE, 'whatsapp_api_module_activation_hook');
function whatsapp_api_module_activation_hook()
{
    $CI = &get_instance();
    require_once __DIR__ . '/install.php';
}

/*
*  Register language files, must be registered if the module is using languages
*/
register_language_files(WHATSAPP_API_MODULE, [WHATSAPP_API_MODULE]);

/*
     *  Load module helper file
    */
$CI->load->helper(WHATSAPP_API_MODULE . '/whatsapp_api');

/*
     *  Load module Library file
    */
$CI->load->library(WHATSAPP_API_MODULE . '/whatsapp_api_lib');

/*
     *  Inject css file for whatsapp_api module
    */
hooks()->add_action('app_admin_head', 'whatsapp_api_add_head_components');
function whatsapp_api_add_head_components()
{
    //check module is enable or not (refer install.php)
    if ('1' == get_option('whatsapp_api_enabled')) {
        $CI = &get_instance();
        echo '<link href="' . module_dir_url('whatsapp_api', 'assets/css/tribute.css') . '?v=' . $CI->app_scripts->core_version() . '"  rel="stylesheet" type="text/css" />';
        echo '<link href="' . module_dir_url('whatsapp_api', 'assets/css/whatsapp_api.css') . '?v=' . $CI->app_scripts->core_version() . '"  rel="stylesheet" type="text/css" />';
        echo '<link href="' . module_dir_url('whatsapp_api', 'assets/css/prism.css') . '?v=' . $CI->app_scripts->core_version() . '"  rel="stylesheet" type="text/css" />';

        if ('template_mapping' == $CI->router->fetch_class() && 'add' == $CI->router->fetch_method()) {
            echo '<link href="' . module_dir_url('whatsapp_api', 'assets/css/material-design-iconic-font.min.css') . '?v=' . $CI->app_scripts->core_version() . '"  rel="stylesheet" type="text/css" />';
            echo '<link href="' . module_dir_url('whatsapp_api', 'assets/css/devices.min.css') . '?v=' . $CI->app_scripts->core_version() . '"  rel="stylesheet" type="text/css" />';
            echo '<link href="' . module_dir_url('whatsapp_api', 'assets/css/preview.css') . '?v=' . $CI->app_scripts->core_version() . '"  rel="stylesheet" type="text/css" />';
        }
    }
}

/*
 *  Inject Javascript file for whatsapp_api module
*/
hooks()->add_action('app_admin_footer', 'whatsapp_api_load_js');
function whatsapp_api_load_js()
{
    if ('1' == get_option('whatsapp_api_enabled')) {
        $CI = &get_instance();
        $CI->load->library('App_merge_fields');
        $merge_fields = $CI->app_merge_fields->all();
        echo '<script>
                var merge_fields = ' .
            json_encode($merge_fields) .
            '
            </script>';
        echo '<script src="' . module_dir_url('whatsapp_api', 'assets/js/underscore-min.js') . '?v=' . $CI->app_scripts->core_version() . '"></script>';
        echo '<script src="' . module_dir_url('whatsapp_api', 'assets/js/tribute.min.js') . '?v=' . $CI->app_scripts->core_version() . '"></script>';
        echo '<script src="' . module_dir_url('whatsapp_api', 'assets/js/whatsapp_api.js') . '?v=' . $CI->app_scripts->core_version() . '"></script>';
        echo '<script src="' . module_dir_url('whatsapp_api', 'assets/js/prism.js') . '?v=' . $CI->app_scripts->core_version() . '"></script>';
        if ('template_mapping' == $CI->router->fetch_class() && 'add' == $CI->router->fetch_method()) {
            echo '<script src="' . module_dir_url('whatsapp_api', 'assets/js/preview.js') . '?v=' . $CI->app_scripts->core_version() . '"></script>';
        }
    }
}

/*
 *  Inject sidebar menu and links for whatsapp_api module
*/
hooks()->add_action('admin_init', 'whatsapp_api_module_init_menu_items');
function whatsapp_api_module_init_menu_items()
{
    $CI = &get_instance();
    if (has_permission('whatsapp_api', '', 'view')) {
        $CI->app_menu->add_sidebar_menu_item('whatsapp_api', [
            'slug'     => 'whatsapp_api',
            'name'     => _l('whatsapp'),
            'position' => 30,
            'icon'     => 'fa fa-whatsapp',
        ]);
    }
    if (has_permission('whatsapp_api', '', 'view')) {
        $CI->app_menu->add_sidebar_children_item('whatsapp_api', [
            'slug'     => 'whatsapp_template_view',
            'name'     => _l('template_list'),
            'href'     => admin_url('whatsapp_api'),
            'position' => 1,
        ]);
    }
    if (has_permission('whatsapp_api', '', 'view')) {
        $CI->app_menu->add_sidebar_children_item('whatsapp_api', [
            'slug'     => 'whatsapp_template_details',
            'name'     => _l('template_mapping'),
            'href'     => admin_url('whatsapp_api/template_mapping'),
            'position' => 2,
        ]);
    }
    if (has_permission('whatsapp_api', '', 'view')) {
        $CI->app_menu->add_sidebar_children_item('whatsapp_api', [
            'slug'     => 'whatsapp_log_details',
            'name'     => _l('whatsapp_log_details'),
            'href'     => admin_url('whatsapp_api/whatsapp_log_details'),
            'position' => 3,
        ]);
    }
}

//add whatsapp tab in settings
hooks()->add_action('admin_init', 'add_whatsapp_settings_tabs');
function add_whatsapp_settings_tabs()
{
    $CI = &get_instance();
    $CI->app_tabs->add_settings_tab('whatsapp', [
        'name'     => _l('whatsapp_cloud_api'),
        'view'     => 'whatsapp_api/settings/whatsapp_settings',
        'position' => 50,
    ]);
}

hooks()->add_action('app_init',WHATSAPP_API_MODULE.'_actLib');
function whatsapp_api_actLib()
{
    $CI = & get_instance();
    $CI->load->library(WHATSAPP_API_MODULE.'/Envapi');
    $envato_res = $CI->envapi->validatePurchase(WHATSAPP_API_MODULE);
    if (!$envato_res) {
        set_alert('danger', "One of your modules failed its verification and got deactivated. Please reactivate or contact support.");
        redirect(admin_url('modules'));
    }
}

hooks()->add_action('pre_activate_module', WHATSAPP_API_MODULE.'_sidecheck');
function whatsapp_api_sidecheck($module_name)
{
    if ($module_name['system_name'] == WHATSAPP_API_MODULE) {
        if (!option_exists(WHATSAPP_API_MODULE.'_verified') && empty(get_option(WHATSAPP_API_MODULE.'_verified')) && !option_exists(WHATSAPP_API_MODULE.'_verification_id') && empty(get_option(WHATSAPP_API_MODULE.'_verification_id'))) {
            $CI = & get_instance();
            $data['submit_url'] = $module_name['system_name'].'/env_ver/activate';
            $data['original_url'] = admin_url('modules/activate/'.WHATSAPP_API_MODULE);
            $data['module_name'] = WHATSAPP_API_MODULE;
            $data['title'] = "Module activation";
            echo $CI->load->view($module_name['system_name'].'/activate', $data, true);
            exit();
        }
    }
}

hooks()->add_action('pre_deactivate_module', WHATSAPP_API_MODULE.'_deregister');
function whatsapp_api_deregister($module_name)
{
    if ($module_name['system_name'] == WHATSAPP_API_MODULE) {
        delete_option(WHATSAPP_API_MODULE."_verified");
        delete_option(WHATSAPP_API_MODULE."_verification_id");
        delete_option(WHATSAPP_API_MODULE."_last_verification");
        if(file_exists(__DIR__."/config/token.php")){
            unlink(__DIR__."/config/token.php");
        }
    }
}

hooks()->add_action('lead_created', 'lead_added_hook');
function lead_added_hook($leadID)
{
    $CI        = &get_instance();
    $CI->whatsapp_api_lib->send_mapped_template('leads', $leadID);
}

hooks()->add_action('contact_created', 'contact_added_hook');
function contact_added_hook($contactID)
{
    $CI        = &get_instance();
    $CI->whatsapp_api_lib->send_mapped_template('client', $contactID);
}

hooks()->add_action('after_invoice_added', 'invoice_added_hook');
function invoice_added_hook($invoiceID)
{
    $CI        = &get_instance();
    $CI->whatsapp_api_lib->send_mapped_template('invoice', $invoiceID);
}

hooks()->add_action('after_add_task', 'task_added_hook');
function task_added_hook($taskID)
{
    $CI        = &get_instance();
    $CI->whatsapp_api_lib->send_mapped_template('tasks', $taskID);
}

hooks()->add_action('after_add_project', 'project_added_hook');
function project_added_hook($projectID)
{
    $CI        = &get_instance();
    $CI->whatsapp_api_lib->send_mapped_template('projects', $projectID);
}

hooks()->add_action('proposal_created', 'proposal_added_hook');
function proposal_added_hook($proposalID)
{
    $CI        = &get_instance();
    $CI->whatsapp_api_lib->send_mapped_template('proposals', $proposalID);
}

hooks()->add_action('before_cron_run', 'update_whatsapp_template_list');
function update_whatsapp_template_list($manually)
{
    $CI                           = &get_instance();
    $whatsapp_business_account_id = get_option('whatsapp_business_account_id');
    $whatsapp_access_token        = get_option('whatsapp_access_token');
    $request                      = Requests::get(
        'https://graph.facebook.com/v14.0/' . $whatsapp_business_account_id . '?fields=id,name,message_templates,phone_numbers&access_token=' . $whatsapp_access_token
    );

    $response    = json_decode($request->body);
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

            $insert_data[$key]['header_data_format']     = $components['HEADER']->format ?? '';
            $insert_data[$key]['header_data_text']       = $components['HEADER']->text ?? null;
            $insert_data[$key]['header_params_count']    = preg_match_all('/{{(.*?)}}/i', $components['HEADER']->text ?? '', $matches);

            $insert_data[$key]['body_data']            = $components['BODY']->text ?? null;
            $insert_data[$key]['body_params_count']    = preg_match_all('/{{(.*?)}}/i', $components['BODY']->text, $matches);

            $insert_data[$key]['footer_data']          = $components['FOOTER']->text ?? null;
            $insert_data[$key]['footer_params_count']  = preg_match_all('/{{(.*?)}}/i', $components['FOOTER']->text ?? null, $matches);

            $insert_data[$key]['buttons_data']  = json_encode($components['BUTTONS'] ?? []);
        }
    }
    $insert_data_id    = array_column($insert_data, 'template_id');
    $existing_template = $CI->db->where_in(array_column($insert_data, 'template_id'))->get(db_prefix() . 'whatsapp_templates')->result();

    $existing_data_id = array_column($existing_template, 'template_id');

    $new_template_id = array_diff($insert_data_id, $existing_data_id);
    $new_template    = array_filter($insert_data, function ($val) use ($new_template_id) {
        return in_array($val['template_id'], $new_template_id);
    });

    //No need to update template data in db because you can't edit template in meta dashboard
    if (!empty($new_template)) {
        $CI->db->query("SET NAMES 'utf8mb4' COLLATE 'utf8mb4_general_ci'");
        $CI->db->insert_batch(db_prefix() . 'whatsapp_templates', $new_template);
    }
}
