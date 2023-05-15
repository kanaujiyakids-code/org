<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
	<div class="content">
		<div class="panel_s">
			<div class="panel-body">
				<div class="row">
					<div class="col-md-4">
						<?php  echo render_select('sales_agent', get_payments_sales_agent(), array('staffid', ['firstname', 'lastname']), _l('sale_agent'), '', ['data-width'=>'100%', 'data-none-selected-text'=>_l('dropdown_non_selected_tex'), 'multiple'=>true, ''], [], 'no-mbot', '', false);
						?>
					</div>
					<div class="col-md-4">
			        <label class="control-label">Period</label>
			        <div class="form-group select-placeholder">
			        <select class="selectpicker" name="range" id="range" data-width="100%"<?php echo (isset($onChange) ? 'onchange="'.$onChange.'"' : ''); ?>>
			        <option value="" selected></option>
			        <option value='<?php echo json_encode(array(_d(date('Y-m-d')),_d(date('Y-m-d')))); ?>'>
			        <?php echo _l('today'); ?>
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
				</div>
				<?php $this->load->view('admin/payments/table_html'); ?>
			</div>
		</div>
	</div>
</div>
<?php init_tail(); ?>
<script>
	$(function(){
		paymentsserverparams = {
			'sales_agent' : 'select[name="sales_agent"]',
			'period' : 'select[name="range"]',
			'period-from' : 'input[name="period-from"]',
			'period-to' : 'input[name="period-to"]'
		}
		initDataTable('.table-payments', admin_url+'payments/table', undefined, undefined, paymentsserverparams,<?php echo hooks()->apply_filters('payments_table_default_order', json_encode(array(0,'desc'))); ?>);
		$('select[name="sales_agent"], select[name="range"], input[name="period-from"], input[name="period-to"]').on('change', function(event) {
			event.preventDefault();
			$('.table-payments').DataTable().ajax.reload();
		});

		//custom modification done by cijagani
		$('.table-payments').on('draw.dt', function() {
	       var paymentTable = $(this).DataTable();
	       var sums = paymentTable.ajax.json().sums;
	       $(this).find('tfoot td.total_margin').html(sums.total_margin);
	       $(this).find('tfoot td.total_amount').html(sums.total_amount);
		});
		//over

	});
</script>
</body>
</html>
