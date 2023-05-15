<?php defined('BASEPATH') or exit('No direct script access allowed');
   /*
       Module Name: Staff Daily Report
       Description: Custom module is developed for Staff Daily Report
       Version: 1.0
       Requires at least: 2.3.*
       Author: <a href="https://" target="_blank"> <a/>
   */

   /*
   * Define module name
   * Module Name Must be in CAPITAL LETTERS
   */
   define('STAFF_REPORT_MODULE', 'staff_report');

   //get codeigniter instance
   $CI = &get_instance();

   /*
    *  Register activation module hook
    */
    register_activation_hook(STAFF_REPORT_MODULE, 'staff_report_module_activation_hook');
    function staff_report_module_activation_hook()
    {
       $CI = &get_instance();
       require_once __DIR__.'/install.php';
    }

   /*
   *  Register language files, must be registered if the module is using languages
   */
   register_language_files(STAFF_REPORT_MODULE, [STAFF_REPORT_MODULE]);

    /*
     *  Load module helper file
    */
    $CI->load->helper(STAFF_REPORT_MODULE.'/staff_report');

    /*
     *  Load module Library file
    */
    $CI->load->library(STAFF_REPORT_MODULE.'/staff_report_lib');

    /*
     *  Inject css file for staff_report module
    */
    /*hooks()->add_action('app_admin_head', 'staff_report_add_head_components');
    function staff_report_add_head_components()
    {
        //check module is enable or not (refer install.php)
        if ('1' == get_option('staff_report_enabled')) {
            $CI = &get_instance();
            echo '<link href="'.module_dir_url('staff_report', 'assets/css/staff_report.css').'?v='.$CI->app_scripts->core_version().'"  rel="stylesheet" type="text/css" />';
        }
    }*/

    /*
     *  Inject Javascript file for staff_report module
    */
    /*hooks()->add_action('app_admin_footer', 'staff_report_load_js');
    function staff_report_load_js()
    {
        if ('1' == get_option('STAFF_REPORT_enabled')) {
            $CI = &get_instance();
            echo '<script src="'.module_dir_url('staff_report', 'assets/js/staff_report.js').'?v='.$CI->app_scripts->core_version().'"></script>';
        }
    }*/

    //inject permissions Feature and Capabilities for staff_report module

    /*hooks()->add_filter('staff_permissions', 'staff_report_module_permissions_for_staff');
    function staff_report_module_permissions_for_staff($permissions)
    {
        $viewGlobalName      = _l('permission_view').'('._l('permission_global').')';
        $allPermissionsArray = [
            'view'     => $viewGlobalName,
            'create'   => _l('permission_create'),
            'edit'     => _l('permission_edit'),
            'delete'   => _l('permission_delete'),
        ];
        $permissions['STAFF_REPORT'] = [
                    'name'         => _l('staff_report'),
                    'capabilities' => $allPermissionsArray,
                ];

        return $permissions;
    }
*/
    hooks()->add_action('admin_init', 'staff_report_init_menu_items');

    function staff_report_init_menu_items()
    {
            if(has_permission('reports','','view')){
                $CI = &get_instance();

                // The first paremeter is the parent menu ID/Slug
                $CI->app_menu->add_sidebar_children_item('reports', [
                    'slug'     => 'staff-report', // Required ID/slug UNIQUE for the child menu
                    'name'     => _l('staff_report'), // The name if the item
                    'href'     =>admin_url('staff_report'),
                    'position' => 35, // The menu position
                   
                ]);
            
            }
    }