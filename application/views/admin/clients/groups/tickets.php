<h4 class="customer-profile-group-heading"><?php echo _l('contracts_tickets_tab'); ?></h4>
<div class="clearfix"></div>

<?php
if(isset($client)){
    $total_active_contacts = total_rows(db_prefix().'contacts',array('active'=>1,'userid'=>$client->userid));
    if(($total_active_contacts > 0)
        && ((get_option('access_tickets_to_none_staff_members') == 1 && !is_staff_member()) || is_staff_member())){
        echo '<div class="btn-group">';
        echo '<a href="'.($total_active_contacts > 1 ? '#' : admin_url('tickets/add?contact_id='.$contacts[0]['id'].'&userid='.$client->userid)).'" class="btn btn-info'.($total_active_contacts > 1 ? ' dropdown-toggle' : '').'"'.($total_active_contacts > 1 ? ' data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"' : '').'>';
        echo _l('new_ticket');
        if($total_active_contacts > 1) {
            echo ' <span class="caret"></span>';
        }
        echo '</a>';
        if($total_active_contacts > 1) {
            echo '<ul class="dropdown-menu width300">';
            foreach($contacts as $contact) {
                if($contact['active'] == 1) {
                    echo '<li><a href="'.admin_url('tickets/add?contact_id='.$contact['id'].'&userid='.$client->userid).'"> '.$contact['firstname'] .' ' . $contact['lastname'] . ' ('.$contact['email'].')</a></li>';
                }
            }
            echo '</ul>';
        }
        echo '</div>';
    }
} ?>

<div class="row align-items-center" style="margin-top: 20px;">
    <div class="col-md-9">
    <p class="mb-0">
        <strong>Total Tickets (Previous 12 Months):</strong> <?php echo $ticket_counts->total_tickets; ?> |
        <a href="?group=tickets&service=1"><strong>Onsite Visit:</strong> <?php echo $ticket_counts->onsite_visit; ?></a> |
        <a href="?group=tickets&service=0"><strong>Online Support:</strong> <?php echo $ticket_counts->online_support; ?></a>
    </p>
    </div>

    <div class="col-md-3">
        <div class="form-group mb-0">
            <label class="control-label mb-1">Period</label>
            <select class="selectpicker form-control" name="range" id="range"
                data-width="100%" <?php echo (isset($onChange) ? 'onchange="'.$onChange.'"' : ''); ?>>
                <option value="" selected></option>
                <option value='<?php echo json_encode([_d(date('Y-m-d')),_d(date('Y-m-d'))]); ?>'>
                    <?php echo _l('today'); ?>
                </option>
                <option value='<?php echo json_encode([_d(date('Y-m-d', strtotime('monday this week'))),_d(date('Y-m-d', strtotime('sunday this week'))) ]); ?>'>
                    <?php echo _l('this_week'); ?>
                </option>
                <option value='<?php echo json_encode([_d(date('Y-m-01')),_d(date('Y-m-t'))]); ?>'>
                    <?php echo _l('this_month'); ?>
                </option>
                <option value='<?php echo json_encode([_d(date('Y-m-01', strtotime("-1 MONTH"))),_d(date('Y-m-t', strtotime('-1 MONTH')))]); ?>'>
                    <?php echo _l('last_month'); ?>
                </option>
                <option value='<?php echo json_encode([_d(date('Y-01-01')), _d(date('Y-12-31'))]); ?>'>
                    <?php echo _l('this_year'); ?>
                </option>
                <option value='<?php echo json_encode([_d(date('Y-m-d',strtotime(date('Y',strtotime('last year')).'-01-01'))),_d(date('Y-m-d',strtotime(date('Y',strtotime('last year')).'-12-31')))]); ?>'>
                    <?php echo _l('last_year'); ?>
                </option>
                <option value="period"><?php echo _l('period_datepicker'); ?></option>
            </select>
        </div>
    </div>
</div>

<!-- Optional: Period Date Pickers -->
<div class="row mb-3 period hide">
    <div class="col-md-6">
        <?php echo render_date_input('period-from', '', '', ['onchange' => isset($onChange) ? $onChange : '']); ?>
    </div>
    <div class="col-md-6">
        <?php echo render_date_input('period-to', '', '', ['onchange' => isset($onChange) ? $onChange : '']); ?>
    </div>
</div>



<?php
    echo '<div class="row">';
     echo '<div class="col-md-12">';

     $table_data = array(
         '#',
         'Subject',
         'Tags',
         'Departments',
         'Services',
         'Contact',
         'Status',
         'Priority',
         'Create',
         'Last Reply',
         'Last Reply By',
         'Feedback',
         'How To Rate Of Communication?',
         'How To Rate Of Understanding Issue?',
         'How To Rate Of Tally Support?',
         'Remark',
     );

     $custom_fields = get_custom_fields('proposals',array('show_on_table'=>1));

     foreach($custom_fields as $field){

         array_push($table_data,$field['name']);

     }

     render_datatable($table_data,'support_team',

     array('customizable-table'),

     array(

         'id'=>'table-support_team',

         'data-last-order-identifier'=>'support_team',

         'data-default-order'=>get_table_last_order('support_team'),

         ));
     echo '</div>';
    echo '</div>';
?>

