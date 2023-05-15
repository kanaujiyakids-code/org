<?php
defined('BASEPATH') or exit('No direct script access allowed');
$hasPermissionDelete = has_permission('customers', '', 'delete');
$aColumns = [
    db_prefix() . 'clients.userid as userid',
    db_prefix() . 'clients.company as company',
    db_prefix() . 'clients.city as city',

    // Last contact day values via subqueries
    '(SELECT MAX(call_end_time) 
        FROM ' . db_prefix() . 'call_logs 
        WHERE ' . db_prefix() . 'call_logs.clientid = ' . db_prefix() . 'clients.userid) as visit_last_contact_day',

    '(SELECT MAX(date) 
        FROM ' . db_prefix() . 'proposals 
        WHERE ' . db_prefix() . 'proposals.rel_id = ' . db_prefix() . 'clients.userid 
          AND ' . db_prefix() . 'proposals.rel_type = "customer") as proposal_last_contact_day',

    '(SELECT MAX(date) 
        FROM ' . db_prefix() . 'tickets 
        WHERE ' . db_prefix() . 'tickets.userid = ' . db_prefix() . 'clients.userid) as ticket_last_contact_day',

    '(SELECT MAX(date) 
        FROM ' . db_prefix() . 'reminders 
        WHERE ' . db_prefix() . 'reminders.rel_id = ' . db_prefix() . 'clients.userid 
          AND ' . db_prefix() . 'reminders.rel_type = "customer") as max_reminder_date',

    '(SELECT id 
        FROM ' . db_prefix() . 'contacts 
        WHERE ' . db_prefix() . 'contacts.userid = ' . db_prefix() . 'clients.userid 
          AND ' . db_prefix() . 'contacts.is_primary = 1 
        LIMIT 1) as contact_id',
];

// 🚀 No joins needed, everything handled by subqueries and filters
$join = [];

$sIndexColumn = 'userid';
$sTable       = db_prefix() . 'clients';

$where  = [];
$filter = [];
// 🔹 Filter by contract types
$contracts_types = $this->ci->input->post('contracts_types');
if (!empty($contracts_types) && is_array($contracts_types)) {
    $escapedTypes = array_map(function ($type) {
        return "'" . $this->ci->db->escape_str($type) . "'";
    }, $contracts_types);

    $where[] = 'AND EXISTS (
        SELECT 1 FROM ' . db_prefix() . 'contracts
        WHERE ' . db_prefix() . 'contracts.client = ' . db_prefix() . 'clients.userid
          AND ' . db_prefix() . 'contracts.contract_type IN (' . implode(',', $escapedTypes) . ')
    )';
}

// 🔹 Status filter (visit, proposal, reminder, ticket)
$status        = $this->ci->input->post('status');
$from          = $this->ci->input->post('period_from');
$to            = $this->ci->input->post('period_to');
$customerAdmin = $this->ci->input->post('customer_admin');


// array_push($where, 'AND ' . db_prefix() . 'proposals.rel_id = ' . db_prefix() . 'clients.userid');

if ($status == 'visit') {
    $where[] = 'AND EXISTS (
        SELECT 1 FROM ' . db_prefix() . 'call_logs
        WHERE ' . db_prefix() . 'call_logs.clientid = ' . db_prefix() . 'clients.userid
        AND ' . db_prefix() . 'call_logs.customer_type = "customer"'
        
        . (!empty($from) && !empty($to) 
            ? ' AND ' . db_prefix() . 'call_logs.call_start_time BETWEEN ' 
              . $this->ci->db->escape($from) . ' AND ' . $this->ci->db->escape($to) 
            : '')
        . (!empty($customerAdmin)
            ? ' AND ' . db_prefix() . 'call_logs.staffid = ' .$customerAdmin
            : '')
        . '
    )';
}

if ($status == 'proposal') {
    $where[] = 'AND EXISTS (
        SELECT 1 FROM ' . db_prefix() . 'proposals
        WHERE ' . db_prefix() . 'proposals.rel_id = ' . db_prefix() . 'clients.userid
          AND ' . db_prefix() . 'proposals.rel_type = "customer"'
        . (!empty($from) && !empty($to) 
            ? ' AND DATE(' . db_prefix() . 'proposals.datecreated) BETWEEN ' 
              . $this->ci->db->escape($from) . ' AND ' . $this->ci->db->escape($to) 
            : '')
        . (!empty($customerAdmin) 
            ? ' AND ' . db_prefix() . 'proposals.addedfrom = ' . (int)$customerAdmin 
            : '')
        . '
    )';
}


if ($status == 'reminder') {
    $where[] = 'AND EXISTS (
        SELECT 1 FROM ' . db_prefix() . 'reminders
        WHERE ' . db_prefix() . 'reminders.rel_id = ' . db_prefix() . 'clients.userid
          AND ' . db_prefix() . 'reminders.rel_type = "customer"'
        . (!empty($from) && !empty($to) 
            ? ' AND DATE(' . db_prefix() . 'reminders.date) BETWEEN ' 
              . $this->ci->db->escape($from) . ' AND ' . $this->ci->db->escape($to) 
            : '')
        . (!empty($customerAdmin) 
            ? ' AND ' . db_prefix() . 'reminders.creator = ' . (int)$customerAdmin 
            : '')
        . '
    )';
}


if ($status == 'ticket') {
    $where[] = 'AND EXISTS (
        SELECT 1 FROM ' . db_prefix() . 'tickets
        WHERE ' . db_prefix() . 'tickets.userid = ' . db_prefix() . 'clients.userid'
        . (!empty($from) && !empty($to) 
            ? ' AND DATE(' . db_prefix() . 'tickets.date) BETWEEN ' 
              . $this->ci->db->escape($from) . ' AND ' . $this->ci->db->escape($to) 
            : '')
        . (!empty($customerAdmin) 
            ? ' AND ' . db_prefix() . 'tickets.admin = ' . (int)$customerAdmin
            : '')
        . '
    )';
}

if ($status == 'engaged_customers') {
    $where[] = 'AND EXISTS (
        SELECT 1 FROM ' . db_prefix() . 'call_logs cl
        WHERE cl.clientid = ' . db_prefix() . 'clients.userid
          AND cl.customer_type = "customer"
        ' . (!empty($from) && !empty($to) 
            ? ' AND cl.call_start_time BETWEEN ' 
              . $this->ci->db->escape($from) . ' AND ' . $this->ci->db->escape($to) 
            : '') . '
        ' . (!empty($customerAdmin) 
            ? ' AND cl.staffid = ' . (int)$customerAdmin 
            : '') . '
    )
    AND EXISTS (
        SELECT 1 FROM ' . db_prefix() . 'proposals p
        WHERE p.rel_id = ' . db_prefix() . 'clients.userid
          AND p.rel_type = "customer"
        ' . (!empty($from) && !empty($to) 
            ? ' AND DATE(p.datecreated) BETWEEN ' 
              . $this->ci->db->escape($from) . ' AND ' . $this->ci->db->escape($to) 
            : '') . '
        ' . (!empty($customerAdmin) 
            ? ' AND p.addedfrom = ' . (int)$customerAdmin 
            : '') . '
    )
    AND EXISTS (
        SELECT 1 FROM ' . db_prefix() . 'reminders r
        WHERE r.rel_id = ' . db_prefix() . 'clients.userid
          AND r.rel_type = "customer"
        ' . (!empty($from) && !empty($to) 
            ? ' AND DATE(r.date) BETWEEN ' 
              . $this->ci->db->escape($from) . ' AND ' . $this->ci->db->escape($to) 
            : '') . '
        ' . (!empty($customerAdmin) 
            ? ' AND r.creator = ' . (int)$customerAdmin 
            : '') . '
    )
    AND EXISTS (
        SELECT 1 FROM ' . db_prefix() . 'tickets t
        WHERE t.userid = ' . db_prefix() . 'clients.userid
        ' . (!empty($from) && !empty($to) 
            ? ' AND DATE(t.date) BETWEEN ' 
              . $this->ci->db->escape($from) . ' AND ' . $this->ci->db->escape($to) 
            : '') . '
        ' . (!empty($customerAdmin) 
            ? ' AND t.admin = ' . (int)$customerAdmin 
            : '') . '
    )';
}


// 🔹 Searching
$searchAs = [
    db_prefix() . 'clients.company',
];

$sGroupBy = 'GROUP BY ' . db_prefix() . 'clients.userid';
$aColumns = array_values($aColumns);

$result = data_tables_init($aColumns, $sIndexColumn, $sTable, $join, $where, [], $sGroupBy, $searchAs);


$output  = $result['output'];
$rResult = $result['rResult'];

// 🔹 Helper: Show days ago
function getDaysAgoText(?string $dateString): string
{
    if (!$dateString) {
        return 'Not contacted yet';
    }

    $timezone = new DateTimeZone('Asia/Kolkata');
    $date     = new DateTime($dateString, $timezone);
    $now      = new DateTime('now', $timezone);

    $dateOnly = $date->format('Y-m-d');
    $nowOnly  = $now->format('Y-m-d');

    if ($dateOnly === $nowOnly) {
        return 'Today';
    }

    $yesterday = (clone $now)->modify('-1 day')->format('Y-m-d');
    if ($dateOnly === $yesterday) {
        return 'Yesterday';
    }

    $diff  = $now->diff($date);
    $days  = $diff->days;
    $months = floor($days / 30);
    $remainingDays = $days % 30;

    return $days <= 30 ? "$days days ago" : "$months months and $remainingDays days ago";
}

// 🔹 Build output rows
foreach ($rResult as $aRow) {
    $row = [];

    $row[] = $aRow['userid'];

    $company  = $aRow['company'];
    $isPerson = false;

    if ($company == '') {
        $company  = _l('no_company_view_profile');
        $isPerson = true;
    }

    $url = admin_url('clients/client/' . $aRow['userid']);

    if ($isPerson && isset($aRow['contact_id']) && $aRow['contact_id']) {
        $url .= '?contactid=' . $aRow['contact_id'];
    }

    $companyHtml = '<a href="' . $url . '" target="_blank">' . $company . '</a>';
    $companyHtml .= '<div class="row-options">';
    $companyHtml .= '<a href="' . $url . '" target="_blank">' . _l('view') . '</a>';

    if (!$isPerson) {
        $companyHtml .= ' | <a href="' . admin_url('clients/client/' . $aRow['userid'] . '?group=contacts') . '" target="_blank">' . _l('customer_contacts') . '</a>';
    }

    if ($hasPermissionDelete) {
        $companyHtml .= ' | <a href="' . admin_url('clients/delete/' . $aRow['userid']) . '" class="text-danger _delete" target="_blank">' . _l('delete') . '</a>';
    }

    $companyHtml .= '</div>';
    $row[] = $companyHtml;

    $row[] = $aRow['city'] ?? '';

    switch ($status) {
        case 'proposal':
            $row[] = getDaysAgoText($aRow['proposal_last_contact_day'] ?? null);
            break;
        case 'ticket':
            $row[] = getDaysAgoText($aRow['ticket_last_contact_day'] ?? null);
            break;
        case 'reminder':
            $row[] = getDaysAgoText($aRow['max_reminder_date'] ?? null);
            break;
        default:
            $row[] = getDaysAgoText($aRow['visit_last_contact_day'] ?? null);
            break;
    }

    foreach ($customFieldsColumns as $customFieldColumn) {
        $row[] = isset($aRow[$customFieldColumn])
            ? (strpos($customFieldColumn, 'date_picker_') !== false
                ? _d($aRow[$customFieldColumn])
                : $aRow[$customFieldColumn])
            : '';
    }

    $output['aaData'][] = $row;
}