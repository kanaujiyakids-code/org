<?php defined('BASEPATH') or exit('No direct script access allowed');
/*
   Module Name: Invoice Report
   Description: Custom module is developed for item wise Invoice Report
   Version: 1.0
   Requires at least: 2.3.*
   Author: <a href="https://corbitaltechnologies.com" target="_blank">Corbital Technologies<a/>
*/

/*
* Define module name
* Module Name Must be in CAPITAL LETTERS
*/
define('INVOICE_REPORT_MODULE', 'invoice_report');

//get codeigniter instance
$CI = &get_instance();

/*
*  Register activation module hook
*/
register_activation_hook(INVOICE_REPORT_MODULE, 'invoice_report_module_activation_hook');
function invoice_report_module_activation_hook()
{
   $CI = &get_instance();
   require_once __DIR__.'/install.php';
}

/*
*  Register language files, must be registered if the module is using languages
*/
register_language_files(INVOICE_REPORT_MODULE, [INVOICE_REPORT_MODULE]);

/*
 *  Load module helper file
*/
$CI->load->helper(INVOICE_REPORT_MODULE.'/invoice_report');

/*
 *  Load module Library file
*/
$CI->load->library(INVOICE_REPORT_MODULE.'/invoice_report_lib');

/*
 *  Inject css file for invoice_report module
*/
/*hooks()->add_action('app_admin_head', 'invoice_report_add_head_components');
function invoice_report_add_head_components()
{
    //check module is enable or not (refer install.php)
    if ('1' == get_option('invoice_report_enabled')) {
        $CI = &get_instance();
        echo '<link href="'.module_dir_url('invoice_report', 'assets/css/invoice_report.css').'?v='.$CI->app_scripts->core_version().'"  rel="stylesheet" type="text/css" />';
    }
}*/

/*
 *  Inject Javascript file for invoice_report module
*/
/*hooks()->add_action('app_admin_footer', 'invoice_report_load_js');
function invoice_report_load_js()
{
    if ('1' == get_option('INVOICE_REPORT_enabled')) {
        $CI = &get_instance();
        echo '<script src="'.module_dir_url('invoice_report', 'assets/js/invoice_report.js').'?v='.$CI->app_scripts->core_version().'"></script>';
    }
}*/

hooks()->add_action('admin_init', 'invoice_report_init_menu_items');

function invoice_report_init_menu_items()
{    
    $CI =& get_instance();
    $CI->app_menu->add_sidebar_children_item('reports', [
        'slug'     => 'invoice-report', // Required ID/slug UNIQUE for the child menu
        'name'     => _l('invoice'), // The name if the item
        'href'     => admin_url('invoice_report'),
        'position' => 35, // The menu position
    ]);

}
