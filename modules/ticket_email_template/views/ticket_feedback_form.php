<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html>
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="user-scalable=no, width=device-width, initial-scale=1, maximum-scale=1">
  <title>Ticket Fedback Form</title>
  <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/plugins/bootstrap/css/bootstrap.css')?>">
  <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/plugins/bootstrap/css/bootstrap-theme.css')?>">
  <link rel="stylesheet" href="http://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css">
  <link rel="stylesheet" href="<?php echo site_url('modules/ticket_email_template/assets/plugins/themes/fontawesome-stars.css'); ?>">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.0/jquery.min.js"></script>
</head>
<body>
	<div class="container-fluid bg-info">
		<div class="row">
			<div class="col-md-12">
				<ul class="nav nav-pills">
				  <li role="presentation"><?php get_company_logo() ?></li>
				</ul>
			</div>
		</div>
	</div>
	<div class="container" style="margin-top: 20px;">
		<div class="row">
			<div class="col-md-offset-1 col-md-10">
					<?php echo form_open('',['id'=>'feedback']) ?>
					<fieldset style="padding-top: 10px;">
						<legend>Feedback Form</legend>
					
					<div class="form-group row">
					  <label class="col-sm-4 control-label" for="textinput">How to Rate of Communication?</label>
					  <div class="col-sm-6">
					  		<select id="example1" name="com_rate">
				  				<?php
				  					for ($i=10; $i < 110; $i+=10) { 
				  						echo "<option value=".$i.">".$i."</option>";
				  					}
				  				?>
								</select>
					  </div>
					</div>

					<!-- Text input-->
					<div class="form-group row">
					  <label class="col-sm-4 control-label" for="textinput">How to Rate of Understanding Isuue ?</label>
					  <div class="col-sm-6">
					  		<select id="example2" name="understanding_issue">
				  				<?php
				  					for ($i=10; $i < 110; $i+=10) { 
				  						echo "<option value=".$i.">".$i."</option>";
				  					}
				  				?>
								</select>
					  </div>
					</div>

					<!-- Text input-->
					<div class="form-group row">
					  <label class="col-sm-4 control-label" for="textinput">How to Rate of Tally Support?</label>
					  <div class="col-sm-6">
					    <select id="example3" name="tally_support">
				  			<?php
				  					for ($i=10; $i < 110; $i+=10) { 
				  						echo "<option value=".$i.">".$i."</option>";
				  					}
				  				?>
							</select>
					  </div>
					</div>

					<!-- Textarea -->
					<div class="form-group row">
					  <label class="col-sm-4 control-label" for="remarks">Remarks</label>
					  <div class="col-sm-8">                     
					    <textarea id="remarks" name="remarks" class="form-control"></textarea>
					  </div>
					</div>

					<input type="hidden" name="key" id="key" value="<?php echo $key ?>">
					<input type="hidden" name="id" id="id" value="<?php echo $id ?>">

					<!-- Button (Double) -->
					<div class="form-group row text-center">
					  <div class="col-md-12 pt-3">
					    <button id="sb" name="" class="btn btn-success" type="button">Submit</button>
					    <button id="" name="" class="btn btn-danger">Cancel</button>
					  </div>
					</div>
					</fieldset>
					<?php echo form_close(); ?>
			</div>
		</div>
	</div>
</body>	
<script src="<?php echo site_url('modules/ticket_email_template/assets/plugins/jquery.barrating.min.js'); ?>"></script>
<script type="text/javascript">
   $(function() {

     	$('#example1').barrating('show', {
			  theme: 'fontawesome-stars',
			});

			$('#example2').barrating('show', {
			  theme: 'fontawesome-stars',
			});	

			$('#example3').barrating('show', {
			  theme: 'fontawesome-stars',
			  showSelectedRating: true,
			});	

			$('#sb').click(function () {
				$.ajax({
			    url: '<?php echo admin_url('ticket_email_template/feedback/review_data'); ?>',
			    type: 'post',
			    data: $('#feedback').serialize(),
			    success: function (result) {
						window.location.href="<?php echo site_url('ticket_email_template/feedback/table/'.$id); ?>";
			    }
			  });
			});
   });
</script>
</html>