<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>



<?php init_head(); ?>



<div id="wrapper">



	<div class="content">



		<div class="row">



			<div class="col-md-12">



				<div class="panel_s">



					<div class="panel-body">



						<div class="clearfix"></div>



						<hr class="hr-panel-heading" />



						<div class="clearfix"></div>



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



                        render_datatable($table_data,'customer_tickets',



                        array('customizable-table'),



                        array(



                           'id'=>'table-customer_tickets',



                           'data-last-order-identifier'=>'customer_tickets',



                           'data-default-order'=>get_table_last_order('customer_tickets'),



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

    



    let urlParams = new URLSearchParams(window.location.search);

    let clientid = urlParams.get('clientid');

    let from_date = urlParams.get('from_date');

    let to_date = urlParams.get('to_date');



    // console.log(clientid);



    let dataTableUrl = admin_url+'customer_report/table2' + '?clientid=' + encodeURIComponent(clientid);



    if (from_date && to_date) {

        dataTableUrl += '&from_date=' + encodeURIComponent(from_date) + '&to_date=' + encodeURIComponent(to_date);

    }



    initDataTable('.table-customer_tickets', dataTableUrl, ['undefined'], [10, 'desc']);

});



</script> 



</body>



</html>



