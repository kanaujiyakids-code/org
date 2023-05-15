<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<?php
$logged_in_staff = get_staff(get_staff_user_id());
$subadmin_id = $logged_in_staff->subadmin_id;
?>

<div class="row">
<?php
$statuses = $this->tickets_model->get_ticket_status();
?>

<div class="_filters _hidden_inputs hidden tickets_filters">
<?php
echo form_hidden('my_tickets');
echo form_hidden('custom_department-filter[]');
echo form_hidden('custom_service-filter[]');
echo form_hidden('custom_start_date');
echo form_hidden('custom_end_date');
echo form_hidden('custom_lastreplyby-filter[]');

if (is_admin()) {
    $ticket_assignees = $this->tickets_model->get_tickets_assignes_disctinct();
    foreach ($ticket_assignees as $assignee) {
        echo form_hidden('ticket_assignee_' . $assignee['assigned']);
    }
}

foreach ($statuses as $status) {
    $val = '';

    if ($chosen_ticket_status != '') {
        if ($chosen_ticket_status == $status['ticketstatusid']) {
            $val = $chosen_ticket_status;
        }
    } else {
        if (in_array($status['ticketstatusid'], $default_tickets_list_statuses)) {
            $val = 1;
        }
    }

    echo form_hidden('ticket_status_' . $status['ticketstatusid'], $val);
}
?>
</div>

<div class="col-md-12">
<h4 class="no-margin"><?php echo _l('tickets_summary'); ?></h4>
</div>

<?php

/* Base WHERE condition with subadmin filter */
$where = 'AND subadmin_id = ' . $subadmin_id;

if (!is_admin()) {

    if (get_option('staff_access_only_assigned_departments') == 1) {

        $departments_ids = array();

        if (count($staff_deparments_ids) == 0) {

            $departments = $this->departments_model->get();

            foreach ($departments as $department) {
                array_push($departments_ids, $department['departmentid']);
            }

        } else {

            $departments_ids = $staff_deparments_ids;

        }

        if (count($departments_ids) > 0) {

            $where .= ' AND department IN (
                SELECT departmentid 
                FROM ' . db_prefix() . 'staff_departments 
                WHERE departmentid IN (' . implode(',', $departments_ids) . ') 
                AND staffid="' . get_staff_user_id() . '"
            )';

        }
    }
}

foreach ($statuses as $status) {

    $_where = 'status=' . $status['ticketstatusid'] . ' ' . $where;

    if (isset($project_id)) {
        $_where .= ' AND project_id=' . $project_id;
    }
?>

<div class="col-md-2 col-xs-6 mbot15 border-right">

<a href="#"
data-cview="ticket_status_<?php echo $status['ticketstatusid']; ?>"
onclick="dt_custom_view('ticket_status_<?php echo $status['ticketstatusid']; ?>','.tickets-table','ticket_status_<?php echo $status['ticketstatusid']; ?>',true); return false;">

<h3 class="bold">
<?php echo total_rows(db_prefix() . 'tickets', $_where); ?>
</h3>

<span style="color:<?php echo $status['statuscolor']; ?>">
<?php echo ticket_status_translate($status['ticketstatusid']); ?>
</span>

</a>

</div>

<?php } ?>

</div>

<hr class="hr-panel-heading" />