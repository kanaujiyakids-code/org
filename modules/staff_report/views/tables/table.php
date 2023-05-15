
<?php
defined('BASEPATH') or exit('No direct script access allowed');

if($this->ci->input->post('period')){   

    if($this->ci->input->post('period')!="period"){
        $period = json_decode($this->ci->input->post('period'));
        $start_date = $period[0];
        $end_date = $period[1];        
    }else{
        $start_date = $this->ci->input->post('period-from');
        $end_date = $this->ci->input->post('period-to');        
    }
    $aColumns = [
        '(SELECT CONCAT(firstname," ",lastname)) as executive',
        '(SELECT COUNT(*) FROM '.db_prefix().'customer_admins WHERE '.db_prefix().'customer_admins.staff_id = '.db_prefix().'staff.staffid AND customer_id IN(select userid from '.db_prefix().'clients WHERE tblclients.datecreated between "'.$start_date.'" AND "'.$end_date.'")  ) as customer_db',
        '(SELECT COUNT(*) FROM '.db_prefix().'leads WHERE '.db_prefix().'leads.assigned = '.db_prefix().'staff.staffid AND dateadded between "'.$start_date.'" AND "'.$end_date.'") as client_lead',
        '(SELECT COUNT(*) FROM '.db_prefix().'proposals WHERE '.db_prefix().'proposals.assigned = '.db_prefix().'staff.staffid AND datecreated between "'.$start_date.'" AND "'.$end_date.'") as proposal',
        '(SELECT COUNT(*) FROM '.db_prefix().'invoices WHERE '.db_prefix().'invoices.sale_agent = '.db_prefix().'staff.staffid AND datecreated between "'.$start_date.'" AND "'.$end_date.'") as invoice',
        '(SELECT COUNT('.db_prefix().'invoicepaymentrecords.invoiceid) FROM '.db_prefix().'invoicepaymentrecords WHERE '.db_prefix().'staff.staffid = '.db_prefix().'invoices.sale_agent AND date between "'.$start_date.'" AND "'.$end_date.'") as payment',
        '(SELECT COUNT(*) FROM '.db_prefix().'tickets WHERE '.db_prefix().'tickets.admin = '.db_prefix().'staff.staffid AND date between "'.$start_date.'" AND "'.$end_date.'" AND status=5) as ticket',        
    ];    
}else{
    $aColumns = [
     '(SELECT CONCAT(firstname," ",lastname)) as executive',
     '(SELECT COUNT(*) FROM '.db_prefix().'customer_admins WHERE '.db_prefix().'customer_admins.staff_id = '.db_prefix().'staff.staffid) as customer_db',
     '(SELECT COUNT(*) FROM '.db_prefix().'leads WHERE '.db_prefix().'leads.assigned = '.db_prefix().'staff.staffid AND tblleads.status IN(1,2)) as client_lead',
     '(SELECT COUNT(*) FROM '.db_prefix().'proposals WHERE '.db_prefix().'proposals.assigned = '.db_prefix().'staff.staffid) as proposal',
     '(SELECT COUNT(*) FROM '.db_prefix().'invoices WHERE '.db_prefix().'invoices.sale_agent = '.db_prefix().'staff.staffid) as invoice',
     '(SELECT COUNT(*) FROM tblinvoicepaymentrecords LEFT JOIN tblinvoices ON tblinvoices.id=tblinvoicepaymentrecords.invoiceid WHERE tblinvoices.addedfrom=tblstaff.staffid AND tblinvoicepaymentrecords.invoiceid=tblinvoices.id) as payment',
     '(SELECT COUNT(*) FROM '.db_prefix().'tickets WHERE '.db_prefix().'tickets.admin = '.db_prefix().'staff.staffid AND status=5) as ticket',     
 ];
}

$join = [
	'LEFT JOIN '.db_prefix().'customer_admins ON '.db_prefix().'customer_admins.staff_id = '.db_prefix().'staff.staffid',
    'LEFT JOIN '.db_prefix().'leads ON '.db_prefix().'leads.assigned = '.db_prefix().'staff.staffid',
    'LEFT JOIN '.db_prefix().'proposals ON '.db_prefix().'proposals.assigned = '.db_prefix().'staff.staffid',
    'LEFT JOIN '.db_prefix().'invoices ON '.db_prefix().'invoices.addedfrom = '.db_prefix().'staff.staffid',
    //'LEFT JOIN '.db_prefix().'invoicepaymentrecords ON '.db_prefix().'invoicepaymentrecords.invoiceid = '.db_prefix().'invoices.id',
    'LEFT JOIN '.db_prefix().'tickets ON '.db_prefix().'tickets.admin = '.db_prefix().'staff.staffid',
];

$where = [];

if ($this->ci->input->post('staff')) {
 $staff_ids = [];
 foreach ($this->ci->input->post('staff') as $value) {
    if(!empty($value)){
        array_push($staff_ids,$value);
    }
}

array_push($where, 'AND '.db_prefix().'staff.staffid IN (' . implode(',', $this->ci->db->escape_str($staff_ids)) . ')');
}else{
    array_push($where, 'AND '.db_prefix().'staff.staffid IN (' . get_staff_user_id() . ')');
}

if ($this->ci->input->post('period')) {
    $period = $this->ci->input->post('period');
    
    //array_push($where,'AND '.db_prefix().'');
}

$sIndexColumn = 'staffid';
$sTable       = db_prefix().'staff';

$result  = data_tables_init($aColumns, $sIndexColumn, $sTable, $join, $where, ['staffid'],'group by '.db_prefix().'staff.staffid');
$output  = $result['output'];
$rResult = $result['rResult'];

foreach ($rResult as $aRow) {
    $row = [];
    $row[] = '<a href="#" class="mbot10 display-block">'.$aRow['executive'].'</a>';
    $row[] = '<a href="'.admin_url('clients?staffid_filter='.$aRow['staffid']).'" class="mbot10 display-block" target="_blank">'.$aRow['customer_db'].'</a>';
    $row[] ='<a href="'.admin_url('leads?staffid_filter='.$aRow['staffid']).'" class="mbot10 display-block" target="_blank">'.$aRow['client_lead'].'</a>';
    $row[] = '<a href="'.admin_url('proposals?staffid_filter='.$aRow['staffid']).'" class="mbot10 display-block" target="_blank">'.$aRow['proposal'].'</a>';
    $row[] = '<a href="'.admin_url('invoices?staffid_filter='.$aRow['staffid']).'" class="mbot10 display-block" target="_blank">'.$aRow['invoice'].'</a>';
    $row[] = '<a href="'.admin_url('payments?staffid_filter='.$aRow['staffid']).'" class="mbot10 display-block" target="_blank">'.$aRow['payment'].'</a>';
    $row[] = '<a href="'.admin_url('tickets?staffid_filter='.$aRow['staffid']).'" class="mbot10 display-block" target="_blank">'.$aRow['ticket'].'</a>';    
    $output['aaData'][] = $row;
}
