<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<style>
	#amc_select{
		margin-bottom: 16px;
	}
</style>
<div id="wrapper">
	<div class="content">
		<?php echo form_open_multipart($this->uri->uri_string(),array('id'=>'new_ticket_form')); ?>
		<div class="row">
			<div class="col-md-12">
				<div class="panel_s">
					<div class="panel-body">
						<div class="row">
							<div class="col-md-6">
								<?php if(!isset($project_id) && !isset($contact)){ ?>
									<a href="#" id="ticket_no_contact"><span class="label label-default">
										<i class="fa fa-envelope"></i> <?php echo _l('ticket_create_no_contact'); ?>
									</span>
								</a>
								<a href="#" class="hide" id="ticket_to_contact"><span class="label label-default">
									<i class="fa fa-user-o"></i> <?php echo _l('ticket_create_to_contact'); ?>
								</span>
							</a>
							<div class="mbot15"></div>
						<?php } ?>
						<?php echo render_input('subject','ticket_settings_subject','','text',array('required'=>'true')); ?>
						<div class="form-group select-placeholder" id="ticket_contact_w">
							<label for="contactid"><?php echo _l('contact'); ?></label>
							<select name="contactid" required="true" id="contactid" class="ajax-search" data-width="100%" data-live-search="true" data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
								<?php if(isset($contact)) { ?>
									<option value="<?php echo $contact['id']; ?>" selected><?php echo $contact['firstname'] . ' ' .$contact['lastname']; ?></option>
								<?php } ?>
								<option value=""></option>
							</select>
							<?php echo form_hidden('userid'); ?>
						</div>
						<h1><?php json_encode($contact) ?></h1>
						<div class="row">
							<div class="col-md-6">
								<?php echo render_input('name','ticket_settings_to','','text',array('disabled'=>true)); ?>
							</div>
							<div class="col-md-6">
								<?php echo render_input('email','ticket_settings_email','','email',array('disabled'=>true)); ?>
							</div>
						</div>
						<div class="row">
							<div class="col-md-6">
								<?php echo render_select('department',$departments,array('departmentid','name'),'ticket_settings_departments',(count($departments) == 1) ? $departments[0]['departmentid'] : ''); ?>
							</div>
							<div class="col-md-6">
								<?php echo render_input('cc','CC'); ?>
							</div>
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label for="tags" class="control-label"><i class="fa fa-tag" aria-hidden="true"></i> <?php echo _l('tags'); ?></label>
							<input type="text" class="tagsinput" id="tags" name="tags" data-role="tagsinput">
						</div>

						<div class="form-group select-placeholder">
							<label for="assigned" class="control-label">
								<?php echo _l('ticket_settings_assign_to'); ?>
							</label>
							<select name="assigned" id="assigned" class="form-control selectpicker" data-live-search="true" data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>" data-width="100%">
								<option value=""><?php echo _l('ticket_settings_none_assigned'); ?></option>
								<?php foreach($staff as $member){ ?>
									<option value="<?php echo $member['staffid']; ?>" <?php if($member['staffid'] == get_staff_user_id()){echo 'selected';} ?>>
										<?php echo $member['firstname'] . ' ' . $member['lastname'] ; ?>
									</option>
								<?php } ?>
							</select>
						</div>
						<div class="row">
							<div class="col-md-<?php if(get_option('services') == 1){ echo 6; }else{echo 12;} ?>">
								<?php $priorities['callback_translate'] = 'ticket_priority_translate';
								echo render_select('priority', $priorities, array('priorityid','name'), 'ticket_settings_priority', hooks()->apply_filters('new_ticket_priority_selected', 2), array('required'=>'true')); ?>
							</div>
							<?php if(get_option('services') == 1){ ?>
								<div class="col-md-6">
									<?php if(is_admin() || get_option('staff_members_create_inline_ticket_services') == '1'){
										echo render_select_with_input_group('service',$services,array('serviceid','name'),'ticket_settings_service','','<a href="#" onclick="new_service();return false;"><i class="fa fa-plus"></i></a>');
									} else {
										echo render_select('service',$services,array('serviceid','name'),'ticket_settings_service');
									}
									?>
								</div>
							<?php } ?>
						</div>

						<div class="form-group projects-wrapper hide">
							<label for="project_id"><?php echo _l('project'); ?></label>
							<div id="project_ajax_search_wrapper">
								<select name="project_id" id="project_id" class="projects ajax-search" data-live-search="true" data-width="100%" data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>"<?php if(isset($project_id)){ ?> data-auto-project="true" data-project-userid="<?php echo $userid; ?>"<?php } ?>>
									<?php if(isset($project_id)){ ?>
										<option value="<?php echo $project_id; ?>" selected><?php echo '#'.$project_id. ' - ' . get_project_name_by_id($project_id); ?></option>
									<?php } ?>
								</select>
							</div>
						</div>
					</div>
					<div class="col-md-12">
						<?php echo render_custom_fields('tickets'); ?>
					</div>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<div class="panel_s">
					<div class="panel-heading">
						<?php echo _l('ticket_add_body'); ?>
					</div>
					<div class="panel-body">
						<div class="btn-bottom-toolbar text-right">
							<button type="submit" data-form="#new_ticket_form" autocomplete="off" data-loading-text="<?php echo _l('wait_text'); ?>" class="btn btn-info"><?php echo _l('open_ticket'); ?></button>
						</div>
						<div class="row">
							<div class="col-md-12 mbot20 before-ticket-message">
								<div class="row">
									<div class="col-md-6">
										<select id="insert_predefined_reply" data-width="100%" data-live-search="true" class="selectpicker" data-title="<?php echo _l('ticket_single_insert_predefined_reply'); ?>">
											<?php foreach($predefined_replies as $predefined_reply){ ?>
												<option value="<?php echo $predefined_reply['id']; ?>"><?php echo $predefined_reply['name']; ?></option>
											<?php } ?>
										</select>
									</div>
									<?php if(get_option('use_knowledge_base') == 1){ ?>
										<div class="visible-xs">
											<div class="mtop15"></div>
										</div>
										<div class="col-md-6">
											<?php $groups = get_all_knowledge_base_articles_grouped(); ?>
											<select id="insert_knowledge_base_link" data-width="100%" class="selectpicker" data-live-search="true" onchange="insert_ticket_knowledgebase_link(this);" data-title="<?php echo _l('ticket_single_insert_knowledge_base_link'); ?>">
												<option value=""></option>
												<?php foreach($groups as $group){ ?>
													<?php if(count($group['articles']) > 0){ ?>
														<optgroup label="<?php echo $group['name']; ?>">
															<?php foreach($group['articles'] as $article) { ?>
																<option value="<?php echo $article['articleid']; ?>">
																	<?php echo $article['subject']; ?>
																</option>
															<?php } ?>
														</optgroup>
													<?php } ?>
												<?php } ?>
											</select>
										</div>
									<?php } ?>
								</div>


							</div>
						</div>
						<div class="clearfix"></div>
						<?php echo render_textarea('message','','',array(),array(),'','tinymce'); ?>
					</div>
					<div class="panel-footer attachments_area">
						<div class="row attachments">
							<div class="attachment">
								<div class="col-md-4 col-md-offset-4 mbot15">
									<div class="form-group">
										<label for="attachment" class="control-label"><?php echo _l('ticket_add_attachments'); ?></label>
										<div class="input-group">
											<input type="file" filesize="<?php echo file_upload_max_size(); ?>" class="form-control" name="attachments[0]" accept="<?php echo get_ticket_form_accepted_mimes(); ?>">
											<span class="input-group-btn">
												<button class="btn btn-success add_more_attachments p8-half" data-max="<?php echo get_option('maximum_allowed_ticket_attachments'); ?>" type="button"><i class="fa fa-plus"></i></button>
											</span>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php echo form_close(); ?>
</div>
</div>
<?php $this->load->view('admin/tickets/services/service'); ?>
<?php init_tail(); ?>
<?php hooks()->do_action('new_ticket_admin_page_loaded'); ?>
<script>
$(function(){
	init_ajax_search('contact','#contactid.ajax-search',{
		tickets_contacts:true,
		contact_userid:function(){
				// when ticket is directly linked to project only search project client id contacts
				var uid = $('select[data-auto-project="true"]').attr('data-project-userid');
				if(uid){
					return uid;
				} else {
					return '';
				}
			}
		});

	validate_new_ticket_form();

	<?php if(isset($project_id) || isset($contact)){ ?>
		$('body.ticket select[name="contactid"]').change();
	<?php } ?>

	<?php if(isset($project_id)){ ?>
		$('body').on('selected.cleared.ajax.bootstrap.select','select[data-auto-project="true"]',function(e){
			$('input[name="userid"]').val('');
			$(this).parents('.projects-wrapper').addClass('hide');
			$(this).prop('disabled',false);
			$(this).removeAttr('data-auto-project');
			$('body.ticket select[name="contactid"]').change();
		});
	<?php } ?>
	var selectedContactId = $('#contactid').val();

	if (selectedContactId) {
	handleContactChange(selectedContactId);
	}

	// Event listener for the change event
	$('#contactid').change(function () {
	var name_id = $(this).val(); // Get the selected contact ID
	handleContactChange(name_id);
	});

	// Function to handle contact changes
	function handleContactChange(name_id) {
	if (!name_id) {
		console.warn('No contact selected.');
		return;
	}

	$.ajax({
		url: '<?= admin_url('tickets/get_amc_serials') ?>', // URL of the method in the controller
		type: 'POST',
		data: {
			contactid: name_id
		},
		success: function (response) {
			console.log(response);

			if (typeof response === 'string') {
				try {
					response = JSON.parse(response);
				} catch (e) {
					console.error('Invalid JSON response', e);
					return;
				}
			}

			if (Array.isArray(response)) {
				var amcDropdown = $('#amccontractid');
				var serialDropdown = $('#serialno');

				// Clear and disable both dropdowns
				amcDropdown.empty().prop('disabled', true);
				serialDropdown.empty().prop('disabled', true);

				// Add a default option to both dropdowns
				amcDropdown.append('<option value="">Select AMC</option>');
				serialDropdown.append('<option value="">No Serial No. Available</option>');

				// Populate the AMC dropdown
				response.forEach(function (item) {
					let status = new Date(item.dateend) <= new Date() ? "Inactive" : "Active";

					amcDropdown.append('<option value="' + item.amccontactid + '">' + item.name + ' (' + status + ')</option>');
				});


				if (amcDropdown.find('option').length > 1) {
					amcDropdown.prop('disabled', false);
				}

				// Listen for changes on the AMC dropdown
				amcDropdown.on('change', function () {
					var selectedContactId = $(this).val();

					// Clear and disable the serial dropdown
					serialDropdown.empty().prop('disabled', true);

					if (selectedContactId) {
						serialDropdown.empty().prop('disabled', false);
						// serialDropdown.append('<option value="">Select Serial No.</option>');

						// Populate the serial dropdown based on the selected contactid
						response.forEach(function (item) {
							if (item.amccontactid == selectedContactId) {
								serialDropdown.append('<option value="' + item.subject + '">' + item.subject + '</option>');
							}
						});

						if (serialDropdown.find('option').length > 1) {
							serialDropdown.prop('disabled', false);
						}
					}
				});
			} else {
				console.error('Unexpected response format:', response);
			}
		},
		error: function (xhr, status, error) {
			console.error('AJAX Error:', error);
		}
	});
	}

});
</script>
</body>
</html>
