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

$sTable = db_prefix() . 'reminders' ;
$where  = [];
if (!$this->ci->input->post('date')=="all") {
    $where = [
        'AND (staff = ' . get_staff_user_id() . ' OR creator=' . get_staff_user_id() . ')' ];
}
// if (!is_admin()) {
//     $where = [
//         'AND (staff = ' . get_staff_user_id() . ' OR creator=' . get_staff_user_id() . ')' ];
// }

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

//custom modification done by CIJAGANI
if($this->ci->input->post('creator'))
{
    array_push($where, 'AND creator IN (' . implode(',', $this->ci->db->escape_str($this->ci->input->post('creator'))) . ')');
}

if($this->ci->input->post('remind_staff'))
{
    array_push($where, 'AND staff IN (' . implode(',', $this->ci->db->escape_str($this->ci->input->post('remind_staff'))) . ')');
}
if ($this->ci->input->post('status') == 1) {
    array_push($where, "AND tblreminders.status = 'Done'");
} elseif ($this->ci->input->post('status') == 2) {
    array_push($where, "AND tblreminders.status = 'Pending'");
}


if ($this->ci->input->post('rel_type')) {
    $rel_type = [];
    foreach ($this->ci->input->post('rel_type') as $value) {
        array_push($rel_type,'"'.$value.'"');
    }
    array_push($where, 'AND '.db_prefix().'reminders.rel_type IN (' . implode(',',$rel_type) . ')');

}

if ($this->ci->input->post('period')) {

    if($this->ci->input->post('period')!="period"){
        $period = json_decode($this->ci->input->post('period'));
        $start_date = $period[0];
        $end_date = $period[1];        
    }else{
        $start_date = $this->ci->input->post('period-from');
        $end_date = $this->ci->input->post('period-to');        
    } 
    $where[] = ' AND DATE('.db_prefix().'reminders.datecreated) BETWEEN DATE("'.$start_date.'") AND DATE("'.$end_date.'") ';
}

if($this->ci->input->post('date'))
{   
    if($this->ci->input->post('date')=="tilldate")
    {
        array_push($where, " AND DATE(".db_prefix()."reminders.date) < '" . to_sql_date(date('Y-m-d'))."' AND ".db_prefix()."reminders.isattend=0");
    }
    if($this->ci->input->post('date')=="future")
    {
        array_push($where, " AND DATE(".db_prefix()."reminders.date) > '" . to_sql_date(date('Y-m-d'))."' AND ".db_prefix()."reminders.isattend=0");
    }
}
if($this->ci->input->post('date')=="all")
{
    array_push($where, " AND ".db_prefix()."reminders.isattend=0 ");
}

if(!$this->ci->input->post('date')=="all")
{
    array_push($where, " AND DATE(".db_prefix()."reminders.date) = '" . to_sql_date(date('Y-m-d'))."' AND ".db_prefix()."reminders.isattend=0 ");
}

$from_date = $this->ci->input->post('from_date');
$to_date = $this->ci->input->post('to_date');

if ($from_date && $to_date) {
    array_push($where, " AND DATE(" . db_prefix() . "reminders.date) BETWEEN '" . $from_date . "' AND '" . $to_date . "' AND " . db_prefix() . "reminders.isattend=0 ");
}

array_push($where, " AND ".db_prefix()."reminders.subadmin_id = ".get_subadmin_id()." ");

array_push($where,' AND '.db_prefix().'reminders.id NOT IN(SELECT '.db_prefix().'reminders.id FROM '.db_prefix().'reminders LEFT JOIN '.db_prefix().'leads ON '.db_prefix().'leads.id = '.db_prefix().'reminders.rel_id AND '.db_prefix().'reminders.rel_type = "lead" WHERE  '.db_prefix().'leads.status = 0)');

array_push($where,' AND '.db_prefix().'reminders.id NOT IN(SELECT '.db_prefix().'reminders.id FROM '.db_prefix().'reminders LEFT JOIN '.db_prefix().'proposals ON '.db_prefix().'proposals.id = '.db_prefix().'reminders.rel_id AND '.db_prefix().'reminders.rel_type = "proposal" WHERE  '.db_prefix().'proposals.status IN(2,3) )');

array_push($where,' AND '.db_prefix().'reminders.id NOT IN(SELECT '.db_prefix().'reminders.id FROM '.db_prefix().'reminders LEFT JOIN '.db_prefix().'invoices ON '.db_prefix().'invoices.id = '.db_prefix().'reminders.rel_id AND '.db_prefix().'reminders.rel_type = "invoice" WHERE  '.db_prefix().'invoices.status IN(2,5) )');

array_push($where,' AND '.db_prefix().'reminders.id NOT IN(SELECT '.db_prefix().'reminders.id FROM '.db_prefix().'reminders LEFT JOIN '.db_prefix().'tickets ON '.db_prefix().'tickets.ticketid = '.db_prefix().'reminders.rel_id AND '.db_prefix().'reminders.rel_type = "ticket" WHERE  '.db_prefix().'tickets.status = 5)');

$searchAs = [
    'CONCAT(' . db_prefix() . 'staff.firstname, " ", ' . db_prefix() . 'staff.lastname)',
    db_prefix() . 'clients.company',
    db_prefix() . 'leads.name',
    db_prefix() . 'estimates.id',
    db_prefix() . 'invoices.id',
    db_prefix() . 'proposals.subject',
    db_prefix() . 'expenses.id',
    db_prefix() . 'creditnotes.id',
    db_prefix() . 'tickets.subject',
    db_prefix() . 'tasks.name',
    db_prefix() . 'reminders.description',
    db_prefix() . 'reminders.date',
    db_prefix() . 'reminders.status',
    db_prefix() . 'reminders.staff',
    db_prefix() . 'reminders.rel_type',
    db_prefix() . 'reminders.rel_id',
    db_prefix() . 'reminders.datecreated',
    db_prefix() . 'proposals.subject',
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
    ], '', $searchAs);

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

    $row[] = $aRow['datecreated'];
    $row[] = ucfirst($aRow['rel_type']); // From

    // Reminder Related
    $rel_data   = get_relation_data($aRow['rel_type'], $aRow['rel_id']);
    $rel_values = get_relation_values($rel_data, $aRow['rel_type']);
    $_data      = '<a href="' . $rel_values['link'] . '" target="_blank">' . $rel_values['name'] . '</a>';
    if (!empty($rel_values['subtext'])) {
        $_data .= '<br><span class="text-muted" style="font-size: 12px;">' . $rel_values['subtext'] . '</span>';
    }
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
    <form method="POST" id="statusForm" action="' . admin_url("misc/updatestatus") . '" target="_blank">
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

