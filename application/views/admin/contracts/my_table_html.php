<?php defined('BASEPATH') or exit('No direct script access allowed');

$table_data = array(
  //custom modification done by cijagani
  array(
    'name'=>'<span class="hide"> - </span><div class="checkbox mass_select_all_wrap"><input type="checkbox" id="mass_select_all" data-to-table="contracts"><label></label></div>',
    'th_attrs'=>array('data-orderable'=>"false",'data-sortable'=>"false",'class'=>'not-export'),
  ),
  //over
 _l('the_number_sign'),
 _l('contract_list_subject'),
 array(
   'name'=>_l('contract_list_client'),
   'th_attrs'=>array('class'=> (isset($client) ? 'not_visible' : ''))
 ),
 _l('contract_types_list_name'),
 _l('contract_value'),
 //Custom modification done by CIJAGANI
 //_l('contract_list_start_date'),
 //Over
  _l('contract_list_end_date'),
  
  
//  (!isset($project) ? _l('project') : array(
//   'name'=>_l('project'),
//   'th_attrs'=>array('class'=>'not_visible')
//  )),


 'Status',
 _l('signature'),
 //Custom modification done by CIJAGANI
 _l('contract_client_executive')
 // Over
);
$custom_fields = get_custom_fields('contracts',array('show_on_table'=>1));

foreach($custom_fields as $field){
  array_push($table_data, array(
    'name' => $field['name'],
    'th_attrs' => array('style' => 'min-width:130px; white-space:nowrap;')
  ));
}

$table_data = hooks()->apply_filters('contracts_table_columns', $table_data);

render_datatable($table_data, (isset($class) ? $class : 'contracts'),[],[
  'data-last-order-identifier' => 'contracts',
  'data-default-order'         => get_table_last_order('contracts'),
]);

?>
<script>
function updateContractStatus(contractId, status) {
    if (status === '') {
        status = 0;
    }

    var form = document.getElementById('statusForm' + contractId);
    var formData = new FormData(form);

    formData.set('status', status); // ensures correct value

    fetch('<?= admin_url("contracts/updatestatus") ?>', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            if (status == 2 || status == 3) {
                // ✅ Open contract in new tab
                window.open('<?= admin_url("contracts/contract/") ?>' + contractId, '_blank');
            } else {
                // ✅ Just show success toast (or nothing)
                console.log('Status updated successfully.');
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to update status');
    });
}
</script>


