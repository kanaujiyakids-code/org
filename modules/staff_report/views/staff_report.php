<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-3">
                <?php echo render_select('staff',$staff,array('staffid',array('firstname','lastname')),_l('staff'),'',array('multiple'=>'true')); ?>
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
            <div class="col-md-3 mtop25">
                <button class="btn btn-info" id="filter">Filter</button>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="panel_s">
                    <div class="panel-body">

                        <?php render_datatable([
                        _l('customer_executive'),
                        _l('database'),
                        _l('leads'),
                        _l('proposal'),
                        _l('invoice'),
                        _l('payment'),
                        _l('tickets'),                        
                        ], 'staff_report'); ?>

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
            "period" : "[name='range']",
            "period-from" : "[name='period-from']",
            "period-to" : "[name='period-to']"
        };

        initDataTable('.table-staff_report',admin_url+"staff_report/table", [0], [0],ServerParams);

        $('#filter').on('click',function(){
            $('.table-staff_report').DataTable().ajax.reload();
        })
    });

</script>
