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
                       <div class="row">
                        <?php hooks()->do_action('add_staff_filter_dropdown'); ?>

                        <div class="col-md-3">
                            <label class="control-label">Created Date</label>
                            <div class="form-group select-placeholder">
                            <select class="selectpicker" name="range" id="range" data-width="100%"<?php echo (isset($onChange) ? 'onchange="'.$onChange.'"' : ''); ?>>
                            <option value="" selected></option>
                            <option value='<?php echo json_encode(array(_d(date('Y-m-d')),_d(date('Y-m-d')))); ?>'>
                            <?php echo _l('today'); ?>
                            </option>
                            <option value='<?php echo json_encode(array(_d(date('Y-m-d', strtotime("-1 day"))), _d(date('Y-m-d', strtotime("-1 day"))))); ?>'>
                                <?php echo _l('yesterday'); ?>
                            </option>
                            <option value='<?php echo json_encode(array(_d(date('Y-m-d', strtotime('monday this week'))),_d(date('Y-m-d', strtotime('sunday this week')))
                            )); ?>'><?php echo _l('this_week'); ?></option>
                            <option value='<?php echo json_encode(array(_d(date('Y-m-01')),_d(date('Y-m-t')))); ?>'><?php echo _l('this_month'); ?></option>
                            <option value='<?php echo json_encode(array(_d(date('Y-m-01', strtotime("-1 MONTH"))),_d(date('Y-m-t', strtotime('-1 MONTH'))))); ?>'><?php echo _l('last_month'); ?></option>
                            <option value='<?php echo json_encode(array(_d(date('Y-m-d',strtotime(date('Y-01-01')))),_d(date('Y-m-d',strtotime(date('Y-12-31')))))); ?>'><?php echo _l('this_year'); ?></option>
                            <option value='<?php echo json_encode(array(_d(date('Y-m-d',strtotime(date(date('Y',strtotime('last year')).'-01-01')))),_d(date('Y-m-d',strtotime(date(date('Y',strtotime('last year')). '-12-31')))))); ?>'><?php echo _l('last_year'); ?></option>
                            <option value="period"><?php echo _l('period_datepicker'); ?></option>
                            </select>
                            </div>
                            <div class="row mtop15">
                                <div class="col-md-12 period hide">
                                    <?php echo render_date_input('period-from','','',array('onchange'=>isset($onChange) ? $onChange : '')); ?>
                                </div>
                                <div class="col-md-12 period hide">
                                    <?php echo render_date_input('period-to','','',array('onchange'=>isset($onChange) ? $onChange : '')); ?>
                                </div>
                            </div>
                            </div>
                            <div class="col-md-3">
                                <label class="control-label"><?php echo _l('invoice_payments_table_date_heading') ?></label>
                                <select class="form-control selectpicker" name="datewise_filter">
                                    <option value=""></option>
                                    <option value="tilldate">Till Date</option>
                                    <option value="future"><?php echo _l('future') ?></option>
                                    <option value="all"><?php echo _l('all') ?></option>
                                    <option value="period"><?php echo _l('period_datepicker'); ?></option> <!-- Added Period Option -->
                                </select>

                                <div class="row mtop15">
                                    <div class="col-md-12 period-filter hide">
                                        <?php echo render_date_input('from_date'); ?>
                                    </div>
                                    <div class="col-md-12 period-filter hide">
                                        <?php echo render_date_input('to_date'); ?>
                                    </div>
                                </div>

                            </div>
                            <?php hooks()->do_action('add_reminder_filter_dropdown'); ?>
                            <div class="col-md-3">
                                <label class="control-label">Status</label>
                                <select class="form-control selectpicker" name="status">
                                    <option value=""></option>
                                    <option value="1">Done</option>
                                    <option value="2">Pending</option>
                                </select>
                            </div>
                       </div>
                       <hr class="hr-panel-heading"> 
                       <!-- Over -->
                        
                           <?php render_datatable(array(
                            _l('Created Date'),
                            _l('from'),
                            _l( 'reminder_related'),
                            _l('reminder_description'),
                            _l( 'reminder_date'),
                            _l( 'reminder_staff'),
                            'Status',
                            _l('clients/leads'),
                            _l('proposal_subject'),
                            'Creator',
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

            $('select[name="datewise_filter"]').on('change', function () {
                const selectedRange = $(this).val();

                if (selectedRange === 'period') {
                    $('.period-filter').removeClass('hide');
                } else {
                    $('.period-filter').addClass('hide');
                    $('[name="from_date"]').val('');
                    $('[name="to_date"]').val('');
                }

                tAPI.ajax.reload(); 
            });

            $('[name="from_date"], [name="to_date"]').on('change', function () {
                const startDate = $('[name="from_date"]').val();
                const endDate = $('[name="to_date"]').val();

                if (startDate && endDate) {
                    tAPI.ajax.reload();
                }
            });

            remindersServerParams['creator']    = "[name='creator']";
            remindersServerParams['remind_staff']    = "[name='remind_staff']";
            remindersServerParams['date']       = "[name='datewise_filter']";
            remindersServerParams['rel_type']   = "[name='rel_type_filter']";
            remindersServerParams['from_date']   = "[name='from_date']";
            remindersServerParams['to_date']   = "[name='to_date']";
            remindersServerParams['period']   = "[name='range']";
            remindersServerParams['period-from']   = "[name='period-from']";
            remindersServerParams['period-to']   = "[name='period-to']";
            remindersServerParams['status']   = "[name='status']";
            var tAPI = initDataTable('.table-reminders', admin_url + 'misc/reminders_table',undefined, undefined, remindersServerParams, [2,'asc']);
            
            $('select[name="creator"],select[name="remind_staff"],select[name="status"],select[name="datewise_filter"],select[name="rel_type_filter"],select[name="range"], input[name="period-from"], input[name="period-to"]').on('change',function(){
               tAPI.ajax.reload();
           });
        });


    </script>
</body>
</html>
