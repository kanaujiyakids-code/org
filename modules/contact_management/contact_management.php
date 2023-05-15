<?php defined('BASEPATH') or exit('No direct script access allowed');
/*
Module Name: Contact Management
Description: Custom module is developed for Contact Reports
Version: 1.0
Requires at least: 2.3.*
Author: <a href=" target="_blank"><a/>
*/

/*
* Define module name
* Module Name Must be in CAPITAL LETTERS
*/
define('CONTACT_MANAGEMENT_MODULE', 'contact_management');

//get codeigniter instance
$CI = &get_instance();

/*
*  Register activation module hook
*/
register_activation_hook(CONTACT_MANAGEMENT_MODULE, 'contact_management_module_activation_hook');
function contact_management_module_activation_hook()
{
    $CI = &get_instance();
    require_once __DIR__.'/install.php';
}

/*
*  Register language files, must be registered if the module is using languages
*/
register_language_files(CONTACT_MANAGEMENT_MODULE, [CONTACT_MANAGEMENT_MODULE]);

/*
*  Load module helper file
*/
$CI->load->helper(CONTACT_MANAGEMENT_MODULE.'/contact_management');

/*
*  Load module Library file
*/
$CI->load->library(CONTACT_MANAGEMENT_MODULE.'/contact_management_lib');

/*
*  Inject css file for contact_management module
*/
/*hooks()->add_action('app_admin_head', 'contact_management_add_head_components');
function contact_management_add_head_components()
{
//check module is enable or not (refer install.php)
    if ('1' == get_option('contact_management_enabled')) {
        $CI = &get_instance();
        echo '<link href="'.module_dir_url('contact_management', 'assets/css/contact_management.css').'?v='.$CI->app_scripts->core_version().'"  rel="stylesheet" type="text/css" />';
    }
}*/

/*
*  Inject Javascript file for contact_management module
*/
/*hooks()->add_action('app_admin_footer', 'contact_management_load_js');
function contact_management_load_js()
{
    if ('1' == get_option('CONTACT_MANAGEMENT_enabled')) {
        $CI = &get_instance();
        echo '<script src="'.module_dir_url('contact_management', 'assets/js/contact_management.js').'?v='.$CI->app_scripts->core_version().'"></script>';
    }
}*/

hooks()->add_action('admin_init', 'contact_report_init_menu_items');

function contact_report_init_menu_items()
{    
    $CI =& get_instance();
    $CI->app_menu->add_sidebar_children_item('reports', [
        'slug'     => 'contact-report', // Required ID/slug UNIQUE for the child menu
        'name'     => _l('contact'), // The name if the item
        'href'     => admin_url('contact_management'),
        'position' => 35, // The menu position
    ]);

}

create_email_template('Contact Email','This is a message','client','Contact Management Report Bulk Mail','contact-management-email-template');

