<?php



defined('BASEPATH') or exit('No direct script access allowed');



$hasPermissionDelete = has_permission('customers', '', 'delete');





$custom_fields = get_table_custom_fields('customers');



$this->ci->db->query("SET sql_mode = ''");



$aColumns = [



    '1',



    db_prefix().'clients.userid as userid',



    'company',



    'firstname',



    db_prefix().'contacts.email as email',



    db_prefix().'clients.phonenumber as phonenumber',



    db_prefix().'clients.active',



    '(SELECT GROUP_CONCAT(name SEPARATOR ",") FROM '.db_prefix().'customer_groups JOIN '.db_prefix().'customers_groups ON '.db_prefix().'customer_groups.groupid = '.db_prefix().'customers_groups.id WHERE customer_id = '.db_prefix().'clients.userid ORDER by name ASC) as customerGroups',



    db_prefix().'clients.datecreated as datecreated',



    db_prefix().'clients.city as city',



    db_prefix().'clients.zip as zip',



    db_prefix().'clients.state as state',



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

    

    'LEFT JOIN ' . db_prefix() . 'customfieldsvalues ON ' . db_prefix() . 'customfieldsvalues.relid = ' . db_prefix() . 'clients.userid AND ' . db_prefix() . 'customfieldsvalues.fieldid = 11',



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





array_push($where, 'AND ' . db_prefix() . 'customfieldsvalues.value = "" OR ' . db_prefix() . 'customfieldsvalues.value = "no"');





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

$searchAs = [
    'company'
];

$result = data_tables_init($aColumns, $sIndexColumn, $sTable, $join, $where, [



    db_prefix().'contacts.id as contact_id',



    'lastname',



    db_prefix().'clients.zip as zip',



    'registration_confirmed',



], $sGroupBy, '' ,$searchAs);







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







    $row[] = get_customer_admin_name($aRow['userid']);







    $row[] = !empty($aRow['city']) ? $aRow['city'] : '-';







    $row[] = !empty($aRow['state']) ? $aRow['state'] : '-';







    $row[] = !empty($aRow['zip']) ? $aRow['zip'] : '-';







    // Custom fields add values



    foreach ($customFieldsColumns as $customFieldColumn) {



        $row[] = (strpos($customFieldColumn, 'date_picker_') !== false ? _d($aRow[$customFieldColumn]) : $aRow[$customFieldColumn]);



    }











    $row['DT_RowClass'] = 'has-row-options';







    if ($aRow['registration_confirmed'] == 0) {



        $row['DT_RowClass'] .= ' alert-info requires-confirmation';



        $row['Data_Title']  = _l('customer_requires_registration_confirmation');



        $row['Data_Toggle'] = 'tooltip';



    }







    $row = hooks()->apply_filters('customers_table_row_data', $row, $aRow);



    



    $output['aaData'][] = $row;



}



