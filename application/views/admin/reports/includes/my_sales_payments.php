<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div id="payments-received-report" class="hide">

      <div class="row">
         <div class="col-md-4">
            <?php echo render_select('salesman',$staff,array('staffid',array('firstname','lastname')),_l('salesman'),'',array('multiple'=>'true')); ?>
         </div>
      </div>

      <table class="table table-payments-received-report">
         <thead>
            <tr>
               <th><?php echo _l('payments_table_number_heading'); ?></th>
               <th><?php echo _l('payments_table_date_heading'); ?></th>
               <th><?php echo _l('payments_table_invoicenumber_heading'); ?></th>
               <th><?php echo _l('payments_table_client_heading'); ?></th>
               <th><?php echo _l('payments_table_mode_heading'); ?></th>
               <th><?php echo _l('payment_transaction_id'); ?></th>
               <th><?php echo _l('note'); ?></th>
               <th><?php echo _l('payments_table_amount_heading'); ?></th>
               <th><?php echo _l('executive'); ?></th>
               <th><?php echo _l('invoice_item_margin'); ?></th>
            </tr>
         </thead>
         <tbody></tbody>
         <tfoot>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td class="total"></td>
            <td></td>
            <!-- Custom modification done by cijagani -->
            <td class="total_margin"></td>
            <!-- Over -->
         </tfoot>
      </table>
   </div>
