<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
    <div id="wrapper">
        <div class="content">
            <div class="row">
                <div class="col-md-12">
                    <div class="panel-body _buttons">
                        <div class="clearfix"></div>
                            <div class="panel_s">
                                <div class="panel-body">
    
                                    <div class="row">
                                        <div class="col-md-3">
                                        <?php echo render_select('customer_admin', get_all_customer_admin(), ['staff_id', ['firstname', 'lastname']], 'customer_admin', ''); ?>
                                        </div>
                                        <div class="col-md-3">
                                            <?php echo render_select('contracts_types',get_contracts_types(),['id', 'name'],'contracts_types','',['multiple'=>true]); ?>
                                        </div>
                                        <div class="col-md-3">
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
                                    <hr class="hr-panel-heading" />
                                    <?php $this->load->view('admin/leads/table_html'); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="lead_contract_modal" tabindex="-1" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <!-- Modal header if needed -->
                <div class="modal-body" id="contract_edit_body">
                    <!-- AJAX-loaded content goes here -->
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

        console.log("Customer Admin Selector:", ContractsServerParams.customer_admin);
        // Over

        initDataTable('.table-lead_contract_table', admin_url+'leads/lead_contract_table?from_page=lead_contract', undefined, undefined, ContractsServerParams, <?php echo hooks()->apply_filters('contracts_table_default_order', json_encode(array(6,'asc'))); ?>);


        $('select[name="customer_admin"],select[name="contracts_status"], select[name="customers"], select[name="contracts_types"], select[name="range"], input[name="period-from"], input[name="period-to"]').on('change', function(event) {
            event.preventDefault();
            $('.table-lead_contract_table').DataTable().ajax.reload();
        });

    });
    

    $(document).on('click', '.edit-contract', function(e) {
    e.preventDefault();
    var contractId = $(this).data('id');

    $.ajax({
        url: admin_url + 'leads/get_contract_details/' + contractId,
        method: 'GET',
        dataType: 'html',
        headers: { 'X-Requested-With': 'XMLHttpRequest' }, // For CodeIgniter to detect AJAX
        success: function(response) {
            $('#contract_edit_body').html(response); // You need this div in your modal
            $('#lead_contract_modal').modal('show');
        },
        error: function(xhr) {
            console.log('Error response:', xhr.responseText);
            alert_float('danger', 'Failed to fetch contract details');
        }
    });
});





</script>
</body>
</html>
