<?php
defined('BASEPATH') or exit('No direct script access allowed');

$aColumns = [
    db_prefix().'clients.userid as userid',
    db_prefix().'clients.company as client_company',
    'tblcontracts.subject as serial_no',
    'IF(tblcontracts.contract_type IN (10, 34), "Yes", "No") as tss_silver',
    'IF(tblcontracts.contract_type IN (11, 35), "Yes", "No") as tss_gold',
    'IF(tblcontracts.contract_type IN (12, 36), "Yes", "No") as tss_auditor',
    'IF(tblcontracts.contract_type = 15, "Yes", "No") as amc_silver_advance',
    'IF(tblcontracts.contract_type = 16, "Yes", "No") as amc_silver_basic',
    'IF(tblcontracts.contract_type = 17, "Yes", "No") as amc_silver_remote',
    'IF(tblcontracts.contract_type = 13, "Yes", "No") as amc_gold_baisc',
    'IF(tblcontracts.contract_type = 14, "Yes", "No") as amc_gold_remote',
    'cat.category as category'
];

$join = [
    'LEFT JOIN ' . db_prefix() . 'clients ON ' . db_prefix() . 'clients.userid = ' . db_prefix() . 'contracts.client',
    'LEFT JOIN ' . db_prefix() . 'contracts_types ON ' . db_prefix() . 'contracts_types.id = ' . db_prefix() . 'contracts.contract_type',
    "LEFT JOIN (
        SELECT c.client,
            CASE 
                WHEN MAX(CASE WHEN ct.name LIKE '%tss%' AND c.dateend >= CURDATE() THEN 1 ELSE 0 END) = 1
                 AND MAX(CASE WHEN ct.name LIKE '%amc%' AND c.dateend >= CURDATE() THEN 1 ELSE 0 END) = 1
                    THEN 'A'
                WHEN MAX(CASE WHEN ct.name LIKE '%tss%' AND c.dateend >= CURDATE() THEN 1 ELSE 0 END) = 1
                 OR  MAX(CASE WHEN ct.name LIKE '%amc%' AND c.dateend >= CURDATE() THEN 1 ELSE 0 END) = 1
                    THEN 'B'
                ELSE 'C'
            END AS category
        FROM ".db_prefix()."contracts c
        LEFT JOIN ".db_prefix()."contracts_types ct ON ct.id = c.contract_type
        GROUP BY c.client
    ) cat ON cat.client = tblcontracts.client"
];

$sIndexColumn = 'id';
$sTable       = db_prefix().'contracts';

$where = [];
$filter = [];

$customerAdmin = $this->ci->input->post('customer_admin');
if ($customerAdmin) {
    $join[] = 'LEFT JOIN ' . db_prefix() . 'customer_admins ON ' . db_prefix() . 'customer_admins.customer_id = ' . db_prefix() . 'contracts.client';
    $where[] = 'AND ' . db_prefix() . 'customer_admins.staff_id = ' . $customerAdmin;
}

$contracts_types = $this->ci->input->post('contracts_types');
if (!empty($contracts_types) && is_array($contracts_types)) {
    $escapedTypes = array_map(function ($type) {
        return "'" . $this->ci->db->escape_str($type) . "'";
    }, $contracts_types);
    $where[] = "AND " . db_prefix() . "contracts.contract_type IN (" . implode(',', $escapedTypes) . ")";
}

$customers = $this->ci->input->post('customers');
if (!empty($customers) && is_array($customers)) {
    $escapedTypes = array_map(function ($type) {
        return "'" . $this->ci->db->escape_str($type) . "'";
    }, $customers);
    $where[] = "AND " . db_prefix() . "clients.userid IN (" . implode(',', $escapedTypes) . ")";
}

$searchAs = [
    db_prefix() . 'clients.company',
];

// ✅ Needed for MAX() aggregate to work
$sGroupBy = '';

$result = data_tables_init($aColumns, $sIndexColumn, $sTable, $join, $where, [], $sGroupBy, $searchAs);

$output  = $result['output'];
$rResult = $result['rResult'];

$lastClientId = null;

foreach ($rResult as $aRow) {
    $row = [];
    $row[] = $aRow['userid'];

    // Show company only for the first serial number
    if ($lastClientId !== $aRow['userid']) {
        $companyName = $aRow['client_company'];
        $url = admin_url('clients/client/' . $aRow['userid']);

        $companyHtml = '<a href="' . $url . '" target="_blank">' . $companyName . '</a>';
        $companyHtml .= '<div class="row-options">';
        $companyHtml .= '<a href="' . $url . '" target="_blank">' . _l('view') . '</a>';
        $companyHtml .= '</div>';
        $row[] = $companyHtml;
    } else {
        $row[] = ''; // Empty for subsequent rows of the same company
    }

    $row[] = $aRow['serial_no'];
    $row[] = $aRow['tss_silver'];
    $row[] = $aRow['tss_gold'];
    $row[] = $aRow['tss_auditor'];
    $row[] = $aRow['amc_silver_basic'];
    $row[] = $aRow['amc_silver_advance'];
    $row[] = $aRow['amc_silver_remote'];
    $row[] = $aRow['amc_gold_baisc'];
    $row[] = $aRow['amc_gold_remote'];

    // ✅ Show category only on first row for client
    if ($lastClientId !== $aRow['userid']) {
        $row[] = $aRow['category'];
    } else {
        $row[] = '';
    }

    foreach ($customFieldsColumns as $customFieldColumn) {
        $row[] = (strpos($customFieldColumn, 'date_picker_') !== false ? _d($aRow[$customFieldColumn]) : $aRow[$customFieldColumn]);
    }

    $output['aaData'][] = $row;

    // ✅ Update after rendering row
    $lastClientId = $aRow['userid'];
}
