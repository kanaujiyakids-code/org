<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
<div class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="panel_s">
            <div class="panel-body">
                <div class="tab-content">
                <input type="hidden" name="status" id="chart-status">
                <div class="col-md-3">
                    <?php
                    echo render_select('customer_admin', get_all_customer_admin(), array('staff_id', array('firstname', 'lastname')), 'customer_admin', '');
                    ?>
                </div>
                
                <div class="col-md-3">
                    <label for="period_from">From Date</label>
                    <?php echo render_date_input('period_from'); ?>
                </div>
                <div class="col-md-3">
                    <label for="period_to">To Date</label>
                    <?php echo render_date_input('period_to'); ?>
                </div>

                <div class="col-md-3">
                    <?php echo render_select('contracts_types',get_contracts_types(),['id', 'name'],'contracts_types','',['multiple'=>true]); ?>
                </div>

                <input type="hidden" name="status" id="chart-status">
                <input type="hidden" name="show_completed" id="chart-show-completed" value="0">

                    <canvas id="staffChart" height="100"></canvas>
                    <hr></hr>

                    <div class="clearfix"></div>

                    <?php

                            $table_data = array(
                                'User ID',
                                'Company',
                                'City',
                                'Last Contacted<span id="status-label"></span>'
                            );

                            $custom_fields = get_custom_fields('proposals',array('show_on_table'=>1));

                            foreach($custom_fields as $field){

                            array_push($table_data,$field['name']);

                            }

                            render_datatable($table_data,'clients_report',

                            array('customizable-table'),

                            array(

                            'id'=>'table-clients_report',

                            'data-last-order-identifier'=>'clients_report',

                            'data-default-order'=>get_table_last_order('clients_report'),

                        ));

                    ?>
                </div>
            </div>
            </div>
        </div>
    </div>
</div>
</div>

<?php init_tail(); ?>

<!-- Load Chart.js and DataLabels plugin -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>

<script>
    Chart.register(ChartDataLabels);
    let chart; // Global chart instance

    function renderChart(summary) {
        const ctx = document.getElementById('staffChart').getContext('2d');
        if (chart) chart.destroy();

        const labels = ['Visits', 'Reminders', 'Proposals', 'Tickets', 'Engaged Customers'];
        const statusKeys = ['visit', 'reminder', 'proposal', 'ticket', 'engaged_customers'];

        chart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Total',
                        backgroundColor: '#62518f',
                        borderColor: '#000',
                        borderWidth: 1,
                        data: [
                            summary.clients_total,
                            summary.clients_total,
                            summary.clients_total,
                            summary.clients_total,
                            summary.clients_total
                        ]
                    },
                    {
                        label: 'Completed/Set',
                        backgroundColor: '#48c7ec',
                        borderColor: '#000',
                        borderWidth: 1,
                        data: [
                            summary.visits_done,
                            summary.reminders_done,
                            summary.proposals_sent,
                            summary.ticket_done,
                            summary.engaged_customers
                        ]
                    }
                ]
            },
            options: {
                responsive: true,
                // inside chart.options.onClick
                onClick: function (event, elements) {
                    if (elements.length > 0) {
                        const index = elements[0].index;
                        const datasetIndex = elements[0].datasetIndex;
                        const status = statusKeys[index];
                        const showOnlyCompleted = datasetIndex === 1;

                        $('#chart-status').val(status);
                        $('#chart-show-completed').val(showOnlyCompleted ? '1' : '0');

                        updateLastContactedLabel();
                        $('.table-clients_report').DataTable().ajax.reload();
                        triggerFetchSummary(); // Fetch new summary with filters
                    }
                },

                plugins: {
                    legend: { display: true },
                    datalabels: {
                        color: '#000',
                        anchor: 'end',
                        align: 'top',
                        formatter: value => value,
                        font: { weight: 'bold' }
                    }
                },
                scales: {
                    x: { stacked: false },
                    y: { beginAtZero: true }
                }
            },
            plugins: [ChartDataLabels]
        });
    }


    function triggerFetchSummary() {
        const staffId = $('#customer_admin').val();
        const contractTypes = $('#contracts_types').val();
        const status = $('#chart-status').val();
        const period_from = $('#period_from').val();
        const period_to = $('#period_to').val();
        const show_completed = $('#chart-show-completed').val();

        fetchSummary(staffId, period_from, period_to, contractTypes, status, show_completed);
    }

    function fetchSummary(staffId = '', period_from = '', period_to = '', contracts_types = [], status = '', show_completed = '0') {
        $.ajax({
            url: '<?= admin_url('client_report/get_summary') ?>',
            type: 'GET',
            data: {
                staffid: staffId,
                from_date: period_from,
                to_date: period_to,
                contracts_types: contracts_types,
                status: status,
                show_completed: show_completed
            },
            dataType: 'json',
            success: function (res) {
                if (res.summary) {
                    renderChart(res.summary);
                    console.log(res.summary)
                } else {
                    console.warn('No summary returned');
                }
            },
            error: function (err) {
                console.error('Error fetching summary:', err);
            }
        });
    }


    // Label update for last contacted
    function updateLastContactedLabel() {
        const status = $('#chart-status').val() || 'visit';
        const capitalized = status.charAt(0).toUpperCase() + status.slice(1);
        $('#status-label').text(` (${capitalized})`);

        const labelSelector = '.table-clients_report thead th:contains("Last Contacted")';
        $(labelSelector).html(`Last Contacted<span id="status-label"> (${capitalized})</span>`);
    }

    console.log('From Date',[name="period_from"])

    // Setup DataTable params
    ClientServerParams = {
        "customer_admin": '[name="customer_admin"]',
        "period_from": '[name="period_from"]',
        "period_to": '[name="period_to"]',
        "contracts_types": '[name="contracts_types"]',
        "status": '[name="status"]',
        "show_completed": '[name="show_completed"]'
    };


    $(document).ready(function () {
        $('#chart-status').val('');
        $('#chart-show-completed').val('0');
        
        fetchSummary(); // Initial chart load
        updateLastContactedLabel();

        // Filters and reloads
        $('#customer_admin, #contracts_types').on('change', function () {
            triggerFetchSummary();
            $('.table-clients_report').DataTable().ajax.reload();
        });

        $('#period_from, #period_to').on('change', function () {
            const from = $('#period_from').val();
            const to = $('#period_to').val();
            if (from && to) {
                triggerFetchSummary();
                $('.table-clients_report').DataTable().ajax.reload();
            }
        });

        initDataTable('.table-clients_report', admin_url + 'client_report/table', ['undefined'], ['undefined'], ClientServerParams, [0, 'desc']);
    });


</script>
