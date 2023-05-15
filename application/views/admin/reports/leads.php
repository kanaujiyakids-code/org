<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<style>
    .relative {
    position: relative;
    height: 400px; /* Set a fixed height or adjust as necessary */
    overflow: hidden; /* Prevents canvas from overflowing */
}

#leads-monthly {
    width: 100% !important;
    height: 100% !important;
}
</style>
<div id="wrapper">
   <div class="content">
      <div class="row">
         <div class="col-md-12">
            <div class="panel_s">
               <p class="text-info inline-block" data-placement="bottom" data-toggle="tooltip" data-title="<?php echo _l('leads_report_converted_notice'); ?>"><i class="fa fa-question-circle"></i></p>
               <div class="panel-body">
                  <a href="<?php echo admin_url('reports/leads?type=staff'); ?>" class="btn btn-success"><?php echo _l('switch_to_general_report'); ?></a>
               </div>
            </div>
         </div>
         <div class="col-md-12">
            <div class="panel_s">
               <div class="panel-body">
               <div class="col-md-3 col-sm-5">
               <select name="year" class="selectpicker" data-none-selected-text="'._l('dropdown_non_selected_tex').'">
                    <?php
                    $currentYear = date('Y');
                    for ($y = $currentYear - 6; $y <= $currentYear; $y++) {
                        $_selected = ($y == $currentYear) ? ' selected' : '';
                        echo '  <option value="' . $y . '"'.$_selected.'>' . $y . '</option>' . PHP_EOL;
                    }
                    ?>
                </select>
                </div>
                <div class="col-md-3 col-sm-5">
                <select name="month" class="selectpicker" data-none-selected-text="'._l('dropdown_non_selected_tex').'">
                    <?php
                    for ($m = 1; $m <= 12; $m++) {
                        $_selected = ($m == date('m')) ? ' selected' : '';
                        echo '  <option value="' . $m . '"'.$_selected.'>' . _l(date('F', mktime(0, 0, 0, $m, 1))) . '</option>' . PHP_EOL;
                    }
                    ?>
                </select>
                </div>
                <div class="col-md-3 col-sm-5">
                    <?php echo render_select('staff_id', $get_all_staff, array('staffid', array('firstname', 'lastname')), '', '', array('data-width' => '100%', 'data-none-selected-text' => 'Select Staff'), array(), '', '', true); ?>
                </div>
               </div>
            </div>
         </div>
         <div class="col-md-6 animated fadeIn">
            <div class="panel_s">
               <div class="panel-heading">
                  <?php echo _l('report_this_week_leads_conversions'); ?>
               </div>
               <div class="panel-body">
                  <canvas class="leads-this-week" height="150" id="leads-this-week"></canvas>
               </div>
            </div>
         </div>
         <div class="col-md-6 animated fadeIn">
            <div class="panel_s">
               <div class="panel-heading">
                  <?php echo _l('report_leads_sources_conversions'); ?>
               </div>
               <div class="panel-body">
                  <canvas class="leads-sources-report" height="150" id="leads-sources-report"></canvas>
               </div>
               <p style="margin-left: 26px;">Total Conversion: <span id="total_source"></span></p>
            </div>
         </div>
         <div class="col-md-12 animated fadeIn">
            <div class="panel_s">
               <div class="panel-heading">
                  <?php echo _l('report_leads_monthly_conversions'); ?>
               </div>
               <div class="panel-body">
                  <div class="row">
                     <div class="col-md-3 leads-filter-column">
                        <?php
                           $selected = array();
                           if($this->input->get('status')) {
                            $selected[] = $this->input->get('status');
                           } else {
                            foreach($statuses as $key => $status) {
                              if($status['isdefault'] == 0) {
                                $selected[] = $status['id'];
                              } else {
                                $statuses[$key]['option_attributes'] = array('data-subtext'=>_l('leads_converted_to_client'));
                              }
                            }
                           }
                           echo '<div id="leads-filter-status">';
                           echo render_select('view_status[]',$statuses,array('id','name'),'',$selected,array('data-width'=>'100%','data-none-selected-text'=>_l('leads_all'),'multiple'=>true,'data-actions-box'=>true),array(),'no-mbot','',false);
                           echo '</div>';
                           ?>
                     </div>
                  </div>
                  <div class="relative" style="max-height:400px;">
                     <canvas class="leads-monthly chart mtop20" id="leads-monthly" height="400"></canvas>
                  </div>
                  <p class="mt-4">
                     Total Leads: <a href="#" id="totalLeadsLink" target="_blank"><span class="h5" id="totalLeads"></span></a>
                  </p>
                  <p class="mt-4">
                     Converted Leads: <a href="#" id="totalConversion" target="_blank"><span id="totalConversion"></span></a>
                  </p>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<?php init_tail(); ?>
<script>
let MonthlyLeadsChart;
let weekly_report;
let LeadSource;
$(function() {
    // Set default values for the year and month
let currentYear = new Date().getFullYear();  // Get the current year
let currentMonth = new Date().getMonth() + 1;  // Get the current month (JavaScript months are 0-indexed)

$('select[name="year"]').val(currentYear);  // Set default year to current year
$('select[name="month"]').val(currentMonth);  // Set default month to current month

// Capture values when changes are made
let month = $('select[name="month"]').val();
let year = $('select[name="year"]').val();  // Get the selected year
let staffId = $('select[name="staff_id"]').val() || 0;
let status = $('select[name="view_status[]"]').val();
let statusString = encodeURIComponent(status.join(','));

console.log('Status String : ' + statusString);
$('#totalLeadsLink').attr('href', admin_url + 'reports/lead_report/?month=' + month + '&year=' + year + '&staffid=' + staffId + '&type=' + 'total_leads');
$('#totalConversion').attr('href', admin_url + 'reports/lead_report/?month=' + month + '&year=' + year + '&staffid=' + staffId + '&type=' + 'total_conversion');

// Fetch the report data using the month and year
$.get(admin_url + 'reports/leads_monthly_report/' + month + '/' + year + '/' + staffId + '/' + statusString, function(response) {
    let totalLeadsArray = response.monthly_report.datasets[0].data;
    let convertedLeadsArray = response.monthly_report.datasets[1].data;

    let totalLead = totalLeadsArray.reduce((sum, value) => sum + value, 0);
    let totalConversions = convertedLeadsArray.reduce((sum, value) => sum + value, 0);

    let totalLeads = totalLead - totalConversions;

    document.getElementById('totalLeads').innerHTML = totalLeads;
    document.getElementById('totalConversion').innerHTML = totalConversions;

    let ctx = $('#leads-monthly').get(0).getContext('2d');
    MonthlyLeadsChart = new Chart(ctx, {
        type: 'bar',
        data: response.monthly_report,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            layout: {
                padding: {
                    top: 10, // Adjust this if needed
                    bottom: 30 // Adjust this if needed
                }
            },
            legend: {
                display: true,
            },
            scales: {
                xAxes: [{
                    stacked: false,
                }],
                yAxes: [{
                    stacked: false,
                    ticks: {
                        beginAtZero: true,
                    },
                }],
            },
        },
    });
}, 'json');

// Handle changes to year and month dropdowns
$('select[name="year"], select[name="month"], select[name="staff_id"], select[name="view_status[]"]').on('change', function() {
    let month = $('select[name="month"]').val();
    let year = $('select[name="year"]').val();  // Get the selected year
    let staffId = $('select[name="staff_id"]').val() || 0;
    let status = $('select[name="view_status[]"]').val();
    let statusString = encodeURIComponent(status.join(','));

    $('#totalLeadsLink').attr('href', admin_url + 'reports/lead_report/?month=' + month + '&year=' + year + '&staffid=' + staffId + '&type=' + 'total_leads');
    $('#totalConversion').attr('href', admin_url + 'reports/lead_report/?month=' + month + '&year=' + year + '&staffid=' + staffId + '&type=' + 'total_conversion');

    if (MonthlyLeadsChart) {
        MonthlyLeadsChart.destroy();
    }

    $.get(admin_url + 'reports/leads_monthly_report/' + month + '/' + year + '/' + staffId + '/' + statusString, function(response) {
        let totalLeadsArray = response.monthly_report.datasets[0].data;
        let convertedLeadsArray = response.monthly_report.datasets[1].data;

        let totalLead = totalLeadsArray.reduce((sum, value) => sum + value, 0);
        let totalConversions = convertedLeadsArray.reduce((sum, value) => sum + value, 0);

        let totalLeads = totalLead - totalConversions;

        document.getElementById('totalLeads').innerHTML = totalLeads;
        document.getElementById('totalConversion').innerHTML = totalConversions;

        let ctx = $('#leads-monthly').get(0).getContext('2d');
        MonthlyLeadsChart = new Chart(ctx, {
            type: 'bar',
            data: response.monthly_report,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: {
                    padding: {
                        top: 10, // Adjust this if needed
                        bottom: 30 // Adjust this if needed
                    }
                },
                legend: {
                    display: true,
                },
                scales: {
                    xAxes: [{
                        stacked: false,
                    }],
                    yAxes: [{
                        stacked: false,
                        ticks: {
                            beginAtZero: true,
                        },
                    }],
                },
            },
        });
    }, 'json');
});




    // start pie chart
    $.get(admin_url + 'reports/leads_monthly_report/' + month + '/' + year + '/' + staffId + '/' + statusString, function(response) {
        weekly_report = new Chart($("#leads-this-week"), {
            'type': 'pie',
            data: response.weekly_report,
            option: {
                responsive: true
            }
        });
    }, 'json');

    // Onchange

    $('select[name="year"],select[name="month"], select[name="staff_id"],select[name="view_status[]"]').on('change', function() {
        month = $('select[name="month"]').val();
        let year = $('select[name="year"]').val();
        staffId = $('select[name="staff_id"]').val() || 0;
        let status = $('select[name="view_status[]"]').val();
        let statusString = encodeURIComponent(status.join(','));

        if (weekly_report) {
            weekly_report.destroy();
        }

        $.get(admin_url + 'reports/leads_monthly_report/' + month + '/' + year + '/' + staffId + '/' + statusString, function(response) {
            let ctx = $('#leads-monthly').get(0).getContext('2d');
            weekly_report = new Chart($("#leads-this-week"), {
                'type': 'pie',
                data: response.weekly_report,
                option: {
                    responsive: true
                }
            });
        }, 'json');
    });

    // lead source start

    $.get(admin_url + 'reports/leads_monthly_report/' + month + '/' + year + '/' + staffId + '/' + statusString, function(response) {
        let sourceArray = response.lead_source.datasets[0].data;
        let totalConversions = sourceArray.reduce((sum, value) => sum + value, 0);
        document.getElementById('total_source').innerHTML = totalConversions;
        console.log('Total Conversion : ' + totalConversions);
        let ctx = $('#leads-sources-report').get(0).getContext('2d');
        LeadSource = new Chart(ctx, {
            'type': 'bar',
            data: response.lead_source,
            options: {
                responsive: true,
                legend: {
                    display: false,
                },
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true,
                        }
                    }]
                },
            },
        });
    }, 'json');

    $('select[name="year"],select[name="month"], select[name="staff_id"],select[name="view_status[]"]').on('change', function() {
        month = $('select[name="month"]').val();
        let year = $('select[name="year"]').val();
        staffId = $('select[name="staff_id"]').val() || 0;
        let status = $('select[name="view_status[]"]').val();
        let statusString = encodeURIComponent(status.join(','));

        if (LeadSource) {
            LeadSource.destroy();
        }

        $.get(admin_url + 'reports/leads_monthly_report/' + month + '/' + year + '/' + staffId + '/' + statusString, function(response) {
            let sourceArray = response.lead_source.datasets[0].data;
            let totalConversions = sourceArray.reduce((sum, value) => sum + value, 0);
            document.getElementById('total_source').innerHTML = totalConversions;
            let ctx = $('#leads-sources-report').get(0).getContext('2d');
            LeadSource = new Chart(ctx, {
                'type': 'bar',
                data: response.lead_source,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    legend: {
                        display: false,
                    },
                    scales: {
                        yAxes: [{
                            ticks: {
                                beginAtZero: true,
                            }
                        }]
                    },
                },
            });
        }, 'json');
    });

    // lead source end
});
</script>
</body>
</html>
