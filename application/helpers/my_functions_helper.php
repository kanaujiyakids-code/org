<?php

defined('BASEPATH') or exit('No direct script access allowed');

function get_payments_sales_agent() {
	$CI = &get_instance();
	return $CI->db->get(db_prefix().'staff')->result_array();
}