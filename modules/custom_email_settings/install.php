<?php defined('BASEPATH') or exit('No direct script access allowed');

add_option('custom_email_settings_enabled', 1);

$CI =& get_instance();

if(!$CI->db->table_exists(db_prefix().'custom_email_settings')){
    $CI->db->query('CREATE TABLE `'.db_prefix().'custom_email_settings` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `template_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
      `email_settings` json NOT NULL,
      `is_default` tinyint(4) NOT NULL DEFAULT 0,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET='.$CI->db->char_set.' ;');
}






    /*End of file install.php */