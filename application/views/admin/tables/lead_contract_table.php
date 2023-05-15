<?php

defined('BASEPATH') or exit('No direct script access allowed');
$this->ci->load->model('contracts_model');
$base_currency = get_base_currency();
$fromPage = $this->ci->input->get('from_page');


//custom modification done by cijagani
$aColumns = [
    '1',
    db_prefix() . 'leads_contracts.id as id',
    db_prefix() . 'leads_contracts.subject as subject',
    db_prefix() . 'leads.company as company',
    db_prefix() . 'staff.firstname as assigned_firstname',
    db_prefix() . 'staff.lastname as assigned_lastname',
    db_prefix() . 'contracts_types.name as type_name',
    db_prefix() . 'leads_contracts.contract_value as contract_value',
    db_prefix() . 'leads_contracts.dateend as dateend',
    db_prefix() . 'leads_contracts.addedfrom as addedfrom',
    db_prefix() . 'leads.id as leadid',
    '(SELECT GROUP_CONCAT(name SEPARATOR ",") FROM ' . db_prefix() . 'taggables JOIN ' . db_prefix() . 'tags ON ' . db_prefix() . 'taggables.tag_id = ' . db_prefix() . 'tags.id WHERE rel_id = ' . db_prefix() . 'leads_contracts.id and rel_type="lead_contract" ORDER by tag_order ASC LIMIT 1) as tags',
    ];
//over

$sIndexColumn = 'id';
$sTable       = db_prefix() . 'leads_contracts';

$join = [
    'LEFT JOIN ' . db_prefix() . 'leads ON ' . db_prefix() . 'leads.id = ' . db_prefix() . 'leads_contracts.lead',
    'LEFT JOIN ' . db_prefix() . 'staff ON ' . db_prefix() . 'staff.staffid = ' . db_prefix() . 'leads.assigned',
    'LEFT JOIN ' . db_prefix() . 'contracts_types ON ' . db_prefix() . 'contracts_types.id = ' . db_prefix() . 'leads_contracts.contract_type',
];

$custom_fields = get_table_custom_fields('leads_contracts');

foreach ($custom_fields as $key => $field) {
    $selectAs = (is_cf_date($field) ? 'date_picker_cvalue_' . $key : 'cvalue_' . $key);
    array_push($customFieldsColumns, $selectAs);
    array_push($aColumns, 'ctable_' . $key . '.value as ' . $selectAs);

    array_push($join, 'LEFT JOIN ' . db_prefix() . 'customfieldsvalues as ctable_' . $key . ' ON ' . db_prefix() . 'leads_contracts.id = ctable_' . $key . '.relid AND ctable_' . $key . '.fieldto="' . $field['fieldto'] . '" AND ctable_' . $key . '.fieldid=' . $field['id']);
}

$where  = [];
$filter = [];

array_push($where, "AND " . db_prefix() . "leads.subadmin_id =".get_subadmin_id());

if ($this->ci->input->get('leadid')) {
    array_push($where, 'AND ' . db_prefix() . 'leads_contracts.lead = ' . $this->ci->db->escape($this->ci->input->get('leadid')));
}


if ($this->ci->input->post('trash')) {
    array_push($filter, 'AND trash = 1');
}

if ($this->ci->input->post('expired')) {
    array_push($filter, 'AND dateend IS NOT NULL AND dateend <"' . date('Y-m-d') . '" and trash = 0');
}

if ($this->ci->input->post('contracts_types')) {
    $contracts_types_ids = [];
    foreach ($this->ci->input->post('contracts_types') as $key => $contracts_types) {
        array_push($contracts_types_ids,$contracts_types);
    }
    array_push($filter, 'AND '.db_prefix().'contracts_types.id IN (' . implode(',', $this->ci->db->escape($contracts_types_ids)) . ')');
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

if ($this->ci->input->post('customer_admin')) {
    array_push($where, 'AND ' . db_prefix() . 'leads.assigned = '.$this->ci->input->post('customer_admin').'');
}


if (!has_permission('contracts', '', 'view')) {
    array_push($where, 'AND ' . db_prefix() . 'leads_contracts.addedfrom=' . get_staff_user_id());
}

$aColumns = hooks()->apply_filters('contracts_table_sql_columns', $aColumns);

// Fix for big queries. Some hosting have max_join_limit
if (count($custom_fields) > 4) {
    @$this->ci->db->query('SET SQL_BIG_SELECTS=1');
}

// $sGroupBy = db_prefix() . 'leads_contracts.id ASC';

$result = data_tables_init($aColumns, $sIndexColumn, $sTable, $join, $where, [db_prefix() . 'leads_contracts.id', 'trash', 'lead', db_prefix() . 'leads_contracts.hash', 'marked_as_signed', 'project_id'],$sGroupBy);

$output  = $result['output'];
$rResult = $result['rResult'];

foreach ($rResult as $aRow) {

    $row = [];

    $row[] = '<div class="checkbox"><input type="checkbox" value="' . $aRow['id'] . '"><label></label></div>';
    $row[]    = '<a href="' . admin_url('leads/index/' . $aRow['leadid']) . '">' . $aRow['id'] . '</a>';


    $subjectOutput = '<a ' . $hrefAttr . '' . ($projectId ? ' target="_blank"' : '') . '>' . $aRow['subject'] . '</a>';

    $subjectOutput .= '<div class="row-options">';

    $hrefAttr = 'href="' . admin_url('leads/index/' . $aRow['leadid']) . '" onclick="init_lead(' . $aRow['leadid'] . ', \'contracts\');return false;" target="_blank"';

    $subjectOutput = '<a ' . $hrefAttr . '' . ($projectId ? ' target="_blank"' : '') . '>' . $aRow['subject'] . '</a>';

    $subjectOutput .= '<div class="row-options">';

    if (has_permission('contracts', '', 'edit')) {
        if ($fromPage == 'lead_contract') {
            $subjectOutput .= ' <a href="#" class="edit-contract" data-id="' . $aRow['id'] . '">' . _l('edit') . '</a>';
        }
    }
    
    
    

    $subjectOutput .= '</div>';

    $row[] = $subjectOutput;

    $nameRow = $aRow['company'];

    $row[] = $nameRow;

    $row[] = $aRow['type_name'];

    $row[] = $aRow['contract_value'];

    $row[] = _d($aRow['dateend']);

    $row[] = render_tags($aRow['tags']);

    $full_name = $aRow['assigned_firstname'] . ' ' . $aRow['assigned_lastname'];
    $row[] = $row[] = '<a data-toggle="tooltip" data-title="' . $full_name . '" href="' . admin_url('profile/' . $aRow['assigned']) . '">'.$full_name.'</a>';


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
