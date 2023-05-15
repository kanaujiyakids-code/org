<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
	<div class="content">
		<div class="row">
			<?php
			include_once(APPPATH.'views/admin/invoices/filter_params.php');
			$this->load->view('admin/invoices/list_template');
			?>
		</div>
	</div>
</div>
<?php $this->load->view('admin/includes/modals/sales_attach_file'); ?>
<script>var hidden_columns = [2,6,7,8];</script>
<?php init_tail(); ?>
<script>
	$(function(){
		init_invoice();
		<?php 
		   if($this->input->get('staffid_filter')){
		      ?> 
		      var staffid = "<?php echo $this->input->get('staffid_filter') ?>";
		      $("#sale_agent_"+staffid).trigger('click');
		      <?php
		   }
		?>

		$(document).on('change', '#customer_admin', function(event) {
			event.preventDefault();
			$('input[name="customer_admin"]').val($(this).val());
			table_invoices.DataTable().ajax.reload(null, false);
		});
	});
</script>
</body>
</html>
