<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<style>
    .shadow-right {
   box-shadow: 4px 0 8px rgba(0, 0, 0, 0.2) !important; /* Adjust the values as needed */
}
</style>
<div id="wrapper">
<div class="content">
   <div class="row">
      <div class="col-md-12">
         <div class="panel_s">
            <div class="panel-body col-lg-8">
                <div class="row">
                  <div class="col-md-3 col-lg-6">
                     <?php echo render_date_input('from_date','From','',[],[],'','from-date'); ?>
                  </div>
                  <div class="col-md-3 col-lg-6">
                     <?php echo render_date_input('to_date','To','',array(),array(),'','to-date'); ?>
                  </div>
               </div>
               <hr class="hr-panel-heading" />
               <div class="clearfix"></div>
               <?php
                  $table_data = array(
                     'Customer  Name',
                     'No. Of Tickets',
                     );                 
                     $custom_fields = get_custom_fields('proposals',array('show_on_table'=>1));
                  
                     foreach($custom_fields as $field){
                  
                        array_push($table_data,$field['name']);
                     }
                  
                     render_datatable($table_data,'customer_ticket_overview');
                  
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
       let support_team = initDataTable('.table-customer_ticket_overview', admin_url + 'reports/table7', ['undefined'], [1, 'desc']);
       function reloadDataTable() {
           const fromDate = $('[name="from_date"]').val();
           const toDate = $('[name="to_date"]').val();
           support_team.on('preXhr.dt', function(e, settings, data) {
               data.from_date = fromDate;
               data.to_date = toDate;
           });
           support_team.ajax.reload(null, false);
       }
       $('[name="from_date"], [name="to_date"]').on('change', function() {
           reloadDataTable();
       });
   });
</script> 
</body>
</html>