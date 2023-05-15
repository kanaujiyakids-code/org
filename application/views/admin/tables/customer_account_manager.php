<?php
defined('BASEPATH') or exit('No direct script access allowed');

$aColumns = [
    db_prefix() . 'staff.staffid as staffid',
    db_prefix() . 'clients.userid as userid',
    db_prefix() . "staff.firstname as s_firstname",
    db_prefix() . "staff.lastname as s_lastname",
    db_prefix() . 'clients.company as customer_fullname',
    db_prefix() . 'contracts.subject as subject'
];



$join = [
    'LEFT JOIN ' . db_prefix() . 'contacts ON ' . db_prefix() . 'contacts.userid = ' . db_prefix() . 'clients.userid',
    'LEFT JOIN ' . db_prefix() . 'customer_admins ON ' . db_prefix() . 'clients.userid = ' . db_prefix() . 'customer_admins.customer_id',
    'JOIN ' . db_prefix() . 'staff ON ' . db_prefix() . 'staff.staffid = ' . db_prefix() . 'customer_admins.staff_id',
    'LEFT JOIN ' . db_prefix() . 'contracts ON ' . db_prefix() . 'contracts.client = ' . db_prefix() . 'clients.userid',
];


$sIndexColumn = 'userid';
$sTable       = db_prefix() . 'clients';

$where = [];
$filter = [];

if ($this->ci->input->post('customer_admin')) {

    $this->ci->db->where_in('staff_id',$this->ci->input->post('customer_admin'));

    $is_clients_admin = $this->ci->db->get(db_prefix().'customer_admins');

    if($is_clients_admin->num_rows()>0){

        $customers = $is_clients_admin->result();

        $clients = [];

        foreach($customers as $customer){

            array_push($clients,$customer->customer_id);

        }

        array_push($where, 'AND '.db_prefix().'clients.userid IN (' . implode(',', $this->ci->db->escape_str($clients)) . ')');

    }

}

if ($this->ci->input->post('customers')) {
    $customer_ids = [];
    foreach ($this->ci->input->post('customers') as $key => $customers) {
        array_push($customer_ids,$customers);
    }
    array_push($where, 'AND '.db_prefix().'clients.userid IN (' . implode(',', $this->ci->db->escape($customer_ids)) . ')');
}


$searchAs = [
    'CONCAT(' . db_prefix() . 'staff.firstname, " ", ' . db_prefix() . 'staff.lastname)',
    db_prefix() . 'clients.company',
    db_prefix() . 'contracts.subject'
];

$sGroupBy = 'GROUP BY ' . db_prefix() . 'contracts.subject';
$result = data_tables_init($aColumns, $sIndexColumn, $sTable, $join, $where, [], $sGroupBy,$searchAs);

$output  = $result['output'];
$rResult = $result['rResult'];

foreach ($rResult as $aRow) {
    $row = [];

    $row[] = $aRow['userid'];

    $row[] = '<a href="' . admin_url('clients/client/' . $aRow['userid']) . '" target="_blank">' . $aRow['customer_fullname'] . '</a>';

    $row[] = $aRow['subject'];

    $customer_admin = $aRow['s_firstname'] . ' ' . $aRow['s_lastname'];
    $row[] = '<a href="' . admin_url('staff/member/' . $aRow['staffid']) . '">' . $customer_admin . '</a>';


    foreach ($customFieldsColumns as $customFieldColumn) {
        $row[] = (strpos($customFieldColumn, 'date_picker_') !== false ? _d($aRow[$customFieldColumn]) : $aRow[$customFieldColumn]);
    }

    $output['aaData'][] = $row;
}