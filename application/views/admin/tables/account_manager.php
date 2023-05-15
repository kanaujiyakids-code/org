<?php
defined('BASEPATH') or exit('No direct script access allowed');

$aColumns = [
    db_prefix() . 'staff.staffid',
    db_prefix() . 'staff.firstname as firstname',
    db_prefix() . 'staff.lastname as lastname',
    'COUNT(DISTINCT ' . db_prefix() . 'customer_admins.customer_id) as total_customers',
    'COUNT(DISTINCT ' . db_prefix() . 'contracts.subject) as serial_no',
    'COUNT(DISTINCT CASE WHEN ' . db_prefix() . 'contracts.dateend >= CURDATE() AND ' . db_prefix() . 'contracts_types.name LIKE "%AMC%" THEN ' . db_prefix() . 'contracts.id END) AS amc_total_active_contracts',
    'COUNT(DISTINCT CASE WHEN ' . db_prefix() . 'contracts.dateend < CURDATE() AND ' . db_prefix() . 'contracts_types.name LIKE "%AMC%" THEN ' . db_prefix() . 'contracts.id END) AS amc_total_inactive_contracts',
    'COUNT(DISTINCT CASE WHEN ' . db_prefix() . 'contracts.dateend >= CURDATE() AND ' . db_prefix() . 'contracts_types.name LIKE "%TSS%" AND ' . db_prefix() . 'contracts_types.name NOT IN ("OTP TSS S", "OTP TSS G")  THEN ' . db_prefix() . 'contracts.id END) AS tss_total_active_contracts',
    'COUNT(DISTINCT CASE WHEN ' . db_prefix() . 'contracts.dateend < CURDATE() AND ' . db_prefix() . 'contracts_types.name LIKE "%TSS%" AND ' . db_prefix() . 'contracts_types.name NOT IN ("OTP TSS S", "OTP TSS G")  THEN ' . db_prefix() . 'contracts.id END) AS tss_total_inactive_contracts',
    'COUNT(DISTINCT CASE 
    WHEN ' . db_prefix() . 'contracts.dateend >= CURDATE() 
         AND ' . db_prefix() . 'contracts_types.name LIKE "%OTP%" 
    THEN ' . db_prefix() . 'contracts.id 
    END) AS otp_total_active_contracts',
    'COUNT(DISTINCT CASE 
        WHEN ' . db_prefix() . 'contracts.dateend < CURDATE() 
            AND ' . db_prefix() . 'contracts_types.name LIKE "%OTP%" 
        THEN ' . db_prefix() . 'contracts.id 
    END) AS otp_total_inactive_contracts'
];

if (!empty($params['from_date']) && !empty($params['to_date'])) {
    $from_date = $params['from_date'];
    $to_date = $params['to_date'];

    $aColumns[] = "COUNT(DISTINCT CASE 
        WHEN " . db_prefix() . "leads.status = 1 
             AND " . db_prefix() . "leads.date_converted BETWEEN '" . $from_date . "' AND '" . $to_date . "' 
        THEN " . db_prefix() . "leads.id 
    END) as new_customers";
} else {
    $aColumns[] = 'COUNT(DISTINCT CASE WHEN ' . db_prefix() . 'leads.status = 1 THEN ' . db_prefix() . 'leads.id END) as new_customers';
}

$join = [
    'LEFT JOIN ' . db_prefix() . 'customer_admins ON ' . db_prefix() . 'staff.staffid = ' . db_prefix() . 'customer_admins.staff_id',
    'LEFT JOIN ' . db_prefix() . 'leads ON ' . db_prefix() . 'leads.assigned = ' . db_prefix() . 'staff.staffid',
    'LEFT JOIN ' . db_prefix() . 'clients ON ' . db_prefix() . 'clients.userid = ' . db_prefix() . 'customer_admins.customer_id',
    'LEFT JOIN ' . db_prefix() . 'contracts ON ' . db_prefix() . 'customer_admins.customer_id = ' . db_prefix() . 'contracts.client',
    'LEFT JOIN ' . db_prefix() . 'contracts_types ON ' . db_prefix() . 'contracts.contract_type = ' . db_prefix() . 'contracts_types.id',
];

$sIndexColumn = 'staffid';
$sTable       = db_prefix() . 'staff';

$where = [];
$filter = [];

array_push($where, "AND " . db_prefix() . "staff.accounts_manager != 'no'");


$sGroupBy = 'GROUP BY ' . db_prefix() . 'staff.staffid HAVING COUNT(DISTINCT ' . db_prefix() . 'customer_admins.customer_id) > 0';


$result = data_tables_init($aColumns, $sIndexColumn, $sTable, $join, $where, [], $sGroupBy);

$output  = $result['output'];
$rResult = $result['rResult'];

$total_customers = 0;
$new_customers = 0;
$serial_no = 0;
$amc_active = 0;
$amc_inactive = 0;
$tss_active = 0;
$tss_inactive = 0;
$otp_active = 0;
$otp_inactive = 0;

foreach ($rResult as $aRow) {
    $row = [];

    $row[] = '<a href="">' .$aRow[db_prefix() . 'staff.staffid']. '</a>';
    $row[] = '<a href="' . admin_url('staff/member/' . $aRow[db_prefix() . 'staff.staffid']) . '">' . $aRow['firstname'] . " " . $aRow['lastname'] . '</a>';

    $row[] = '<a href="' . admin_url('clients?staffid=' . $aRow[db_prefix() . 'staff.staffid']) . '" target="_blank">' . $aRow['total_customers'] . '</a>';

    
    if (!empty($params['from_date']) && !empty($params['to_date'])) {
        $from_date = $params['from_date'];
        $to_date = $params['to_date'];
        $row[] = "<a href='acc_managers_leads?staffid=" . $aRow[db_prefix() . 'staff.staffid'] . "&from_date=" . $from_date . "&to_date=" . $to_date . "' target='_blank'>" . $aRow['new_customers'] . "</a>";
    } else {
        $row[] = '<a href="' . admin_url('reports/acc_managers_leads?staffid=' . $aRow[db_prefix() . 'staff.staffid']) . '" target="_blank">' . $aRow['new_customers'] . '</a>';
    }

    $row[] = "<a href='accounts_managers_details?type=serial_no&staffid=".$aRow[db_prefix() . 'staff.staffid']."' target='_blank'>".$aRow['serial_no']."</a>";    
    $row[] = "<a href='accounts_managers_details?type=amc_active&staffid=".$aRow[db_prefix() . 'staff.staffid']."' target='_blank'>".
    $aRow['amc_total_active_contracts']."</a>".
    "&nbsp;&nbsp;(" .
    ($aRow['serial_no'] > 0 ? round(($aRow['amc_total_active_contracts'] / $aRow['serial_no']) * 100) : '0') . "%)";

    $row[] = "<a href='accounts_managers_details?type=amc_inactive&staffid=".$aRow[db_prefix() . 'staff.staffid']."' target='_blank'>".
        $aRow['amc_total_inactive_contracts']."</a>".
        "&nbsp;&nbsp;(" .
        ($aRow['serial_no'] > 0 ? round(($aRow['amc_total_inactive_contracts'] / $aRow['serial_no']) * 100) : '0') . "%)";

    $row[] = "<a href='accounts_managers_details?type=tss_active&staffid=".$aRow[db_prefix() . 'staff.staffid']."' target='_blank'>".
        $aRow['tss_total_active_contracts']."</a>".
        "&nbsp;&nbsp;(" .
        ($aRow['serial_no'] > 0 ? round(($aRow['tss_total_active_contracts'] / $aRow['serial_no']) * 100) : '0') . "%)";

    $row[] = "<a href='accounts_managers_details?type=tss_inactive&staffid=".$aRow[db_prefix() . 'staff.staffid']."' target='_blank'>".
        $aRow['tss_total_inactive_contracts']."</a>".
        "&nbsp;&nbsp;(" .
        ($aRow['serial_no'] > 0 ? round(($aRow['tss_total_inactive_contracts'] / $aRow['serial_no']) * 100) : '0') . "%)";


    $row[] = "<a href='accounts_managers_details?type=otp_active&staffid=".$aRow[db_prefix() . 'staff.staffid']."' target='_blank'>".$aRow['otp_total_active_contracts']."</a>";
    $row[] = "<a href='accounts_managers_details?type=otp_inactive&staffid=".$aRow[db_prefix() . 'staff.staffid']."' target='_blank'>".$aRow['otp_total_inactive_contracts']."</a>";

    // Summing up the values for the total row
    $total_customers += $aRow['total_customers'];
    $new_customers += $aRow['new_customers'];
    $serial_no += $aRow['serial_no'];
    $amc_active += $aRow['amc_total_active_contracts'];
    $amc_inactive += $aRow['amc_total_inactive_contracts'];
    $tss_active += $aRow['tss_total_active_contracts'];
    $tss_inactive += $aRow['tss_total_inactive_contracts'];
    $otp_active += $aRow['otp_total_active_contracts'];
    $otp_inactive += $aRow['otp_total_inactive_contracts'];

    // Custom fields add values
    foreach ($customFieldsColumns as $customFieldColumn) {
        $row[] = (strpos($customFieldColumn, 'date_picker_') !== false ? _d($aRow[$customFieldColumn]) : $aRow[$customFieldColumn]);
    }

    $row['DT_RowClass'] = 'has-row-options';
    $output['aaData'][] = $row;
}

// Add total row at the end
$totalRow = [];
$totalRow[] = '<strong>Total</strong>'; // First column
$totalRow[] = ''; // Empty for name column
$totalRow[] = '<strong>'.$total_customers.'</strong>';
$totalRow[] = '<strong>'.$new_customers.'</strong>';
$totalRow[] = '<strong>'.$serial_no.'</strong>';
$totalRow[] = '<strong>'.$amc_active.'</strong>';
$totalRow[] = '<strong>'.$amc_inactive.'</strong>';
$totalRow[] = '<strong>'.$tss_active.'</strong>';
$totalRow[] = '<strong>'.$tss_inactive.'</strong>';
$totalRow[] = '<strong>'.$otp_active.'</strong>';
$totalRow[] = '<strong>'.$otp_inactive.'</strong>';

$totalRow['DT_RowClass'] = 'total-row';
$output['aaData'][] = $totalRow;

