<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
   <div class="content">
      <div class="row">
         <div class="col-md-12">
            <div class="panel_s">
               <div class="panel-body">
                  <div class="tab-content">
                     <div class="row" id="leads-table">
                        <div class="clearfix"></div>
                        <hr class="hr-panel-heading" />
                        <div class="col-md-12">
                           <!-- /.modal -->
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
                              $custom_fields = get_custom_fields('lead_summarymw',array('show_on_table'=>1));
                              foreach($custom_fields as $field){
                              array_push($table_data,$field['name']);
                              }
                              $table_data = hooks()->apply_filters('lead_summarymw_table_columns', $table_data);
                              render_datatable($table_data,'lead_summarymw',
                              array('customizable-table'),
                              array(
                               'id'=>'table-lead_summarymw',
                               'data-last-order-identifier'=>'lead_summarymw',
                               'data-default-order'=>get_table_last_order('lead_summarymw'),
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
  
</script>
<?php init_tail(); ?>
<script>

$(function () {
    var urlParams = new URLSearchParams(window.location.search);
    var current_user = urlParams.get('current_user');

    // Base URL
    let dataTableUrl = admin_url + 'leads/table10';

    // Construct the query string dynamically
    let queryParams = [];


    if (current_user) queryParams.push('current_user=' + encodeURIComponent(current_user));

    // Append query parameters if any exist
    if (queryParams.length > 0) {
        dataTableUrl += '?' + queryParams.join('&');
    }

    // Initialize DataTable
    initDataTable('.table-lead_summarymw', dataTableUrl, ['undefined'], [6, 'desc']);
});

</script>
</body>
</html>


<!-- http://localhost/crmseerweb/admin/reports/lead_summarymw?source=12&year=2025
http://localhost/crmseerweb/admin/reports/lead_summarymw?status=1&source=12$year=2025
http://localhost/crmseerweb/admin/reports/lead_summarymw?status=2&source=12&month=1&year=2025
http://localhost/crmseerweb/admin/reports/lead_summarymw?status=1&source=9&month=1&year=2024&admin_id=8
http://localhost/crmseerweb/admin/reports/lead_summarymw?lost=lost_leads&source=9&month=1&year=2024&admin_id=8 -->
