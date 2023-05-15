<?php

defined('BASEPATH') or exit('No direct script access allowed');

$hasPermissionDelete = has_permission('customers', '', 'delete');

$staffid = $_GET['staffid'];

$custom_fields = get_table_custom_fields('customers');

$this->ci->db->query("SET sql_mode = ''");

$aColumns = [

    '1',

    "CONCAT(" . db_prefix() . "staff.firstname, ' ', " . db_prefix() . "staff.lastname) as full_name",

    db_prefix().'clients.userid as userid',

    'company',

    db_prefix().'contacts.email as email',

    db_prefix().'clients.phonenumber as phonenumber',

    db_prefix().'clients.active',

    '(SELECT GROUP_CONCAT(name SEPARATOR ",") FROM '.db_prefix().'customer_groups JOIN '.db_prefix().'customers_groups ON '.db_prefix().'customer_groups.groupid = '.db_prefix().'customers_groups.id WHERE customer_id = '.db_prefix().'clients.userid ORDER by name ASC) as customerGroups',

    db_prefix().'clients.datecreated as datecreated',

    db_prefix().'clients.city as city',

    db_prefix().'clients.zip as zip',

    db_prefix().'clients.state as state',

    '(SELECT COUNT(client) FROM '.db_prefix().'contracts WHERE '.db_prefix().'contracts.client = '.db_prefix().'clients.userid) as contracts',

    '(SELECT COUNT(clientid) FROM '.db_prefix().'invoices WHERE '.db_prefix().'invoices.clientid = '.db_prefix().'clients.userid) as invoices',

    '(SELECT IFNULL(COUNT(ipr.invoiceid), 0) FROM `'.db_prefix().'invoicepaymentrecords` ipr JOIN `'.db_prefix().'invoices` inv ON ipr.invoiceid = inv.id WHERE inv.clientid = `'.db_prefix().'clients`.`userid`) AS payments',

    '(SELECT COUNT(rel_id) FROM '.db_prefix().'proposals WHERE '.db_prefix().'proposals.rel_id = '.db_prefix().'clients.userid AND '.db_prefix().'proposals.rel_type = "customer") as proposal',

    '(SELECT COUNT(clientid) FROM '.db_prefix().'estimates WHERE '.db_prefix().'estimates.clientid = '.db_prefix().'clients.userid) as estimate',

    '(SELECT COUNT(clientid) FROM '.db_prefix().'projects WHERE '.db_prefix().'projects.clientid = '.db_prefix().'clients.userid) as project',

    '(SELECT COUNT(userid) FROM '.db_prefix().'tickets WHERE '.db_prefix().'tickets.userid = '.db_prefix().'clients.userid) as ticket',

    '(SELECT IFNULL(SUM(subtotal), 0) FROM `'.db_prefix().'invoices` WHERE `'.db_prefix().'invoices`.`clientid` = `'.db_prefix().'clients`.`userid`) AS amt',

];



$sIndexColumn = 'userid';

$sTable       = db_prefix().'clients';

$where        = [];

// Add blank where all filter can be stored

$filter = [];


$join = [

    'LEFT JOIN '.db_prefix().'customer_admins ON '.db_prefix().'customer_admins.customer_id='.db_prefix().'clients.userid ',

    'LEFT JOIN '.db_prefix().'contacts ON '.db_prefix().'contacts.userid='.db_prefix().'clients.userid AND '.db_prefix().'contacts.is_primary=1',

    'LEFT JOIN '.db_prefix().'contracts ON '.db_prefix().'contracts.client = '.db_prefix().'clients.userid',

    'LEFT JOIN '.db_prefix().'invoices On '.db_prefix().'invoices.clientid = '.db_prefix().'clients.userid',

    'LEFT JOIN '.db_prefix().'invoicepaymentrecords ON '.db_prefix().'invoicepaymentrecords.invoiceid = '.db_prefix().'invoices.id',

    'LEFT JOIN '.db_prefix().'estimates on '.db_prefix().'estimates.clientid = '.db_prefix().'clients.userid',

    'LEFT JOIN '.db_prefix().'projects on '.db_prefix().'projects.clientid = '.db_prefix().'clients.userid',

    'LEFT JOIN '.db_prefix().'staff on '.db_prefix().'staff.staffid = '.db_prefix().'customer_admins.staff_id',

];



foreach ($custom_fields as $key => $field) {

    $selectAs = (is_cf_date($field) ? 'date_picker_cvalue_' . $key : 'cvalue_' . $key);

    array_push($customFieldsColumns, $selectAs);

    array_push($aColumns, 'ctable_' . $key . '.value as ' . $selectAs);

    array_push($join, 'LEFT JOIN '.db_prefix().'customfieldsvalues as ctable_' . $key . ' ON '.db_prefix().'clients.userid = ctable_' . $key . '.relid AND ctable_' . $key . '.fieldto="' . $field['fieldto'] . '" AND ctable_' . $key . '.fieldid=' . $field['id']);

}



$join = hooks()->apply_filters('customers_table_sql_join', $join);



// Filter by custom groups

$groups   = $this->ci->clients_model->get_groups();

$groupIds = [];

foreach ($groups as $group) {

    if ($this->ci->input->post('customer_group_' . $group['id'])) {

        array_push($groupIds, $group['id']);

    }

}

if (count($groupIds) > 0) {

    array_push($filter, 'AND '.db_prefix().'clients.userid IN (SELECT customer_id FROM '.db_prefix().'customer_groups WHERE groupid IN (' . implode(', ', $groupIds) . '))');

}


if (!empty($staffid)) {
    array_push($where, "AND " . db_prefix() . "customer_admins.staff_id = ".$staffid."");
}

$logged_in_staff = get_staff(get_staff_user_id());
array_push($where, 'AND '.db_prefix() . 'clients.subadmin_id = '.$logged_in_staff->subadmin_id.'');

$countries  = $this->ci->clients_model->get_clients_distinct_countries();

$countryIds = [];

foreach ($countries as $country) {

    if ($this->ci->input->post('country_' . $country['country_id'])) {

        array_push($countryIds, $country['country_id']);

    }

}

if (count($countryIds) > 0) {

    array_push($filter, 'AND country IN (' . implode(',', $countryIds) . ')');

}





$this->ci->load->model('invoices_model');

// Filter by invoices

$invoiceStatusIds = [];

foreach ($this->ci->invoices_model->get_statuses() as $status) {

    if ($this->ci->input->post('invoices_' . $status)) {

        array_push($invoiceStatusIds, $status);

    }

}

if (count($invoiceStatusIds) > 0) {

    array_push($filter, 'AND '.db_prefix().'clients.userid IN (SELECT clientid FROM '.db_prefix().'invoices WHERE status IN (' . implode(', ', $invoiceStatusIds) . '))');

}



// Filter by estimates

$estimateStatusIds = [];

$this->ci->load->model('estimates_model');

foreach ($this->ci->estimates_model->get_statuses() as $status) {

    if ($this->ci->input->post('estimates_' . $status)) {

        array_push($estimateStatusIds, $status);

    }

}

if (count($estimateStatusIds) > 0) {

    array_push($filter, 'AND '.db_prefix().'clients.userid IN (SELECT clientid FROM '.db_prefix().'estimates WHERE status IN (' . implode(', ', $estimateStatusIds) . '))');

}



// Filter by projects

$projectStatusIds = [];

$this->ci->load->model('projects_model');

foreach ($this->ci->projects_model->get_project_statuses() as $status) {

    if ($this->ci->input->post('projects_' . $status['id'])) {

        array_push($projectStatusIds, $status['id']);

    }

}

if (count($projectStatusIds) > 0) {

    array_push($filter, 'AND '.db_prefix().'clients.userid IN (SELECT clientid FROM '.db_prefix().'projects WHERE status IN (' . implode(', ', $projectStatusIds) . '))');

}



// Filter by proposals

$proposalStatusIds = [];

$this->ci->load->model('proposals_model');

foreach ($this->ci->proposals_model->get_statuses() as $status) {

    if ($this->ci->input->post('proposals_' . $status)) {

        array_push($proposalStatusIds, $status);

    }

}

if (count($proposalStatusIds) > 0) {

    array_push($filter, 'AND '.db_prefix().'clients.userid IN (SELECT rel_id FROM '.db_prefix().'proposals WHERE status IN (' . implode(', ', $proposalStatusIds) . ') AND rel_type="customer")');

}



// Filter by having contracts by type

$this->ci->load->model('contracts_model');

$contractTypesIds = [];

$contract_types   = $this->ci->contracts_model->get_contract_types();



foreach ($contract_types as $type) {

    if ($this->ci->input->post('contract_type_' . $type['id'])) {

        array_push($contractTypesIds, $type['id']);

    }

}

if (count($contractTypesIds) > 0) {

    array_push($filter, 'AND '.db_prefix().'clients.userid IN (SELECT client FROM '.db_prefix().'contracts WHERE contract_type IN (' . implode(', ', $contractTypesIds) . '))');

}



// Filter by proposals

$customAdminIds = [];

foreach ($this->ci->clients_model->get_customers_admin_unique_ids() as $cadmin) {

    if ($this->ci->input->post('responsible_admin_' . $cadmin['staff_id'])) {

        array_push($customAdminIds, $cadmin['staff_id']);

    }

}



if (count($customAdminIds) > 0) {

    array_push($filter, 'AND '.db_prefix().'clients.userid IN (SELECT customer_id FROM '.db_prefix().'customer_admins WHERE staff_id IN (' . implode(', ', $customAdminIds) . '))');

}



if ($this->ci->input->post('requires_registration_confirmation')) {

    array_push($filter, 'AND '.db_prefix().'clients.registration_confirmed=0');

}



if (count($filter) > 0) {

    array_push($where, 'AND (' . prepare_dt_filter($filter) . ')');

}



if (!has_permission('customers', '', 'view')) {

    array_push($where, 'AND '.db_prefix().'clients.userid IN (SELECT customer_id FROM '.db_prefix().'customer_admins WHERE staff_id=' . get_staff_user_id() . ')');

}



if ($this->ci->input->post('exclude_inactive')) {

    array_push($where, 'AND ('.db_prefix().'clients.active = 1 OR '.db_prefix().'clients.active=0 AND registration_confirmed = 0)');

}



if ($this->ci->input->post('my_customers')) {

    array_push($where, 'AND '.db_prefix().'clients.userid IN (SELECT customer_id FROM '.db_prefix().'customer_admins WHERE staff_id=' . get_staff_user_id() . ')');

}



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


$max_contracts = $this->ci->input->post('max_contracts');
$max_proposals = $this->ci->input->post('max_proposals');
$max_tickets = $this->ci->input->post('max_tickets');

if ($max_contracts) {
    array_push($where, 'AND (SELECT COUNT(client) FROM ' . db_prefix() . 'contracts WHERE ' . db_prefix() . 'contracts.client = ' . db_prefix() . 'clients.userid) >= ' . (int)$max_contracts);
}

if ($max_proposals) {
    array_push($where, 'AND (SELECT COUNT(rel_id) FROM ' . db_prefix() . 'proposals WHERE ' . db_prefix() . 'proposals.rel_id = ' . db_prefix() . 'clients.userid 
        AND ' . db_prefix() . 'proposals.rel_type = "customer") >= ' . (int)$max_proposals);
}

if ($max_tickets) {
    array_push($where, 'AND (SELECT COUNT(userid) FROM ' . db_prefix() . 'tickets WHERE ' . db_prefix() . 'tickets.userid = ' . db_prefix() . 'clients.userid) >= ' . (int)$max_tickets);
}

if ($this->ci->input->post('unassigned') == 1) {
    $where[] = 'AND '.db_prefix().'clients.userid IN (
        SELECT c.userid FROM '.db_prefix().'clients c 
        LEFT JOIN '.db_prefix().'customer_admins ca ON ca.customer_id = c.userid 
        WHERE ca.customer_id IS NULL
    )';
}


if ($staffid_filter) {

    $this->ci->db->where_in('staff_id',$staffid_filter);

    $is_clients_admin = $this->ci->db->get(db_prefix().'customer_admins');

    $clients = [0];

    if($is_clients_admin->num_rows()>0){

        $customers = $is_clients_admin->result();

        foreach($customers as $customer){

            array_push($clients,$customer->customer_id);

        }

    }

    array_push($where, 'AND '.db_prefix().'clients.userid IN (' . implode(',', $this->ci->db->escape_str($clients)) . ')');

}



if ($this->ci->input->post('client_city')) {

    $city = [];

    foreach ($this->ci->input->post('client_city') as $value) {

        array_push($city,'"'.$value.'"');

    }

    array_push($where, 'AND '.db_prefix().'clients.city IN (' . implode(',',$city) . ')');

    

}



if ($this->ci->input->post('client_state')) {

    $state = [];

    foreach ($this->ci->input->post('client_state') as $value) {

        array_push($state,'"'.$value.'"');

    }

    array_push($where, 'AND '.db_prefix().'clients.state IN (' . implode(',', $state) . ')');

}



if ($this->ci->input->post('client_postal_code')) {

    array_push($where, 'AND '.db_prefix().'clients.zip IN (' . implode(',', $this->ci->db->escape_str($this->ci->input->post('client_postal_code'))) . ')');

}



$aColumns = hooks()->apply_filters('customers_table_sql_columns', $aColumns);



// Fix for big queries. Some hosting have max_join_limit

if (count($custom_fields) > 4) {

    @$this->ci->db->query('SET SQL_BIG_SELECTS=1');

}



$sGroupBy = 'GROUP BY ' . db_prefix() . 'clients.userid';

$result = data_tables_init($aColumns, $sIndexColumn, $sTable, $join, $where, [

    db_prefix().'contacts.id as contact_id',

    db_prefix().'clients.zip as zip',

    'registration_confirmed',

], $sGroupBy);



$output  = $result['output'];

$rResult = $result['rResult'];



foreach ($rResult as $aRow) {

    $row = [];



    // Bulk actions
    $row[] = '<div class="checkbox"><input type="checkbox" class="user_checkbox" value="' . $aRow['userid'] . '"><label></label></div>';
    // User id

    $row[] = $aRow['userid'];



    // Company

    $company  = $aRow['company'];

    $isPerson = false;



    if ($company == '') {

        $company  = _l('no_company_view_profile');

        $isPerson = true;

    }



    $url = admin_url('clients/client/' . $aRow['userid']);



    if ($isPerson && $aRow['contact_id']) {

        $url .= '?contactid=' . $aRow['contact_id'];

    }



    $company = '<a href="' . $url . '">' . $company . '</a>';



    $company .= '<div class="row-options">';

    $company .= '<a href="' . admin_url('clients/client/' . $aRow['userid'] . ($isPerson && $aRow['contact_id'] ? '?group=contacts' : '')) . '">' . _l('view') . '</a>';



    if ($aRow['registration_confirmed'] == 0 && is_admin()) {

        $company .= ' | <a href="' . admin_url('clients/confirm_registration/' . $aRow['userid']) . '" class="text-success bold">' . _l('confirm_registration') . '</a>';

    }

    if (!$isPerson) {

        $company .= ' | <a href="' . admin_url('clients/client/' . $aRow['userid'] . '?group=contacts') . '">' . _l('customer_contacts') . '</a>';

    }

    if ($hasPermissionDelete) {

        $company .= ' | <a href="' . admin_url('clients/delete/' . $aRow['userid']) . '" class="text-danger _delete">' . _l('delete') . '</a>';

    }



    $company .= '</div>';



    $row[] = $company;



    // Primary contact

    $row[] = ($aRow['contact_id'] ? '<a href="' . admin_url('clients/client/' . $aRow['userid'] . '?contactid=' . $aRow['contact_id']) . '" target="_blank">' . $aRow['firstname'] . ' ' . $aRow['lastname'] . '</a>' : '');



    // Primary contact email

    $row[] = ($aRow['email'] ? '<a href="mailto:' . $aRow['email'] . '">' . $aRow['email'] . '</a>' : '');



    // Primary contact phone

    $row[] = ($aRow['phonenumber'] ? '<a href="tel:' . $aRow['phonenumber'] . '">' . $aRow['phonenumber'] . '</a>' : '');



    // Toggle active/inactive customer

    $toggleActive = '<div class="onoffswitch" data-toggle="tooltip" data-title="' . _l('customer_active_inactive_help') . '">

    <input type="checkbox"' . ($aRow['registration_confirmed'] == 0 ? ' disabled' : '') . ' data-switch-url="' . admin_url() . 'clients/change_client_status" name="onoffswitch" class="onoffswitch-checkbox" id="' . $aRow['userid'] . '" data-id="' . $aRow['userid'] . '" ' . ($aRow[db_prefix().'clients.active'] == 1 ? 'checked' : '') . '>

    <label class="onoffswitch-label" for="' . $aRow['userid'] . '"></label>

    </div>';



    // For exporting

    $toggleActive .= '<span class="hide">' . ($aRow[db_prefix().'clients.active'] == 1 ? _l('is_active_export') : _l('is_not_active_export')) . '</span>';



    $row[] = $toggleActive;



    // Customer groups parsing

    $groupsRow = '';

    if ($aRow['customerGroups']) {

        $groups = explode(',', $aRow['customerGroups']);

        foreach ($groups as $group) {

            $groupsRow .= '<span class="label label-default mleft5 inline-block customer-group-list pointer">' . $group . '</span>';

        }

    }



    $row[] = $groupsRow;



    $row[] = _dt($aRow['datecreated']);



    $row[] = $aRow['full_name'];



    $row[] = !empty($aRow['city']) ? $aRow['city'] : '-';



    $row[] = !empty($aRow['state']) ? $aRow['state'] : '-';



    $row[] = !empty($aRow['zip']) ? $aRow['zip'] : '-';



    // Custom fields add values

    foreach ($customFieldsColumns as $customFieldColumn) {

        $row[] = (strpos($customFieldColumn, 'date_picker_') !== false ? _d($aRow[$customFieldColumn]) : $aRow[$customFieldColumn]);

    }



    $row[] = '<a href="'.admin_url('contracts?userid_filter='.$aRow['userid']).'" class="mbot10 display-block" target="_blank">'.$aRow['contracts'].'</a>';



    $row[] = '<a href="'.admin_url('invoices?userid_filter='.$aRow['userid']).'" class="mbot10 display-block" target="_blank">'.$aRow['invoices'].'</a>';



    $row[] = '<a href="'.admin_url('payments?userid_filter='.$aRow['userid']).'" class="mbot10 display-block" target="_blank">'.$aRow['payments'].'</a>';



    $row[] = '<a href="'.admin_url('proposals?userid_filter='.$aRow['userid']).'" class="mbot10 display-block" target="_blank">'.$aRow['proposal'].'</a>';



    $row[] = '<a href="'.admin_url('estimates?userid_filter='.$aRow['userid']).'" class="mbot10 display-block" target="_blank">'.$aRow['estimate'].'</a>';



    $row[] = '<a href="'.admin_url('projects?userid_filter='.$aRow['userid']).'" class="mbot10 display-block" target="_blank">'.$aRow['project'].'</a>';



    $row[] = '<a href="'.admin_url('customer_report/tickets?clientid='.$aRow['userid']).'" class="mbot10 display-block" target="_blank">'.$aRow['ticket'].'</a>';



    $row[] = $aRow['amt'];



    $row['DT_RowClass'] = 'has-row-options';



    if ($aRow['registration_confirmed'] == 0) {

        $row['DT_RowClass'] .= ' alert-info requires-confirmation';

        $row['Data_Title']  = _l('customer_requires_registration_confirmation');

        $row['Data_Toggle'] = 'tooltip';

    }



    $row = hooks()->apply_filters('customers_table_row_data', $row, $aRow);

    

    $output['aaData'][] = $row;

}

