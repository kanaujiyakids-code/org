<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
	<div class="content">
		<div class="row">
			<div class="col-md-10">
				<div class="panel_s">
					<div class="panel-body">
						<div class="row">
                        <div class="col-md-3">
                            <?php echo render_select('customer_admin', get_all_customer_admin(), array('staff_id', array('firstname', 'lastname')), 'customer_admin', '', ['multiple' => true]);?>
                        </div>
                        <div class="col-md-3">
                            <?php echo render_select('customers',get_customers(),['userid', 'company'],'customers','',['multiple' => true]); ?>
                        </div>
						<div class="clearfix"></div>
                        
						<hr class="hr-panel-heading" />
						<div class="clearfix"></div>
						<div class="col-lg-12">
                        <?php
                            $table_data = array(
                                array(
                                    'name'=>_l('the_number_sign'),
                                    'th_attrs'=>array('class'=>'not_visible', 'id'=>'th-number')
                                   ),
                                    array(
                                    'name'=>_l('clients_list_company'),
                                    'th_attrs'=>array('class'=>'toggleable', 'id'=>'Customer Name')
                                   ),
                                    array(
                                    'name'=>_l('contact_primary'),
                                    'th_attrs'=>array('class'=>'toggleable', 'id'=>'Serial Number')
                                   ),
                                    array(
                                    'name'=>'Customer Admin',
                                    'th_attrs'=>array('class'=>'toggleable', 'id'=>'Customer Admin')
                                   ),
                                );

                            $custom_fields = get_custom_fields('customer_account_manager',array('show_on_table'=>1));
                            foreach($custom_fields as $field){
                            array_push($table_data,$field['name']);
                            }

                            render_datatable($table_data,'customer_account_manager',
                            array('customizable-table'),
                            array(
                            'id'=>'table-customer_account_manager',
                            'data-last-order-identifier'=>'customer_account_manager',
                            'data-default-order'=>get_table_last_order('customer_account_manager'),
                            ));
                        ?>
                        </div>
					</div>
				</div>
			</div>

		</div>
	</div>
<?php init_tail(); ?>

<div id="convert_helper"></div>
<script>

$(function() {
CustomersServerParams = {};
CustomersServerParams = {
            "customer_admin" : '[name="customer_admin"]',
            "customers" : '[name="customers"]',
        }
var tAPI = initDataTable('.table-customer_account_manager', admin_url + 'reports/table12', ['undefined'], [3, 'desc'],CustomersServerParams);

$(document).on('change', 'select[name="customer_admin"],select[name="customers"]', function(){
  tAPI.ajax.reload();
});

});
</script> 