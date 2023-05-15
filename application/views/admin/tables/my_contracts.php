<?php

defined('BASEPATH') or exit('No direct script access allowed');

$base_currency = get_base_currency();

//custom modification done by cijagani
$aColumns = [
    '1',
    db_prefix() . 'contracts.id as id',
    db_prefix() . 'contracts.description as description',
    'subject',
    get_sql_select_client_company(),
    db_prefix() . 'contracts_types.name as type_name',
    'contract_value',
    //'datestart',
    'dateend',
    db_prefix() . 'projects.name as project_name',
    'signature',
    db_prefix() . 'contracts_status.id as status_id',
    ];
//over

$sIndexColumn = 'id';
$sTable       = db_prefix() . 'contracts';

$join = [
    'LEFT JOIN ' . db_prefix() . 'clients ON ' . db_prefix() . 'clients.userid = ' . db_prefix() . 'contracts.client',
    'LEFT JOIN ' . db_prefix() . 'projects ON ' . db_prefix() . 'projects.id = ' . db_prefix() . 'contracts.project_id',
    'LEFT JOIN ' . db_prefix() . 'contracts_types ON ' . db_prefix() . 'contracts_types.id = ' . db_prefix() . 'contracts.contract_type',
    'LEFT JOIN ' . db_prefix() . 'contracts_status ON ' . db_prefix() . 'contracts_status.id = ' . db_prefix() . 'contracts.status',
];

$custom_fields = get_table_custom_fields('contracts');

foreach ($custom_fields as $key => $field) {
    $selectAs = (is_cf_date($field) ? 'date_picker_cvalue_' . $key : 'cvalue_' . $key);
    array_push($customFieldsColumns, $selectAs);
    array_push($aColumns, 'ctable_' . $key . '.value as ' . $selectAs);

    array_push($join, 'LEFT JOIN ' . db_prefix() . 'customfieldsvalues as ctable_' . $key . ' ON ' . db_prefix() . 'contracts.id = ctable_' . $key . '.relid AND ctable_' . $key . '.fieldto="' . $field['fieldto'] . '" AND ctable_' . $key . '.fieldid=' . $field['id']);
}

$where  = [];
$filter = [];


$contracts_status = $this->ci->input->post('contracts_status');

if ($this->ci->input->post('contracts_status')) {
    $contracts_status_ids = [];
    foreach ($this->ci->input->post('contracts_status') as $key => $status) {
        array_push($contracts_status_ids, $status);
    }
    array_push($where, 'AND ' . db_prefix() . 'contracts.status IN (' . implode(',', $this->ci->db->escape($contracts_status_ids)) . ')');
}   

// if($contract_statuses){
// array_push($where, 'AND ' . db_prefix() . 'contracts.status = 1');
// }

$projectId = $this->ci->input->get('project_id');
if ($projectId) {
    array_push($where, 'AND project_id=' . $this->ci->db->escape_str($projectId));
}

if ($this->ci->input->post('exclude_trashed_contracts')) {
    array_push($filter, 'AND trash = 0');
}



if ($this->ci->input->post('trash')) {
    array_push($filter, 'AND trash = 1');
}

if ($this->ci->input->post('expired')) {
    array_push($filter, 'AND dateend IS NOT NULL AND dateend <"' . date('Y-m-d') . '" and trash = 0');
}

$userid_f_l = $_GET['userid'];

if($userid_f_l){
    array_push($filter,'AND '.db_prefix().'contracts.client = '.$userid_f_l.'');
}

if ($this->ci->input->post('without_dateend')) {
    array_push($filter, 'AND dateend IS NULL AND trash = 0');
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
        array_push($filter, 'AND client IN (' . implode(',', $this->ci->db->escape_str($clients)) . ')');
    }
}

if ($this->ci->input->post('customers')) {
    $customer_ids = [];
    foreach ($this->ci->input->post('customers') as $key => $customers) {
        array_push($customer_ids,$customers);
    }
    array_push($filter, 'AND '.db_prefix().'clients.userid IN (' . implode(',', $this->ci->db->escape($customer_ids)) . ')');
}

if ($this->ci->input->post('contracts_types')) {
    $contracts_types_ids = [];
    foreach ($this->ci->input->post('contracts_types') as $key => $contracts_types) {
        array_push($contracts_types_ids,$contracts_types);
    }
    array_push($filter, 'AND '.db_prefix().'contracts_types.id IN (' . implode(',', $this->ci->db->escape($contracts_types_ids)) . ')');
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
    $where[] = ' AND DATE('.db_prefix().'contracts.dateend) BETWEEN DATE("'.$start_date.'") AND DATE("'.$end_date.'") ';
}

if ($userid_filter) {
    array_push($filter,'AND '.db_prefix().'contracts.client = '.$userid_filter);
}

$types    = $this->ci->contracts_model->get_contract_types();
$typesIds = [];
foreach ($types as $type) {
    if ($this->ci->input->post('contracts_by_type_' . $type['id'])) {
        array_push($typesIds, $type['id']);
    }
}

if (count($typesIds) > 0) {
    array_push($filter, 'AND contract_type IN (' . implode(', ', $typesIds) . ')');
}

$years      = $this->ci->contracts_model->get_contracts_years();
$yearsArray = [];
foreach ($years as $year) {
    if ($this->ci->input->post('year_' . $year['year'])) {
        array_push($yearsArray, $year['year']);
    }
}
if (count($yearsArray) > 0) {
    array_push($filter, 'AND YEAR(datestart) IN (' . implode(', ', $yearsArray) . ')');
}

$monthArray = [];
for ($m = 1; $m <= 12; $m++) {
    if ($this->ci->input->post('contracts_by_month_' . $m)) {
        array_push($monthArray, $m);
    }
}

if (count($monthArray) > 0) {
    array_push($filter, 'AND MONTH(datestart) IN (' . implode(', ', $monthArray) . ')');
}

if (count($filter) > 0) {
    array_push($where, 'AND (' . prepare_dt_filter($filter) . ')');
}

if ($clientid != '') {
    array_push($where, 'AND client=' . $this->ci->db->escape_str($clientid));
}

if (!has_permission('contracts', '', 'view')) {
    array_push($where, 'AND ' . db_prefix() . 'contracts.addedfrom=' . get_staff_user_id());
}

$aColumns = hooks()->apply_filters('contracts_table_sql_columns', $aColumns);

// Fix for big queries. Some hosting have max_join_limit
if (count($custom_fields) > 4) {
    @$this->ci->db->query('SET SQL_BIG_SELECTS=1');
}

$result = data_tables_init($aColumns, $sIndexColumn, $sTable, $join, $where, [db_prefix() . 'contracts.id', 'trash', 'client', 'hash', 'marked_as_signed', 'project_id']);

$output  = $result['output'];
$rResult = $result['rResult'];

foreach ($rResult as $aRow) {

    $row = [];



    //custom modification done by cijagani

    $row[] = '<div class="checkbox"><input type="checkbox" value="' . $aRow['id'] . '"><label></label></div>';

    //over



    $row[] = $aRow['id'];



    $subjectOutput = '<a href="' . admin_url('contracts/contract/' . $aRow['id']) . '"' . ($projectId ? ' target="_blank"' : '') . '>' . $aRow['subject'] . '</a>';

    if ($aRow['trash'] == 1) {

        $subjectOutput .= '<span class="label label-danger pull-right">' . _l('contract_trash') . '</span>';

    }



    $subjectOutput .= '<div class="row-options">';



    $subjectOutput .= '<a href="' . site_url('contract/' . $aRow['id'] . '/' . $aRow['hash']) . '" target="_blank">' . _l('view') . '</a>';



    if (has_permission('contracts', '', 'edit')) {

        $subjectOutput .= ' | <a href="' . admin_url('contracts/contract/' . $aRow['id']) . '">' . _l('edit') . '</a>';

    }



    if (has_permission('contracts', '', 'delete')) {

        $subjectOutput .= ' | <a href="' . admin_url('contracts/delete/' . $aRow['id']) . '" class="text-danger _delete">' . _l('delete') . '</a>';

    }



    $subjectOutput .= '</div>';

    $row[] = $subjectOutput;



    $row[] = '<a href="' . admin_url('clients/client/' . $aRow['client']) . '">' . $aRow['company'] . '</a>';



    $row[] = $aRow['type_name'];



    $row[] = app_format_money($aRow['contract_value'], $base_currency);



    //$row[] = _d($aRow['datestart']);



    $row[] = _d($aRow['dateend']);



    // $row[] = '<a href="' . admin_url('projects/view/' . $aRow['project_id']) . '">' . $aRow['project_name'] . '</a>';

    $selectedStatus = $aRow['status_id']; 

    $statusOptions = '<option value="" ' . ($selectedStatus == "" ? "selected" : "") . '>Select Status</option>';
    foreach ($contract_statuses as $status) {
        $statusOptions .= '<option value="' . $status['id'] . '" ' . ($selectedStatus == $status['id'] ? "selected" : "") . '>' . $status['name'] . '</option>';
    }

    $row[] = '
        <form action="' . admin_url('contracts/updatestatus') . '" method="POST" id="statusForm' . $aRow['id'] . '">
            <input type="hidden" name="contract_id" value="' . $aRow['id'] . '">
            <select name="status" class="form-control" onchange="updateContractStatus(' . $aRow['id'] . ', this.value)">
                ' . $statusOptions . '
            </select>
        </form>';

    if ($aRow['marked_as_signed'] == 1) {

        $row[] = '<span class="text-success">' . _l('marked_as_signed') . '</span>';

    } elseif (!empty($aRow['signature'])) {

        $row[] = '<span class="text-success">' . _l('is_signed') . '</span>';

    } else {

        $row[] = '<span class="text-muted">' . _l('is_not_signed') . '</span>';

    }

    $row[] = get_customer_admin_name($aRow['client']);

    $row[] = $aRow['description'];

    
    $row[] = _d($aRow['dateend']);


    // Custom fields add values

    foreach ($customFieldsColumns as $customFieldColumn) {

        $row[] = (strpos($customFieldColumn, 'date_picker_') !== false ? _d($aRow[$customFieldColumn]) : $aRow[$customFieldColumn]);

    }



    if (!empty($aRow['dateend'])) {

        $_date_end = date('Y-m-d', strtotime($aRow['dateend']));

        if ($_date_end < date('Y-m-d')) {

            $row['DT_RowClass'] = 'alert-danger';

        }

    }



    if (isset($row['DT_RowClass'])) {

        $row['DT_RowClass'] .= ' has-row-options';

    } else {

        $row['DT_RowClass'] = 'has-row-options';

    }



    $row = hooks()->apply_filters('contracts_table_row_data', $row, $aRow);



    $output['aaData'][] = $row;

}

?>
