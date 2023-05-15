<?php defined('BASEPATH') or exit('No direct script access allowed');
   /*
       Module Name: Ticket Feedback
       Description: Custom module is developed for Ticket Feedback In Email
       Version: 1.0
       Requires at least: 2.3.*
       Author: <a href="" target="_blank"> <a/>
   */

   /*
   * Define module name
   * Module Name Must be in CAPITAL LETTERS
   */
   define('TICKET_EMAIL_TEMPLATE_MODULE', 'ticket_email_template');

   //get codeigniter instance
   $CI = &get_instance();

   /*
    *  Register activation module hook
    */
    register_activation_hook(TICKET_EMAIL_TEMPLATE_MODULE, 'ticket_email_template_module_activation_hook');
    function ticket_email_template_module_activation_hook()
    {
       $CI = &get_instance();
       require_once __DIR__.'/install.php';
    }

   /*
   *  Register language files, must be registered if the module is using languages
   */
   register_language_files(TICKET_EMAIL_TEMPLATE_MODULE, [TICKET_EMAIL_TEMPLATE_MODULE]);
   create_email_template('Ticket closed','','ticket','Ticket Feedback Template','ticket-email-template');
    /*
     *  Load module helper file
    */
    $CI->load->helper(TICKET_EMAIL_TEMPLATE_MODULE.'/ticket_email_template');

    /*
     *  Load module Library file
    */
    $CI->load->library(TICKET_EMAIL_TEMPLATE_MODULE.'/ticket_email_template_lib');

    /*
     *  Inject css file for ticket_email_template module
    */
    hooks()->add_action('app_admin_head', 'ticket_email_template_add_head_components');
    function ticket_email_template_add_head_components()
    {
        //check module is enable or not (refer install.php)
        if ('1' == get_option('ticket_email_template_enabled')) {
            $CI = &get_instance();
            echo '<link href="'.module_dir_url('ticket_email_template', 'assets/css/ticket_email_template.css').'?v='.$CI->app_scripts->core_version().'"  rel="stylesheet" type="text/css" />';
        }
    }

    /*
     *  Inject Javascript file for ticket_email_template module
    */
    hooks()->add_action('app_admin_footer', 'ticket_email_template_load_js');
    function ticket_email_template_load_js()
    {
        if ('1' == get_option('TICKET_EMAIL_TEMPLATE_enabled')) {
            $CI = &get_instance();
            echo '<script src="'.module_dir_url('ticket_email_template', 'assets/js/ticket_email_template.js').'?v='.$CI->app_scripts->core_version().'"></script>';
        }
    }

    /*
     *  Inject widget on dashboard for ticket_email_template module
    */
    /*hooks()->add_filter('get_dashboard_widgets', 'ticket_email_template_add_dashboard_widget');
    function ticket_email_template_add_dashboard_widget($widgets)
    {
        $widgets[] = [
                'path'      => 'ticket_email_template/widgets/ticket_email_template-widget',
                'container' => 'right-4',
            ];

        return $widgets;
    }*/
    // widget ends here

    //inject permissions Feature and Capabilities for ticket_email_template module

    hooks()->add_filter('staff_permissions', 'ticket_email_template_module_permissions_for_staff');
    function ticket_email_template_module_permissions_for_staff($permissions)
    {
        $viewGlobalName      = _l('permission_view').'('._l('permission_global').')';
        $allPermissionsArray = [
            'view'     => $viewGlobalName,
            'create'   => _l('permission_create'),
            'edit'     => _l('permission_edit'),
            'delete'   => _l('permission_delete'),
        ];
        $permissions['TICKET_EMAIL_TEMPLATE'] = [
                    'name'         => _l('ticket_email_template'),
                    'capabilities' => $allPermissionsArray,
                ];

        return $permissions;
    }

    hooks()->add_action('email_ticket_closed','ticket_closed_email_send');
    function ticket_closed_email_send($id){
        $CI = &get_instance();
        $ticket_data=$CI->tickets_model->get_ticket_by_id($id);        
        $contact=$CI->clients_model->get_contact($ticket_data->contactid);
        $client=get_client($contact->userid);
        $email=$contact->email;
        
        send_mail_template('ticket_closed_mail',TICKET_EMAIL_TEMPLATE_MODULE,$email,$ticket_data);
    }

    hooks()->add_filter('available_merge_fields','add_feedback_url_merge_fields');
    function add_feedback_url_merge_fields($available)
    {
        foreach($available as $key=>$val){
            if(isset($val['ticket'])){
                $val['ticket'][] =  [
                        'name'      => 'Ticket Feedback URL',
                        'key'       => '{ticket_feedback_url}',
                        'available' => [],
                        'templates' => [
                            'ticket-email-template',
                        ],
                    ];
            }
            $final_fields[$key] = $val;
        }
        return $final_fields;
    }

    hooks()->add_filter('ticket_merge_fields','assign_feedback_url_merge_fields_value',0,2);
    function assign_feedback_url_merge_fields_value($fields,$data)
    {
        $fields['{ticket_feedback_url}'] = base_url('ticket_email_template/feedback/review/').$data['ticket']->ticketkey."/".$data['ticket']->ticketid;
        return $fields;
    }
