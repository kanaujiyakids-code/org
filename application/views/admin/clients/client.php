<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper" class="customer_profile">
   <div class="content">
      <div class="row">
         <div class="col-md-12">
            <?php if(isset($client) && $client->registration_confirmed == 0 && is_admin()){ ?>
               <div class="alert alert-warning">
                  <?php echo _l('customer_requires_registration_confirmation'); ?>
                  <br />
                  <a href="<?php echo admin_url('clients/confirm_registration/'.$client->userid); ?>"><?php echo _l('confirm_registration'); ?></a>
               </div>
            <?php } else if(isset($client) && $client->active == 0 && $client->registration_confirmed == 1){ ?>
            <div class="alert alert-warning">
               <?php echo _l('customer_inactive_message'); ?>
               <br />
               <a href="<?php echo admin_url('clients/mark_as_active/'.$client->userid); ?>"><?php echo _l('mark_as_active'); ?></a>
            </div>
            <?php } ?>
            <?php if(isset($client) && (!has_permission('customers','','view') && is_customer_admin($client->userid))){?>
            <div class="alert alert-info">
               <?php echo _l('customer_admin_login_as_client_message',get_staff_full_name(get_staff_user_id())); ?>
            </div>
            <?php } ?>
         </div>
         <?php if($group == 'profile'){ ?>
         <div class="btn-bottom-toolbar btn-toolbar-container-out text-right">
            <button class="btn btn-info only-save customer-form-submiter">
            <?php echo _l( 'submit'); ?>
            </button>
            <?php if(!isset($client)){ ?>
            <button class="btn btn-info save-and-add-contact customer-form-submiter">
            <?php echo _l( 'save_customer_and_add_contact'); ?>
            </button>
            <?php } ?>
         </div>
         <?php } ?>
         <?php if(isset($client)){ ?>
         <div class="col-md-3">
            <div class="panel_s mbot5">
               <div class="panel-body padding-10">
                  <h4 class="bold">
                     #<?php echo $client->userid . ' ' . $title; ?>
                     <?php if(has_permission('customers','','delete') || is_admin()){ ?>
                     <div class="btn-group">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span class="caret"></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-right">
                           <?php if(is_admin()){ ?>
                           <li>
                              <a href="<?php echo admin_url('clients/login_as_client/'.$client->userid); ?>" target="_blank">
                              <i class="fa fa-share-square-o"></i> <?php echo _l('login_as_client'); ?>
                              </a>
                           </li>
                           <?php } ?>
                           <?php if(has_permission('customers','','delete')){ ?>
                           <li>
                              <a href="<?php echo admin_url('clients/delete/'.$client->userid); ?>" class="text-danger delete-text _delete"><i class="fa fa-remove"></i> <?php echo _l('delete'); ?>
                              </a>
                           </li>
                           <?php } ?>
                        </ul>
                     </div>
                     <?php } ?>
                     <?php if(isset($client) && $client->leadid != NULL){ ?>
                        <br />
                        <small>
                           <b><?php echo _l('customer_from_lead',_l('lead')); ?></b>
                           <a href="<?php echo admin_url('leads/index/'.$client->leadid); ?>" onclick="init_lead(<?php echo $client->leadid; ?>); return false;">
                             - <?php echo _l('view'); ?>
                          </a>
                       </small>
                    <?php } ?>
                  </h4>
               </div>
            </div>
            <?php $this->load->view('admin/clients/tabs'); ?>
         </div>
         <?php } ?>
         <div class="col-md-<?php if(isset($client)){echo 9;} else {echo 12;} ?>">
            <div class="panel_s">
               <div class="panel-body">
                  <?php if(isset($client)){ ?>
                  <?php echo form_hidden('isedit'); ?>
                  <?php echo form_hidden('userid', $client->userid); ?>
                  <div class="clearfix"></div>
                  <?php } ?>
                  <div>
                     <div class="tab-content">
                     <?php $this->load->view(isset($tab) ? $tab['view'] : 'admin/clients/groups/profile', ['customer_id' => $customer_id, 'number_of_tickets'=>$number_of_tickets]); ?>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <?php if($group == 'profile'){ ?>
         <div class="btn-bottom-pusher"></div>
      <?php } ?>
   </div>
</div>
<input type="hidden" name="group" value="<?php echo html_escape($this->input->get('group')); ?>">
<input type="hidden" name="service" value="<?php echo html_escape($this->input->get('service')); ?>">
<input type="hidden" name="user_id" value="<?php echo html_escape($client->userid); ?>">
<input type="hidden" name="period-from" id="period-from" value="">
<input type="hidden" name="period-to" id="period-to" value="">


<?php init_tail(); ?>
<?php if(isset($client)){ ?>
<script>
$(function(){
   init_rel_tasks_table(<?php echo $client->userid; ?>,'customer');
});


$(function() {
    var urlParams = new URLSearchParams(window.location.search);

    var path = window.location.pathname;
    var segments = path.split('/');
    var userId = segments[segments.length - 1];
    var group = urlParams.get('group');

    var ContractsServerParams = {
      "group": '[name="group"]',
      "service": '[name="service"]',
      "user_id": '[name="user_id"]',
      "period": '[name="range"]',
      "from_date": '[name="period-from"]',
      "to_date": '[name="period-to"]'
      };


    initDataTable('.table-support_team', admin_url+'support_teams/table5', undefined, undefined, ContractsServerParams, [10, 'desc']);

        $('select[name="range"], input[name="period-from"], input[name="period-to"]').on('change', function(event) {
            event.preventDefault();
            $('.table-support_team').DataTable().ajax.reload();
        });

        $('#range').on('change', function () {
         var val = $(this).val();

         if (val === "period") {
            $('#period-from').val('');
            $('#period-to').val('');
         } else {
            try {
                  var dates = JSON.parse(val);
                  $('#period-from').val(dates[0]);
                  $('#period-to').val(dates[1]);
            } catch (e) {
                  $('#period-from').val('');
                  $('#period-to').val('');
            }
         }

         $('.table-support_team').DataTable().ajax.reload();
      });

});

</script>
<?php } ?>
<?php $this->load->view('admin/clients/client_js'); ?>

