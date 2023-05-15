<?php
    defined('BASEPATH') or exit('No direct script access allowed'); 
    $table_data = array(
        array(
        'name'=>'<span class="hide"> - </span><div class="checkbox mass_select_all_wrap"><input type="checkbox" id="mass_select_all" data-to-table="lead_contract_table"><label></label></div>',
        'th_attrs'=>array('data-orderable'=>"false",'data-sortable'=>"false",'class'=>'not-export'),
        ),
        array(
        'name'=>_l('the_number_sign'),
        'th_attrs'=>array('class'=>'toggleable', 'id'=>'th-number')
        ),
        array(
        'name'=>_l('contract_list_subject'),
        'th_attrs'=>array('class'=>'toggleable', 'id'=>'th-subject')
        ),
        array(
        'name'=>_l('contract_list_client'),
        'th_attrs'=>array('class'=>'toggleable', 'id'=>'th-client')
        ),
        array(
        'name'=>_l('contract_types_list_name'),
        'th_attrs'=>array('class'=>'toggleable', 'id'=>'th-type')
        ),
        array(
        'name'=>_l('contract_value'),
        'th_attrs'=>array('class'=>'toggleable', 'id'=>'th-value')
        ),
        array(
        'name'=>_l('contract_list_end_date'),
        'th_attrs'=>array('class'=>'toggleable', 'id'=>'th-end-date')
        ),
        array(
        'name'=>'Tags',
        'th_attrs'=>array('class'=>'toggleable', 'id'=>'tags')
        ),
        array(
        'name'=>'Assigned',
        'th_attrs'=>array('class'=>'toggleable', 'id'=>'assigned')
        ),
    );

    $custom_fields = get_custom_fields('lead_contract_table', array('show_on_table'=>1));

    foreach($custom_fields as $field) {
            array_push($table_data, array(
            'name' => $field['name'],
            'th_attrs' => array('class' => 'custom-field toggleable', 'id' => 'th-' . strtolower(str_replace(' ', '_', $field['name'])))
        ));
    }

    $table_data = hooks()->apply_filters('contracts_table_columns', $table_data);

    render_datatable($table_data, 'lead_contract_table');
?>