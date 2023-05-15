<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<style>
   #myTableId {
      width: 100%;
      border-collapse: collapse;
      margin: 20px 0;
      font-family: Arial, sans-serif;
   }
   #myTableId th, #myTableId td {
      padding: 10px;
      text-align: left;
      border: 1px solid #ddd;
   }

   #myTableId tr.highlight {
      background-color: #f2f2f2;
      color: #333;
   }

   #myTableId {
   width: 100%;
   border-collapse: collapse;
   }

   #myTableId th{
      padding-bottom: 8px !important;
   }

   #myTableId th, #myTableId td {
   border: 1px solid #ddd;
   padding: 8px;
   text-align: left;
   }

   #myTableId th:nth-child(1), #myTableId td:nth-child(1) {
   position: sticky;
   left: 0;
   background-color: #fff;
   z-index: 1;
   }

   #myTableId th:nth-child(2), #myTableId td:nth-child(2) {
   position: sticky;
   left: 150px;
   background-color: #fff;
   z-index: 1;
   }

   #myTableId th:nth-child(3), #myTableId td:nth-child(3) {
   position: sticky;
   left: 200px;
   background-color: #fff;
   z-index: 1;
   }

   #myTableId th:nth-child(4), #myTableId td:nth-child(4) {
   position: sticky;
   left: 250px;
   background-color: #fff;
   z-index: 1;
   }

   #myTableId th:nth-child(5), #myTableId td:nth-child(5) {
   position: sticky;
   left: 300px; 
   background-color: #fff;
   z-index: 1;
   }

   #myTableId th{
      padding: 0px 10px;
   }

   #myTableId {
   display: block;
   overflow-x: auto;
   white-space: nowrap;
   }
</style>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
    <div class="row">
      <div class="col-md-12">
         <div class="panel_s">
         <div class="panel-body">
            <div class="row">
            <form action="lead_summary" method="get" class="mt-4 mb-4">
                <div class="col-lg-3 mb-3">
                    <label for="filter_type">Filter Type</label>
                    <select name="filter_type" id="filter_type" class="form-control">
                        <option value="yearly" <?= (isset($_GET['filter_type']) && $_GET['filter_type'] == 'yearly') ? 'selected' : '' ?>>Financial Year</option>
                        <option value="quarterly" <?= (isset($_GET['filter_type']) && $_GET['filter_type'] == 'quarterly') ? 'selected' : '' ?>>Quarter</option>
                        <option value="monthly" <?= (isset($_GET['filter_type']) && $_GET['filter_type'] == 'monthly') ? 'selected' : '' ?>>Month</option>
                    </select>
                </div>

                <div class="col-lg-3 mb-3">
                    <label for="year">Financial Year</label>
                    <select name="year" id="year" class="form-control">
                        <?php
                        $current_year = date('Y');
                        $current_month = date('m');
                        if ($current_month <= 3) $current_year--;

                        $selected_year = isset($_GET['year']) ? $_GET['year'] : $current_year;

                        for ($year = $current_year; $year >= 2018; $year--) {
                            $selected = ($year == $selected_year) ? 'selected' : '';
                            echo "<option value=\"$year\" $selected>FY $year-" . ($year + 1) . "</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="col-lg-3 mb-3">
                    <label for="quarter">Quarter</label>
                    <select name="quarter" id="quarter" class="form-control">
                        <option value="1" <?= (isset($_GET['quarter']) && $_GET['quarter'] == '1') ? 'selected' : '' ?>>Q1 (Apr-Jun)</option>
                        <option value="2" <?= (isset($_GET['quarter']) && $_GET['quarter'] == '2') ? 'selected' : '' ?>>Q2 (Jul-Sep)</option>
                        <option value="3" <?= (isset($_GET['quarter']) && $_GET['quarter'] == '3') ? 'selected' : '' ?>>Q3 (Oct-Dec)</option>
                        <option value="4" <?= (isset($_GET['quarter']) && $_GET['quarter'] == '4') ? 'selected' : '' ?>>Q4 (Jan-Mar)</option>
                    </select>
                </div>

                <div class="col-lg-3 mb-3">
                    <label for="month">Month</label>
                    <select name="month" id="month" class="form-control">
                        <?php
                        for ($m = 1; $m <= 12; $m++) {
                            $monthName = date('F', mktime(0, 0, 0, $m, 10));
                            $selected = (isset($_GET['month']) && $_GET['month'] == $m) ? 'selected' : '';
                            echo "<option value=\"$m\" $selected>$monthName</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="col-lg-3 mb-3">
                    <?php
                    $selected_admin_ids = isset($_GET['admin_id']) ? (is_array($_GET['admin_id']) ? $_GET['admin_id'] : explode(',', $_GET['admin_id'])) : [];

                    echo render_select(
                        'admin_id',
                        get_all_customer_admin(),
                        array('staff_id', array('firstname', 'lastname')),
                        'Staff',
                        $selected_admin_ids
                    );
                    ?>
                </div>

                <div class="col-lg-2 d-flex align-items-end" style="margin-top: 26px;">
                    <input type="submit" value="Submit" class="btn btn-info w-100">
                </div>
            </form>


            </div>
            <hr class="hr-panel-heading" />
            <div class="clearfix"></div>
            <?php
                $table_data = array();

                // Table Header
                $table_data[] = 'Source Name';
                $table_data[] = 'Total Leads';
                $table_data[] = 'Converted Leads';
                $table_data[] = 'Open Leads';
                $table_data[] = 'Lost Leads';
                $table_data[] = 'Junk Leads';

                // Set current year and month
                $current_year = date('Y');
                $current_month = date('m');
                if ($current_month <= 3) $current_year--;

                $selected_year = isset($_GET['year']) ? (int)$_GET['year'] : $current_year;
                $filter_type = isset($_GET['filter_type']) ? $_GET['filter_type'] : 'yearly';
                $selected_quarter = isset($_GET['quarter']) ? (int)$_GET['quarter'] : 1;
                $selected_month = isset($_GET['month']) ? (int)$_GET['month'] : (int)date('n');

                // Column types
                $columns = array('Total Leads', 'Converted Leads', 'Open Leads', 'Lost Leads', 'Junk Leads');

                // Determine months based on filter_type
                $months = [];

                if ($filter_type === 'quarterly') {
                    // Quarterly: set months based on selected quarter
                    $quarter_months = [
                        1 => [4, 5, 6],    // Q1: Apr–Jun
                        2 => [7, 8, 9],    // Q2: Jul–Sep
                        3 => [10, 11, 12], // Q3: Oct–Dec
                        4 => [1, 2, 3],    // Q4: Jan–Mar
                    ];
                    $months = $quarter_months[$selected_quarter];
                } elseif ($filter_type === 'monthly') {
                    // Monthly: only selected month
                    $months = [$selected_month];
                } else {
                    // Yearly: full FY from Apr to Mar
                    for ($m = 4; $m <= 12; $m++) $months[] = $m;
                    for ($m = 1; $m <= 3; $m++) $months[] = $m;
                }

                // Add columns for each selected month
                foreach ($months as $month) {
                    $month_name = '<span style="color: #566de2;">' . date("M", mktime(0, 0, 0, $month, 1)) . '</span>';
                    foreach ($columns as $column) {
                        $table_data[] = $month_name . ' ' . $column;
                    }
                }

                // Custom Fields
                $custom_fields = get_custom_fields('lead_summary', array('show_on_table' => 1));
                foreach ($custom_fields as $field) {
                    $table_data[] = $field['name'];
                }

                // Render Data Table
                render_datatable($table_data, 'lead_summary', [], [], 'myTableId');
            ?>

            <hr class="hr-panel-heading" />
            <div class="clearfix"></div>
            <div class="col-lg-12">
               <div class="col-lg-12" id="monthlyChartContainer" style="height: 100%; width: 100%;"></div>
               <br></br>
               <div class="mt-4"></div>
               <div class="col-lg-12" id="sourceChartContainer" style="height: 500px; width: 100%;"></div>
            </div>
         </div>

         </div>
      </div>
   </div>
</div>
<?php init_tail(); ?>
<div id="convert_helper"></div>
<script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
<script>
    $(function() {
        var urlParams = new URLSearchParams(window.location.search);
        var year = urlParams.get('year');
        var admin_id = urlParams.get('admin_id');
        var Proposals_ServerParams = {
            year: year,
            admin_id: admin_id
        };
        var dataTableUrl = admin_url + 'reports/table9' + '?year=' + encodeURIComponent(Proposals_ServerParams.year) + '&admin_id=' + encodeURIComponent(Proposals_ServerParams.admin_id);

        if (year) {
            initDataTable('.table-lead_summary', dataTableUrl, ['undefined'], [6, 'desc']);
        } else {
            initDataTable('.table-lead_summary', admin_url + 'reports/table9', ['undefined'], [2, 'desc']);
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        const table = document.getElementById('myTableId');
        if (table) {
            table.addEventListener('click', function(event) {
                if (event.target.tagName.toLowerCase() === 'td') {
                    let row = event.target.parentElement;
                    let rows = table.getElementsByTagName('tr');
                    for (let r of rows) {
                        r.classList.remove('highlight');
                    }
                    row.classList.add('highlight');
                }
            });
        }
    });


    const selectElement = document.querySelector('select[name="year"]');
    let selectedText = selectElement.options[selectElement.selectedIndex].text;
    selectElement.addEventListener('change', function() {
        selectedText = selectElement.options[selectElement.selectedIndex].text;
        chart.render();
    });

    let leadinyear;
    var urlParams = new URLSearchParams(window.location.search);
    var years = urlParams.get('year');
    if (years) {
        leadinyear = years;
    } else {
        leadinyear = new Date().getFullYear();
    }

    var monthly_leads = <?php echo json_encode($monthly_leads); ?> ;


    window.onload = function () {
        var dataPointsTotal = [];
        var dataPointsConverted = [];
        var dataPointsOpen = [];
        var dataPointsLost = [];
        var dataPointsJunk = [];

        <?php
        if (isset($monthly_leads) && !empty($monthly_leads)) {
            foreach ($monthly_leads as $lead) {
                $month_label = date('M', mktime(0, 0, 0, $lead['month'], 10));

                echo "dataPointsTotal.push({ label: '".$month_label."', y: ".$lead['leads_count']." });";
                echo "dataPointsConverted.push({ label: '".$month_label."', y: ".$lead['converted_lead']." });";
                echo "dataPointsOpen.push({ label: '".$month_label."', y: ".$lead['open_lead']." });";
                echo "dataPointsLost.push({ label: '".$month_label."', y: ".$lead['lost_lead']." });";
                echo "dataPointsJunk.push({ label: '".$month_label."', y: ".$lead['junk_lead']." });";
            }
        }
        ?>

        var monthlyChart = new CanvasJS.Chart("monthlyChartContainer", {
            animationEnabled: true,
            title: {
                text: "Monthly Leads Created in " + selectedText,
                fontSize: 20,
                fontFamily: "Arial, sans-serif",
                fontWeight: "bold",
                fontColor: "#333333",
            },
            axisX: {
                title: "Month (Apr to Mar)",
                interval: 1,
                labelAngle: -45
            },
            axisY: {
                title: "Number of Leads",
                includeZero: true,
                // interval: 5
            },
            data: [
                {
                    type: "line",
                    markerSize: 8,
                    name: "Total Leads",
                    showInLegend: true,
                    color: "#8e7cc3",
                    dataPoints: reorderDataPoints(dataPointsTotal),
                    indexLabel: "{y}",
                    indexLabelFontSize: 14,
                    indexLabelPlacement: "outside"
                },
                {
                    type: "line",
                    markerSize: 8,
                    name: "Converted Leads",
                    showInLegend: true,
                    color: "#7cb342",
                    dataPoints: reorderDataPoints(dataPointsConverted),
                    indexLabel: "{y}",
                    indexLabelFontSize: 14,
                    indexLabelPlacement: "outside"
                },
                {
                    type: "line",
                    markerSize: 8,
                    name: "Open Leads",
                    showInLegend: true,
                    color: "#28B8DA",
                    dataPoints: reorderDataPoints(dataPointsOpen),
                    indexLabel: "{y}",
                    indexLabelFontSize: 14,
                    indexLabelPlacement: "outside"
                },
                {
                    type: "line",
                    markerSize: 8,
                    name: "Lost Leads",
                    showInLegend: true,
                    color: "#FF0000", 
                    dataPoints: reorderDataPoints(dataPointsLost),
                    indexLabel: "{y}",
                    indexLabelFontSize: 14,
                    indexLabelPlacement: "outside"
                },
                {
                    type: "line",
                    markerSize: 8,
                    name: "Junk Leads",
                    showInLegend: true,
                    color: "#FFD700", 
                    dataPoints: reorderDataPoints(dataPointsJunk),
                    indexLabel: "{y}",
                    indexLabelFontSize: 14,
                    indexLabelPlacement: "outside",
                },
                

            ]
        });

        monthlyChart.render();
    };


    function reorderDataPoints(dataPoints) {
        var reorderedData = [];
        for (var i = 0; i < 12; i++) {
            reorderedData.push({
                label: getMonthName(i + 4),
                y: 0
            });
        }

        dataPoints.forEach(function(data) {
            var index = getMonthIndex(data.label);
            reorderedData[index].y = data.y;
        });

        return reorderedData;
    }

    var leadSourcesData = <?php echo json_encode($lead_sources_data); ?> ;


    var chartData = {};

    leadSourcesData.forEach(function(row) {
        var source = row.name;
        var month = row.month;
        var count = parseInt(row.lead_count);

        if (!chartData[source]) {
            chartData[source] = Array(12).fill(0); 
        }

        var financialYearIndex = (month - 4 + 12) % 12;
        chartData[source][financialYearIndex] = count;
    });

    var dataPoints = [];

    for (var source in chartData) {
        if (chartData.hasOwnProperty(source)) {
            var dataPointsForSource = chartData[source].map(function(leadCount, index) {
                return {
                    label: getMonthName(index + 4), 
                    y: leadCount
                };
            });

            dataPoints.push({
                type: "column",
                name: source,
                showInLegend: true,
                toolTipContent: "{name}: {y}",
                dataPoints: dataPointsForSource
            });
        }
    }


    var chart = new CanvasJS.Chart("sourceChartContainer", {

        animationEnabled: true,

        theme: "light2",

        title: {
            text: "Leads by Source - Monthly Breakdown",
            fontSize: 20,
            fontFamily: "Arial, sans-serif",
            fontWeight: "bold",
            fontColor: "#333333",
        },


        axisX: {

            title: "Month",

            interval: 1

        },

        axisY: {

            title: "Number of Leads",

            includeZero: true

        },

        legend: {

            cursor: "pointer",

            itemclick: function(e) {

                if (typeof(e.dataSeries.visible) === "undefined" || e.dataSeries.visible) {

                    e.dataSeries.visible = false;

                } else {

                    e.dataSeries.visible = true;

                }

                chart.render();

            }

        },

        data: dataPoints

    });

    chart.render();

    function getMonthIndex(monthName) {
        var months = ["Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec", "Jan", "Feb", "Mar"];
        return months.indexOf(monthName);
    }

    function getMonthName(month) {
        var months = ["Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec", "Jan", "Feb", "Mar"];
        return months[(month - 4 + 12) % 12];
    }

</script>