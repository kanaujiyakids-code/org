<?php



defined('BASEPATH') or exit('No direct script access allowed');



$aColumns = [

    '1', // bulk actions

   'ticketid',

    'subject',

    '(SELECT GROUP_CONCAT(name SEPARATOR ",") FROM ' . db_prefix() . 'taggables JOIN ' . db_prefix() . 'tags ON ' . db_prefix() . 'taggables.tag_id = ' . db_prefix() . 'tags.id WHERE rel_id = ' . db_prefix() . 'tickets.ticketid and rel_type="ticket" ORDER by tag_order ASC) as tags',

    db_prefix() . 'departments.name as department_name',

    db_prefix() . 'tickets.service as service',

    'CONCAT(' . db_prefix() . 'contacts.firstname, \' \', ' . db_prefix() . 'contacts.lastname) as contact_full_name',

    'status',

    db_prefix() . 'tickets_priorities.name as priority',

    'lastreply',

    db_prefix() . 'tickets.date as created_date',

    db_prefix() . 'tickets.userid as client',

    db_prefix() . 'tickets.clientread as clientread'

    ];



$contactColumn = 6;

$tagsColumns   = 3;

$additionalSelect = [

    db_prefix() . 'tickets.lastreply as lastreplyby',

    db_prefix() . 'ticket_feedback.remarks as feedback',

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

// For Customers

if ($this->ci->input->post('group')) {
    $user_id = $this->ci->input->post('user_id');

    log_message('error', 'User ID: ' . $user_id);

    if (is_numeric($user_id)) {
        array_push($where, 'AND ' . db_prefix() . 'tickets.userid = ' . $user_id);
    }
}

if($this->ci->input->post('group')){

    if($this->ci->input->post('service') == 1){
        $twelve_months_ago = date('Y-m-d', strtotime('-12 months'));
        $today = date('Y-m-d');
    
        array_push($where, 'AND ' . db_prefix() . 'tickets.service = 1');
        array_push($where, 'AND DATE(' . db_prefix() . 'tickets.date) BETWEEN "' . $twelve_months_ago . '" AND "' . $today . '"');
    }

    if ($this->ci->input->post('service') == 0) {
        $twelve_months_ago = date('Y-m-d', strtotime('-12 months'));
        $today = date('Y-m-d');

        array_push($where, 'AND ' . db_prefix() . 'tickets.service = 0');
        array_push($where, 'AND DATE(' . db_prefix() . 'tickets.date) BETWEEN "' . $twelve_months_ago . '" AND "' . $today . '"');
    }  
}

$from_datec = $this->ci->input->post('from_date');
$to_datec = $this->ci->input->post('to_date');
if (!empty($from_datec) && !empty($to_datec)) {

    array_push($where, 'AND DATE(' . db_prefix() . 'tickets.date) BETWEEN "' . $from_datec . '" AND "' . $to_datec . '"');

}

// End For Customers




$type = $params['type'];

$staffid = $params['staffid'];

if ($this->ci->input->post('support_staff')) {
    array_push($where, 'AND ' .  db_prefix() . 'tickets.assigned = ' . $this->ci->input->post('support_staff'));
}

if (!empty($params['from_date']) && !empty($params['to_date']) && $params['type'] === 'no_of_tickets') {

    $from_date = $params['from_date'];

    $to_date = $params['to_date'];



    array_push($where, 'AND DATE(' . db_prefix() . 'tickets.date) BETWEEN "' . $from_date . '" AND "' . $to_date . '"');

}


if ($params['type'] === 't_total_tickets') {

    if(!empty($params['from_date']) && !empty($params['to_date'])){
        $from_date = $params['from_date'];
        $to_date = $params['to_date'];
        array_push($where, 'AND DATE(' . db_prefix() . 'tickets.date) BETWEEN "' . $from_date . '" AND "' . $to_date . '"');
    }
    
    array_push($where, "AND (" . db_prefix() . "staff.accounts_manager != 'yes' OR " . db_prefix() . "staff.accounts_manager IS NULL)");
    array_push($where, "AND " . db_prefix() . "staff.active = 1");
    array_push($where, 'AND ' . db_prefix() . 'tickets.status != 1');

}

if ($params['type'] === 't_open_tickets') {

    array_push($where, "AND (" . db_prefix() . "staff.accounts_manager != 'yes' OR " . db_prefix() . "staff.accounts_manager IS NULL)");
    array_push($where, 'AND ' . db_prefix() . 'tickets.status = 1');

}

if ($params['type'] === 't_services') {

    array_push($where, "AND (" . db_prefix() . "staff.accounts_manager != 'yes' OR " . db_prefix() . "staff.accounts_manager IS NULL)");
    array_push($where, 'AND ' . db_prefix() . 'tickets.service = 1');
    array_push($where, 'AND ' . db_prefix() . 'tickets.assigned > 0');

}


if ($params['type'] === 'no_of_tickets' || $params['type'] === 'open_tickets' || $params['type'] === 'services') {

    

    array_push($where, 'AND ' .  db_prefix() . 'tickets.assigned = ' . $staffid);

}


if ($params['type'] === 'no_of_tickets') {

    array_push($where, 'AND ' . db_prefix() . 'tickets.status != 1');

}



if ($params['type'] === 'open_tickets') {

    array_push($where, 'AND ' . db_prefix() . 'tickets.status = 1');

}

if ($params['type'] === 'services') {

    array_push($where, 'AND ' . db_prefix() . 'tickets.service = 1');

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
    $where[] = ' AND DATE('.db_prefix().'tickets.date) BETWEEN DATE("'.$start_date.'") AND DATE("'.$end_date.'") ';
}

$current_user = $this->ci->input->post('current_user');

if ($current_user) {
    if (!is_admin($current_user)) {
        array_push($where, 'AND ' . db_prefix() . 'tickets.assigned = ' . $current_user . ' AND ' . db_prefix() . 'tickets.service = 1');
    }
    // This part will always run
    array_push($where, 'AND DATE(' . db_prefix() . 'tickets.date) >= CURDATE()');
    array_push($where, 'AND ' . db_prefix() . 'tickets.service = 1');
}


$sIndexColumn = 'ticketid';

$sTable       = db_prefix() . 'tickets';

$sGroupBy = 'GROUP BY ' . db_prefix() . 'tickets.ticketid';

$result = data_tables_init($aColumns, $sIndexColumn, $sTable, $join, $where, $additionalSelect,$sGroupBy);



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



    $nameRow .= ' | <a href="' . admin_url('leads/delete/' . $aRow['id']) . '" class="_delete text-danger">' . _l('delete') . '</a>';



    $nameRow .= '</div>';





    $row[] = $nameRow;



    // subject end



    $row[] = render_tags($aRow['tags']);



    $row[] = $aRow['department_name'];


    if ($aRow['service'] == 1) {
        $row[] = 'Onsite Visit';
    } else {
        $row[] = 'Online Support';
    }
    
     

    $row[] = '<a href="' . admin_url('clients/client/' .$aRow['client']) . '" target="_blank" data-toggle="tooltip" data-title="' . 'Name' . '">' . $aRow['contact_full_name'] .' (' . $aRow['client_company'] . ')</a>';

    

    $row[] = '<span class="label inline-block ticket-status-' . $aRow['status'] . '" style="border:1px solid ' . $aRow['statuscolor'] . '; color:' . $aRow['statuscolor'] . '">' . ticket_status_translate($aRow['status']) . '</span>';



    $row[] = $aRow['priority'];


    $row[] = _d($aRow['created_date']);


    $row[] = $aRow['lastreply'] ? _d($aRow['lastreply']) : "No Reply Yet";


    $row[] = ($aRow['clientread'] == 1) ? $aRow['firstname'] . ' ' . $aRow['lastname'] : "";


    $row[] = $aRow['feedback'];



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

