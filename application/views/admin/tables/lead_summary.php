<?php
defined('BASEPATH') or exit('No direct script access allowed');

$current_year = date("Y");
$current_month = date("m");

if ($current_month >= 4) {
    $default_financial_year = $current_year;
} else {
    $default_financial_year = $current_year - 1;
}

$selected_year = isset($_GET['year']) ? (int)$_GET['year'] : $default_financial_year;

$start_date = $selected_year . "-04-01";
$end_date = ($selected_year + 1) . "-03-31";
$months = [];
for ($i = 4; $i <= 12; $i++) {
    $months[] = $i;
}
for ($i = 1; $i <= 3; $i++) {
    $months[] = $i;
}

$aColumns = [
    db_prefix() . 'leads.id',
    db_prefix() . 'leads.source as source_id',
    db_prefix() . 'leads_sources.name as source_name',
    'COUNT(CASE WHEN ' . db_prefix() . 'leads.dateadded BETWEEN "' . $start_date . '" AND "' . $end_date . '" THEN ' . db_prefix() . 'leads.id END) AS total_leads',
    'COUNT(CASE WHEN ' . db_prefix() . 'leads.status = 1 AND ' . db_prefix() . 'leads.dateadded BETWEEN "' . $start_date . '" AND "' . $end_date . '" THEN ' . db_prefix() . 'leads.id END) AS converted_leads',
    'COUNT(CASE WHEN (' . db_prefix() . 'leads.status = 2 OR ' . db_prefix() . 'leads.status = 4 )
        AND ' . db_prefix() . 'leads.dateadded BETWEEN "' . $start_date . '" AND "' . $end_date . '" THEN ' . db_prefix() . 'leads.id END) AS open_leads',
    'COUNT(CASE WHEN ' . db_prefix() . 'leads.lost = 1 AND ' . db_prefix() . 'leads.dateadded BETWEEN "' . $start_date . '" AND "' . $end_date . '" THEN ' . db_prefix() . 'leads.id END) AS lost_leads',
    'COUNT(CASE WHEN ' . db_prefix() . 'leads.junk = 1 AND ' . db_prefix() . 'leads.dateadded BETWEEN "' . $start_date . '" AND "' . $end_date . '" THEN ' . db_prefix() . 'leads.id END) AS junk_leads',
];


foreach ($months as $month) {
    $aColumns[] = 'COUNT(CASE WHEN MONTH(' . db_prefix() . 'leads.dateadded) = ' . $month . ' 
AND ' . db_prefix() . 'leads.dateadded BETWEEN "' . $start_date . '" AND "' . $end_date . '" 
THEN ' . db_prefix() . 'leads.id END) AS month_' . $month . '_total_leads';

    $aColumns[] = 'COUNT(CASE WHEN MONTH(' . db_prefix() . 'leads.dateadded) = ' . $month . ' 
AND ' . db_prefix() . 'leads.dateadded BETWEEN "' . $start_date . '" AND "' . $end_date . '" 
AND ' . db_prefix() . 'leads.status = 1 THEN ' . db_prefix() . 'leads.id END) AS month_' . $month . '_converted_leads';

    $aColumns[] = 'COUNT(CASE WHEN MONTH(' . db_prefix() . 'leads.dateadded) = ' . $month . ' 
AND ' . db_prefix() . 'leads.dateadded BETWEEN "' . $start_date . '" AND "' . $end_date . '" 
AND (' . db_prefix() . 'leads.status = 2 OR ' . db_prefix() . 'leads.status = 4 ) 
THEN ' . db_prefix() . 'leads.id END) AS month_' . $month . '_open_leads';

    $aColumns[] = 'COUNT(CASE WHEN MONTH(' . db_prefix() . 'leads.dateadded) = ' . $month . ' 
AND ' . db_prefix() . 'leads.dateadded BETWEEN "' . $start_date . '" AND "' . $end_date . '" 
AND ' . db_prefix() . 'leads.lost = 1 THEN ' . db_prefix() . 'leads.id END) AS month_' . $month . '_lost_leads';


$aColumns[] = 'COUNT(CASE WHEN MONTH(' . db_prefix() . 'leads.dateadded) = ' . $month . ' 
AND ' . db_prefix() . 'leads.dateadded BETWEEN "' . $start_date . '" AND "' . $end_date . '" 
AND ' . db_prefix() . 'leads.junk = 1 THEN ' . db_prefix() . 'leads.id END) AS month_' . $month . '_junk_leads';
}

$sIndexColumn = 'id';
$sTable = db_prefix() . 'leads';
$join = [
    'LEFT JOIN ' . db_prefix() . 'leads_sources ON ' . db_prefix() . 'leads_sources.id = ' . db_prefix() . 'leads.source',
];

$where = [];

array_push($where, "AND " . db_prefix() . "leads.subadmin_id =".get_subadmin_id());

if($_GET['admin_id']){
    array_push($where, "AND " . db_prefix() . "leads.assigned = ".$_GET['admin_id']);
}

$sGroupBy = 'GROUP BY ' . db_prefix() . 'leads_sources.name';

$result = data_tables_init($aColumns, $sIndexColumn, $sTable, $join, $where, [], $sGroupBy);
$output = $result['output'];
$rResult = $result['rResult'];

// Initialize total variables for overall totals
$total_total_leads = 0;
$total_converted_leads = 0;
$total_open_leads = 0;
$total_lost_leads = 0;
$total_junk_leads = 0;

// Initialize monthly totals
$monthly_totals = [];
foreach ($months as $month) {
    $monthly_totals['month_' . $month . '_total_leads'] = 0;
    $monthly_totals['month_' . $month . '_converted_leads'] = 0;
    $monthly_totals['month_' . $month . '_open_leads'] = 0;
    $monthly_totals['month_' . $month . '_lost_leads'] = 0;
    $monthly_totals['month_' . $month . '_junk_leads'] = 0;
}

foreach ($rResult as $aRow) {
    $row = [];
    $row[] = $aRow['source_name'];
    $row[] = '<a href="lead_summarymw?source='.$aRow['source_id'].'&year='.$selected_year.($admin_id ? '&admin_id='.$admin_id : '').'" target="_blank">'.$aRow['total_leads'].'</a>';
    $row[] = '<a href="lead_summarymw?status=1&source='.$aRow['source_id'].'&year='.$selected_year.($admin_id ? '&admin_id='.$admin_id : '').'" target="_blank">'.$aRow['converted_leads'].'</a>';
    $row[] = '<a href="lead_summarymw?status=2&source='.$aRow['source_id'].'&year='.$selected_year.($admin_id ? '&admin_id='.$admin_id : '').'" target="_blank">'.$aRow['open_leads'].'</a>';
    $row[] = '<a href="lead_summarymw?lost=1&source='.$aRow['source_id'].'&year='.$selected_year.($admin_id ? '&admin_id='.$admin_id : '').'" target="_blank">'.$aRow['lost_leads'].'</a>';
    $row[] = '<a href="lead_summarymw?junk=1&source='.$aRow['source_id'].'&year='.$selected_year.($admin_id ? '&admin_id='.$admin_id : '').'" target="_blank">'.$aRow['junk_leads'].'</a>';

    foreach ($months as $month) {
        $total_leads = 'month_' . $month . '_total_leads';
        $converted_leads = 'month_' . $month . '_converted_leads';
        $open_leads = 'month_' . $month . '_open_leads';
        $lost_leads = 'month_' . $month . '_lost_leads';
        $junk_leads = 'month_' . $month . '_junk_leads';
        $row[] = '<a href="lead_summarymw?source='.$aRow['source_id'].'&month='.$month.'&year='.$selected_year.($admin_id ? '&admin_id='.$admin_id : '').'" target="_blank">'.$aRow[$total_leads].'</a>';
        $row[] = '<a href="lead_summarymw?status=1&source='.$aRow['source_id'].'&month='.$month.'&year='.$selected_year.($admin_id ? '&admin_id='.$admin_id : '').'" target="_blank">'.$aRow[$converted_leads].'</a>';
        $row[] = '<a href="lead_summarymw?status=2&source='.$aRow['source_id'].'&month='.$month.'&year='.$selected_year.($admin_id ? '&admin_id='.$admin_id : '').'" target="_blank">'.$aRow[$open_leads].'</a>';
        $row[] = '<a href="lead_summarymw?lost=1&source='.$aRow['source_id'].'&month='.$month.'&year='.$selected_year.($admin_id ? '&admin_id='.$admin_id : '').'" target="_blank">'.$aRow[$lost_leads].'</a>';
        $row[] = '<a href="lead_summarymw?junk=1&source='.$aRow['source_id'].'&month='.$month.'&year='.$selected_year.($admin_id ? '&admin_id='.$admin_id : '').'" target="_blank">'.$aRow[$junk_leads].'</a>';

        // Add monthly totals
        $monthly_totals['month_' . $month . '_total_leads'] += $aRow[$total_leads];
        $monthly_totals['month_' . $month . '_converted_leads'] += $aRow[$converted_leads];
        $monthly_totals['month_' . $month . '_open_leads'] += $aRow[$open_leads];
        $monthly_totals['month_' . $month . '_lost_leads'] += $aRow[$lost_leads];
        $monthly_totals['month_' . $month . '_junk_leads'] += $aRow[$junk_leads];
    }

    // Add to total sums
    $total_total_leads += $aRow['total_leads'];
    $total_converted_leads += $aRow['converted_leads'];
    $total_open_leads += $aRow['open_leads'];
    $total_lost_leads += $aRow['lost_leads'];
    $total_junk_leads += $aRow['junk_leads'];

    $output['aaData'][] = $row;
}

// Add the Total row
// Add the Total row with links
$totalRow = [];
$totalRow[] = 'Total';
$totalRow[] = '<a href="lead_summarymw?year='.$selected_year.($admin_id ? '&admin_id='.$admin_id : '').'" target="_blank">'.$total_total_leads.'</a>';
$totalRow[] = '<a href="lead_summarymw?status=1&year='.$selected_year.($admin_id ? '&admin_id='.$admin_id : '').'" target="_blank">'.$total_converted_leads.'</a>';
$totalRow[] = '<a href="lead_summarymw?status=2&year='.$selected_year.($admin_id ? '&admin_id='.$admin_id : '').'" target="_blank">'.$total_open_leads.'</a>';
$totalRow[] = '<a href="lead_summarymw?lost=1&year='.$selected_year.($admin_id ? '&admin_id='.$admin_id : '').'" target="_blank">'.$total_lost_leads.'</a>';
$totalRow[] = '<a href="lead_summarymw?junk=1&year='.$selected_year.($admin_id ? '&admin_id='.$admin_id : '').'" target="_blank">'.$total_junk_leads.'</a>';

foreach ($months as $month) {
    $totalRow[] = '<a href="lead_summarymw?month='.$month.'&year='.$selected_year.($admin_id ? '&admin_id='.$admin_id : '').'" target="_blank">'.$monthly_totals['month_' . $month . '_total_leads'].'</a>';
    $totalRow[] = '<a href="lead_summarymw?status=1&month='.$month.'&year='.$selected_year.($admin_id ? '&admin_id='.$admin_id : '').'" target="_blank">'.$monthly_totals['month_' . $month . '_converted_leads'].'</a>';
    $totalRow[] = '<a href="lead_summarymw?status=2&month='.$month.'&year='.$selected_year.($admin_id ? '&admin_id='.$admin_id : '').'" target="_blank">'.$monthly_totals['month_' . $month . '_open_leads'].'</a>';
    $totalRow[] = '<a href="lead_summarymw?lost=1&month='.$month.'&year='.$selected_year.($admin_id ? '&admin_id='.$admin_id : '').'" target="_blank">'.$monthly_totals['month_' . $month . '_lost_leads'].'</a>';
    $totalRow[] = '<a href="lead_summarymw?junk=1&month='.$month.'&year='.$selected_year.($admin_id ? '&admin_id='.$admin_id : '').'" target="_blank">'.$monthly_totals['month_' . $month . '_junk_leads'].'</a>';
}

$output['aaData'][] = $totalRow;

