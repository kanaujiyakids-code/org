<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="panel-body">
                <p id="showSlideBox" style="cursor:pointer; color:blue; padding-left:1px; margin:0">Switch Assigned User</p>
            </div>
            <div class="col-md-12 slide-box" style="display: none;">
                <div class="panel_s">
                    <div class="panel-body">
                        <div style="width: 200px;" class="col-md-3">
                            <label for="view_assigned"> Sales Exicutive</label>
                            <?php echo render_select('view_assigned', $staff, array('staffid', array('firstname','lastname')), '', $selected_staffid, array('data-width'=>'100%','data-none-selected-text'=>_l('leads_dt_assigned'), 'id' => 'view_assigned'), array(), 'no-mbot'); ?>
                        </div>
                        <div class="col-md-3 support_staff" style="display:none">
                            <label class="control-label">Period</label>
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
                    </div>
                </div>  
            </div>  

            <!-- Leads Panel -->
            <div id="leads-container" class="col-md-7" >
                <?php $this->load->view('admin/matrics_dashboard/partials/leads_block', ['sources' => $sources, 'summary' =>$summary, 'current_user' => $current_user]); ?>
            </div>

            <div id="leads-table" class="col-md-5 panel_s" style="height:438px; overflow-y:auto; background:white; padding:24px;">
                <div>
                <?php
                    $table_data = array();
                    $_table_data = array(
                    '<span class="hide"> - </span><div class="checkbox mass_select_all_wrap"><input type="checkbox" id="mass_select_all" data-to-table="leads"><label></label></div>',
                    array(
                    'name'=>_l('the_number_sign'),
                    'th_attrs'=>array('class'=>'toggleable', 'id'=>'th-number')
                    ),
                    array(
                    'name'=>_l('leads_dt_name'),
                    'th_attrs'=>array('class'=>'toggleable', 'id'=>'th-name')
                    ),
                    );
                    if(is_gdpr() && get_option('gdpr_enable_consent_for_leads') == '1') {
                    $_table_data[] = array(
                        'name'=>_l('gdpr_consent') .' ('._l('gdpr_short').')',
                        'th_attrs'=>array('id'=>'th-consent', 'class'=>'not-export')
                    );
                    }
                    $_table_data[] = array(
                    'name'=>_l('lead_company'),
                    'th_attrs'=>array('class'=>'toggleable', 'id'=>'th-company')
                    );
                    $_table_data[] =   array(
                    'name'=>_l('leads_dt_email'),
                    'th_attrs'=>array('class'=>'toggleable', 'id'=>'th-email')
                    );
                    $_table_data[] =  array(
                    'name'=>_l('leads_dt_phonenumber'),
                    'th_attrs'=>array('class'=>'toggleable', 'id'=>'th-phone')
                    );
                    $_table_data[] =  array(
                    'name'=>_l('leads_dt_lead_value'),
                    'th_attrs'=>array('class'=>'toggleable', 'id'=>'th-lead-value')
                    );
                    $_table_data[] =  array(
                    'name'=>_l('tags'),
                    'th_attrs'=>array('class'=>'toggleable', 'id'=>'th-tags')
                    );
                    $_table_data[] = array(
                    'name'=>_l('leads_dt_assigned'),
                    'th_attrs'=>array('class'=>'toggleable', 'id'=>'th-assigned')
                    );
                    $_table_data[] = array(
                    'name'=>_l('leads_dt_status'),
                    'th_attrs'=>array('class'=>'toggleable', 'id'=>'th-status')
                    );
                    $_table_data[] = array(
                    'name'=>_l('leads_source'),
                    'th_attrs'=>array('class'=>'toggleable', 'id'=>'th-source')
                    );
                    $_table_data[] = array(
                    'name'=>_l('leads_dt_last_contact'),
                    'th_attrs'=>array('class'=>'toggleable', 'id'=>'th-last-contact')
                    );
                    $_table_data[] = array(
                    'name'=>_l('leads_dt_datecreated'),
                    'th_attrs'=>array('class'=>'date-created toggleable','id'=>'th-date-created')
                    );
                    foreach($_table_data as $_t){
                    array_push($table_data,$_t);
                    }
                    $custom_fields = get_custom_fields('lead_matrics',array('show_on_table'=>1));
                    foreach($custom_fields as $field){
                    array_push($table_data,$field['name']);
                    }
                    $table_data = hooks()->apply_filters('lead_matrics_table_columns', $table_data);
                    render_datatable($table_data,'lead_matrics',
                    array('customizable-table'),
                    array(
                    'id'=>'table-lead_matrics',
                    'data-last-order-identifier'=>'lead_matrics',
                    'data-default-order'=>get_table_last_order('lead_matrics'),
                    ));
                    ?>
                    <input type="hidden" name="lead_status" id="lead_status">
                </div>
            </div>

            <!-- Proposals Panel -->
            <div id="proposal-container" class="col-md-7" >
                <?php $this->load->view('admin/matrics_dashboard/partials/proposal_block', ['proposal_summary' =>$proposal_summary]); ?>
            </div>

            <div id="leads-table" class="col-md-5 panel_s" style="height:458px; overflow-y:auto; background:white; padding:24px;">
                <div>
                    <?php
                        $table_data = array(
                            _l('proposal') . ' #',
                            _l('proposal_subject'),
                            _l('proposal_to'),
                            _l('proposal_total'),
                            _l('proposal_date'),
                            _l('proposal_open_till'),
                            _l('tags'),
                            _l('proposal_date_created'),
                            _l('proposal_status'),
                            _l('sale_agent'),
                            _l('Reason for loss'),
                        );

                        $custom_fields = get_custom_fields('proposal_matrics',array('show_on_table'=>1));
                        foreach($custom_fields as $field){
                        array_push($table_data,$field['name']);
                        }

                        $table_data = hooks()->apply_filters('proposal_matrics', $table_data);
                        render_datatable($table_data,'proposal_matrics',[],[
                            'data-last-order-identifier' => 'proposal_matrics',
                            'data-default-order'         => get_table_last_order('proposal_matrics'),
                        ]);
                    ?>
                    <input type="hidden" name="proposal_status" id="proposal_status">
                </div>
            </div>

            <!-- Onsite Visit Panel -->
            <div id="visit-container" class="col-md-7" style="overflow-y:auto;">
                <div class="panel_s">
                    <div class="panel-body" >
                        <p style="font-size: 18px; margin-bottom: 10px; font-weight: bold">AMC Customer Visit Report</p>
                        <canvas id="customerChart" width="400" height="200"></canvas>
                    </div>
                </div>
            </div>

            <div id="visit-table" class="col-md-5 panel_s" style="height:334px; overflow-y:auto; background:white; padding:24px;">                                                                                                                                                                                                                                                                                                                                                                                                                          
                <?php

                    $table_data = array(
                        'User ID',
                        'Company',
                        'City',
                        'Last Contacted<span id="status-label"></span>'
                    );

                    $custom_fields = get_custom_fields('visit_matrics',array('show_on_table'=>1));

                    foreach($custom_fields as $field){array_push($table_data,$field['name']);}

                    render_datatable($table_data,'visit_matrics',array('customizable-table'),

                    array('id'=>'table-visit_matrics','data-last-order-identifier'=>'visit_matrics','data-default-order'=>get_table_last_order('visit_matrics'),

                    ));

                ?>
                <input type="hidden" name="visit_status" id="visit_status">
            </div>


            <div id="visit-container" class="col-md-12" style="overflow-y:auto;">
                <div class="panel_s">
                    <div class="panel-body" >
                    <h4 class="mb-3">
                        <p style="font-size: 18px; margin-bottom: 10px; font-weight: bold">Daily Visits (This Month)</p>
                    </h4>
                    <span>Total Visits : <span id="get_total_visits"><?= $total_visits; ?></span></span>
                        <div class="col-md-3 support_staff" style="display: none;">
                            <label class="control-label">Month</label>
                            <div class="form-group select-placeholder">
                                <select class="selectpicker" name="month" id="month" data-width="100%">
                                    <option value="" selected></option>
                                    <?php
                                    for ($m = 1; $m <= 12; $m++) {
                                        $monthName = date('F', mktime(0, 0, 0, $m, 10)); // Full month name
                                        $year = date('Y');
                                        $from = date("$year-$m-01");
                                        $to   = date("Y-m-t", strtotime("$year-$m-01"));
                                        ?>
                                        <option value='<?php echo json_encode(array($from, $to)); ?>'>
                                            <?php echo $monthName; ?>
                                        </option>
                                    <?php } ?>
                                </select>

                            </div>
                        </div>

                        <canvas id="dailyCallsChart" width="400" height="200"></canvas>
                    </div>
                </div>
            </div>
            
            <div style="display:none">
                <?php

                    $table_data = array(
                        'User ID',
                        'Company',
                        'City',
                        'Last Contacted<span id="status-label"></span>'
                    );

                    $custom_fields = get_custom_fields('inactive_matrics',array('show_on_table'=>1));

                    foreach($custom_fields as $field){array_push($table_data,$field['name']);}

                    render_datatable($table_data,'inactive_matrics',array('customizable-table'),

                    array('id'=>'table-inactive_matrics','data-last-order-identifier'=>'inactive_matrics','data-default-order'=>get_table_last_order('inactive_matrics'),

                    ));
                ?>
            </div>
        </div>
        <input type="hidden" id="current_user" name="current_user" value="<?php echo get_staff_user_id(); ?>">
    </div>
    <i class="fa-solid fa-chart-line"></i>
</div>
<?php init_tail(); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/luxon"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-luxon"></script>
<script>
let staffIdParam = getQueryParam('staff_id');
let staffId = staffIdParam ? parseInt(staffIdParam) : <?= get_staff_user_id(); ?>;
let customerChart; // global

$(function () {
    // âœ… Set initial staff in dropdown
    $('#view_assigned').val(staffId).trigger('change.select2');

    // âœ… Common server params for datatables
    let CustomersServerParams = {
        "current_user":   'input[name="current_user"]',
        "proposal_status":'input[name="proposal_status"]',
        "lead_status":    'input[name="lead_status"]',
        "visit_status":    'input[name="visit_status"]',
        "from_date":      'input[name="period-from"]',
        "to_date":        'input[name="period-to"]'
    };

    // âœ… Init datatables
    window.leadTable = initDataTable(
        '.table-lead_matrics',
        admin_url + 'matrics_dashboard/lead_table',
        ['undefined'], ['undefined'],
        CustomersServerParams, []
    );

    window.proposalTable = initDataTable(
        '.table-proposal_matrics',
        admin_url + 'matrics_dashboard/proposal_table',
        ['undefined'], ['undefined'],
        CustomersServerParams, []
    );

    window.visitTable = initDataTable(
        '.table-visit_matrics',
        admin_url + 'matrics_dashboard/visit_table',
        ['undefined'], ['undefined'],
        CustomersServerParams, []
    );

    window.inactiveTable = initDataTable(
        '.table-inactive_matrics',
        admin_url + 'matrics_dashboard/inactive_table',
        ['undefined'], ['undefined'],
        CustomersServerParams, []
    );

    // âœ… Staff change
    $('#view_assigned').on('change', function () {
        var staffId = $(this).val() || <?= get_staff_user_id(); ?>;
        $('input[name="current_user"]').val(staffId);
        reloadDashboard(staffId);
        leadTable.ajax.reload();
        proposalTable.ajax.reload();
        inactiveTable.ajax.reload();
        visitTable.ajax.reload();
    });
    
    $('#view_assigned').on('change', function () {
        var staffId = $(this).val() || <?= get_staff_user_id(); ?>;

        $.ajax({
            url: "<?= admin_url('matrics_dashboard/get_daily_visits_ajax'); ?>",
            type: "GET",
            data: { staff_id: staffId },
            dataType: "json",
            success: function (response) {
                console.log("Daily Calls:", response);

                // ðŸ‘‰ Example: Update chart with new data
                var labels = response.map(item => item.visit_date);
                var data = response.map(item => item.total_visits);

                dailyCallsChart.data.labels = labels;
                dailyCallsChart.data.datasets[0].data = data;
                dailyCallsChart.update();
            }
        });
    });

    // âœ… Date range quick select
    $('#range').on('change', function () {
        var val = $(this).val();
        if (val && val !== "period") {
            var dates = JSON.parse(val);
            $('[name="period-from"]').val(dates[0]);
            $('[name="period-to"]').val(dates[1]);
            $('.period').addClass('hide');
            reloadDashboard($('#view_assigned').val() || <?= get_staff_user_id(); ?>);
            leadTable.ajax.reload();
            proposalTable.ajax.reload();
            visitTable.ajax.reload();
        } else {
            $('.period').removeClass('hide');
        }
    });

    // âœ… Manual date change
    $('[name="period-from"], [name="period-to"]').on('change', function () {
        var staffId = $('#view_assigned').val() || <?= get_staff_user_id(); ?>;
        reloadDashboard(staffId);
        leadTable.ajax.reload();
        proposalTable.ajax.reload();
        visitTable.ajax.reload();
    });
    
    let lead_status;
    $(document).on('click', '.status-cell', function() {
        lead_status = $(this).data('status');
        $('#lead_status').val(lead_status);
        leadTable.ajax.reload();
    });

    let proposal_status;
    $(document).on('click', '.proposal-status-cell', function() {
        proposal_status = $(this).data('status');
        $('#proposal_status').val(proposal_status);
        proposalTable.ajax.reload();
    });
    
    $('#view_assigned').on('change', function () {
    var staff_id = $('#view_assigned').val() || <?= get_staff_user_id(); ?>;
    console.log("staff id: ", staff_id)
    $.ajax({
            url: '<?= admin_url("matrics_dashboard/get_total_visits_ajax") ?>',
            type: 'GET',
            data: { staff_id: staff_id },
            dataType: 'json',
            success: function (response) {
                // ✅ FIX: Use correct key (total_visits not get_total_visits)
                $('#get_total_visits').text(response.total_visits);
            },
            error: function (xhr, status, error) {
                console.error("AJAX Error:", error);
            }
        });
    });

    // âœ… Initialize chart
    var ctx = document.getElementById("customerChart").getContext("2d");
    customerChart = new Chart(ctx, {
        type: "bar",
        data: {
            labels: ["Total Customers", "Visited", "Pending"],
            datasets: [{
                label: "AMC Customer Visits",
                data: [0, 0, 0], // start empty
                backgroundColor: [
                    "rgba(54, 162, 235, 0.6)",   // blue
                    "rgba(75, 192, 192, 0.6)",   // teal
                    "rgba(255, 99, 132, 0.6)"    // red
                ],
                borderColor: [
                    "rgba(54, 162, 235, 1)",
                    "rgba(75, 192, 192, 1)",
                    "rgba(255, 99, 132, 1)"
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                datalabels: {
                    anchor: "end",
                    align: "top",
                    font: { weight: "bold", size: 14 },
                    color: "#000",
                    formatter: function(value) { return value; }
                }
            },
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 } }
            },
            onClick: function (evt, elements) {
                if (elements.length > 0) {
                    const firstPoint = elements[0];
                    const label = this.data.labels[firstPoint.index];
                    const value = this.data.datasets[firstPoint.datasetIndex].data[firstPoint.index];
                    $('input[name="visit_status"]').val(label);
                    console.log(label)
                    visitTable.ajax.reload();
                }
            }
        }
    });

    // âœ… Load initial data
    var initialStaffId = $('#view_assigned').val() || <?= get_staff_user_id(); ?>;
    reloadDashboard(initialStaffId);


    var dailyCalls = <?php echo json_encode($daily_calls); ?>;

    // Extract labels (dates) and data (counts)
    var labels = dailyCalls.map(function(row) {
        return row.visit_date;
    });

    var data = dailyCalls.map(function(row) {
        return row.total_visits;
    });

    var ctx2 = document.getElementById("dailyCallsChart").getContext("2d");
    var dailyCallsChart = new Chart(ctx2, {
        type: "line",
        data: {
            labels: labels,
            datasets: [{
                label: "Daily Visits",
                data: data,
                borderColor: "rgba(75, 192, 192, 1)",
                backgroundColor: "rgba(75, 192, 192, 0.2)",
                fill: true,
                tension: 0.3,
                borderWidth: 2,
                pointRadius: 4,
                pointBackgroundColor: "rgba(75, 192, 192, 1)"
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: true },
                datalabels: {
                    anchor: "end",
                    align: "top",
                    font: { weight: "bold", size: 12 },
                    color: "#000",
                    formatter: function(value) { return value; }
                }
            },
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 } }
            }
        }
    });

});

// ---------------- Helper functions ----------------

function reloadDashboard(staffId) {
    loadLeads(staffId);
    loadProposals(staffId);
    loadCustomerStats(staffId);
}

function loadLeads(staffId) {
    var from_date = $('[name="period-from"]').val();
    var to_date   = $('[name="period-to"]').val();
    $.ajax({
        url: '<?= admin_url('matrics_dashboard/get_leads_by_staff') ?>',
        type: 'GET',
        data: { staff_id: staffId, from_date: from_date, to_date: to_date },
        success: function (response) { $('#leads-container').html(response); }
    });
}

function loadProposals(staffId) {
    var from_date = $('[name="period-from"]').val();
    var to_date   = $('[name="period-to"]').val();
    $.ajax({
        url: '<?= admin_url('matrics_dashboard/proposals_summary') ?>',
        type: 'GET',
        data: { staff_id: staffId, from_date: from_date, to_date: to_date },
        success: function (response) { $('#proposal-container').html(response); }
    });
}

function loadCustomerStats(staffId) {
    var from_date = $('[name="period-from"]').val();
    var to_date   = $('[name="period-to"]').val();
    $.ajax({
        url: '<?= admin_url('matrics_dashboard/visit_to_amc_customer') ?>',
        type: 'GET',
        data: { staff_id: staffId, from_date: from_date, to_date: to_date },
        dataType: 'json',
        success: function (data) {
            if (!data) {
                customerChart.data.datasets[0].data = [0, 0, 0];
            } else {
                customerChart.data.labels = ["Total Customers", "Visited", "Pending"];
                customerChart.data.datasets[0].data = [
                    data.total_customers,
                    data.visited,
                    data.pending
                ];
            }
            customerChart.update();
        }
    });
}

function getQueryParam(param) {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get(param);
}

$('#showSlideBox').on('click', function() {
    $('.slide-box').slideToggle();
});
</script>
