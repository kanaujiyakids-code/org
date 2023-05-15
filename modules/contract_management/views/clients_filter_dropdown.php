<?php if (is_admin()) { ?>
	<div class="row">	
		<div class="col-md-2">
			<?php echo render_select('client_city', get_clients_city(), ['city', 'city'], 'client_city', '', ['multiple' => true]); ?>
		</div>
		<div class="col-md-2">
			<?php echo render_select('client_state', get_clients_state(), ['state', 'state'], 'client_state', '', ['multiple' => true]); ?>
		</div>
		<div class="col-md-2">
			<?php echo render_select('client_postal_code', get_clients_zip(), ['zip', 'zip'], 'client_postal_code', '', ['multiple' => true]); ?>
		</div>
		<div class="col-md-2" style="margin-top:26px;">
			<a href="#" data-toggle="modal" data-target="#customer_admins_assign" class="btn btn-info"><?php echo _l('assign_admin'); ?></a>
		</div>
		<div style="margin-left: 14px;">
			<div class="col-md-3">
				<?php 
					echo render_select(
						'max_contracts', 
						array_map(fn($num) => ['id' => $num, 'name' => $num], range(1, 10)), 
						['id', 'name'], 
						'Contracts'
					); 
				?>
			</div>

			<div class="col-md-3">
				<?php 
					echo render_select(
						'max_proposals', 
						array_map(fn($num) => ['id' => $num, 'name' => $num], range(1, 10)), 
						['id', 'name'], 
						'Proposals'
					); 
				?>
			</div>

			<div class="col-md-3">
				<?php 
					$ticket_options = array_map(fn($num) => ['id' => $num, 'name' => $num], range(1, 10));
					echo render_select(
						'max_tickets', 
						$ticket_options, 
						['id', 'name'], 
						'Tickets'
					); 
				?>
			</div>
			<div class="col-md-2">
				<?php 
					// Add only the "Unassigned" option with staff_id 1
					$customer_admins = [['staff_id' => 1, 'firstname' => 'Unassigned', 'lastname' => '']];
					
					echo render_select(
						'unassigned', 
						$customer_admins, 
						['staff_id', 'firstname', 'lastname'],  // Define the fields for value, label, and description
						'Unassigned', 
						''
					);
				?>
			</div>
		</div>
	</div>
<?php } else { ?>
	<div class="row">	
		<div class="col-md-3">
			<?php echo render_select('client_city', get_clients_city(), ['city', 'city'], 'client_city', '', ['multiple' => true]); ?>
		</div>
		<div class="col-md-3">
			<?php echo render_select('client_state', get_clients_state(), ['state', 'state'], 'client_state', '', ['multiple' => true]); ?>
		</div>
		<div class="col-md-2">
			<?php echo render_select('client_postal_code', get_clients_zip(), ['zip', 'zip'], 'client_postal_code', '', ['multiple' => true]); ?>
		</div>
		<div style="margin-left: 14px;">
			<div class="col-md-3">
				<?php 
					echo render_select(
						'max_contracts', 
						array_map(fn($num) => ['id' => $num, 'name' => $num], range(1, 10)), 
						['id', 'name'], 
						'Contracts'
					); 
				?>
			</div>

			<div class="col-md-3">
				<?php 
					echo render_select(
						'max_proposals', 
						array_map(fn($num) => ['id' => $num, 'name' => $num], range(1, 10)), 
						['id', 'name'], 
						'Proposals'
					); 
				?>
			</div>

			<div class="col-md-3">
				<?php 
					$ticket_options = array_map(fn($num) => ['id' => $num, 'name' => $num], range(1, 10));
					echo render_select(
						'max_tickets', 
						$ticket_options, 
						['id', 'name'], 
						'Tickets'
					); 
				?>
			</div>
			<div class="col-md-2">
				<?php 
					// Add only the "Unassigned" option with staff_id 1
					$customer_admins = [['staff_id' => 1, 'firstname' => 'Unassigned', 'lastname' => '']];
					
					echo render_select(
						'unassigned', 
						$customer_admins, 
						['staff_id', 'firstname', 'lastname'],  // Define the fields for value, label, and description
						'Unassigned', 
						''
					);
				?>
			</div>
		</div>
	</div>
<?php } ?>
