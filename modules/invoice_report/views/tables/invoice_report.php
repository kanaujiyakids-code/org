<?php defined('BASEPATH') or exit('No direct script access allowed');
$aColumns = [  
   'invoice_id',
   'company',
   'date',
   'duedate',
   'description',
   'qty',
   'rate',
   'CONCAT(ROUND((SUM(rate * taxrate) / 100) + rate,2)) as amount_with_tax',
   'SUM(CONCAT(ROUND((rate * taxrate / 100),2))) as total_tax',   
   '(SELECT SUM(CONCAT(ROUND((rate * taxrate / 100),2))) as total_cgst FROM tblitem_tax WHERE tblitem_tax.itemid=tblitemable.id AND tblitem_tax.taxname = "CGST") as cgst',
   '(SELECT SUM(CONCAT(ROUND((rate * taxrate / 100),2))) as total_igst FROM tblitem_tax WHERE tblitem_tax.itemid=tblitemable.id AND tblitem_tax.taxname = "IGST") as igst',
   '(SELECT SUM(CONCAT(ROUND((rate * taxrate / 100),2))) as total_sgst FROM tblitem_tax WHERE tblitem_tax.itemid=tblitemable.id AND tblitem_tax.taxname = "SGST") as sgst',
   'status',
   'invoice_added_from'

];

$join = [
    'LEFT JOIN(SELECT id as invoice_id,number,date,duedate,company,currency,status,clientid,'.db_prefix().'invoices.addedfrom as invoice_added_from
    FROM '.db_prefix().'invoices LEFT JOIN '.db_prefix().'clients ON '.db_prefix().'clients.userid = '.db_prefix().'invoices.clientid) as custom_invoice ON '.db_prefix().'itemable.rel_id = custom_invoice.invoice_id AND '.db_prefix().'itemable.rel_type = "invoice"',
    'LEFT JOIN(SELECT id as currecy_id, NAME as currency_name FROM '.db_prefix().'currencies) as custom_currencies ON custom_currencies.currecy_id = custom_invoice.currency',
    'LEFT JOIN(SELECT id as itemtax_id,itemid,taxrate,taxname FROM '.db_prefix().'item_tax) as custom_item_tax ON '.db_prefix().'itemable.id = custom_item_tax.itemid AND '.db_prefix().'itemable.rel_type = "invoice"',
];

$where = [];

if ($this->ci->input->post('staff')) {
    $admin_ids = [];
    foreach ($this->ci->input->post('staff') as $value) {
        if(!empty($value)){
            array_push($admin_ids,$value);
        }
    }

    if (!empty($admin_ids)) {
        $query = $this->ci->db->query('SELECT * FROM '.db_prefix().'customer_admins where staff_id IN ('. implode(',', $this->ci->db->escape_str($admin_ids)) .')');

        if ($query) {   
            $result = $query->result();
            $staff= [];
            foreach ($result as $value) {
                array_push($staff,$value->customer_id);
            }
        }

        if (!empty($staff)) {
           array_push($where, 'AND clientid IN (' . implode(',', $this->ci->db->escape_str($staff)) . ')');           
        }
        else {
             array_push($where, 'AND clientid IN (' . implode(',', $this->ci->db->escape_str([0])) . ')');
        }
    }
}

if ($this->ci->input->post('customer')) {
    $userid = [];
    foreach ($this->ci->input->post('customer') as $value) {
        if(!empty($value)){
            array_push($userid,$value);
        }
    }

    if (!empty($userid)) {
        array_push($where, 'AND clientid IN (' . implode(',', $this->ci->db->escape_str($userid)) . ')');
    }
    else {
         array_push($where, 'AND clientid IN (' . implode(',', $this->ci->db->escape_str([0])) . ')');
    }
}

if ($this->ci->input->post('status')) {
    $status = [];
    foreach ($this->ci->input->post('status') as $value) {
        if(!empty($value)){
            array_push($status,$value);
        }
    }

    if (!empty($status)) {
        array_push($where, 'AND status IN('.implode(',',$this->ci->db->escape_str($status)).')');
    }
}

if ($this->ci->input->post('period')) {

    if($this->ci->input->post('period')!="period"){
        $period = json_decode($this->ci->input->post('period'));
        $start_date = $period[0];
        $end_date = $period[1];        
    }else{
        $start_date = $this->ci->input->post('period-from');
        $end_date = $this->ci->input->post('period-to');        
    } 
    array_push($where,'AND date between "'.$start_date.'" AND "'.$end_date.'" ');
}

$sIndexColumn = 'id';
$sTable       = db_prefix().'itemable';
$additionalSelect = [
    'id',    
    'currency_name',
    'clientid'
];
$result  = data_tables_init($aColumns, $sIndexColumn, $sTable, $join, $where,$additionalSelect,'group by custom_item_tax.itemid');
$output  = $result['output'];
$rResult = $result['rResult'];
$i=1;
foreach ($rResult as $aRow) 
{
    $row = [];
    $row[] = '<a href="'.admin_url('invoices#'.$aRow['invoice_id']).'" class="mbot10 display-block" target="_blank">'.format_invoice_number($aRow['invoice_id']).'</a>';
    $row[] = '<a href="'.admin_url('clients/client/'.$aRow['clientid']).'" class="mbot10 display-block" target="_blank">'.$aRow['company'].'</a>';
    $row[] = $aRow['date'];
    $row[] = $aRow['duedate'];
    $row[] = $aRow['description'];
    $row[] = $aRow['qty'];
    $row[] = app_format_money($aRow['rate'], $aRow['currency_name']);
    $row[] = app_format_money($aRow['amount_with_tax'], $aRow['currency_name']);
    $row[] = app_format_money($aRow['total_tax'], $aRow['currency_name']);
    $row[] = app_format_money($aRow['cgst'], $aRow['currency_name']);
    $row[] = app_format_money($aRow['igst'], $aRow['currency_name']);
    $row[] = app_format_money($aRow['sgst'], $aRow['currency_name']);
    $row[] = format_invoice_status($aRow['status']);
    $row[] = get_staff_full_name($aRow['invoice_added_from']);
    $output['aaData'][] = $row;
}
