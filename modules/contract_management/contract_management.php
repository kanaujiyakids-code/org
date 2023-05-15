<?php defined('BASEPATH') or exit('No direct script access allowed');

/*

  Module Name: Contract Management

  Description: Custom module is developed for Contract Management

  Version: 1.0

  Requires at least: 2.3.*

  Author: <a href="" target="_blank"><a/>

*/



/*

* Define module name

* Module Name Must be in CAPITAL LETTERS

*/

define('CONTRACT_MANAGEMENT_MODULE', 'contract_management');



//get codeigniter instance

$CI = &get_instance();



/*

*  Register activation module hook

*/

register_activation_hook(CONTRACT_MANAGEMENT_MODULE, 'contract_management_module_activation_hook');

function contract_management_module_activation_hook()

{

  $CI = &get_instance();

  require_once __DIR__.'/install.php';

}



/*

*  Register language files, must be registered if the module is using languages

*/

register_language_files(CONTRACT_MANAGEMENT_MODULE, [CONTRACT_MANAGEMENT_MODULE]);



/*

*  Load module helper file

*/

$CI->load->helper(CONTRACT_MANAGEMENT_MODULE.'/contract_management');



// Inject Javascript file for products module

hooks()->add_action('app_admin_footer', 'contract_load_js');

function contract_load_js()

{

  $CI = &get_instance();

  

  echo '<script src="'.module_dir_url('contract_management', 'assets/contract_management.js').'?v='.$CI->app_scripts->core_version().'"></script>';

}





hooks()->add_action('add_contract_filter_dropdown','add_contract_filter_dropdown');

function add_contract_filter_dropdown()

{

 $CI =& get_instance();

 $CI->load->view(CONTRACT_MANAGEMENT_MODULE.'/contract_filter_dropdown');

}

hooks()->add_action('add_staff_filter_dropdown','add_staff_filter_dropdown');

function add_staff_filter_dropdown()

{

 $CI =& get_instance();

 $CI->load->view(CONTRACT_MANAGEMENT_MODULE.'/staff_filter_dropdown');

}

hooks()->add_action('add_clients_filter_dropdown','add_clients_filter_dropdown');

function add_clients_filter_dropdown()

{

 $CI =& get_instance();

 $CI->load->view(CONTRACT_MANAGEMENT_MODULE.'/clients_filter_dropdown');

}



hooks()->add_action('add_reminder_filter_dropdown','add_reminder_filter_dropdown');

function add_reminder_filter_dropdown()

{

 $CI =& get_instance();

 $CI->load->view(CONTRACT_MANAGEMENT_MODULE.'/reminder_filter_dropdown');

}



hooks()->add_action('admin_init', 'add_reminder_menu');

function add_reminder_menu()
{    
    $CI = &get_instance();

    // Fetch total reminders inside the function
    $total_reminders = total_rows(db_prefix().'reminders', [
        'isnotified' => 0,
        'staff'      => get_staff_user_id(),
    ]);

    // Only show the badge if there are reminders
    $badge = ($total_reminders > 0) ? ' <span class="badge" style="margin-left:10px">' . $total_reminders . '</span>' : '';

    $CI->app_menu->add_sidebar_menu_item('reminders', [
        'collapse'  => false,
        'icon'      => 'fa fa-clock-o',
        'name'      => _l('reminders') . $badge,
        'href'      => admin_url('misc/reminders'),
        'position'  => 14,
    ]);
}



hooks()->add_action('after_reminder_add','after_reminder_add_update');

function after_reminder_add_update($data)

{

  $CI =& get_instance();

  $CI->db->update(db_prefix().'reminders',['isattend'=>1],['rel_id'=>$data['rel_id'],'rel_type'=>$data['rel_type'],'staff'=>$data['staff'],'date<'=>to_sql_date($data['date'],true)]);

}



