<?php
    defined('BASEPATH') or exit('No direct script access allowed');

    add_option('ticket_email_template_enabled', 1);

    if (!$CI->db->table_exists(db_prefix() . 'ticket_feedback')) {
    $CI->db->query('CREATE TABLE `' . db_prefix() . "ticket_feedback` (
      `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
      `ticket_key` varchar(255) NOT NULL,
      `ticket_id` varchar(50) NOT NULL,
      `communication_rate` varchar(50) NOT NULL,
      `understanding_issue` varchar(50) NOT NULL,
      `tally_support` varchar(50) NOT NULL,
      `remarks` varchar(255) NOT NULL,
        PRIMARY KEY (`id`)
    )ENGINE=InnoDB DEFAULT CHARSET=" . $CI->db->char_set . ';');
}


    /*End of file install.php */