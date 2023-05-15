<?php

defined('BASEPATH') or exit('No direct script access allowed');
$hasPermissionDelete = has_permission('payments', '', 'delete');

$aColumns = [
    db_prefix() . 'invoicepaymentrecords.id as id',
    'invoiceid',
    'paymentmode',
    'transactionid',
    get_sql_select_client_company(),
    'amount',
    db_prefix() . 'invoicepaymentrecords.date as date',
    //custom modification done by cijagani
    db_prefix().'invoices.sale_agent as saleagent',
    db_prefix().'invoices.margin as invoice_margin',
    //over
    ];

$join = [
    'LEFT JOIN ' . db_prefix() . 'invoices ON ' . db_prefix() . 'invoices.id = ' . db_prefix() . 'invoicepaymentrecords.invoiceid',
    'LEFT JOIN ' . db_prefix() . 'clients ON ' . db_prefix() . 'clients.userid = ' . db_prefix() . 'invoices.clientid',
    'LEFT JOIN ' . db_prefix() . 'currencies ON ' . db_prefix() . 'currencies.id = ' . db_prefix() . 'invoices.currency',
    'LEFT JOIN ' . db_prefix() . 'payment_modes ON ' . db_prefix() . 'payment_modes.id = ' . db_prefix() . 'invoicepaymentrecords.paymentmode',
    ];

$where = [];

if($this->ci->input->post('sales_agent')) {
    $sales_agent_ids[] = '';
    foreach ($this->ci->input->post('sales_agent') as $key => $value) {
            if (!empty($value)) {
                $sales_agent_ids[] = $value;
            }
        }
        array_push($where, 'AND '.db_prefix().'invoices.sale_agent IN('.implode(',', $this->ci->db->escape(array_filter($sales_agent_ids))).')');
}

if ($this->ci->input->post('period')) {

    if($this->ci->input->post('period')!="period"){
        $period = json_decode($this->ci->input->post('period'));
        $start_date = $period[0];
        $end_date = $period[1];        
    }else{
        $start_date = $this->ci->input->post('period-from');
        $end_date = $this->ci->input->post('period-to');        
    } 
    $where[] = ' AND DATE('.db_prefix().'invoicepaymentrecords.date) BETWEEN DATE("'.$start_date.'") AND DATE("'.$end_date.'") ';
}

if ($clientid != '') {
    array_push($where, 'AND ' . db_prefix() . 'clients.userid=' . $this->ci->db->escape_str($clientid));
}

if ($staffid_filter) {
    array_push($where,'AND '.db_prefix().'invoices.addedfrom = '.$staffid_filter);
}
if ($userid_filter) {
    array_push($where,'AND '.db_prefix().'invoices.clientid = '.$userid_filter);
}

if (!has_permission('payments', '', 'view')) {
    $whereUser = '';
    $whereUser .= 'AND (invoiceid IN (SELECT id FROM ' . db_prefix() . 'invoices WHERE (addedfrom=' . get_staff_user_id() . ' AND addedfrom IN (SELECT staff_id FROM ' . db_prefix() . 'staff_permissions WHERE feature = "invoices" AND capability="view_own")))';
    if (get_option('allow_staff_view_invoices_assigned') == 1) {
        $whereUser .= ' OR invoiceid IN (SELECT id FROM ' . db_prefix() . 'invoices WHERE sale_agent=' . get_staff_user_id() . ')';
    }
    $whereUser .= ')';
    array_push($where, $whereUser);
}

$sIndexColumn = 'id';
$sTable       = db_prefix() . 'invoicepaymentrecords';

$result = data_tables_init($aColumns, $sIndexColumn, $sTable, $join, $where, [
    'clientid',
    db_prefix() . 'currencies.name as currency_name',
    db_prefix() . 'payment_modes.name as payment_mode_name',
    db_prefix() . 'payment_modes.id as paymentmodeid',
    'paymentmethod',
    ]);

$output  = $result['output'];
$rResult = $result['rResult'];

$this->ci->load->model('payment_modes_model');
$payment_gateways = $this->ci->payment_modes_model->get_payment_gateways(true);

//custom modification done by cijagani
$footer_data = [
    'total_margin' => 0,
    'total_amount' => 0         
];

$this->ci->load->model('currencies_model');
$currency = $this->ci->currencies_model->get_base_currency();
//over

foreach ($rResult as $aRow) {
    $row = [];

    $link = admin_url('payments/payment/' . $aRow['id']);


    $options = icon_btn('payments/payment/' . $aRow['id'], 'pencil-square-o');

    if ($hasPermissionDelete) {
        $options .= icon_btn('payments/delete/' . $aRow['id'], 'remove', 'btn-danger _delete');
    }

    $numberOutput = '<a href="' . $link . '">' . $aRow['id'] . '</a>';

    $numberOutput .= '<div class="row-options">';
    $numberOutput .= '<a href="' . $link . '">' . _l('view') . '</a>';
    if ($hasPermissionDelete) {
        $numberOutput .= ' | <a href="' . admin_url('payments/delete/' . $aRow['id']) . '" class="text-danger _delete">' . _l('delete') . '</a>';
    }
    $numberOutput .= '</div>';

    $row[] = $numberOutput;

    $row[] = '<a href="' . admin_url('invoices/list_invoices/' . $aRow['invoiceid']) . '">' . format_invoice_number($aRow['invoiceid']) . '</a>';

    $outputPaymentMode = $aRow['payment_mode_name'];

    // Since version 1.0.1
    if (is_null($aRow['paymentmodeid'])) {
        foreach ($payment_gateways as $gateway) {
            if ($aRow['paymentmode'] == $gateway['id']) {
                $outputPaymentMode = $gateway['name'];
            }
        }
    }

    if (!empty($aRow['paymentmethod'])) {
        $outputPaymentMode .= ' - ' . $aRow['paymentmethod'];
    }
    $row[] = $outputPaymentMode;

    $row[] = $aRow['transactionid'];

    $row[] = '<a href="' . admin_url('clients/client/' . $aRow['clientid']) . '">' . $aRow['company'] . '</a>';
    
    $row[] = app_format_money($aRow['amount'], $aRow['currency_name']);

    $row[] = _d($aRow['date']);

    //custom modification done by cijagani

    $row[] = get_staff_full_name($aRow['saleagent']);

    if ($aRow['invoice_margin']!=0) {
        $_data = $aRow['invoice_margin'];
    }
    else{
        $payment = $this->ci->db->select_sum('amount')->where('invoiceid',$aRow['invoiceid'])->get(db_prefix().'invoicepaymentrecords')->row();

        $margin = [];                       
        if ($payment->amount == $aRow['amount']) {
            $item_where = array(
                "rel_id" => $aRow['invoiceid'],
                "rel_type" => 'invoice'
            );
            $items = $this->ci->db->where($item_where)->get(db_prefix().'itemable')->result();
            foreach ($items as $key => $item) {
                $check_item = $this->ci->db->where(["description" => $item->description])->get(db_prefix().'items')->row();


                if (!empty($check_item) && $check_item->margin!=0) {

                    $total = ($item->rate) * $item->qty;

                    array_push($margin,(($total * $check_item->margin) / 100));
                    
                }
            }

            $_data = array_sum($margin);
        }
        else{
            $_data = 0;
        }
    }

    $row[] = number_format($_data,2);

    $footer_data['total_amount'] += $aRow['amount'];
    $footer_data['total_margin'] += $_data;
    //over

    $row['DT_RowClass'] = 'has-row-options';

    $output['aaData'][] = $row;
}

//custom modification done by cijagani
foreach ($footer_data as $key => $total) {
    $footer_data[$key] = app_format_money($total,$currency->name);
}

$output['sums'] = $footer_data;
echo json_encode($output);
exit();
//over