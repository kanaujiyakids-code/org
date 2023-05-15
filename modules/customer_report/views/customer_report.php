<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-3">
                <?php echo render_select('customer_admins',get_all_customer_admin(),array('staff_id',array('firstname','lastname')),_l('customer_admins'),'',array('multiple'=>'true')); ?>
            </div>
            <div class="col-md-3">
                <?php echo render_select('customer',$customer,array('userid','company'),_l('customers'),'',array('multiple'=>'true')); ?>
            </div>
            <div class="col-lg-3 leads-filter-column">
                <label for="">Date</label>
                <?php
                // Function to get dynamic date ranges
                function getDateRanges() {
                $today = date('Y-m-d');
                $startOfWeek = date('Y-m-d', strtotime('monday this week'));
                $endOfWeek = date('Y-m-d', strtotime('sunday this week'));
                $startOfMonth = date('Y-m-01');
                $endOfMonth = date('Y-m-t');
                $startOfLastMonth = date('Y-m-01', strtotime('first day of last month'));
                $endOfLastMonth = date('Y-m-t', strtotime('last day of last month'));
                $startOfYear = date('Y-01-01');
                $endOfYear = date('Y-12-31');
                $startOfLastYear = date('Y-01-01', strtotime('-1 year'));
                $endOfLastYear = date('Y-12-31', strtotime('-1 year'));

                return [
                    'today' => [$today, $today],
                    'this_week' => [$startOfWeek, $endOfWeek],
                    'this_month' => [$startOfMonth, $endOfMonth],
                    'last_month' => [$startOfLastMonth, $endOfLastMonth],
                    'this_year' => [$startOfYear, $endOfYear],
                    'last_year' => [$startOfLastYear, $endOfLastYear],
                ];
                }

                
                // Get date ranges
                $dateRanges = getDateRanges();
                ?>

                <div class="select-placeholder">
                <select name="range" id="range" class="selectpicker" data-width="100%">
                <option value="" selected>Date</option>
                    <?php foreach ($dateRanges as $key => $dates): ?>
                            <option value="<?php echo htmlspecialchars(json_encode($dates)); ?>" >
                            <?php echo _l($key); ?>
                            </option>
                    <?php endforeach; ?>
                    <option value="period"><?php echo _l('period_datepicker'); ?></option>
                </select>
                </div>
                <div class="row mtop15">
                <div class="col-md-12 period hide">
                    <?php echo render_date_input('period-from'); ?>
                </div>
                <div class="col-md-12 period hide">
                    <?php echo render_date_input('period-to'); ?>
                </div>
                </div>

            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="panel_s">
                    <div class="panel-body">

                        <?php render_datatable([
                        _l('staff'),
                        _l('compnay'),
                        _l('contracts'),
                        _l('total_invoice'),
                        _l('payment'),
                        _l('proposals'),
                        _l('estimate'),
                        _l('project'),                        
                        _l('ticket'),                        
                        "Amount",                        
                        ], 'customer_report_table'); ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php init_tail(); ?>
<script type="text/javascript">
    
$(function () {
    // Initialize DataTable
    let customer_reportTable = initDataTable('.table-customer_report_table', admin_url + 'customer_report/table', ['undefined'], [7, 'desc']);

    // Event listener for 'range' selection
    $('select[name="range"]').on('change', function () {
        const selectedRange = $(this).val();
        
        if (selectedRange === 'period') {
            $('.period').removeClass('hide');
        } else {
            $('.period').addClass('hide');
            $('[name="period-from"]').val('');
            $('[name="period-to"]').val('');
        }
        reloadDataTable(); // Reload table whenever range changes
    });

    // Event listeners for 'period' fields
    $('[name="period-from"], [name="period-to"]').on('change', function () {
        reloadDataTable(); // Reload table when either date is changed
    });

    // Function to reload the DataTable
    function reloadDataTable() {
        const dateRange = $('select[name="range"]').val();
        const customer_admins = $('[name="customer_admins"]').val();
        const customer = $('[name="customer"]').val();
        
        let startDate = '';
        let endDate = '';

        if (dateRange === 'period') {
            startDate = $('[name="period-from"]').val();
            endDate = $('[name="period-to"]').val();
        } else if (dateRange) {
            const parsedDateRange = JSON.parse(dateRange);
            startDate = parsedDateRange[0];
            endDate = parsedDateRange[1];
        }

        customer_reportTable.on('preXhr.dt', function (e, settings, data) {
            data.customer_admins = customer_admins || '';
            data.customer = customer || '';
            data.startDate = startDate || '';
            data.endDate = endDate || '';
        });

        // console.log({ customer_admins, customer, startDate, endDate });

        customer_reportTable.ajax.reload(null, false);
    }

    $('[name="customer_admins"], [name="view_status[]"], [name="customer"], [name="custom_view"]').on('change', function() {
        reloadDataTable();
    });
});


</script>
