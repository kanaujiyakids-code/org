<?php defined('BASEPATH') or exit('No direct script access allowed');
   /*
       Module Name: Statistic Report
       Description: Custom module is developed for Customer Report
       Version: 1.0
       Requires at least: 2.3.*
       Author: <a href="https://vedantsoft.com" target="_blank"><a/>
   */

   /*
   * Define module name
   * Module Name Must be in CAPITAL LETTERS
   */
   define('CUSTOMER_REPORT_MODULE', 'customer_report');

   //get codeigniter instance
   $CI = &get_instance();

   /*
    *  Register activation module hook
    */
    register_activation_hook(CUSTOMER_REPORT_MODULE, 'customer_report_module_activation_hook');
    function customer_report_module_activation_hook()
    {
       $CI = &get_instance();
       require_once __DIR__.'/install.php';
    }

   /*
   *  Register language files, must be registered if the module is using languages
   */
   register_language_files(CUSTOMER_REPORT_MODULE, [CUSTOMER_REPORT_MODULE]);

    /*
     *  Load module helper file
    */
    $CI->load->helper(CUSTOMER_REPORT_MODULE.'/customer_report');

    /*
     *  Load module Library file
    */
    $CI->load->library(CUSTOMER_REPORT_MODULE.'/customer_report_lib');

    //inject permissions Feature and Capabilities for customer_report module

    /*hooks()->add_filter('staff_permissions', 'customer_report_module_permissions_for_staff');
    function customer_report_module_permissions_for_staff($permissions)
    {
        $viewGlobalName      = _l('permission_view').'('._l('permission_global').')';
        $allPermissionsArray = [
            'view'     => $viewGlobalName,
            'create'   => _l('permission_create'),
            'edit'     => _l('permission_edit'),
            'delete'   => _l('permission_delete'),
        ];
        $permissions['CUSTOMER_REPORT'] = [
                    'name'         => _l('customer_report'),
                    'capabilities' => $allPermissionsArray,
                ];

        return $permissions;
    }*/

    hooks()->add_action('admin_init', 'customer_report_init_menu_items');

    function customer_report_init_menu_items()
    {
            if(has_permission('reports','','view')){
                $CI = &get_instance();

                // The first paremeter is the parent menu ID/Slug
                $CI->app_menu->add_sidebar_children_item('reports', [
                    'slug'     => 'customer-report', // Required ID/slug UNIQUE for the child menu
                    'name'     => _l('statistics_report'), // The name if the item
                    'href'     =>admin_url('customer_report'),
                    'position' => 35, // The menu position
                   
                ]);
            
            }
    }