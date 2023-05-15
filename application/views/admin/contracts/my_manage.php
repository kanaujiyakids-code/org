<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="panel_s">
                <div class="panel-body _buttons">
                    <?php if(has_permission('contracts','','create')){ ?>
                    <a href="<?php echo admin_url('contracts/contract'); ?>" class="btn btn-info pull-left display-block"><?php echo _l('new_contract'); ?></a>
                    <?php } ?>
                    <?php $this->load->view('admin/contracts/filters'); ?>
                    <div class="clearfix"></div>
                    <hr class="hr-panel-heading" />
                    <div class="row" id="contract_summary">
                        <div class="col-md-12">
                            <h4 class="no-margin text-success"><?php echo _l('contract_summary_heading'); ?></h4>
                        </div>
                        <div class="col-md-2 col-xs-6 border-right">
                            <h3 class="bold"><?php echo $count_active; ?></h3>
                            <span class="text-info"><?php echo _l('contract_summary_active'); ?></span>
                        </div>
                        <div class="col-md-2 col-xs-6 border-right">
                            <h3 class="bold"><?php echo $count_expired; ?></h3>
                            <span class="text-danger"><?php echo _l('contract_summary_expired'); ?></span>
                        </div>
                        <div class="col-md-2 col-xs-6 border-right">
                            <h3 class="bold"><?php echo count($expiring); ?></h3>
                                <span class="text-warning"><?php echo _l('contract_summary_about_to_expire'); ?></span>
                            </div>
                            <div class="col-md-2 col-xs-6 border-right">
                                <h3 class="bold"><?php echo $count_recently_created; ?></h3>
                                    <span class="text-success"><?php echo _l('contract_summary_recently_added'); ?></span>
                                </div>
                                <div class="col-md-2 col-xs-6">
                                    <h3 class="bold"><?php echo $count_trash; ?></h3>
                                    <span class="text-muted"><?php echo _l('contract_summary_trash'); ?></span>
                                </div>
                                <div class="clearfix"></div>
                                <hr class="hr-panel-heading" />
                                <div class="col-md-6 border-right">
                                    <h4><?php echo _l('contract_summary_by_type'); ?></h4>
                                    <div class="relative" style="max-height:400px">
                                        <canvas class="chart" height="400" id="contracts-by-type-chart"></canvas>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h4>
                                        <?php echo _l('contract_summary_by_type_value'); ?>
                                        (<span data-toggle="tooltip"
                                            data-title="<?php echo _l('base_currency_string'); ?>"
                                            class="text-has-action">
                                        <?php echo $base_currency->name; ?></span>)
                                    </h4>
                                    <div class="relative" style="max-height:400px">
                                        <canvas class="chart" height="400" id="contracts-value-by-type-chart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="panel_s">
                        <?php echo form_hidden('custom_view'); ?>
                        <div class="panel-body">

                            <div class="row">
                                <!-- Custom modification done by CIJAGANI -->
                                <?php hooks()->do_action('add_contract_filter_dropdown'); ?>
                                <!-- Over -->

                                <div class="col-md-2">
                                    <?php echo render_select('customers',get_customers(),['userid', 'company'],'customers','',['multiple'=>true]); ?>
                                </div>
                                <div class="col-md-3">
                                    <?php echo render_select('contracts_status',$contracts_status,['id', 'name'],'Contract Status','',['multiple'=>true]); ?>
                                </div>
                                <div class="col-md-2">
                                    <?php echo render_select('contracts_types',get_contracts_types(),['id', 'name'],'contracts_types','',['multiple'=>true]); ?>
                                </div>
                                <div class="col-md-2">
                                    <label class="control-label">Period</label>
                                    <div class="form-group select-placeholder">
                                    <select class="selectpicker" name="range" id="range" data-width="100%"<?php echo (isset($onChange) ? 'onchange="'.$onChange.'"' : ''); ?>>
                                    <option value="" selected></option>
                                    <option value='<?php echo json_encode(array(_d(date('Y-m-d')),_d(date('Y-m-d')))); ?>'>
                                    <?php echo _l('today'); ?>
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
                            </div>

                           <?php $this->load->view('admin/contracts/table_html'); ?>
                       </div>
                   </div>
               </div>
           </div>
       </div>
   </div>
   <?php init_tail(); ?>
   <script>
    $(function(){

        var ContractsServerParams = {};
        $.each($('._hidden_inputs._filters input'),function(){
            ContractsServerParams[$(this).attr('name')] = '[name="'+$(this).attr('name')+'"]';
        });

        //custom modification done by CIJAGANI
        ContractsServerParams = {
            "customer_admin" : '[name="customer_admin"]',
            "contracts_status" : '[name="contracts_status"]',
            "customers" : '[name="customers"]',
            "contracts_types" : '[name="contracts_types"]',
            "period" : '[name="range"]',
            "period-from" : '[name="period-from"]',
            "period-to" : '[name="period-to"]',
        }
        // Over

        initDataTable('.table-contracts', admin_url+'contracts/table', undefined, undefined, ContractsServerParams,<?php echo hooks()->apply_filters('contracts_table_default_order', json_encode(array(6,'asc'))); ?>);

        $('select[name="customer_admin"],select[name="contracts_status"], select[name="customers"], select[name="contracts_types"], select[name="range"], input[name="period-from"], input[name="period-to"]').on('change', function(event) {
            event.preventDefault();
            $('.table-contracts').DataTable().ajax.reload();
        });

        new Chart($('#contracts-by-type-chart'), {
            type: 'bar',
            data: <?php echo $chart_types; ?>,
            options: {
                legend: {
                    display: false,
                },
                responsive: true,
                maintainAspectRatio:false,
                scales: {
                    yAxes: [{
                        display: true,
                        ticks: {
                            suggestedMin: 0,
                        }
                    }]
                }
            }
        });
        new Chart($('#contracts-value-by-type-chart'), {
            type: 'line',
            data: <?php echo $chart_types_values; ?>,
            options: {
                responsive: true,
                legend: {
                    display: false,
                },
                maintainAspectRatio:false,
                scales: {
                    yAxes: [{
                        display: true,
                        ticks: {
                            suggestedMin: 0,
                        }
                    }]
                }
            }
        });
    });
</script>
</body>
</html>
