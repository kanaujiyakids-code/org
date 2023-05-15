<?php defined('BASEPATH') or exit('No direct script access allowed');
/*
   Module Name: Custom Email Settings
   Description: this custom module is developed for Apply Custom Email Settings
   Version: 1.0
   Requires at least: 2.3.*
   Author: <a href="" target="_blank"><a/>
*/

/*
* Define module name
* Module Name Must be in CAPITAL LETTERS
*/
define('CUSTOM_EMAIL_SETTINGS_MODULE', 'custom_email_settings');

//get codeigniter instance
$CI = &get_instance();

/*
*  Register activation module hook
*/
register_activation_hook(CUSTOM_EMAIL_SETTINGS_MODULE, 'custom_email_settings_module_activation_hook');
function custom_email_settings_module_activation_hook()
{
   $CI = &get_instance();
   require_once __DIR__.'/install.php';
}

/*
*  Register language files, must be registered if the module is using languages
*/
register_language_files(CUSTOM_EMAIL_SETTINGS_MODULE, [CUSTOM_EMAIL_SETTINGS_MODULE]);

/*
 *  Load module helper file
*/
$CI->load->helper(CUSTOM_EMAIL_SETTINGS_MODULE.'/custom_email_settings');

/*
 *  Load module Library file
*/
$CI->load->library(CUSTOM_EMAIL_SETTINGS_MODULE.'/custom_email_settings_lib');

/*
 *  Load module Model file
*/
$CI->load->model(CUSTOM_EMAIL_SETTINGS_MODULE.'/custom_email_settings_model','ces_model');

/*
 *  Inject css file for custom_email_settings module
*/
hooks()->add_action('app_admin_head', 'custom_email_settings_add_head_components');
function custom_email_settings_add_head_components()
{
    //check module is enable or not (refer install.php)
    if ('1' == get_subadmin_option('custom_email_settings_enabled')) {
        $CI = &get_instance();
        echo '<link href="'.module_dir_url('custom_email_settings', 'assets/css/custom_email_settings.css').'?v='.$CI->app_scripts->core_version().'"  rel="stylesheet" type="text/css" />';
    }
}

/*
 *  Inject Javascript file for custom_email_settings module
*/
hooks()->add_action('app_admin_footer', 'custom_email_settings_load_js');
function custom_email_settings_load_js()
{
    if ('1' == get_subadmin_option('CUSTOM_EMAIL_SETTINGS_enabled')) {
        $CI = &get_instance();
        echo '<script src="'.module_dir_url('custom_email_settings', 'assets/js/custom_email_settings.js').'?v='.$CI->app_scripts->core_version().'"></script>';
    }
}

hooks()->add_action('module_activated','fetch_current_email_settings');
function fetch_current_email_settings($module)
{
    $CI =& get_instance();
    $email_settings = [
        'mail_engine'=>get_subadmin_option('mail_engine'),
        'email_protocol'=>get_subadmin_option('email_protocol'),
        'smtp_encryption'=>get_subadmin_option('smtp_encryption'),
        'smtp_host'=>get_subadmin_option('smtp_host'),
        'smtp_port'=>get_subadmin_option('smtp_port'),
        'smtp_email'=>get_subadmin_option('smtp_email'),
        'smtp_username'=>get_subadmin_option('smtp_username'),
        'smtp_password'=>get_subadmin_option('smtp_password'),
        'bcc_emails'=>get_subadmin_option('bcc_emails'),
        'smtp_email_charset'=>get_subadmin_option('smtp_email_charset')
    ];
    $CI->db->insert(db_prefix().'custom_email_settings',['template_name'=>'System Default','email_settings'=>json_encode($email_settings),'is_default'=>1]);    
    
}

hooks()->add_action('admin_init','assign_default_settings_for_mail');
function assign_default_settings_for_mail()
{
    $CI =& get_instance();
    $email_config = $CI->config->load('email',true);
    $default_settings = json_decode($CI->ces_model->get_setting('',true)->email_settings);
    
    if($default_settings){
        $email_config['useragent'] = $default_settings->mail_engine;
        $email_config['protocol'] = $default_settings->email_protocol;
        $email_config['smtp_host'] = $default_settings->smtp_host;
        $email_config['smtp_user'] = $default_settings->smtp_username;
        $email_config['smtp_pass'] = $CI->encryption->decrypt($default_settings->smtp_password);
        $email_config['smtp_port'] = $default_settings->smtp_port;
        $email_config['smtp_crypto'] = $default_settings->smtp_encryption;
        $email_config['charset'] = $default_settings->smtp_email_charset;
    }    
    
    //Setup menu items
    $CI->app_menu->add_setup_menu_item('custom_email_settings', [
        'collapse' => true,
        'name'     => _l('custom_email_settings'),
        'position' => 10,
        'badge'    => [],
    ]);
    
    $CI->app_menu->add_setup_children_item('custom_email_settings', [
        'slug'     => 'custom-email-settings',
        'name'     => _l('custom_email_settings'),
        'href'     => admin_url('custom_email_settings'),
        'position' => 5,
        'badge'    => [],
    ]);
    //over    
}