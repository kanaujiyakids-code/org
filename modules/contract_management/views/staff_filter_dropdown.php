<div class="col-md-3">
    <?php echo render_select('remind_staff',get_staff_admin(),array('staffid',array('firstname','lastname')),'Remind','',['multiple'=>true]); ?>
</div>
<div class="col-md-3">
    <?php echo render_select('creator',get_staff_admin(),array('staffid',array('firstname','lastname')),'Creator','',['multiple'=>true]); ?>
</div>