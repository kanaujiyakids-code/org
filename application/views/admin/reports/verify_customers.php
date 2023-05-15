<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>



<?php init_head(); ?>

<div id="wrapper">

   <div class="content">

      <div class="row">

         <div class="col-md-12">

            <div class="panel_s">

               <div class="panel-body">

                  <div class="clearfix"></div>



                  <?php

                     $table_data = array();

                     $_table_data = array(

                        '<span class="hide"> - </span><div class="checkbox mass_select_all_wrap"><input type="checkbox" id="mass_select_all" data-to-table="clients"><label></label></div>',

                        array(

                           'name' => _l('the_number_sign'),

                           'th_attrs' => array('class' => 'toggleable', 'id' => 'th-number')

                        ),

                        array(

                           'name' => _l('clients_list_company'),

                           'th_attrs' => array('class' => 'toggleable', 'id' => 'th-company')

                        ),

                        array(

                           'name' => _l('contact_primary'),

                           'th_attrs' => array('class' => 'toggleable', 'id' => 'th-primary-contact')

                        ),

                        array(

                           'name' => _l('company_primary_email'),

                           'th_attrs' => array('class' => 'toggleable', 'id' => 'th-primary-contact-email')

                        ),

                        array(

                           'name' => _l('clients_list_phone'),

                           'th_attrs' => array('class' => 'toggleable', 'id' => 'th-phone')

                        ),

                        array(

                           'name' => _l('customer_active'),

                           'th_attrs' => array('class' => 'toggleable', 'id' => 'th-active')

                        ),

                        array(

                           'name' => _l('customer_groups'),

                           'th_attrs' => array('class' => 'toggleable', 'id' => 'th-groups')

                        ),

                        array(

                           'name' => _l('date_created'),

                           'th_attrs' => array('class' => 'toggleable', 'id' => 'th-date-created')

                        ),

                        array(

                           'name' => _l('contract_client_executive'),

                           'th_attrs' => array('class' => 'toggleable', 'id' => 'th-date-created')

                        ),

                        array(

                           'name' => _l('client_city'),

                           'th_attrs' => array('class' => 'toggleable', 'id' => 'th-contract-client-executive')

                        ),

                        array(

                           'name' => _l('client_state'),

                           'th_attrs' => array('class' => 'toggleable', 'id' => 'th-client_city')

                        ),

                        array(

                           'name' => _l('zip'),

                           'th_attrs' => array('class' => 'toggleable', 'id' => 'th-client-state')

                        ),

                     );



                     // Push initial table data

                     foreach ($_table_data as $_t) {

                        array_push($table_data, $_t);

                     }



                     // Add custom fields

                     $custom_fields = get_custom_fields('customers', array('show_on_table' => 1));

                     foreach ($custom_fields as $field) {

                        array_push($table_data, $field['name']);

                     }



                     // Apply filters and render the table

                     $table_data = hooks()->apply_filters('customers_table_columns', $table_data);



                     render_datatable($table_data, 'clients', [], [

                        'data-last-order-identifier' => 'customers',

                        'data-default-order' => get_table_last_order('customers'),

                     ],'clientTable');

                  ?>

               </div>

            </div>

         </div>

      </div>

   </div>

</div>

<?php init_tail(); ?>

<script>

$(function(){

 

   let dataTableUrl = admin_url + 'clients/table2';

   var tAPI = initDataTable('.table-clients', dataTableUrl,undefined, undefined,'' [6,'asc']);



});

</script>

