<?php

defined('BASEPATH') or exit('No direct script access allowed');

$base_currency = get_base_currency();

$staffid = $_GET['staffid'];
$type = $_GET['type'];
$from_date = $_GET['from_date'];
$to_date = $_GET['to_date'];

$aColumns = [
        db_prefix() . 'contracts.id as id',
        'subject',
        db_prefix() . 'clients.company as company',
        db_prefix() . 'contracts_types.name as type_name',
        'contract_value',
        'datestart',
        'dateend',
        db_prefix() . 'projects.name as project_name',
        'signature',
        db_prefix() . 'contracts.hash',
    ];

$sIndexColumn = 'id';
$sTable       = db_prefix() . 'contracts';

    $join = [
                'LEFT JOIN ' . db_prefix() . 'clients ON ' . db_prefix() . 'clients.userid = ' . db_prefix() . 'contracts.client',
                'LEFT JOIN ' . db_prefix() . 'customer_admins ON ' . db_prefix() . 'customer_admins.customer_id = ' . db_prefix() . 'clients.userid',
                'LEFT JOIN ' . db_prefix() . 'projects ON ' . db_prefix() . 'projects.id = ' . db_prefix() . 'contracts.project_id',
                'LEFT JOIN ' . db_prefix() . 'contracts_types ON ' . db_prefix() . 'contracts_types.id = ' . db_prefix() . 'contracts.contract_type',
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

if (!empty($from_date) && !empty($to_date)) {
    array_push($where, "AND " . db_prefix() . "contracts.dateadded BETWEEN '$from_date' AND '$to_date'");
}
if (!empty($staffid)) {
    array_push($where, "AND " . db_prefix() . "customer_admins.staff_id = $staffid");
}


switch ($type) {
    
    case 'amc_active':
        array_push($where, "AND (tblcontracts.dateend >= CURDATE() AND tblcontracts_types.name LIKE '%AMC%')"); 
        break;

    case 'amc_inactive':
        array_push($where, "AND (tblcontracts.dateend < CURDATE() AND tblcontracts_types.name LIKE '%AMC%')");
        break;

    case 'tss_active':
        array_push($where, "AND (tblcontracts.dateend >= CURDATE() AND tblcontracts_types.name LIKE '%TSS%' AND " . db_prefix() . "contracts_types.name NOT IN ('OTP TSS S', 'OTP TSS G'))"); 
        break;

    case 'tss_inactive':
        array_push($where, "AND (tblcontracts.dateend < CURDATE() AND tblcontracts_types.name LIKE '%TSS%' AND " . db_prefix() . "contracts_types.name NOT IN ('OTP TSS S', 'OTP TSS G'))");
        break;

    case 'otp_active':
        array_push($where, "AND (tblcontracts.dateend >= CURDATE() AND tblcontracts_types.name LIKE '%OTP%')");
        break;

    case 'otp_inactive':
        array_push($where, "AND (tblcontracts.dateend < CURDATE() AND tblcontracts_types.name LIKE '%OTP%')");
        break;

    default:
        break;
}


// $projectId = $this->ci->input->get('project_id');
// if ($projectId) {
//     array_push($where, 'AND project_id=' . $this->ci->db->escape_str($projectId));
// }

// if ($this->ci->input->post('exclude_trashed_contracts')) {
//     array_push($filter, 'AND trash = 0');
// }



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

if (count($custom_fields) > 4) {
    @$this->ci->db->query('SET SQL_BIG_SELECTS=1');
}

if($type == 'serial_no'){
    $sGroupBy = 'GROUP BY ' . db_prefix() . 'contracts.subject'; 
}


$result = data_tables_init($aColumns, $sIndexColumn, $sTable, $join, $where, [db_prefix() . 'contracts.id', 'trash', 'client', 'tblcontracts.hash', 'marked_as_signed', 'project_id'],$sGroupBy);

$output  = $result['output'];
$rResult = $result['rResult'];

foreach ($rResult as $aRow) {
    $row = [];

    $row[] = $aRow['id'];

    $subjectOutput = '<a href="' . admin_url('contracts/contract/' . $aRow['id']) . '"' . ($projectId ? ' target="_blank"' : '') . '>' . $aRow['subject'] . '</a>';
    if ($aRow['trash'] == 1) {
        $subjectOutput .= '<span class="label label-danger pull-right">' . _l('contract_trash') . '</span>';
    }

    $subjectOutput .= '<div class="row-options">';

    $subjectOutput .= '<a href="' . site_url('contract/' . $aRow['id'] . '/' . $aRow['tblcontracts.hash']) . '" target="_blank">' . _l('view') . '</a>';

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

    $row[] = _d($aRow['datestart']);

    $row[] = _d($aRow['dateend']);

    $row[] = '<a href="' . admin_url('projects/view/' . $aRow['project_id']) . '">' . $aRow['project_name'] . '</a>';

    if ($aRow['marked_as_signed'] == 1) {
        $row[] = '<span class="text-success">' . _l('marked_as_signed') . '</span>';
    } elseif (!empty($aRow['signature'])) {
        $row[] = '<span class="text-success">' . _l('is_signed') . '</span>';
    } else {
        $row[] = '<span class="text-muted">' . _l('is_not_signed') . '</span>';
    }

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

