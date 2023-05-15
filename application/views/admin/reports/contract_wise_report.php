<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
    <?php init_head(); ?>
    <link rel="stylesheet" href="https://cdn.datatables.net/fixedheader/3.4.0/css/fixedHeader.dataTables.min.css">
    <div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="panel_s">
                    <div class="panel-body">
                    <div class="tab-content">
                        <div class="row" id="leads-table">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-3 leads-filter-column">
                                        <?php
                                        echo render_select('customer_admin', get_all_customer_admin(), array('staff_id', array('firstname', 'lastname')), 'customer_admin', '');
                                        ?>
                                    </div>

                                    <div class="col-md-3 leads-filter-column">
                                        <?php echo render_select('customers',get_customers(),['userid', 'company'],'customers','',['multiple'=>true]); ?>
                                    </div>
                                </div>
                            </div>
                            <div class="clearfix"></div>
                            <hr class="hr-panel-heading" />
                            <div class="col-md-12">
                                <?php

                                    $table_data = array(
                                        '#',
                                        'Clients',
                                        'Serial No.',
                                        'TSS Silver',
                                        'TSS Gold',
                                        'TSS Auditor',
                                        'AMC Silver Basic',
                                        'AMC Silver Advance',
                                        'AMC Silver Remote',
                                        'AMC Gold Baisc',
                                        'AMC Gold Remote',
                                        'Category'
                                    );

                                    $custom_fields = get_custom_fields('proposals',array('show_on_table'=>1));

                                    foreach($custom_fields as $field){

                                    array_push($table_data,$field['name']);

                                    }

                                    render_datatable($table_data,'contract_wise_report',

                                    array('customizable-table'),

                                    array(

                                    'id'=>'table-contract_wise_report',

                                    'data-last-order-identifier'=>'contract_wise_report',

                                    'data-default-order'=>get_table_last_order('contract_wise_report'),

                                    ));

                                ?>
                            </div>
                        </div>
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
    <script src="https://cdn.datatables.net/fixedheader/3.4.0/js/dataTables.fixedHeader.min.js"></script>

    <script>
   $(function(){
       var ClientServerParams = {
           "customer_admin": '[name="customer_admin"]',
           "customers": '[name="customers"]',
       };

       var tAPI = initDataTable(
           '.table-contract_wise_report',
           admin_url + 'reports/contract_wise_report_table',
           [0], [0],
           ClientServerParams,
           <?php echo hooks()->apply_filters('customers_table_default_order', json_encode(array(2,'asc'))); ?>
       );

       new $.fn.dataTable.FixedHeader(tAPI);
       // Fix: Use 'select' instead of 'input'
       $('select[name="customer_admin"], select[name="customers"]').on('change', function(){
           tAPI.ajax.reload();
       });
   });
</script>

