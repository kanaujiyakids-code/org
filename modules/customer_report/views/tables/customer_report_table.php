<?php

defined('BASEPATH') or exit('No direct script access allowed');
$this->ci->db->query('SET SQL_MODE=IGNORE_SPACE');
$customer_admins = $this->ci->input->post('customer_admins');
$customer = $this->ci->input->post('customer');
$start_date = $this->ci->input->post('startDate');
$end_date = $this->ci->input->post('endDate');
if($start_date & $end_date){   

    $aColumns = [
        '(SELECT GROUP_CONCAT(CONCAT(firstname," ",lastname) SEPARATOR ",") FROM '.db_prefix().'customer_admins JOIN '.db_prefix().'staff ON '.db_prefix().'staff.staffid = '.db_prefix().'customer_admins.staff_id WHERE customer_id = '.db_prefix().'clients.userid) as staff',
        'company',
        '(SELECT COUNT(client) FROM '.db_prefix().'contracts WHERE '.db_prefix().'contracts.client = '.db_prefix().'clients.userid AND DATE(datestart) between "'.$start_date.'" AND "'.$end_date.'") as contracts',
        '(SELECT COUNT(clientid) FROM '.db_prefix().'invoices WHERE '.db_prefix().'invoices.clientid = '.db_prefix().'clients.userid AND DATE(date) between "'.$start_date.'" AND "'.$end_date.'") as invoices',
        '(SELECT IF(SUM(COUNT('.db_prefix().'invoicepaymentrecords.invoiceid)),SUM(COUNT('.db_prefix().'invoicepaymentrecords.invoiceid)),"0") FROM '.db_prefix().'clients WHERE '.db_prefix().'clients.userid = '.db_prefix().'invoices.clientid AND DATE('.db_prefix().'invoicepaymentrecords.date) between "'.$start_date.'" AND "'.$end_date.'") as payments',   
        '(SELECT COUNT(rel_id) FROM '.db_prefix().'proposals WHERE '.db_prefix().'proposals.rel_id = '.db_prefix().'clients.userid AND '.db_prefix().'proposals.rel_type = "customer" AND DATE('.db_prefix().'proposals.date) between "'.$start_date.'" AND "'.$end_date.'") as proposal',
        '(SELECT COUNT(clientid) FROM '.db_prefix().'estimates WHERE '.db_prefix().'estimates.clientid = '.db_prefix().'clients.userid AND DATE('.db_prefix().'proposals.date) between "'.$start_date.'" AND "'.$end_date.'") as estimate',
        '(SELECT COUNT(clientid) FROM '.db_prefix().'projects WHERE '.db_prefix().'projects.clientid = '.db_prefix().'clients.userid AND DATE('.db_prefix().'projects.start_date) between "'.$start_date.'" AND "'.$end_date.'") as project',    
        '(SELECT COUNT(userid) FROM '.db_prefix().'tickets WHERE '.db_prefix().'tickets.userid = '.db_prefix().'clients.userid AND DATE('.db_prefix().'tickets.date) between "'.$start_date.'" AND "'.$end_date.'") as ticket',
        '(SELECT IF(SUM(subtotal),SUM(subtotal),"0") FROM '.db_prefix().'invoices WHERE '.db_prefix().'invoices.clientid = '.db_prefix().'clients.userid) as amt',      
    ]; 
}
else {
    $aColumns = [
        '(SELECT GROUP_CONCAT(CONCAT(firstname," ",lastname) SEPARATOR ",") FROM '.db_prefix().'customer_admins JOIN '.db_prefix().'staff ON '.db_prefix().'staff.staffid = '.db_prefix().'customer_admins.staff_id WHERE customer_id = '.db_prefix().'clients.userid) as staff',
        'company',
        '(SELECT COUNT(client) FROM '.db_prefix().'contracts WHERE '.db_prefix().'contracts.client = '.db_prefix().'clients.userid) as contracts',
        '(SELECT COUNT(clientid) FROM '.db_prefix().'invoices WHERE '.db_prefix().'invoices.clientid = '.db_prefix().'clients.userid) as invoices',
        '(SELECT IF(SUM(COUNT('.db_prefix().'invoicepaymentrecords.invoiceid)),SUM(COUNT('.db_prefix().'invoicepaymentrecords.invoiceid)),"0") FROM '.db_prefix().'clients WHERE '.db_prefix().'clients.userid = '.db_prefix().'invoices.clientid) as payments',   
        '(SELECT COUNT(rel_id) FROM '.db_prefix().'proposals WHERE '.db_prefix().'proposals.rel_id = '.db_prefix().'clients.userid AND '.db_prefix().'proposals.rel_type = "customer") as proposal',
        '(SELECT COUNT(clientid) FROM '.db_prefix().'estimates WHERE '.db_prefix().'estimates.clientid = '.db_prefix().'clients.userid) as estimate',
        '(SELECT COUNT(clientid) FROM '.db_prefix().'projects WHERE '.db_prefix().'projects.clientid = '.db_prefix().'clients.userid) as project',    
        '(SELECT COUNT(userid) FROM '.db_prefix().'tickets WHERE '.db_prefix().'tickets.userid = '.db_prefix().'clients.userid) as ticket',
        '(SELECT IF(SUM(subtotal),SUM(subtotal),"0") FROM '.db_prefix().'invoices WHERE '.db_prefix().'invoices.clientid = '.db_prefix().'clients.userid) as amt',      
    ]; 
}

$join = [
    'LEFT JOIN '.db_prefix().'invoices On '.db_prefix().'invoices.clientid = '.db_prefix().'clients.userid',
    'LEFT JOIN '.db_prefix().'invoicepaymentrecords ON '.db_prefix().'invoicepaymentrecords.invoiceid = '.db_prefix().'invoices.id',
    'LEFT JOIN '.db_prefix().'contracts ON '.db_prefix().'contracts.client = '.db_prefix().'clients.userid',
    'LEFT JOIN '.db_prefix().'proposals on '.db_prefix().'proposals.rel_id = '.db_prefix().'clients.userid AND '.db_prefix().'proposals.rel_type = "customer" ',
    'LEFT JOIN '.db_prefix().'estimates on '.db_prefix().'estimates.clientid = '.db_prefix().'clients.userid',
    'LEFT JOIN '.db_prefix().'projects on '.db_prefix().'projects.clientid = '.db_prefix().'clients.userid',
    'LEFT JOIN (SELECT * FROM '.db_prefix().'projects) as project on project.id = '.db_prefix().'clients.userid',
];

$where = [];

if ($customer_admins) {
    $admin_ids = [];
    foreach ($customer_admins as $value) {
        if(!empty($value)){
            array_push($admin_ids,$value);
        }
    }

    if (!empty($admin_ids)) {
        $query = $this->ci->db->query('SELECT * FROM '.db_prefix().'customer_admins WHERE staff_id IN ('. implode(',', $this->ci->db->escape_str($admin_ids)) .')');

        if ($query) {   
            $result = $query->result();
            $staff= [];
            foreach ($result as $value) {
                array_push($staff,$value->customer_id);
            }
        }

        if (!empty($staff)) {
           array_push($where, 'AND userid IN (' . implode(',', $this->ci->db->escape_str($staff)) . ')');
        }
        else {
             array_push($where, 'AND userid IN (' . implode(',', $this->ci->db->escape_str([0])) . ')');
        }
    }
}
if ($customer) {
    $userid = [];
    foreach ($customer as $value) {
        if(!empty($value)){
            array_push($userid,$value);
        }
    }

    if (!empty($userid)) {
        $query = $this->ci->db->query('SELECT * FROM '.db_prefix().'clients WHERE userid IN ('. implode(',', $this->ci->db->escape_str($userid)) .')');

        if ($query) {   
            $result = $query->result();
            $staff= [];
            foreach ($result as $value) {
                array_push($staff,$value->userid);
            }
        }

        if (!empty($staff)) {
           array_push($where, 'AND userid IN (' . implode(',', $this->ci->db->escape_str($staff)) . ')');
        }
        else {
             array_push($where, 'AND userid IN (' . implode(',', $this->ci->db->escape_str([0])) . ')');
        }
    }
}

$sIndexColumn = 'userid';
$sTable       = db_prefix().'clients';

$result  = data_tables_init($aColumns, $sIndexColumn, $sTable, $join, $where, ['userid'],'group by '.db_prefix().'clients.userid');
$output  = $result['output'];
$rResult = $result['rResult'];

foreach ($rResult as $aRow) {
    $row = [];
    $row[] = $aRow['staff'];
    $row[] = '<a href="'.admin_url('/clients/client/'.$aRow['userid']).'" class="mbot10 display-block" target="_blank">'.$aRow['company'].'</a>';    
    $row[] = '<a href="'.admin_url('contracts?userid_filter='.$aRow['userid']).'" class="mbot10 display-block" target="_blank">'.$aRow['contracts'].'</a>';
    $row[] = '<a href="'.admin_url('invoices?userid_filter='.$aRow['userid']).'" class="mbot10 display-block" target="_blank">'.$aRow['invoices'].'</a>';
    $row[] = '<a href="'.admin_url('payments?userid_filter='.$aRow['userid']).'" class="mbot10 display-block" target="_blank">'.$aRow['payments'].'</a>';
    $row[] = '<a href="'.admin_url('proposals?userid_filter='.$aRow['userid']).'" class="mbot10 display-block" target="_blank">'.$aRow['proposal'].'</a>';
    $row[] = '<a href="'.admin_url('estimates?userid_filter='.$aRow['userid']).'" class="mbot10 display-block" target="_blank">'.$aRow['estimate'].'</a>';
    $row[] = '<a href="'.admin_url('projects?userid_filter='.$aRow['userid']).'" class="mbot10 display-block" target="_blank">'.$aRow['project'].'</a>';
    if($start_date & $end_date){
        $row[] = '<a href="'.admin_url('customer_report/tickets?clientid='.$aRow['userid'].'&from_date='.$start_date.'&to_date='.$end_date).'" class="mbot10 display-block" target="_blank">'.$aRow['ticket'].'</a>'; 
    }else{
        $row[] = '<a href="'.admin_url('customer_report/tickets?clientid='.$aRow['userid']).'" class="mbot10 display-block" target="_blank">'.$aRow['ticket'].'</a>'; 
    }
    $row[] = $aRow['amt'];    


    $output['aaData'][] = $row;
}
