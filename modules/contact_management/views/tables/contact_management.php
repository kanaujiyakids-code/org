<?php defined('BASEPATH') or exit('No direct script access allowed');

$aColumns = [  
   '1' ,
   'company',
   'full_name',
   'email',
   'title',
   'phone',
   'contact_active',
   'last_login',
   'sales_executive_name',
];

$join = [];

$where = [];

if ($this->ci->input->post('company')) {
    $compnay_ids = [];
    foreach ($this->ci->input->post('company') as $value) {
        if(!empty($value)){
            array_push($compnay_ids,$value);
        }
    }
        
    if(!empty($compnay_ids)){
        $query = $this->ci->db->query('SELECT * FROM '.db_prefix().'contacts where userid IN('. implode(',', $this->ci->db->escape_str($compnay_ids)) .')');

        if ($query) {
            $result = $query->result();
            $company = [];
            foreach ($result as $value) {
                array_push($company,$value->id);
            }
        }

        if (!empty($company)) {
           array_push($where, 'AND id IN (' . implode(',', $this->ci->db->escape_str($company)) . ')');
        }
    }
}
if ($this->ci->input->post('fullname')) {
    $contactid = [];
    foreach ($this->ci->input->post('fullname') as $value) {
        if(!empty($value)){
            array_push($contactid,$value);
        }
    }

    if (!empty($contactid)) {
        $query = $this->ci->db->query('SELECT * FROM '.db_prefix().'contacts WHERE id IN ('. implode(',', $this->ci->db->escape_str($contactid)) .')');
        
        if ($query) {
            $result = $query->result();
            $fullname = [];
            foreach ($result as $value) {
                array_push($fullname,"'".$value->firstname." ".$value->lastname."'");
            }
        }

        if (!empty($fullname)) {
           array_push($where, 'AND full_name IN (' . implode(',', $fullname) . ')');
        }
        else {
             array_push($where, 'AND full_name IN (' . implode(',', [0]) . 's)');
        }
    }
}
if ($this->ci->input->post('role_position')) {
    $role_id = [];
    foreach ($this->ci->input->post('role_position') as $value) {
        if(!empty($value)){
            array_push($role_id,"'".$value."'");
        }
    }
    
   array_push($where, 'AND title IN('.implode(',',$role_id) . ')');
}
if ($this->ci->input->post('sales_exe_name')) {
    $admin_ids = [];
    foreach ($this->ci->input->post('sales_exe_name') as $value) {
        if(!empty($value)){
            array_push($admin_ids,$value);
        }
    }

    if ($admin_ids) {
        
        $query = $this->ci->db->query('SELECT * FROM '.db_prefix().'customer_admins LEFT JOIN '.db_prefix().'clients ON '.db_prefix().'clients.userid = '.db_prefix().'customer_admins.customer_id WHERE staff_id IN (' . implode(',', $this->ci->db->escape_str($admin_ids)) . ')');

        $customer_id = [];
        if ($query) {
            $result = $query->result();
            foreach ($result as $value) {
                array_push($customer_id,"'".$value->userid."'");
            }
        }
        array_push($where,'AND userid IN('.implode(',',$customer_id).')');
    }
}

if ($this->ci->input->post('active')) {
    $active = $this->ci->input->post('active');
        
    if(!empty($active)){

        if ($active=="Yes") {
            array_push($where, 'AND contact_active IN (1)');
        } 
        else {
             array_push($where, 'AND contact_active IN (0)');
        }
    }
}

$sIndexColumn = 'id';
$sTable       = 'contact_report';

$result  = data_tables_init($aColumns, $sIndexColumn, $sTable, $join, $where, ['id','userid']);
$output  = $result['output'];
$rResult = $result['rResult'];
$i=1;
foreach ($rResult as $aRow) 
{
    $row = [];
    $row[] = '<div class="checkbox"><input type="checkbox" value="' . $aRow['id'] . '"><label></label></div>';
    $row[] = $i;
    $row[] = '<a href="'.admin_url('/clients/client/'.$aRow['userid']).'" class="mbot10 display-block" target="_blank">'.$aRow['company'].'</a>';   
    $row[] = $aRow['full_name'];
    $row[] = $aRow['email'];
    $row[] = $aRow['title'];
    $row[] = $aRow['phone'];
    if($aRow['contact_active']==1){
      $row[]=_l('lead_is_public_yes');
    }else{
      $row[]=_l('lead_is_public_no');
    }
    $row[] = $aRow['last_login'] ?? "-";
    $row[] = $aRow['sales_executive_name'];
    $i++;
    $output['aaData'][] = $row;
}
