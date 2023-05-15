<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="panel_s">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-4">
                              <?php echo render_select('company',$company,array('userid','company'),_l('company'),'',array('multiple'=>'true')); ?>
                          </div>

                          <div class="col-md-4">
                              <?php echo render_select('fullname',$fullname,array('id',array('firstname','lastname')),_l('fullname'),'',array('multiple'=>'true')); ?>
                          </div>

                          <div class="col-md-4">
                              <?php echo render_select('role_position',$role_position,array('title','title'),_l('role_position'),'',array('multiple'=>'true')); ?>
                          </div>

                          <div class="col-md-4">
                            <label ><?php echo _l('active') ?></label>
                            <select class="form-control selectpicker" name="active" data-non-selected-text="<?php echo _l('all') ?>">
                                <option value="" disabled selected></option>
                                <option>Yes</option>
                                <option>No</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <?php echo render_select('sales_exe_name',get_customer_admin(),array('staff_id',array('firstname','lastname')),_l('sales_exe_name'),'',array('multiple'=>'true')); ?>
                        </div>
                        <div class="col-md-3 mtop25">
                            <input type="button" id="filter" value="Filter" class="btn btn-info">
                        </div>
                    </div>                        
                    <hr>
                    <div class="row">
                        <?php echo form_open('contact_management/send_mail',['id'=>'contact_management_frm']) ?>
                        <div class="col-md-4">
                            <?php echo render_select('email_templates',$email_templates,array('emailtemplateid',array('name')),'select_email_template') ?>
                        </div>
                        <div class="col-md-4 mtop25">
                            <button class="btn btn-info" type="submit" id="mail_btn">
                                Send
                            </button>
                        </div>
                        <?php echo form_close() ?>
                    </div>
                    <div class="row">
                        <?php render_datatable([        
                           '<span class="hide"> - </span><div class="checkbox mass_select_all_wrap"><input type="checkbox" id="mass_select_all" data-to-table="contact_management"><label></label></div>',                
                           _l('no'),
                           _l('client'),
                           _l('name'),
                           _l('client_email'),
                           _l('contact_position'),
                           _l('client_phonenumber'),
                           _l('contract_summary_active'),
                           _l('clients_list_last_login'),
                           _l('sales_executive_name')
                       ], 'contact_management'); ?>
                   </div>
               </div>
           </div>
       </div>
   </div>
</div>
</div>
<?php init_tail(); ?>

<script>
    appValidateForm($('#contact_management_frm'),{
        email_templates:'required'
      },perform_send_mail_action);

    var table;
    $(function(){
        var ServerParams = {
            "company": "[name='company']", 
            "fullname" : "[name='fullname']",
            "role_position" : "[name='role_position']" ,
            "active" : "[name='active']",
            "sales_exe_name" : "[name='sales_exe_name']"         
        };

        initDataTable('.table-contact_management',admin_url+"contact_management/table", [0], [0],ServerParams);

        $('#filter').on('click',function(){
            $('.table-contact_management').DataTable().ajax.reload();
        })
    });

    function perform_send_mail_action(form)
    {
        var table_order = $('table.table-contact_management');
          var rows = table_order.find('tbody tr');
          var ids = [];
                
          $.each(rows, function () {
            var checkbox = $($(this).find('td').eq(0)).find('input');
            if (checkbox.prop('checked') === true) {
              ids.push(checkbox.val());              
            }else{
                alert_float('danger','<?= _l('no_contact_selected') ?>');
            }
          });

          if(ids.length!=0){            
            $.ajax({
                url: admin_url+'contact_management/send_mail',
                type: 'POST',
                dataType: 'json',
                data: {'email_templates':$(form).find('select[name="email_templates"]').val(),'contact_ids':ids},                
            })
            .done(function(response) {
                alert_float('success',response.message);
            });
          }
    }
</script>
