<?php

defined('BASEPATH') or exit('No direct script access allowed');

$aColumns = [
    'template_name',
    ];

$sIndexColumn = 'id';
$sTable       = db_prefix().'custom_email_settings';

$result  = data_tables_init($aColumns, $sIndexColumn, $sTable, [], [], ['id','is_default']);
$output  = $result['output'];
$rResult = $result['rResult'];

foreach ($rResult as $aRow) {
    $row = [];
    $row[] = $aRow['id'];
    $row[] = $aRow['template_name'];

    $btn_style = [];
    if($aRow['is_default']){
        $btn_style = ['style'=>'color:yellow'];
    }

    $options = icon_btn('custom_email_settings/email/' . $aRow['id'], 'pencil-square-o');
    $options .= icon_btn('custom_email_settings/make_default/' . $aRow['id'], 'star','btn-primary',$btn_style);
    $row[]   = $options .= icon_btn('custom_email_settings/delete/' . $aRow['id'], 'remove', 'btn-danger _delete');

    $output['aaData'][] = $row;
}
