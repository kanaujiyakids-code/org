<?php defined('BASEPATH') or exit('No direct script access allowed');

add_option('contract_management_enabled', 1);
$CI =& get_instance();
if($CI->db->table_exists(db_prefix().'reminders') && !$CI->db->field_exists('isattend',db_prefix().'reminders')){
    $CI->db->query('ALTER TABLE `'.db_prefix().'reminders` ADD `isattend` INT NOT NULL DEFAULT "0" AFTER `creator`');
}






    /*End of file install.php */