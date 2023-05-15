<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="panel_s">
                    <div class="panel-body">
                        <h4 class="no-margin">
                            <?php echo $title; ?>
                            <?php if(!is_admin()){ ?><br />
                            <small><?php echo _l('reminders_view_none_admin'); ?></small>
                            <?php } ?>
                        </h4>
                        <hr class="hr-panel-heading">
                        <!-- Custom modification done by CIJAGANI -->
                       <?php hooks()->do_action('add_contract_filter_dropdown'); ?>
                       <?php hooks()->do_action('add_reminder_filter_dropdown'); ?>
                       <!-- Over -->
                        <hr class="hr-panel-heading" />
                           <?php render_datatable(array(
                            _l('from'),
                            _l( 'reminder_related'),
                            _l('reminder_description'),
                            _l( 'reminder_date'),
                            _l( 'reminder_staff'),
                            _l( 'reminder_is_notified'),
                            _l('clients/leads'),
                            _l('proposal_subject'),
                            ), 'reminders'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('admin/includes/modals/reminder',array(
    'id'=>'',
    'name'=>'',
    'members'=>$members,
    'reminder_title'=>_l('edit',_l('reminder')))
    ); ?>
<?php init_tail(); ?>
<script>
        $(function(){
            var remindersServerParams = {};
            remindersServerParams['creator']    = "[name='customer_admin']";
            remindersServerParams['date']       = "[name='datewise_filter']";
            remindersServerParams['rel_type']   = "[name='rel_type_filter']";
            var tAPI = initDataTable('.table-reminders', admin_url + 'misc/reminders_table',undefined, undefined, remindersServerParams, [2,'asc']);
            
            $('select[name="customer_admin"],select[name="datewise_filter"],select[name="rel_type_filter"]').on('change',function(){
               tAPI.ajax.reload();
           });
        });
    </script>
</body>
</html>
