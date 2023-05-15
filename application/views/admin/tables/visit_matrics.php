<?php
defined('BASEPATH') or exit('No direct script access allowed');

$aColumns = [
    db_prefix() . 'clients.userid as userid',
    db_prefix() . 'clients.company as company',
    db_prefix() . 'clients.city as city',

    '(SELECT MAX(call_end_time) FROM ' . db_prefix() . 'call_logs WHERE ' . db_prefix() . 'call_logs.clientid = ' . db_prefix() . 'clients.userid) as visit_last_contact_day',

    '(SELECT MAX(date) FROM ' . db_prefix() . 'proposals WHERE ' . db_prefix() . 'proposals.rel_id = ' . db_prefix() . 'clients.userid AND ' . db_prefix() . 'proposals.rel_type = "customer") as proposal_last_contact_day',

    '(SELECT MAX(date) FROM ' . db_prefix() . 'tickets WHERE ' . db_prefix() . 'tickets.userid = ' . db_prefix() . 'clients.userid) as ticket_last_contact_day',

    '(SELECT MAX(date) FROM ' . db_prefix() . 'reminders WHERE ' . db_prefix() . 'reminders.rel_id = ' . db_prefix() . 'clients.userid AND ' . db_prefix() . 'reminders.rel_type = "customer") as max_reminder_date',

    '(SELECT id FROM ' . db_prefix() . 'contacts WHERE ' . db_prefix() . 'contacts.userid = ' . db_prefix() . 'clients.userid AND ' . db_prefix() . 'contacts.is_primary = 1 LIMIT 1) as contact_id',
];

$sIndexColumn = 'userid';
$sTable       = db_prefix() . 'clients';

$join = [
    'LEFT JOIN ' . db_prefix() . 'call_logs ON ' . db_prefix() . 'call_logs.clientid = ' . db_prefix() . 'clients.userid',
    'LEFT JOIN ' . db_prefix() . 'customer_admins ON ' . db_prefix() . 'customer_admins.customer_id = ' . db_prefix() . 'clients.userid',
    'LEFT JOIN ' . db_prefix() . 'staff ON ' . db_prefix() . 'staff.staffid = ' . db_prefix() . 'customer_admins.staff_id',
    'LEFT JOIN ' . db_prefix() . 'contracts ON ' . db_prefix() . 'contracts.client = ' . db_prefix() . 'clients.userid',
    'LEFT JOIN ' . db_prefix() . 'contracts_types ON ' . db_prefix() . 'contracts_types.id = ' . db_prefix() . 'contracts.contract_type',
];

$where  = [];
$filter = [];

$selected_staff_id = $this->ci->input->post('current_user');
$from_date = $this->ci->input->post('from_date');
$to_date = $this->ci->input->post('to_date');
$status = $this->ci->input->post('visit_status');

if($selected_staff_id){

    $selected_staff_id = $this->ci->input->post('current_user');
    $logged_in_staff_id = get_staff_user_id();
    if (!$selected_staff_id) {
        $selected_staff_id = $logged_in_staff_id;
    }
    if (!is_admin($logged_in_staff_id) || $selected_staff_id != $logged_in_staff_id) {
        array_push($where, "AND " . db_prefix() . "staff.staffid = ".$selected_staff_id."");
    }
}
// array_push($where, "AND " . db_prefix() . "staff.staffid = 9");
array_push($where, "AND " . db_prefix() . "contracts_types.name LIKE '%amc%'");
array_push($where, "AND CURDATE() BETWEEN " . db_prefix() . "contracts.datestart AND " . db_prefix() . "contracts.dateend");

if ($from_date && $to_date) {
    array_push($where,"AND " . db_prefix() . "call_logs.dateadded BETWEEN '" . $from_date . "' AND '" . $to_date . "'");
}

if ($status == 'Visited') {
    // Clients who have call logs (visited)
    array_push($where, "AND " . db_prefix() . "call_logs.clientid IS NOT NULL");
} elseif ($status == 'Pending') {
    // Clients who have no call logs (not visited yet)
    array_push($where, "AND " . db_prefix() . "call_logs.clientid IS NULL");
}


$searchAs = [
    db_prefix() . 'clients.company',
];

$sGroupBy = 'GROUP BY ' . db_prefix() . 'clients.userid';
$result   = data_tables_init($aColumns, $sIndexColumn, $sTable, $join, $where, [], $sGroupBy, $searchAs);

$output  = $result['output'];
$rResult = $result['rResult'];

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

    $row[] = $aRow['city'];

    switch ($status) {
        case 'proposal':
            $row[] = getDaysAgoText($aRow['proposal_last_contact_day']);
            break;
        case 'ticket':
            $row[] = getDaysAgoText($aRow['ticket_last_contact_day']);
            break;
        case 'reminder':
            $row[] = getDaysAgoText($aRow['max_reminder_date']);
            break;
        default:
            $row[] = getDaysAgoText($aRow['visit_last_contact_day']);
            break;
    }

    foreach ($customFieldsColumns as $customFieldColumn) {
        $row[] = (strpos($customFieldColumn, 'date_picker_') !== false ? _d($aRow[$customFieldColumn]) : $aRow[$customFieldColumn]);
    }

    $output['aaData'][] = $row;
}
