<?php

defined('BASEPATH') or exit('No direct script access allowed');

$aColumns = [

    db_prefix() . 'contacts.id as contactid',

    db_prefix() . 'contacts.firstname as firstname',

    db_prefix() . 'contacts.lastname as lastname',

    'COUNT(' . db_prefix() . 'tickets.ticketid) as total_tickets',

    db_prefix() . 'clients.userid as clientid',
];

$sIndexColumn = 'id';

$sTable       = db_prefix() . 'contacts';

$join = [
    'LEFT JOIN ' . db_prefix() . 'tickets ON ' . db_prefix() . 'tickets.contactid = ' . db_prefix() . 'contacts.id',
    'LEFT JOIN ' . db_prefix() . 'clients ON ' . db_prefix() . 'clients.userid = ' . db_prefix() . 'contacts.userid',
];

$where = [];

$filter = [];


if (!empty($params['from_date']) && !empty($params['to_date'])) {

    $from_date = $params['from_date'];

    $to_date = $params['to_date'];

    array_push($where, 'AND DATE(' . db_prefix() . 'tickets.date) BETWEEN "' . $from_date . '" AND "' . $to_date . '"');

}

$sGroupBy = 'GROUP BY ' . db_prefix() . 'contacts.id HAVING total_tickets > 0';

$result = data_tables_init($aColumns, $sIndexColumn, $sTable, $join, $where, [], $sGroupBy);


$output  = $result['output'];

$rResult = $result['rResult'];

foreach ($rResult as $aRow) {

    $row = [];


    $row[] = '<a href="' . admin_url('clients/client/' . $aRow['clientid']) . '?group=contacts" target="_blank" >' . $aRow['firstname']." ". $aRow['lastname'] . '</a>';
    

    if (!empty($params['from_date']) && !empty($params['to_date'])) {

        $from_date = $params['from_date'];

        $to_date = $params['to_date'];

        $row[] = '<a href="' . admin_url('Reports/customer_tickets?contactid=' .$aRow['contactid']) . '&from_date='.$from_date.'&to_date='.$to_date.'" target="_blank" data-toggle="tooltip" data-title="' . 'Name' . '" target="_blank">' . $aRow['total_tickets'] . '</a>';

    }

    else{

        $row[] = '<a href="' . admin_url('Reports/customer_tickets?contactid=' .$aRow['contactid']) . '" target="_blank" data-toggle="tooltip" data-title="' . 'Name' . '" target="_blank">' . $aRow['total_tickets'] . '</a>';

    }

    // Custom fields add values

    foreach ($customFieldsColumns as $customFieldColumn) {

        $row[] = (strpos($customFieldColumn, 'date_picker_') !== false ? _d($aRow[$customFieldColumn]) : $aRow[$customFieldColumn]);

    }

    $row['DT_RowClass'] = 'has-row-options';

    $output['aaData'][] = $row;

}

