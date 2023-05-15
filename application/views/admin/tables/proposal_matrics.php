<?php
defined('BASEPATH') or exit('No direct script access allowed');
$baseCurrency = get_base_currency();
$aColumns = [
    db_prefix() . 'proposals.id',
    'subject',
    'proposal_to',
    'total',
    'date',
    'open_till',
    '(SELECT GROUP_CONCAT(name SEPARATOR ",") FROM ' . db_prefix() . 'taggables JOIN ' . db_prefix() . 'tags ON ' . db_prefix() . 'taggables.tag_id = ' . db_prefix() . 'tags.id WHERE rel_id = ' . db_prefix() . 'proposals.id and rel_type="proposal" ORDER by tag_order ASC) as tags',
    'datecreated',
    'status',
    'assigned',
    'reason',
];

$sIndexColumn = 'id';
$sTable       = db_prefix() . 'proposals';

$where  = [];
$filter = [];

$selected_staff_id = $this->ci->input->post('current_user');
$from_date = $this->ci->input->post('from_date');
$to_date = $this->ci->input->post('to_date');
$status = $this->ci->input->post('proposal_status');

if ($status == 'won') {
    array_push($where, "AND " . db_prefix() . "proposals.status = 3");
}
if ($status == 'open') {
    array_push($where, "AND " . db_prefix() . "proposals.status = 1");
}
if ($status == 'lost') {
    array_push($where, "AND " . db_prefix() . "proposals.status = 2");
}
if ($status == 'sent') {
    array_push($where, "AND " . db_prefix() . "proposals.status = 4");
}
if ($status == 'draft') {
    array_push($where, "AND " . db_prefix() . "proposals.status = 6");
}

$date30 = date('Y-m-d', strtotime('-30 days'));
array_push($where, "AND " . db_prefix() . 'proposals.datecreated >=', $date30);



if($selected_staff_id){

    $selected_staff_id = $this->ci->input->post('current_user');
    $logged_in_staff_id = get_staff_user_id();
    if (!$selected_staff_id) {
        $selected_staff_id = $logged_in_staff_id;
    }
    if (!is_admin($logged_in_staff_id) || $selected_staff_id != $logged_in_staff_id) {
        array_push($where, "AND " . db_prefix() . "proposals.assigned = ".$selected_staff_id."");
    }
}

if ($from_date && $to_date) {
    array_push($where,"AND " . db_prefix() . "proposals.datecreated BETWEEN '" . $from_date . "' AND '" . $to_date . "'");
} else {
    array_push($where,"AND " . db_prefix() . "proposals.datecreated >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)");
}
if ($this->ci->input->post('expired')) {
    array_push($filter, 'OR open_till IS NOT NULL AND open_till <"' . date('Y-m-d') . '" AND status NOT IN(2,3)');
}
if (count($filter) > 0) {
    array_push($where, 'AND (' . prepare_dt_filter($filter) . ')');
}
if (!has_permission('proposals', '', 'view')) {
    array_push($where, 'AND ' . get_proposals_sql_where_staff(get_staff_user_id()));
}

$join          = [];
$custom_fields = get_table_custom_fields('proposal');

foreach ($custom_fields as $key => $field) {
    $selectAs = (is_cf_date($field) ? 'date_picker_cvalue_' . $key : 'cvalue_' . $key);

    array_push($customFieldsColumns, $selectAs);
    array_push($aColumns, 'ctable_' . $key . '.value as ' . $selectAs);
    array_push($join, 'LEFT JOIN ' . db_prefix() . 'customfieldsvalues as ctable_' . $key . ' ON ' . db_prefix() . 'proposals.id = ctable_' . $key . '.relid AND ctable_' . $key . '.fieldto="' . $field['fieldto'] . '" AND ctable_' . $key . '.fieldid=' . $field['id']);
}

$aColumns = hooks()->apply_filters('proposals_table_sql_columns', $aColumns);
if (count($custom_fields) > 4) {
    @$this->ci->db->query('SET SQL_BIG_SELECTS=1');
}

$result = data_tables_init($aColumns, $sIndexColumn, $sTable, $join, $where, [
    'currency',
    'rel_id',
    'rel_type',
    'invoice_id',
    'hash',
    'addedfrom'
]);

$output  = $result['output'];
$rResult = $result['rResult'];
$totalAmount = 0; // Initialize total amount variable
foreach ($rResult as $aRow) {
    $row = [];

    $numberOutput = '<a href="' . admin_url('proposals/list_proposals/' . $aRow[db_prefix() . 'proposals.id']) . '" onclick="init_proposal(' . $aRow[db_prefix() . 'proposals.id'] . '); return false;">' . format_proposal_number($aRow[db_prefix() . 'proposals.id']) . '</a>';
    $numberOutput .= '<div class="row-options">';
    $numberOutput .= '<a href="' . site_url('proposal/' . $aRow[db_prefix() . 'proposals.id'] . '/' . $aRow['hash']) . '" target="_blank">' . _l('view') . '</a>';
    if (has_permission('proposals', '', 'edit')) {
        $numberOutput .= ' | <a href="' . admin_url('proposals/proposal/' . $aRow[db_prefix() . 'proposals.id']) . '">' . _l('edit') . '</a>';
    }
    $numberOutput .= '</div>';

    $row[] = $numberOutput;

    $row[] = '<a href="' . admin_url('proposals/list_proposals/' . $aRow[db_prefix() . 'proposals.id']) . '" onclick="init_proposal(' . $aRow[db_prefix() . 'proposals.id'] . '); return false;">' . $aRow['subject'] . '</a>';

    if ($aRow['rel_type'] == 'lead') {
        $toOutput = '<a href="#" onclick="init_lead(' . $aRow['rel_id'] . ');return false;" target="_blank" data-toggle="tooltip" data-title="' . _l('lead') . '">' . $aRow['proposal_to'] . '</a>';
    } elseif ($aRow['rel_type'] == 'customer') {
        $toOutput = '<a href="' . admin_url('clients/client/' . $aRow['rel_id']) . '" target="_blank" data-toggle="tooltip" data-title="' . _l('client') . '">' . $aRow['proposal_to'] . '</a>';
    }

    $row[] = $toOutput;
    $amount = app_format_money($aRow['total'], ($aRow['currency'] != 0 ? get_currency($aRow['currency']) : $baseCurrency));

    if ($aRow['invoice_id']) {
        $amount .= '<br /> <span class="hide"> - </span><span class="text-success">' . _l('estimate_invoiced') . '</span>';
    }

    $row[] = $amount;

    $totalAmount += $aRow['total'];

    $row[] = _d($aRow['date']);
    $row[] = _d($aRow['open_till']);
    $row[] = render_tags($aRow['tags']);
    $row[] = _d($aRow['datecreated']);
    $row[] = format_proposal_status($aRow['status']);
    $row[] = get_staff_full_name($aRow['addedfrom']);
    if (empty($aRow['reason']) || (int)$aRow['status'] !== 2) {
        $row[] = '-';
    } else {
        $row[] = $aRow['reason'];
    }
    
    foreach ($customFieldsColumns as $customFieldColumn) {
        $row[] = (strpos($customFieldColumn, 'date_picker_') !== false ? _d($aRow[$customFieldColumn]) : $aRow[$customFieldColumn]);
    }

    $row['DT_RowClass'] = 'has-row-options';

    $row = hooks()->apply_filters('proposals_table_row_data', $row, $aRow);

    $output['aaData'][] = $row;
}
$totalRow = [];
$totalRow[] = 'Total'; // First column
$totalRow[] = ''; // Subject column
$totalRow[] = ''; // Client column

$columnCount = isset($row) && is_array($row) ? count($row) : 10;

for ($i = 4; $i < $columnCount; $i++) {
    $totalRow[] = '';
}

$output['aaData'][] = $totalRow;