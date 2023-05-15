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
                        <div class="col-md-12">
                           <div class="row">
                              <div class="col-md-12">
                                 <p class="bold"><?php echo _l('filter_by'); ?></p>
                              </div>
                              <?php if(has_permission('leads','','view')){ ?>
                              <div class="col-md-3 leads-filter-column">
                                 <?php echo render_select('view_assigned',$staff,array('staffid',array('firstname','lastname')),'','',array('data-width'=>'100%','data-none-selected-text'=>_l('leads_dt_assigned')),array(),'no-mbot'); ?>
                              </div>
                              <?php } ?>
                              <div class="col-md-3 leads-filter-column">
                                 <?php
                                    echo render_select('view_source',$sources,array('id','name'),'','',array('data-width'=>'100%','data-none-selected-text'=>_l('leads_source')),array(),'no-mbot');
                                    ?>
                              </div>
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
                        </div>
                        <div class="clearfix"></div>
                        <hr class="hr-panel-heading" />
                        <div class="col-md-12">
                           <a href="#" data-toggle="modal" data-table=".table-leads" data-target="#leads_bulk_actions" class="hide bulk-actions-btn table-btn"><?php echo _l('bulk_actions'); ?></a>
                           <div class="modal fade bulk_actions" id="leads_bulk_actions" tabindex="-1" role="dialog">
                              <div class="modal-dialog" role="document">
                                 <div class="modal-content">
                                    <div class="modal-header">
                                       <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                       <h4 class="modal-title"><?php echo _l('bulk_actions'); ?></h4>
                                    </div>
                                    <div class="modal-body">
                                       <?php if(has_permission('leads','','delete')){ ?>
                                       <div class="checkbox checkbox-danger">
                                          <input type="checkbox" name="mass_delete" id="mass_delete">
                                          <label for="mass_delete"><?php echo _l('mass_delete'); ?></label>
                                       </div>
                                       <hr class="mass_delete_separator" />
                                       <?php } ?>
                                       <div id="bulk_change">
                                       <div class="form-group">
                                              <div class="checkbox checkbox-primary checkbox-inline">
                                                <input type="checkbox" name="leads_bulk_mark_lost" id="leads_bulk_mark_lost" value="1">
                                                <label for="leads_bulk_mark_lost">
                                                <?php echo _l('lead_mark_as_lost'); ?>
                                                </label>
                                             </div>
                                         </div>
                                          <?php echo render_select('move_to_status_leads_bulk',$statuses,array('id','name'),'ticket_single_change_status'); ?>
                                          <?php
                                             echo render_select('move_to_source_leads_bulk',$sources,array('id','name'),'lead_source');
                                             echo render_datetime_input('leads_bulk_last_contact','leads_dt_last_contact');
                                             echo render_select('assign_to_leads_bulk',$staff,array('staffid',array('firstname','lastname')),'leads_dt_assigned');
                                             ?>
                                          <div class="form-group">
                                             <?php echo '<p><b><i class="fa fa-tag" aria-hidden="true"></i> ' . _l('tags') . ':</b></p>'; ?>
                                             <input type="text" class="tagsinput" id="tags_bulk" name="tags_bulk" value="" data-role="tagsinput">
                                          </div>
                                          <hr />
                                          <div class="form-group no-mbot">
                                             <div class="radio radio-primary radio-inline">
                                                <input type="radio" name="leads_bulk_visibility" id="leads_bulk_public" value="public">
                                                <label for="leads_bulk_public">
                                                <?php echo _l('lead_public'); ?>
                                                </label>
                                             </div>
                                             <div class="radio radio-primary radio-inline">
                                                <input type="radio" name="leads_bulk_visibility" id="leads_bulk_private" value="private">
                                                <label for="leads_bulk_private">
                                                <?php echo _l('private'); ?>
                                                </label>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="modal-footer">
                                       <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo _l('close'); ?></button>
                                       <a href="#" class="btn btn-info" onclick="leads_bulk_action(this); return false;"><?php echo _l('confirm'); ?></a>
                                    </div>
                                 </div>
                                 <!-- /.modal-content -->
                              </div>
                              <!-- /.modal-dialog -->
                           </div>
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
                              $_table_data[] = array(
                                'name'=>_l('proposal') . ' #',
                                'th_attrs'=>array('class'=>'proposal toggleable','id'=>'th-proposal')
                              );
                              
                              $_table_data[] = array(
                                'name'=>_l('proposal_subject'),
                                'th_attrs'=>array('class'=>'proposal_subject toggleable','id'=>'th-proposal_subject')
                              );
                              $_table_data[] = array(
                                'name'=>_l('proposal_to'),
                                'th_attrs'=>array('class'=>'proposal_to toggleable','id'=>'th-proposal_to')
                              );
                              $_table_data[] = array(
                                'name'=>_l('proposal_total'),
                                'th_attrs'=>array('class'=>'proposal_total toggleable','id'=>'th-proposal_total')
                              );
                              $_table_data[] = array(
                                'name'=>_l('proposal_date'),
                                'th_attrs'=>array('class'=>'proposal_date toggleable','id'=>'th-proposal_date')
                              );
                              $_table_data[] = array(
                                'name'=>_l('proposal_open_till'),
                                'th_attrs'=>array('class'=>'proposal_open_till toggleable','id'=>'th-proposal_open_till')
                              );
                              $_table_data[] = array(
                                'name'=>_l('tags'),
                                'th_attrs'=>array('class'=>'tags toggleable','id'=>'th-tags')
                              );
                              $_table_data[] = array(
                                'name'=>_l('proposal_date_created'),
                                'th_attrs'=>array('class'=>'proposal_date_created toggleable','id'=>'th-proposal_date_created')
                              );
                              $_table_data[] = array(
                                'name'=>_l('proposal_status'),
                                'th_attrs'=>array('class'=>'proposal_status toggleable','id'=>'th-proposal_status')
                              );

                              foreach($_table_data as $_t){
                               array_push($table_data,$_t);
                              }
                              $custom_fields = get_custom_fields('leads',array('show_on_table'=>1));
                              foreach($custom_fields as $field){
                              array_push($table_data,$field['name']);
                              }
                              $table_data = hooks()->apply_filters('leads_table_columns', $table_data);
                              render_datatable($table_data,'sales_pipeline',
                              array('customizable-table'),
                              array(
                               'id'=>'table-leads',
                               'data-last-order-identifier'=>'leads',
                               'data-default-order'=>get_table_last_order('leads'),
                               )); ?>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<?php echo get_staff_meta(get_staff_user_id(), 'hidden-columns-table-leads'); ?>
<script id="hidden-columns-table-leads" type="text/json">
   
</script>
<?php include_once(APPPATH.'views/admin/leads/status.php'); ?>
<?php init_tail(); ?>
<script>
   
   $(function () {
    // Initialize DataTable
    let salesPipelineTable = initDataTable('.table-sales_pipeline', admin_url + 'sales_pipeline/table', ['undefined'], [7, 'desc']);

    // Event listener for 'range' selection
    $('select[name="range"]').on('change', function () {
        const selectedRange = $(this).val();

        // Show or hide the period fields based on selection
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
        const startDate = $('[name="period-from"]').val();
        const endDate = $('[name="period-to"]').val();

        if (startDate && endDate) {
            reloadDataTable(); // Reload table when both dates are selected
        }
    });

    // Function to reload the DataTable
    function reloadDataTable() {
        const dateRange = $('select[name="range"]').val();
        const view_assigned = $('[name="view_assigned"]').val();
        const view_source = $('[name="view_source"]').val();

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
        salesPipelineTable.on('preXhr.dt', function (e, settings, data) {
            data.view_assigned = view_assigned;
            data.view_source = view_source;
            data.startDate = startDate;
            data.endDate = endDate;
        });

        // Reload the DataTable
        salesPipelineTable.ajax.reload(null, false);
    }
   $('[name="view_assigned"], [name="view_status[]"], [name="view_source"], [name="custom_view"]').on('change', function() {
      reloadDataTable();
   });
});


</script>
</body>
</html>
