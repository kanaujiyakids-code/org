<?php

defined('BASEPATH') or exit('No direct script access allowed');

$aColumns = [
    '1', // bulk actions
   'ticketid',
    'subject',
    '(SELECT GROUP_CONCAT(name SEPARATOR ",") FROM ' . db_prefix() . 'taggables JOIN ' . db_prefix() . 'tags ON ' . db_prefix() . 'taggables.tag_id = ' . db_prefix() . 'tags.id WHERE rel_id = ' . db_prefix() . 'tickets.ticketid and rel_type="ticket" ORDER by tag_order ASC) as tags',
    db_prefix() . 'departments.name as department_name',
    db_prefix() . 'services.name as service_name',
    'CONCAT(' . db_prefix() . 'contacts.firstname, \' \', ' . db_prefix() . 'contacts.lastname) as contact_full_name',
    'status',
    db_prefix() . 'tickets_priorities.name as priority',
    'lastreply',
    db_prefix() . 'tickets.clientread as clientread',
    db_prefix() . 'tickets.date as created_date',
    db_prefix() . 'tickets.userid as client',
    db_prefix() . 'tickets_status.statuscolor as statuscolor'
    ];

$contactColumn = 6;
$tagsColumns   = 3;

$additionalSelect = [
    db_prefix() . 'tickets.lastreply as lastreplyby',
    db_prefix() . 'ticket_feedback.remarks as feedback_r',
    db_prefix() . 'ticket_feedback.communication_rate as communication_rate',
    db_prefix() . 'ticket_feedback.understanding_issue as understanding_issue',
    db_prefix() . 'ticket_feedback.tally_support as tally_support',
    db_prefix() . 'ticket_feedback.remarks as remarks',
    db_prefix() . 'tickets.userid',
    'assigned',
    db_prefix() . 'clients.company as client_company',
    db_prefix() . 'staff.staffid as staffid',
    db_prefix() . 'staff.firstname as firstname',
    db_prefix() . 'staff.lastname as lastname',
    'ticketkey'
    ];

$join = [
    'LEFT JOIN ' . db_prefix() . 'contacts ON ' . db_prefix() . 'contacts.id = ' . db_prefix() . 'tickets.contactid',
    'LEFT JOIN ' . db_prefix() . 'services ON ' . db_prefix() . 'services.serviceid = ' . db_prefix() . 'tickets.service',
    'LEFT JOIN ' . db_prefix() . 'staff ON ' . db_prefix() . 'staff.staffid = ' . db_prefix() . 'tickets.assigned',
    'LEFT JOIN ' . db_prefix() . 'departments ON ' . db_prefix() . 'departments.departmentid = ' . db_prefix() . 'tickets.department',
    'LEFT JOIN ' . db_prefix() . 'tickets_status ON ' . db_prefix() . 'tickets_status.ticketstatusid = ' . db_prefix() . 'tickets.status',
    'LEFT JOIN ' . db_prefix() . 'clients ON ' . db_prefix() . 'clients.userid = ' . db_prefix() . 'tickets.userid',
    'LEFT JOIN ' . db_prefix() . 'tickets_priorities ON ' . db_prefix() . 'tickets_priorities.priorityid = ' . db_prefix() . 'tickets.priority',
    'LEFT JOIN ' . db_prefix() . 'ticket_feedback ON ' . db_prefix() . 'ticket_feedback.ticket_id = ' . db_prefix() . 'tickets.ticketid',
    ];


$where  = [];
$filter = [];
$contactid = $params['contactid'];

if (!empty($params['from_date']) && !empty($params['to_date'])) {
    $from_date = $params['from_date'];
    $to_date = $params['to_date'];

    array_push($where, 'AND DATE(' . db_prefix() . 'tickets.date) BETWEEN "' . $from_date . '" AND "' . $to_date . '"');
}

array_push($where, 'AND ' .  db_prefix() . 'tickets.contactid = '.$contactid.'');

$sIndexColumn = 'ticketid';
$sTable       = db_prefix() . 'tickets';

// Fix for big queries. Some hosting have max_join_limit

$sGroupBy = 'GROUP BY ' . db_prefix() . 'contacts.id';

$result = data_tables_init($aColumns, $sIndexColumn, $sTable, $join, $where, $additionalSelect);

$output  = $result['output'];
$rResult = $result['rResult'];

foreach ($rResult as $aRow) {
    $row = [];

    $hrefAttr = 'href="' . admin_url('tickets/ticket/' . $aRow['ticketid']) . '" onclick="return;"';

    $row[] = '<a href="' . admin_url('tickets/ticket/' . $aRow['ticketid']) . '">' . $aRow['ticketid'] . '</a>';

    // subject start

    $nameRow = '<a ' . $hrefAttr . '>' . $aRow['subject'] . '</a> ';

    $nameRow .= '<br> <a href="' . admin_url('staff/profile/' . $aRow['staffid']) . '" target="_blank" data-toggle="tooltip" data-title="' . $aRow['firstname'] . ' ' . $aRow['lastname'] . '">' . staff_profile_image($aRow['staffid'], ['class' => 'staff-profile-image-small']) . '</a>';

    $nameRow .= '<div class="row-options">';

    $nameRow .= '<a ' . $hrefAttr . '>' . _l('view') . '</a>';

    $nameRow .= ' | <a href="' . admin_url('tickets/ticket/' . $aRow['ticketid'] . '?tab=settings') . '">' . _l('edit') . '</a>';

    $nameRow .= ' | <a href="' . site_url('forms/tickets/' . $aRow['ticketkey']) . '">' . _l('view_public_form') . '</a>';

    $nameRow .= ' | <a href="' . admin_url('tickets/delete/' . $aRow['ticketid']) . '" class="_delete text-danger">' . _l('delete') . '</a>';

    $nameRow .= '</div>';


    $row[] = $nameRow;

    // subject end

    $row[] = render_tags($aRow['tags']);

    $row[] = $aRow['department_name'];

    $row[] = $aRow['service_name'];

    $row[] = '<a href="' . admin_url('clients/client/' .$aRow['client']) . '" target="_blank" data-toggle="tooltip" data-title="' . 'Name' . '">' . $aRow['contact_full_name'] .'('.$aRow['client_company'].')</a>';
    
    $row[] = '<span class="label inline-block ticket-status-' . $aRow['status'] . '" style="border:1px solid ' . $aRow['statuscolor'] . '; color:' . $aRow['statuscolor'] . '">' . ticket_status_translate($aRow['status']) . '</span>';

    $row[] = $aRow['priority'];

    $row[] = _d($aRow['created_date']);

    if($aRow['lastreply']){
        $row[] = _d($aRow['lastreply']);
    }
    else{
        $row[] = "No Reply Yet";
    }

    $row[] = ($aRow['clientread'] == 1) ? $aRow['firstname'] . ' ' . $aRow['lastname'] : "";

    $row[] = $aRow['feedback_r'];

    $row[] = $aRow['communication_rate'];

    $row[] = $aRow['understanding_issue'];

    $row[] = $aRow['tally_support'];

    $row[] = $aRow['remarks'];

    // Custom fields add values
    foreach ($customFieldsColumns as $customFieldColumn) {
        $row[] = (strpos($customFieldColumn, 'date_picker_') !== false ? _d($aRow[$customFieldColumn]) : $aRow[$customFieldColumn]);
    }

    $row['DT_RowClass'] = 'has-row-options';

    $row = hooks()->apply_filters('proposals_table_row_data', $row, $aRow);

    $output['aaData'][] = $row;
}
