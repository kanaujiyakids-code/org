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
    'priority',
    'lastreply',
    db_prefix() . 'tickets.date',

    //custom modification done by cijagani
    'lastreplyby',
    '(SELECT if('.db_prefix().'tickets.ticketid='.db_prefix().'ticket_feedback.ticket_id,"Yes","No"))',
    db_prefix() . 'ticket_feedback.communication_rate as communication_rate',
    db_prefix() . 'ticket_feedback.understanding_issue as understanding_issue',
    db_prefix() . 'ticket_feedback.tally_support as tally_support',
    db_prefix() . 'ticket_feedback.remarks as remarks',
    '(SELECT (('.db_prefix().'ticket_feedback.communication_rate+'.db_prefix().'ticket_feedback.understanding_issue+'.db_prefix().'ticket_feedback.tally_support)/300)*100 FROM '.db_prefix().'ticket_feedback WHERE '.db_prefix().'ticket_feedback.ticket_id='.db_prefix().'tickets.ticketid ) as favg',   
    ];

$contactColumn = 6;
$tagsColumns   = 3;

$additionalSelect = [
    'adminread',
    'ticketkey',
    db_prefix() . 'tickets.userid',
    'statuscolor',
    db_prefix() . 'tickets.name as ticket_opened_by_name',
    db_prefix() . 'tickets.email',
    db_prefix() . 'tickets.userid',
    db_prefix() . 'clients.company',
    'assigned'
    ];

$join = [
    'LEFT JOIN ' . db_prefix() . 'contacts ON ' . db_prefix() . 'contacts.id = ' . db_prefix() . 'tickets.contactid',
    'LEFT JOIN ' . db_prefix() . 'services ON ' . db_prefix() . 'services.serviceid = ' . db_prefix() . 'tickets.service',
    'LEFT JOIN ' . db_prefix() . 'departments ON ' . db_prefix() . 'departments.departmentid = ' . db_prefix() . 'tickets.department',
    'LEFT JOIN ' . db_prefix() . 'tickets_status ON ' . db_prefix() . 'tickets_status.ticketstatusid = ' . db_prefix() . 'tickets.status',
    'LEFT JOIN ' . db_prefix() . 'clients ON ' . db_prefix() . 'clients.userid = ' . db_prefix() . 'tickets.userid',
    'LEFT JOIN ' . db_prefix() . 'tickets_priorities ON ' . db_prefix() . 'tickets_priorities.priorityid = ' . db_prefix() . 'tickets.priority',
    'LEFT JOIN ' . db_prefix() . 'ticket_feedback ON ' . db_prefix() . 'ticket_feedback.ticket_id = ' . db_prefix() . 'tickets.ticketid',
    'LEFT JOIN (SELECT '.db_prefix().'ticket_replies.ticketid AS c_tblticketid,
        CONCAT('.db_prefix().'staff.firstname," ",'.db_prefix().'staff.lastname) as lastreplyby FROM
        '.db_prefix().'ticket_replies LEFT JOIN '.db_prefix().'staff ON '.db_prefix().'staff.staffid = '.db_prefix().'ticket_replies.admin LEFT JOIN '.db_prefix().'tickets ON '.db_prefix().'tickets.ticketid = '.db_prefix().'ticket_replies.ticketid WHERE '.db_prefix().'ticket_replies.date = '.db_prefix().'tickets.lastreply) AS c_tblticket ON c_tblticket.c_tblticketid = '.db_prefix().'tickets.ticketid'
    ];

$custom_fields = get_table_custom_fields('tickets');
foreach ($custom_fields as $key => $field) {
    $selectAs = (is_cf_date($field) ? 'date_picker_cvalue_' . $key : 'cvalue_' . $key);
    array_push($customFieldsColumns, $selectAs);
    array_push($aColumns, 'ctable_' . $key . '.value as ' . $selectAs);
    array_push($join, 'LEFT JOIN ' . db_prefix() . 'customfieldsvalues as ctable_' . $key . ' ON ' . db_prefix() . 'tickets.ticketid = ctable_' . $key . '.relid AND ctable_' . $key . '.fieldto="' . $field['fieldto'] . '" AND ctable_' . $key . '.fieldid=' . $field['id']);
}

$where  = [];
$filter = [];

if (isset($userid) && $userid != '') {
    array_push($where, 'AND ' . db_prefix() . 'tickets.userid = ' . $this->ci->db->escape_str($userid));
} elseif (isset($by_email)) {
    array_push($where, 'AND ' . db_prefix() . 'tickets.email = "' . $this->ci->db->escape_str($by_email) . '"');
}

if (isset($where_not_ticket_id)) {
    array_push($where, 'AND ' . db_prefix() . 'tickets.ticketid != ' . $this->ci->db->escape_str($where_not_ticket_id));
}

if ($this->ci->input->post('project_id')) {
    array_push($where, 'AND project_id = ' . $this->ci->db->escape_str($this->ci->input->post('project_id')));
}

if ($this->ci->input->post('custom_department-filter')) {
    $departments_ids = [];
    foreach ($this->ci->input->post('custom_department-filter') as $value) {
        if(!empty($value)){
            array_push($departments_ids,$value);
        }
    }
        
    if(!empty($departments_ids)){
        array_push($where, 'AND '.db_prefix().'tickets.department IN (' . implode(',', $this->ci->db->escape_str($departments_ids)) . ')');
    }
}

$logged_in_staff = get_staff(get_staff_user_id());
array_push($where, 'AND '.db_prefix() . 'tickets.subadmin_id = '.$logged_in_staff->subadmin_id.'');

if ($this->ci->input->post('custom_service-filter')) {
    $services_ids = [];
    foreach ($this->ci->input->post('custom_service-filter') as $value) {
        if(!empty($value)){
            array_push($services_ids,$value);
        }
    }
        
    if(!empty($services_ids)){
        array_push($where, 'AND '.db_prefix().'tickets.service IN (' . implode(',', $this->ci->db->escape_str($services_ids)) . ')');
    }
}

if ($this->ci->input->post('custom_start_date') || $this->ci->input->post('custom_end_date')) {
    $start_date = to_sql_date($this->ci->input->post('custom_start_date'));
    $end_date   = to_sql_date($this->ci->input->post('custom_end_date'));
    array_push($where, ' AND '.db_prefix().'tickets.date LIKE ' . strtotime($start_date . '00:00:00') . ' AND ' . strtotime($end_date . '23:59:00'));
}

if ($this->ci->input->post('custom_lastreplyby-filter')) {
    $admin_ids = [];
    foreach ($this->ci->input->post('custom_lastreplyby-filter') as $value) {
        if(!empty($value)){
            array_push($admin_ids,$value);
        }
    }
        
    if(!empty($admin_ids)){
       
        $query = $this->ci->db->query('SELECT * FROM tbltickets LEFT JOIN tblticket_replies ON tblticket_replies.date = tbltickets.lastreply WHERE tblticket_replies.admin IN ('. implode(',', $this->ci->db->escape_str($admin_ids)) .')');
        if($query){
            $result = $query->result();
            $ticket_ids = [];
            foreach($result as $value){
                array_push($ticket_ids,$value->ticketid);
            }
        }
        if (!empty($ticket_ids)) {
            array_push($where, 'AND '.db_prefix().'tickets.ticketid IN (' . implode(',', $this->ci->db->escape_str($ticket_ids)) . ')');
        }
        else {
            array_push($where, 'AND '.db_prefix().'tickets.ticketid IN (' . implode(',', $this->ci->db->escape_str([0])) . ')');
        }
        
    }
}

$statuses  = $this->ci->tickets_model->get_ticket_status();
$_statuses = [];
foreach ($statuses as $__status) {
    if ($this->ci->input->post('ticket_status_' . $__status['ticketstatusid'])) {
        array_push($_statuses, $__status['ticketstatusid']);
    }
}
if (count($_statuses) > 0) {
    array_push($filter, 'AND status IN (' . implode(', ', $_statuses) . ')');
}

if ($this->ci->input->post('my_tickets')) {
    array_push($where, 'OR assigned = ' . get_staff_user_id());
}

$assignees  = $this->ci->tickets_model->get_tickets_assignes_disctinct();
$_assignees = [];
foreach ($assignees as $__assignee) {
    if ($this->ci->input->post('ticket_assignee_' . $__assignee['assigned'])) {
        array_push($_assignees, $__assignee['assigned']);
    }
}
if (count($_assignees) > 0) {
    array_push($filter, 'AND assigned IN (' . implode(', ', $_assignees) . ')');
}

if (count($filter) > 0) {
    array_push($where, 'AND (' . prepare_dt_filter($filter) . ')');
}

// If userid is set, the the view is in client profile, should be shown all tickets
if (!is_admin()) {
    if (get_option('staff_access_only_assigned_departments') == 1) {
        $this->ci->load->model('departments_model');
        $staff_deparments_ids = $this->ci->departments_model->get_staff_departments(get_staff_user_id(), true);
        $departments_ids      = [];
        if (count($staff_deparments_ids) == 0) {
            $departments = $this->ci->departments_model->get();
            foreach ($departments as $department) {
                array_push($departments_ids, $department['departmentid']);
            }
        } else {
            $departments_ids = $staff_deparments_ids;
        }
        if (count($departments_ids) > 0) {
            array_push($where, 'AND department IN (SELECT departmentid FROM ' . db_prefix() . 'staff_departments WHERE departmentid IN (' . implode(',', $departments_ids) . ') AND staffid="' . get_staff_user_id() . '")');
        }
    }
}

//custom modification done by cijagani
if ($staffid_filter) {
    array_push($where,'AND '.db_prefix().'tickets.admin = ' . $staffid_filter);
}
if ($userid_filter) {
    array_push($where,'AND '.db_prefix().'tickets.userid = '.$userid_filter);
}

$sIndexColumn = 'ticketid';
$sTable       = db_prefix() . 'tickets';

// Fix for big queries. Some hosting have max_join_limit
if (count($custom_fields) > 4) {
    @$this->ci->db->query('SET SQL_BIG_SELECTS=1');
}

$result = data_tables_init($aColumns, $sIndexColumn, $sTable, $join, $where, $additionalSelect);

$output  = $result['output'];
$rResult = $result['rResult'];
foreach ($rResult as $aRow) {
    $row = [];
    for ($i = 0; $i < count($aColumns); $i++) {
        if (strpos($aColumns[$i], 'as') !== false && !isset($aRow[$aColumns[$i]])) {
            $_data = $aRow[strafter($aColumns[$i], 'as ')];
        } else {
            $_data = $aRow[$aColumns[$i]];
        }

        if ($aColumns[$i] == '1') {
            $_data = '<div class="checkbox"><input type="checkbox" value="' . $aRow['ticketid'] . '"><label></label></div>';
        } elseif ($aColumns[$i] == 'lastreply') {
            if ($aRow[$aColumns[$i]] == null) {
                $_data = _l('ticket_no_reply_yet');
            } else {
                $_data = _dt($aRow[$aColumns[$i]]);
            }
        } elseif ($aColumns[$i] == 'subject' || $aColumns[$i] == 'ticketid') {
            // Ticket is assigned
            if ($aRow['assigned'] != 0) {
                if ($aColumns[$i] != 'ticketid') {
                    $_data .= '<a href="' . admin_url('profile/' . $aRow['assigned']) . '" data-toggle="tooltip" title="' . get_staff_full_name($aRow['assigned']) . '" class="pull-left mright5">' . staff_profile_image($aRow['assigned'], [
                        'staff-profile-image-xs',
                        ]) . '</a>';
                }
            }
            $url   = admin_url('tickets/ticket/' . $aRow['ticketid']);
            $_data = '<a href="' . $url . '" class="valign">' . $_data . '</a>';
            if ($aColumns[$i] == 'subject') {
                $_data .= '<div class="row-options">';
                $_data .= '<a href="' . $url . '">' . _l('view') . '</a>';
                $_data .= ' <span class="text-dark"> | </span><a href="' . $url . '?tab=settings">' . _l('edit') . '</a>';
                $_data .= ' <span class="text-dark"> | </span><a href="' . get_ticket_public_url($aRow) . '" target="_blank">' . _l('view_public_form') . '</a>';
                $_data .= ' <span class="text-dark"> | </span><a href="' . admin_url('tickets/delete/' . $aRow['ticketid']) . '" class="text-danger _delete">' . _l('delete') . '</a>';
                $_data .= '</div>';
            }
        } elseif ($i == $tagsColumns) {
            $_data = render_tags($_data);
        } elseif ($i == $contactColumn) {
            if ($aRow['userid'] != 0) {
                $_data = '<a href="' . admin_url('clients/client/' . $aRow['userid'] . '?group=contacts') . '">' . $aRow['contact_full_name'];
                if (!empty($aRow['company'])) {
                    $_data .= ' (' . $aRow['company'] . ')';
                }
                $_data .= '</a>';
            } else {
                $_data = $aRow['ticket_opened_by_name'];
            }
        } elseif ($aColumns[$i] == 'status') {
            $_data = '<span class="label inline-block ticket-status-' . $aRow['status'] . '" style="border:1px solid ' . $aRow['statuscolor'] . '; color:' . $aRow['statuscolor'] . '">' . ticket_status_translate($aRow['status']) . '</span>';
        } elseif ($aColumns[$i] == db_prefix() . 'tickets.date') {
            $_data = _dt($_data);
        } elseif ($aColumns[$i] == 'priority') {
            $_data = ticket_priority_translate($aRow['priority']);
        } else if ($aColumns[$i]=="lastreplyby") {
            $_data = $aRow['lastreplyby'];
        }
        else if ($i==17) {
            $_data = round($aRow['favg'], 2);
        }
        else {
            if (strpos($aColumns[$i], 'date_picker_') !== false) {
                $_data = (strpos($_data, ' ') !== false ? _dt($_data) : _d($_data));
            }   
        }
        $row[] = $_data;

        if ($aRow['adminread'] == 0) {
            $row['DT_RowClass'] = 'text-danger';
        }
    }

    if (isset($row['DT_RowClass'])) {
        $row['DT_RowClass'] .= ' has-row-options';
    } else {
        $row['DT_RowClass'] = 'has-row-options';
    }

    $output['aaData'][] = $row;
}
    