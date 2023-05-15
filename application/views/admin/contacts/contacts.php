<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<style>
  #myForm input {
    background-color: rgb(250, 248, 248);
    border: 1px solid rgb(161, 159, 159); !important;
}
</style>
<div id="wrapper">
  <div class="content">
    <div class="row">
      <div class="col-md-12">
        <div class="panel_s">
          <div class="panel-body">
            <?php if(isset($consent_purposes)) { ?>
            <div class="row mbot15">
              <div class="col-md-3 contacts-filter-column">
               <div class="select-placeholder">
                <select name="custom_view" title="<?php echo _l('gdpr_consent'); ?>" id="custom_view" class="selectpicker" data-width="100%">
                 <option value=""></option>
                 <?php foreach($consent_purposes as $purpose) { ?>
                 <option value="consent_<?php echo $purpose['id']; ?>">
                  <?php echo $purpose['name']; ?>
                </option>
                <?php } ?>
              </select>
            </div>
          </div>
        </div>
        <?php } ?>
        <div class="clearfix"></div>
         <form id="myForm" action="<?php echo base_url('admin/contacts/add_contact'); ?>" method="post">
          <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
          <div class="form-group col-lg-7">
            <label for="exampleInputEmail1"><?php echo _l('client_firstname') ?></label>
            <input type="text" name="firstname" class="form-control required" autofocus>
          </div>
          <div class="form-group col-lg-7">
            <label for="exampleInputEmail1"><?php echo _l('client_lastname') ?></label>
            <input type="text" name="lastname" class="form-control" required>
          </div>
          <div class="form-group col-lg-7">
            <label for="exampleInputEmail1"><?php echo _l('client_phonenumber')." 1" ?></label>
            <input type="text" name="phonenumber[]" class="form-control" required>
          </div>
          <div class="form-group col-lg-7">
            <label for="exampleInputEmail1"><?php echo _l('client_phonenumber') . " 2" ?></label>
            <input type="text" name="phonenumber[]" class="form-control" required>
          </div>
          <div class="form-group col-lg-7">
            <label for="exampleInputEmail1">Designation Location</label>
            <input type="text" name="designation_location" class="form-control" required>
          </div>
          <div class="form-group col-lg-7">
            <label for="exampleInputPassword1">Tag(Industries)</label>
            <input type="text" name="tag_industries" class="form-control" required>
          </div>
          <div class="col-lg-7 mx-auto">
            <button type="submit" class="btn btn-primary">Submit</button>
          </div>
        </form>
    </div>
  </div>
</div>
</div>
</div>
</div>
<?php init_tail(); ?>
<?php $this->load->view('admin/clients/client_js'); ?>
<div id="contact_data"></div>

</body>
</html>
