<?php
defined('BASEPATH') or exit('No direct script access allowed');
$aColumns = [
    'CASE ' . db_prefix() . 'reminders.rel_type
        WHEN \'customer\' THEN ' . db_prefix() . 'clients.company
        WHEN \'lead\' THEN ' . db_prefix() . 'leads.name
        WHEN \'estimate\' THEN ' . db_prefix() . 'estimates.id
        WHEN \'invoice\' THEN ' . db_prefix() . 'invoices.id
        WHEN \'proposal\' THEN ' . db_prefix() . 'proposals.subject
        WHEN \'expense\' THEN ' . db_prefix() . 'expenses.id
        WHEN \'credit_note\' THEN ' . db_prefix() . 'creditnotes.id
        WHEN \'ticket\' THEN ' . db_prefix() . 'tickets.subject
        WHEN \'task\' THEN ' . db_prefix() . 'tasks.name
        ELSE ' . db_prefix() . 'reminders.rel_type END as rel_type_name',
    db_prefix() . 'reminders.description as description',
    db_prefix() . 'reminders.date as date',
    db_prefix() . 'reminders.status as status',
    db_prefix() . 'reminders.staff as staff',
    db_prefix() . 'reminders.rel_type as rel_type',
    db_prefix() . 'reminders.rel_id as rel_id',
    db_prefix() . 'reminders.datecreated as datecreated',
    'CONCAT(firstname, " ", lastname) as full_name',
    'isnotified',
    'CASE WHEN '.db_prefix().'proposals.rel_type = "lead" AND '.db_prefix().'reminders.rel_type="proposal"
        then (select name from '.db_prefix().'leads WHERE '.db_prefix().'leads.id = '.db_prefix().'proposals.rel_id) 
    WHEN '.db_prefix().'proposals.rel_type = "customer" AND '.db_prefix().'reminders.rel_type="proposal"
        then (select company from '.db_prefix().'clients WHERE '.db_prefix().'clients.userid = '.db_prefix().'proposals.rel_id)
    WHEN '.db_prefix().'reminders.rel_type="invoice"
        then (select company from '.db_prefix().'clients WHERE '.db_prefix().'clients.userid = '.db_prefix().'invoices.clientid)
   ELSE 
        " - "
    END as new_name',
    db_prefix() . 'proposals.subject as proposal_subject',
    '(SELECT CONCAT(s.firstname, " ", s.lastname) FROM '.db_prefix().'staff s WHERE s.staffid = '.db_prefix().'reminders.creator) as creator_name'
];


$sIndexColumn = 'id';

$sTable = db_prefix() . 'reminders';
$where  = [];

$current_user = $this->ci->input->post('current_user');

if ($current_user) {
    if (!is_admin($current_user)) {
        array_push($where, 'AND (' . db_prefix() . 'reminders.staff = ' . $current_user . ' OR ' . db_prefix() . 'reminders.creator = ' . $current_user . ') AND ' . db_prefix() . 'reminders.isattend=0');
    }
    array_push($where, 'AND ' . db_prefix() . 'reminders.rel_type = "lead" AND ' . db_prefix() . 'reminders.isattend=0');
}


array_push($where, " AND ".db_prefix()."reminders.subadmin_id = ".get_subadmin_id()." ");
array_push($where, 'AND (DATE(' . db_prefix() . 'reminders.date) > "2025-01-01") AND ' . db_prefix() . 'reminders.isattend=0');
array_push($where, 'AND ' . db_prefix() . 'reminders.status = "Pending" AND ' . db_prefix() . 'reminders.isattend=0');
array_push($where,' AND '.db_prefix().'reminders.id NOT IN(SELECT '.db_prefix().'reminders.id FROM '.db_prefix().'reminders LEFT JOIN '.db_prefix().'leads ON '.db_prefix().'leads.id = '.db_prefix().'reminders.rel_id AND '.db_prefix().'reminders.rel_type = "lead" WHERE  '.db_prefix().'leads.status = 0) AND ' . db_prefix() . 'reminders.isattend=0');


$join = [
    'JOIN ' . db_prefix() . 'staff ON ' . db_prefix() . 'staff.staffid = ' . db_prefix() . 'reminders.staff',
    'LEFT JOIN ' . db_prefix() . 'clients ON ' . db_prefix() . 'clients.userid = ' . db_prefix() . 'reminders.rel_id AND ' . db_prefix() . 'reminders.rel_type="customer"',
    'LEFT JOIN ' . db_prefix() . 'leads ON ' . db_prefix() . 'leads.id = ' . db_prefix() . 'reminders.rel_id AND ' . db_prefix() . 'reminders.rel_type="lead" ',
    'LEFT JOIN ' . db_prefix() . 'estimates ON ' . db_prefix() . 'estimates.id = ' . db_prefix() . 'reminders.rel_id AND ' . db_prefix() . 'reminders.rel_type="estimate"',
    'LEFT JOIN ' . db_prefix() . 'invoices ON ' . db_prefix() . 'invoices.id = ' . db_prefix() . 'reminders.rel_id AND ' . db_prefix() . 'reminders.rel_type="invoice"',
    'LEFT JOIN ' . db_prefix() . 'proposals ON ' . db_prefix() . 'proposals.id = ' . db_prefix() . 'reminders.rel_id AND ' . db_prefix() . 'reminders.rel_type="proposal"',
    'LEFT JOIN ' . db_prefix() . 'expenses ON ' . db_prefix() . 'expenses.id = ' . db_prefix() . 'reminders.rel_id AND ' . db_prefix() . 'reminders.rel_type="expense"',
    'LEFT JOIN ' . db_prefix() . 'creditnotes ON ' . db_prefix() . 'creditnotes.id = ' . db_prefix() . 'reminders.rel_id AND ' . db_prefix() . 'reminders.rel_type="credit_note"',
    'LEFT JOIN ' . db_prefix() . 'tickets ON ' . db_prefix() . 'tickets.ticketid = ' . db_prefix() . 'reminders.rel_id AND ' . db_prefix() . 'reminders.rel_type="ticket"',
    'LEFT JOIN ' . db_prefix() . 'tasks ON ' . db_prefix() . 'tasks.id = ' . db_prefix() . 'reminders.rel_id AND ' . db_prefix() . 'reminders.rel_type="task"',
    ];



$result = data_tables_init($aColumns, $sIndexColumn, $sTable, $join, $where, [
    db_prefix() . 'reminders.id',
    db_prefix() . 'reminders.creator',
    db_prefix() . 'reminders.rel_type',
    db_prefix() . 'reminders.rel_id',    
    db_prefix() . 'proposals.id as proposal_id',
    db_prefix() . 'proposals.rel_id as proposal_relid',
    db_prefix() . 'proposals.rel_type as proposal_reltype',
    db_prefix() . 'proposals.status as proposal_status',
    db_prefix() . 'invoices.status as invoices_status',
    db_prefix() . 'tickets.status as tickets_status',
    db_prefix() . 'leads.junk as leads_junk',
    db_prefix() . 'leads.lost as leads_lost',
    db_prefix() . 'invoices.clientid as invoices_clientid',
    ]);

$output  = $result['output'];
$rResult = $result['rResult'];
    
foreach ($rResult as $aRow) {

    $CI =& get_instance();
    $csrf_token_name = $CI->security->get_csrf_token_name();
    $csrf_hash = $CI->security->get_csrf_hash();

    $row = [];

    $statusOptions = '';
    $statuses = ['Pending', 'Done'];
    foreach ($statuses as $statusOption) {
        $selected = ($aRow['status'] === $statusOption) ? 'selected' : '';
        $statusOptions .= '<option value="' . $statusOption . '" ' . $selected . '>' . $statusOption . '</option>';
    }

    // Reminder Related
    $rel_data   = get_relation_data($aRow['rel_type'], $aRow['rel_id']);
    $rel_values = get_relation_values($rel_data, $aRow['rel_type']);
    $_data      = '<a href="' . $rel_values['link'] . '" target="_blank">' . $rel_values['name'] . '</a>';
    if ($aRow['creator'] == get_staff_user_id() || is_admin()) {
        $_data .= '<div class="row-options">';
        if ($aRow['isnotified'] == 0) {
            $_data .= '<a href="#" onclick="edit_reminder(' . $aRow['id'] . ',this); return false;" class="edit-reminder">' . _l('edit') . '</a>';
        }
        if (is_admin()) {
            $_data .= '| <a href="' . admin_url('misc/delete_reminder/' . $aRow['rel_id'] . '/' . $aRow['id'] . '/' . $aRow['rel_type']) . '" class="text-danger delete-reminder">' . _l('delete') . '</a>';
        }
        $_data .= '</div>';
    }
    $row[] = $_data;

    // Description
    $row[] = $aRow['description'];

    // Reminder Date
    $row[] = _dt($aRow['date']);

    // Staff
    $row[] = $aRow['full_name'];

    $row[] = '
    <form method="POST" id="statusForm" action="' . admin_url("misc/updatestatus") . '">
        <input type="hidden" name="' . $csrf_token_name . '" value="' . $csrf_hash . '">
        <input type="hidden" name="reminder_id" value="' . $aRow['id'] . '">
        <input type="hidden" id="rel_type' . $aRow['id'] . '" value="' . $aRow['rel_type'] . '">
        <input type="hidden" id="rel_id' . $aRow['id'] . '" value="' . $aRow['rel_id'] . '">
        <select name="status" class="form-control" onchange="this.form.submit()">
            ' . $statusOptions . '
        </select>
    </form>';
    
    $row[] = $aRow['new_name'];

    // Proposal Subject
    $row[] = $aRow['proposal_subject'] ?? ' - ';

    // Creator
    $row[] = $aRow['creator_name'];

    $row['DT_RowClass'] = 'has-row-options';
    $output['aaData'][] = $row;

}
    