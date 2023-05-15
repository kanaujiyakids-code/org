<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>



<?php init_head(); ?>



<div id="wrapper">



	<div class="content">



		<div class="row">



			<div class="col-md-12">



				<div class="panel_s">



					<div class="panel-body">

                  <div class="col-md-3 support_staff">
                     <?php
                        echo render_select(
                              'support_staff', 
                              $support_staff, 
                              array('staffid', array('firstname', 'lastname')), 
                              'Assigned', 
                              ''
                        );
                     ?>
                  </div>

                  <div class="col-md-3 support_staff">
                     <label class="control-label">Period</label>
                     <div class="form-group select-placeholder">
                     <select class="selectpicker" name="range" id="range" data-width="100%"<?php echo (isset($onChange) ? 'onchange="'.$onChange.'"' : ''); ?>>
                     <option value="" selected></option>
                     <option value='<?php echo json_encode(array(_d(date('Y-m-d')),_d(date('Y-m-d')))); ?>'>
                     <?php echo _l('today'); ?>
                     </option>
                     <option value='<?php echo json_encode(array(_d(date('Y-m-d', strtotime("-1 day"))), _d(date('Y-m-d', strtotime("-1 day"))))); ?>'>
                        <?php echo _l('yesterday'); ?>
                     </option>
                     <option value='<?php echo json_encode(array(_d(date('Y-m-d', strtotime('monday this week'))),_d(date('Y-m-d', strtotime('sunday this week')))
                     )); ?>'><?php echo _l('this_week'); ?></option>
                     <option value='<?php echo json_encode(array(_d(date('Y-m-01')),_d(date('Y-m-t')))); ?>'><?php echo _l('this_month'); ?></option>
                     <option value='<?php echo json_encode(array(_d(date('Y-m-01', strtotime("-1 MONTH"))),_d(date('Y-m-t', strtotime('-1 MONTH'))))); ?>'><?php echo _l('last_month'); ?></option>
                     <option value='<?php echo json_encode(array(_d(date('Y-m-d',strtotime(date('Y-01-01')))),_d(date('Y-m-d',strtotime(date('Y-12-31')))))); ?>'><?php echo _l('this_year'); ?></option>
                     <option value='<?php echo json_encode(array(_d(date('Y-m-d',strtotime(date(date('Y',strtotime('last year')).'-01-01')))),_d(date('Y-m-d',strtotime(date(date('Y',strtotime('last year')). '-12-31')))))); ?>'><?php echo _l('last_year'); ?></option>
                     <option value="period"><?php echo _l('period_datepicker'); ?></option>
                     </select>
                     </div>
                     <div class="row mtop15">
                        <div class="col-md-12 period hide">
                           <?php echo render_date_input('period-from','','',array('onchange'=>isset($onChange) ? $onChange : '')); ?>
                        </div>
                        <div class="col-md-12 period hide">
                           <?php echo render_date_input('period-to','','',array('onchange'=>isset($onChange) ? $onChange : '')); ?>
                        </div>
                     </div>
                  </div>

						<div class="clearfix support_staff"></div>

						<hr class="hr-panel-heading support_staff" />

						<?php



                        $table_data = array(

                            '#',

                            'Subject',

                            'Tags',

                            'Departments',

                            'Services',

                            'Contact',

                            'Status',

                            'Priority',

                            'Create',

                            'Last Reply',

                            'Last Reply By',

                            'Feedback',

                            'How To Rate Of COmmunication?',

                            'How To Rate Of Understanding Issue?',

                            'How To Rate Of Tally Support?',

                            'Remark',

                        );



                        $custom_fields = get_custom_fields('proposals',array('show_on_table'=>1));



                        foreach($custom_fields as $field){



                           array_push($table_data,$field['name']);



                        }



                        render_datatable($table_data,'support_team',



                        array('customizable-table'),



                        array(



                           'id'=>'table-support_team',



                           'data-last-order-identifier'=>'support_team',



                           'data-default-order'=>get_table_last_order('support_team'),



                           ));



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

var urlParams = new URLSearchParams(window.location.search);

var type = urlParams.get('type');

var staffid = urlParams.get('staffid');

var clientid = urlParams.get('clientid');

var from_date = urlParams.get('from_date'); 

var to_date = urlParams.get('to_date');

ContractsServerParams = {
            "support_staff" : '[name="support_staff"]',
            "period":"[name='range']",
            "period-from":"[name='period-from']",
            "period-to":"[name='period-to']",
}

console.log(ContractsServerParams.support_staff);



var ticket_ServerParams = {

   type: type,

   staffid: staffid

};



var dataTableUrl = admin_url + 'support_teams/table5' + '?type=' + encodeURIComponent(ticket_ServerParams.type) + '&staffid=' + encodeURIComponent(ticket_ServerParams.staffid)+ '&clientid=' + encodeURIComponent(ticket_ServerParams.clientid);



if (from_date && to_date) {

   dataTableUrl += '&from_date=' + encodeURIComponent(from_date) + '&to_date=' + encodeURIComponent(to_date);

}


initDataTable('.table-support_team', dataTableUrl, undefined, undefined, ContractsServerParams, [10, 'desc']);

$('select[name="support_staff"],select[name="range"], input[name="period-from"], input[name="period-to"]').on('change', function(event) {
   event.preventDefault();
   $('.table-support_team').DataTable().ajax.reload();
});

if (type === "t_services" || type === 't_open_tickets' || type === 't_open_tickets') {
   $(".support_staff").show();
   } else {
      $(".support_staff").hide()
   }

});




</script> 




