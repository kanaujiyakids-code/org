<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="panel_s">                    
                    <div class="panel-body">
                        <div class="_buttons">
                            <h3>
                                <div class="row">
                                    <div class="col-md-6">
                                            <?= $title ?>
                                    </div>
                                    <div class="col-md-6">
                                        <a href="<?= admin_url('custom_email_settings/email') ?>" class="btn btn-primary pull-right">Add New Setting</a>
                                    </div>
                                </div>
                            </h3>
                        </div>
                        <hr class="hr-panel-heading" />
                        <?php render_datatable([
                        _l('id'),
                        _l('template_name'),
                        _l('actions'),
                        ], 'custom_email_settings'); ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php init_tail(); ?>
<script type="text/javascript">
    
    $(function(){
        /*var ServerParams = {
            "customer_admins": "[name='customer_admins']", 
            "customer" : "[name='customer']",
            "period" : "[name='range']",
            "period-from" : "[name='period-from']",
            "period-to" : "[name='period-to']"
        };*/

        initDataTable('.table-custom_email_settings',window.location.url,undefined,undefined);

        /*$('#filter').on('click',function(){
            $('.table-customer_report_table').DataTable().ajax.reload();
        })*/
    });

</script>
