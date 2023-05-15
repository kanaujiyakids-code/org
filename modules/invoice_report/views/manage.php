<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-3">
                <?php echo render_select('staff',$staff,array('staffid',array('firstname','lastname')),_l('staff'),'',array('multiple'=>'true')); ?>
            </div>
            <div class="col-md-3">
                <?php echo render_select('customer',$customer,array('userid','company'),_l('customers'),'',array('multiple'=>'true')); ?>
            </div>
            <div class="col-md-3">
                <label class="control-label">Period</label>
                 <div class="form-group select-placeholder">
                    <select
                    class="selectpicker"
                    name="range"
                    id="range"
                    data-width="100%"<?php echo (isset($onChange) ? 'onchange="'.$onChange.'"' : ''); ?>>
                    <option value="" selected></option>
                    <option value='<?php echo json_encode(
                    array(
                    _d(date('Y-m-d')),
                    _d(date('Y-m-d'))
                    )); ?>'>
                    <?php echo _l('today'); ?>
                 </option>
                 <option value='<?php echo json_encode(
                 array(
                 _d(date('Y-m-d', strtotime('monday this week'))),
                 _d(date('Y-m-d', strtotime('sunday this week')))
                 )); ?>'>
                 <?php echo _l('this_week'); ?>
                </option>
                <option value='<?php echo json_encode(
                array(
                _d(date('Y-m-01')),
                _d(date('Y-m-t'))
                )); ?>'>
                <?php echo _l('this_month'); ?>
                </option>
                <option value='<?php echo json_encode(
                array(
                _d(date('Y-m-01', strtotime("-1 MONTH"))),
                _d(date('Y-m-t', strtotime('-1 MONTH')))
                )); ?>'>
                <?php echo _l('last_month'); ?>
                </option>
                <option value='<?php echo json_encode(
                array(
                _d(date('Y-m-d',strtotime(date('Y-01-01')))),
                _d(date('Y-m-d',strtotime(date('Y-12-31'))))
                )); ?>'>
                <?php echo _l('this_year'); ?>
                </option>
                <option value='<?php echo json_encode(
                array(
                _d(date('Y-m-d',strtotime(date(date('Y',strtotime('last year')).'-01-01')))),
                _d(date('Y-m-d',strtotime(date(date('Y',strtotime('last year')). '-12-31'))))
                )); ?>'>
                <?php echo _l('last_year'); ?>
                </option>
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
                <label for="active"><?php echo _l('invoice_dt_table_heading_status') ?></label>
                <select class="form-control selectpicker" name="status" data-non-selected-text="<?php echo _l('all') ?>" multiple>
                    <?php foreach ($status as $s) {
                        ?> <option value="<?php echo $s; ?>"><?php echo format_invoice_status($s,'',false); ?></option> <?php
                    } ?>
                </select>
            </div>

        </div>
        <div class="row">
            <div class="col-md-3">
                <button class="btn btn-info" id="filter">Filter</button>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="panel_s">
                    <div class="panel-body">
                       
                    <div class="row">
                        <?php render_datatable([                                   
                           _l('invoice_dt_table_heading_number'), 
                           _l('client'),
                           _l('invoice_payments_table_date_heading'),
                           _l('invoice_data_duedate'),
                           _l('stock_name'),
                           _l('invoice_table_quantity_heading'),
                           _l('invoice_table_amount_heading'),
                           _l('reports_sales_dt_items_customers_amount_with_tax'),
                           _l('invoice_total_tax'),
                           _l('cgst'),
                           _l('igst'),
                           _l('sgst'),
                           _l('invoice_dt_table_heading_status'),
                           _l('creator')
                       ], 'invoice_report'); ?>
                   </div>
                    </div>                                          
               </div>
           </div>
       </div>
   </div>
</div>
</div>
<?php init_tail(); ?>

<script type="text/javascript">
    
    $(function(){
        var ServerParams = {
            "staff": "[name='staff']", 
            "customer": "[name='customer']",
            "period" : "[name='range']",
            "period-from" : "[name='period-from']",
            "period-to" : "[name='period-to']",
            "status" : "[name='status']"
        };

        initDataTable('.table-invoice_report',admin_url+"invoice_report/table",[2,3,4,5,6,7,8,9,10,11,12,13], [0],ServerParams);

        $('#filter').on('click',function(){
            $('.table-invoice_report').DataTable().ajax.reload();
        })
    });

</script>
