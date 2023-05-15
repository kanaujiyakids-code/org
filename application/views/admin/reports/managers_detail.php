<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<?php init_head(); ?>

<div id="wrapper">

   <div class="content">

      <div class="row">

         <div class="_filters _hidden_inputs">

         </div>

         

         <div class="col-md-12">

            <div class="panel_s mbot10">

            </div>

            <div class="row">

                

               <div class="col-md-12" id="small-table">

                  <div class="panel_s">

                     <div class="panel-body">

                        <!-- if invoiceid found in url -->

                        <?php

                        $table_data = array(

                        _l('the_number_sign'),

                        _l('contract_list_subject'),

                        array(

                           'name'=>_l('contract_list_client'),

                           'th_attrs'=>array('class'=> (isset($client) ? 'not_visible' : ''))

                        ),

                        _l('contract_types_list_name'),

                        _l('contract_value'),

                        _l('contract_list_start_date'),

                        _l('contract_list_end_date'),

                        (!isset($project) ? _l('project') : array(

                           'name'=>_l('project'),

                           'th_attrs'=>array('class'=>'not_visible')

                        )),

                        _l('signature'),

                        );

                        $custom_fields = get_custom_fields('contracts',array('show_on_table'=>1));



                        foreach($custom_fields as $field){

                           array_push($table_data,$field['name']);

                        }



                        $table_data = hooks()->apply_filters('contracts_table_columns', $table_data);



                        render_datatable($table_data,'managers_detail',

                              array('customizable-table'),

                              array(

                               'id'=>'table-managers_detail',

                               'data-last-order-identifier'=>'managers_detail',

                               'data-default-order'=>get_table_last_order('managers_detail'),

                               ));

                        ?>

                     </div>

                  </div>

               </div>

               <div class="col-md-7 small-table-right-col">

               </div>

            </div>

         </div>

      </div>

   </div>

</div>

<?php $this->load->view('admin/includes/modals/sales_attach_file'); ?>



<?php init_tail(); ?>

<div id="convert_helper"></div>

<script>

   var proposal_id;

   $(function(){
      var urlParams = new URLSearchParams(window.location.search);
      var type = urlParams.get('type');
      var staffid = urlParams.get('staffid');
      var from_date = urlParams.get('from_date'); 
      var to_date = urlParams.get('to_date'); 

      var Proposals_ServerParams = {
         type: type,
         staffid: staffid
      };

      var dataTableUrl = admin_url + 'reports/table2' + '?type=' + encodeURIComponent(Proposals_ServerParams.type) + '&staffid=' + encodeURIComponent(Proposals_ServerParams.staffid);

      if (from_date && to_date) {
         dataTableUrl += '&from_date=' + encodeURIComponent(from_date) + '&to_date=' + encodeURIComponent(to_date);
      }

      initDataTable('.table-managers_detail', dataTableUrl, ['undefined'], [6, 'desc']);
   });

</script> 

</body>

</html>

