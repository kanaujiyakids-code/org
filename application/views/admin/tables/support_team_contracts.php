<?php

defined('BASEPATH') or exit('No direct script access allowed');

$base_currency = get_base_currency();

$staffid = $params['staffid'];
$type = $params['type'];
$from_date = $params['from_date'];
$to_date = $params['to_date'];

$aColumns = [
    db_prefix() . 'contracts.id as contract_id',
    db_prefix() . 'contracts.subject as subject',
    db_prefix() . 'clients.company as client_company',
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
            'LEFT JOIN ' . db_prefix() . 'tickets ON ' . db_prefix() . 'tickets.userid = ' . db_prefix() . 'contracts.client',
            'LEFT JOIN ' . db_prefix() . 'staff ON ' . db_prefix() . 'staff.staffid = ' . db_prefix() . 'tickets.assigned',
            'LEFT JOIN ' . db_prefix() . 'clients ON ' . db_prefix() . 'clients.userid = ' . db_prefix() . 'tickets.userid',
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

if (!empty($params['from_date']) && !empty($params['to_date'])) {
    $from_date = $params['from_date'];
    $to_date = $params['to_date'];

    array_push($where, 'AND DATE(' . db_prefix() . 'tickets.date) BETWEEN "' . $from_date . '" AND "' . $to_date . '"');
}

if($type == "total_amc"||$type == "inactive_amc"||$type == "non_amc"||$type == "tss_active"||$type == "tss_inactive"){
    array_push($where, "AND " . db_prefix() . "tickets.assigned = ".$staffid."");
}

switch ($type) {

    case 'total_amc':
        case 't_total_amc':
            array_push(
                $where,
                "AND (tblcontracts.dateend >= CURDATE() 
                        AND (tblcontracts_types.name LIKE '%AMC%' OR tblcontracts_types.name LIKE '%FREE SUPPORT%') 
                        AND tbltickets.amccontractid = tblcontracts.id)"
            );
        break;

    case 'inactive_amc':
        case 't_inactive_amc':
            array_push(
                $where,
                "AND (tblcontracts.dateend < CURDATE() 
                        AND (tblcontracts_types.name LIKE '%FREE SUPPORT%' OR tblcontracts_types.name LIKE '%AMC%') 
                        AND tbltickets.amccontractid = tblcontracts.id)"
            );
        break;  
    
    case 'non_amc':
    case 't_non_amc':
        array_push($where, "
            AND tbltickets.serialno = 0
        ");
        break;
        

    case 'tss_active':
    case 't_tss_active':
        array_push($where, "AND (tblcontracts.dateend >= CURDATE() AND tblcontracts_types.name LIKE '%TSS%' AND " . db_prefix() . "contracts.subject = " . db_prefix() . "tickets.serialno)"); 
        break;

    case 'tss_inactive':
    case 't_tss_inactive':
        array_push($where, "AND (tblcontracts.dateend < CURDATE() AND tblcontracts_types.name LIKE '%TSS%' AND " . db_prefix() . "contracts.subject = " . db_prefix() . "tickets.serialno)");
        break;

    default:
        break;
}

if (!has_permission('contracts', '', 'view')) {
    array_push($where, 'AND ' . db_prefix() . 'contracts.addedfrom=' . get_staff_user_id());
}

$aColumns = hooks()->apply_filters('contracts_table_sql_columns', $aColumns);


if (count($custom_fields) > 4) {
    @$this->ci->db->query('SET SQL_BIG_SELECTS=1');
}


$sGroupBy;
if($type == "non_amc"){
    $sGroupBy = 'GROUP BY ' . db_prefix() . 'tickets.ticketid';
}


$result = data_tables_init($aColumns, $sIndexColumn, $sTable, $join, $where, [db_prefix() . 'contracts.id', 'trash', 'client', 'tblcontracts.hash', 'marked_as_signed', db_prefix() . 'contracts.project_id'], $sGroupBy);

$output  = $result['output'];
$rResult = $result['rResult'];

foreach ($rResult as $aRow) {
    $row = [];

    $row[] = $aRow['contract_id'];

    $subjectOutput = '<a href="' . admin_url('contracts/contract/' . $aRow['contract_id']) . '"' . ($aRow['contract_id'] ? ' target="_blank"' : '') . '>' . $aRow['subject'] . '</a>';
    if ($aRow['trash'] == 1) {
        $subjectOutput .= '<span class="label label-danger pull-right">' . _l('contract_trash') . '</span>';
    }

    $subjectOutput .= '<div class="row-options">';

    $subjectOutput .= '<a href="' . site_url('contract/' . $aRow['contract_id'] . '/' . $aRow['tblcontracts.hash']) . '" target="_blank">' . _l('view') . '</a>';

    if (has_permission('contracts', '', 'edit')) {
        $subjectOutput .= ' | <a href="' . admin_url('contracts/contract/' . $aRow['contract_id']) . '">' . _l('edit') . '</a>';
    }

    if (has_permission('contracts', '', 'delete')) {
        $subjectOutput .= ' | <a href="' . admin_url('contracts/delete/' . $aRow['contract_id']) . '" class="text-danger _delete">' . _l('delete') . '</a>';
    }

    $subjectOutput .= '</div>';
    $row[] = $subjectOutput;

    $row[] = '<a href="' . admin_url('clients/client/' . $aRow['client']) . '">' . $aRow['client_company'] . '</a>';

    $row[] = $aRow['type_name'];

    $row[] = app_format_money($aRow['contract_value'], $base_currency);

    $row[] = _d($aRow['datestart']);

    $row[] = _d($aRow['dateend']);

    $row[] = '<a href="' . admin_url('projects/view/' . $aRow[db_prefix() . 'contracts.project_id']) . '">' . $aRow['project_name'] . '</a>';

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