<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<?php init_head(); ?>

<div id="wrapper">

	<div class="content">

		<div class="row">

			<div class="col-md-12">

				<div class="panel_s">

					<div class="panel-body">

						<div class="row">
                        <div class="col-lg-3 leads-filter-column">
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

						<div class="clearfix"></div>

						<hr class="hr-panel-heading" />

						<div class="clearfix"></div>

						<?php

                     $table_data = array(

                        '#',

                        'Name',

                        'Total Customers',

                        'New Customers',

                        'Total Serial No.',

                        'Active AMC',

                        'Inactive AMC',

                        'Active TSS',

                        'Inactive TSS',

                        'Active OTP',

                        'Inactive OTP'

                        );



                        $custom_fields = get_custom_fields('proposals',array('show_on_table'=>1));

                        foreach($custom_fields as $field){

                           array_push($table_data,$field['name']);

                        }

                        render_datatable($table_data,'accounts_manager',

                        array('customizable-table'),

                        array(

                           'id'=>'table-accounts_manager',

                           'data-last-order-identifier'=>'accounts_manager',

                           'data-default-order'=>get_table_last_order('accounts_manager'),

                           ));

                     ?>

					</div>

				</div>

			</div>

		</div>

	</div>

<?php init_tail(); ?>

<div id="convert_helper"></div>

<script>

$(function() {
    let accountsManagerTable = initDataTable('.table-accounts_manager', admin_url + 'reports/table', ['undefined'], [6, 'desc']);
    
    function reloadDataTable() {
        // Get the selected date range
        const dateRange = $('select[name="range"]').val();
        let startDate = '';
        let endDate = '';

        // Determine the start and end dates
        if (dateRange === 'period') {
            startDate = $('[name="period-from"]').val();
            endDate = $('[name="period-to"]').val();
            console.log(`Custom Period: ${startDate} to ${endDate}`);
        } else if (dateRange) {
            const parsedDateRange = JSON.parse(dateRange);
            startDate = parsedDateRange[0];
            endDate = parsedDateRange[1];
            console.log(`Predefined Range: ${startDate} to ${endDate}`);
        }

        // Update DataTable's AJAX request
        accountsManagerTable.on('preXhr.dt', function(e, settings, data) {
            data.from_date = startDate;
            data.to_date = endDate;
        });

        // Reload the DataTable
        accountsManagerTable.ajax.reload(null, false);
    }

    // Show or hide the period fields based on range selection
    $('select[name="range"]').on('change', function () {
        const selectedRange = $(this).val();
        if (selectedRange === 'period') {
            $('.period').removeClass('hide');
        } else {
            $('.period').addClass('hide');
            $('[name="period-from"]').val('');
            $('[name="period-to"]').val('');
        }

        reloadDataTable(); // Reload the table whenever range changes
    });

    // Event listeners for 'period' fields
    $('[name="period-from"], [name="period-to"]').on('change', function () {
        const startDate = $('[name="period-from"]').val();
        const endDate = $('[name="period-to"]').val();

        if (startDate && endDate) {
            reloadDataTable(); // Reload table when both dates are selected
        }
    });
});


</script> 

</body>

</html>

