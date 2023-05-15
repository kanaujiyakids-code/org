<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<?php
// Determine the currently selected value (edit mode or fallback to saved option)
$selected_encryption = '';

// If editing an existing template and settings is available
if (isset($settings) && isset($settings['settings']->smtp_encryption)) {
    $selected_encryption = $settings['settings']->smtp_encryption;
} else {
    // fallback to the global option (if you store it there)
    $selected_encryption = get_option('smtp_encryption');
}
?>
<div id="wrapper">
	<div class="content">
		<div class="row">
			<div class="col-md-12">
				<div class="panel_s">                    
					<div class="panel-body">
						<div class="_buttons">
							<h4><?= $title ?></h4>
						</div>
						<hr class="hr-panel-heading"/>
						<?= form_open(admin_url('custom_email_settings/save'.(isset($settings) ? '/'.$settings['id'] : '')),['id'=>'custom_email_settings_frm']); ?>                        
						<div class="row form-group">
							<div class="col-md-6">
								<?php $value = (isset($settings) ? $settings['template_name'] : '' ); ?>
								<?= render_input('template_name','template_name',$value) ?>
							</div>
							<div class="col-md-6">
								<div>
									<label class="control-label"><?= _l('default') ?></label>
									<div>
										<label>
											<input type="radio" name="is_default" <?php if(isset($settings) && $settings['is_default']){echo "checked";} ?> value="1"> <?= _l('settings_yes') ?>
										</label>
										<label>
											<input type="radio" name="is_default" <?php if(isset($settings) && !$settings['is_default']){echo "checked";} ?> value="0"> <?= _l('settings_no') ?>
										</label>
										<label>
										</label>
									</div>
								</div>
							</div>
						</div>
						<hr class="hr-panel-heading"/>
						<div class="row form-group mtop45">
							<div class="col-md-12">								
							<h4 style="margin-top:-20px;"><?php echo _l('settings_smtp_settings_heading'); ?> <small><?php echo _l('settings_smtp_settings_subheading'); ?></small></h4>
							<hr />
							<div class="form-group">

								<label for="mail_engine"><?php echo _l('mail_engine'); ?></label><br />
								<div class="radio radio-inline radio-primary">
									<?php 
										$value = (isset($settings) ? $settings['settings']->mail_engine : '');
									 ?>
									<input type="radio" name="mail_engine" id="phpmailer" value="phpmailer" <?php if($value == 'phpmailer'){echo 'checked';} ?>>
									<label for="phpmailer">PHPMailer</label>
								</div>

								<div class="radio radio-inline radio-primary">
									<input type="radio" name="mail_engine" id="codeigniter" value="codeigniter" <?php if($value == 'codeigniter'){echo 'checked';} ?>>
									<label for="codeigniter">CodeIgniter</label>
								</div>
								<hr />
								<?php if($value == 'mail'){ ?>
									<div class="alert alert-warning">
										The "mail" protocol is not the recommended protocol to send emails, you should strongly consider configuring the "SMTP" protocol to avoid any distruptions and delivery issues.
									</div>
								<?php } ?>
								<label for="email_protocol"><?php echo _l('email_protocol'); ?></label><br />
								<?php 
									$value = (isset($settings) ? $settings['settings']->email_protocol : '');
								 ?>
								<div class="radio radio-inline radio-primary">
									<input type="radio" name="email_protocol" id="smtp" value="smtp" <?php if($value == 'smtp'){echo 'checked';} ?>>
									<label for="smtp">SMTP</label>
								</div>

								<div class="radio radio-inline radio-primary">
									<input type="radio" name="email_protocol" id="sendmail" value="sendmail" <?php if($value == 'sendmail'){echo 'checked';} ?>>
									<label for="sendmail">Sendmail</label>
								</div>

								<div class="radio radio-inline radio-primary">
									<input type="radio" name="email_protocol" id="mail" value="mail" <?php if($value == 'mail'){echo 'checked';} ?>>
									<label for="mail">Mail</label>
								</div>
							</div>
							<?php $value = (isset($settings) ? $settings['settings']->email_protocol : '') ?>
							<div class="smtp-fields<?php if($value == 'mail'){echo ' hide'; } ?>">
								<div class="form-group mtop15">
                                    <label for="smtp_encryption"><?php echo _l('smtp_encryption'); ?></label><br />
                                    <select id="smtp_encryption" name="smtp_encryption" class="selectpicker" data-width="100%">
                                        <option value="" <?php echo ($selected_encryption === '' ? 'selected' : ''); ?>>
                                            <?php echo _l('smtp_encryption_none'); ?>
                                        </option>
                                        <option value="ssl" <?php echo ($selected_encryption === 'ssl' ? 'selected' : ''); ?>>SSL</option>
                                        <option value="tls" <?php echo ($selected_encryption === 'tls' ? 'selected' : ''); ?>>TLS</option>
                                    </select>
                                </div>

								<?php 
									$value = (isset($settings) ? $settings['settings']->smtp_host : '' );
									echo render_input('smtp_host','settings_email_host',$value); ?>
								<?php 
									$value = (isset($settings) ? $settings['settings']->smtp_port : '' );
									echo render_input('smtp_port','settings_email_port',$value); ?>
							</div>
							<?php 
							$value = (isset($settings) ? $settings['settings']->smtp_email : '' );
							echo render_input('smtp_email','settings_email',$value); ?>
							<?php $value = (isset($settings) ? $settings['settings']->email_protocol : '' );  ?>
							<div class="smtp-fields<?php if($value == 'mail'){echo ' hide'; } ?>">
								<i class="fa fa-question-circle pull-left" data-toggle="tooltip" data-title="<?php echo _l('smtp_username_help'); ?>"></i>
								<?php 
								$value = (isset($settings) ? $settings['settings']->smtp_username : '' );
								echo render_input('smtp_username','smtp_username',$value); ?>
								<?php
								$ps = $value = (isset($settings) ? $settings['settings']->smtp_password : '' );
								if(!empty($ps)){
									if(false == $this->encryption->decrypt($ps)){
										$ps = $ps;
									} else {
										$ps = $this->encryption->decrypt($ps);
									}
								}
								echo render_input('smtp_password','settings_email_password',$ps,'password',array('autocomplete'=>'off')); ?>
							</div>
							<?php 
							$value = (isset($settings) ? $settings['settings']->smtp_email_charset : '' );
							echo render_input('smtp_email_charset','settings_email_charset',$value); ?>
							<?php 
							$value = (isset($settings) ? $settings['settings']->bcc_emails : '' );
							echo render_input('bcc_emails','bcc_all_emails',$value); ?>
							<hr />
							<?php 
								if(isset($settings)){
									?>
									<h4><?php echo _l('settings_send_test_email_heading'); ?></h4>
									<p class="text-muted"><?php echo _l('settings_send_test_email_subheading'); ?></p>
									<div class="form-group">
										<div class="input-group">
											<input type="email" class="form-control" name="test_email" data-ays-ignore="true" placeholder="<?php echo _l('settings_send_test_email_string'); ?>">
											<div class="input-group-btn">
												<button type="button" class="btn btn-default btn_test_email p7">Test</button>
											</div>
										</div>
									</div>
									<hr class="hr-panel-heading" />
									<?php
								}
							 ?>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12">
								<button class="btn btn-primary">
									<?= _l('save') ?>
								</button>
							</div>
						</div>
						<?= form_close() ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php init_tail(); ?>

<script>
	$(function(){
		$('input[name="email_protocol"]').on('change',function(e){
			e.preventDefault()
			var value = $(this).val()
			if(value=="mail"){
				$('.smtp-fields').hide();				
			}else{
				$('.smtp-fields').show();
			}
		});
		$('.btn_test_email').on('click',function(){
			var value =$('input[name="test_email"]').val();
			if(value!=""){
				$(this).prop('disabled',true);
				$.ajax({
					url: admin_url+'custom_email_settings/test_email',
					type: 'POST',
					dataType: 'json',
					data: {email:value,template_id:<?= (isset($settings) ? $settings['id'] : 0 ) ?>},
				}).done(function(response) {
					window.location.reload()
				});
			}
		});
	});

</script>