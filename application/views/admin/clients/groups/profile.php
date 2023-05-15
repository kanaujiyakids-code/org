<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<style>
   .custom-container {
   display: flex;
   justify-content: space-between;
   padding: 1rem;
   }

   #extractButton{
      margin-top: 2%;
      margin-left: 10px;
   }

   #scan {
      display: none;
   }
</style>

<div class="customer-profile-group-heading">
   <div class="custom-container">
      <div class="name-left">
         <h4 class="col-auto mb-0"><?php echo _l('client_add_edit_profile'); ?></h4>
      </div>
      <div>
         <input type="checkbox" name="" id="scan">
         <label for="scan">
            <p class="btn btn-info" onclick="toggleScanPage()">By Card</p>
         </label>
      </div>
   </div>

   <div id="scanPage" style="max-height: 0; overflow: hidden; transition: max-height 0.5s ease;">
      <p>Front of Business Card</p>
      <input type="file" accept="image/*" capture="camera" id="frontCardInput" class="form-control">
      <!-- <img id="frontPreview" alt="Front Card Preview" style="max-width: 300px; display: none;"> -->

      <p>Back of Business Card</p>
      <input type="file" accept="image/*" capture="camera" id="backCardInput" class="form-control">
      <!-- <img id="backPreview" alt="Back Card Preview" style="max-width: 300px; display: none;"> -->
      <button id="extractButton" class="btn btn-info"><?php echo "Submit"; ?></button>
   </div>
</div>

<div class="row">
   <?php echo form_open($this->uri->uri_string(),array('class'=>'client-form','autocomplete'=>'off')); ?>
   <div class="additional"></div>
   <div class="col-md-12">
      <div class="horizontal-scrollable-tabs">
         <div class="scroller arrow-left"><i class="fa fa-angle-left"></i></div>
         <div class="scroller arrow-right"><i class="fa fa-angle-right"></i></div>
         <div class="horizontal-tabs">
            <ul class="nav nav-tabs profile-tabs row customer-profile-tabs nav-tabs-horizontal" role="tablist">
               <li role="presentation" class="<?php if(!$this->input->get('tab')){echo 'active';}; ?>">
                  <a href="#contact_info" aria-controls="contact_info" role="tab" data-toggle="tab">
                  <?php echo _l( 'customer_profile_details'); ?>
                  </a>
               </li>
               <?php
                  $customer_custom_fields = false;
                  if(total_rows(db_prefix().'customfields',array('fieldto'=>'customers','active'=>1)) > 0 ){
                       $customer_custom_fields = true;
                   ?>
               <li role="presentation" class="<?php if($this->input->get('tab') == 'custom_fields'){echo 'active';}; ?>">
                  <a href="#custom_fields" aria-controls="custom_fields" role="tab" data-toggle="tab">
                  <?php echo hooks()->apply_filters('customer_profile_tab_custom_fields_text', _l( 'custom_fields')); ?>
                  </a>
               </li>
               <?php } ?>
               <li role="presentation">
                  <a href="#billing_and_shipping" aria-controls="billing_and_shipping" role="tab" data-toggle="tab">
                  <?php echo _l( 'billing_shipping'); ?>
                  </a>
               </li>
               <?php hooks()->do_action('after_customer_billing_and_shipping_tab', isset($client) ? $client : false); ?>
               <?php if(isset($client)){ ?>
               <li role="presentation">
                  <a href="#customer_admins" aria-controls="customer_admins" role="tab" data-toggle="tab">
                  <?php echo _l( 'customer_admins' ); ?>
                  <?php if(count($customer_admins) > 0 ) { ?>
                     <span class="badge bg-default"><?php echo count($customer_admins) ?></span>
                  <?php } ?>
                  </a>
               </li>
               <?php hooks()->do_action('after_customer_admins_tab',$client); ?>
               <?php } ?>
            </ul>
      </div>
      <div class="tab-content mtop15">
         <?php hooks()->do_action('after_custom_profile_tab_content',isset($client) ? $client : false); ?>
         <?php if($customer_custom_fields) { ?>
         <div role="tabpanel" class="tab-pane <?php if($this->input->get('tab') == 'custom_fields'){echo ' active';}; ?>" id="custom_fields">
            <?php $rel_id=( isset($client) ? $client->userid : false); ?>
            <?php echo render_custom_fields( 'customers',$rel_id); ?>
         </div>
         <?php } ?>
         <div role="tabpanel" class="tab-pane<?php if(!$this->input->get('tab')){echo ' active';}; ?>" id="contact_info">
            <div class="row">
               <div class="col-md-12 mtop15 <?php if(isset($client) && (!is_empty_customer_company($client->userid) && total_rows(db_prefix().'contacts',array('userid'=>$client->userid,'is_primary'=>1)) > 0)) { echo ''; } else {echo ' hide';} ?>" id="client-show-primary-contact-wrapper">
                  <div class="checkbox checkbox-info mbot20 no-mtop">
                     <input type="checkbox" name="show_primary_contact"<?php if(isset($client) && $client->show_primary_contact == 1){echo ' checked';}?> value="1" id="show_primary_contact">
                     <label for="show_primary_contact"><?php echo _l('show_primary_contact',_l('invoices').', '._l('estimates').', '._l('payments').', '._l('credit_notes')); ?></label>
                  </div>
               </div>
               <div class="col-md-6">
                  <input type="hidden" name="customer_admin" value="<?php echo $current_user->staffid; ?>">
                  <?php $value=( isset($client) ? $client->company : ''); ?>
                  <?php $attrs = (isset($client) ? array() : array('autofocus'=>true)); ?>
                  <?php echo render_input( 'company', 'client_company',$value,'text',$attrs); ?>
                  <div id="company_exists_info" class="hide"></div>
                  <?php if(get_option('company_requires_vat_number_field') == 1){
                     $value=( isset($client) ? $client->vat : '');
                     echo render_input( 'vat', 'client_vat_number',$value);
                     } ?>
                  <?php $value=( isset($client) ? $client->phonenumber : ''); ?>
                  <?php echo render_input( 'phonenumber', 'client_phonenumber',$value); ?>
                  <?php if((isset($client) && empty($client->website)) || !isset($client)){
                     $value=( isset($client) ? $client->website : '');
                     echo render_input( 'website', 'client_website',$value);
                     } else { ?>
                  <div class="form-group">
                     <label for="website"><?php echo _l('client_website'); ?></label>
                     <div class="input-group">
                        <input type="text" name="website" id="website" value="<?php echo $client->website; ?>" class="form-control">
                        <div class="input-group-addon">
                           <span><a href="<?php echo maybe_add_http($client->website); ?>" target="_blank" tabindex="-1"><i class="fa fa-globe"></i></a></span>
                        </div>
                     </div>
                  </div>
                  <?php }
                     $selected = array();
                     if(isset($customer_groups)){
                       foreach($customer_groups as $group){
                          array_push($selected,$group['groupid']);
                       }
                     }
                     if(is_admin() || get_option('staff_members_create_inline_customer_groups') == '1'){
                      echo render_select_with_input_group('groups_in[]',$groups,array('id','name'),'customer_groups',$selected,'<a href="#" data-toggle="modal" data-target="#customer_group_modal"><i class="fa fa-plus"></i></a>',array('multiple'=>true,'data-actions-box'=>true),array(),'','',false);
                      } else {
                        echo render_select('groups_in[]',$groups,array('id','name'),'customer_groups',$selected,array('multiple'=>true,'data-actions-box'=>true),array(),'','',false);
                      }
                     ?>
                  <?php if(!isset($client)){ ?>
                  <i class="fa fa-question-circle pull-left" data-toggle="tooltip" data-title="<?php echo _l('customer_currency_change_notice'); ?>"></i>
                  <?php }
                     $s_attrs = array('data-none-selected-text'=>_l('system_default_string'));
                     $selected = '';
                     if(isset($client) && client_have_transactions($client->userid)){
                        $s_attrs['disabled'] = true;
                     }
                     foreach($currencies as $currency){
                        if(isset($client)){
                          if($currency['id'] == $client->default_currency){
                            $selected = $currency['id'];
                         }
                      }
                     }
                            // Do not remove the currency field from the customer profile!
                     echo render_select('default_currency',$currencies,array('id','name','symbol'),'invoice_add_edit_currency',$selected,$s_attrs); ?>
                  <?php if(!is_language_disabled()){ ?>
                  <div class="form-group select-placeholder">
                     <label for="default_language" class="control-label"><?php echo _l('localization_default_language'); ?>
                     </label>
                     <select name="default_language" id="default_language" class="form-control selectpicker" data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                        <option value=""><?php echo _l('system_default_string'); ?></option>
                        <?php foreach($this->app->get_available_languages() as $availableLanguage){
                           $selected = '';
                           if(isset($client)){
                              if($client->default_language == $availableLanguage){
                                 $selected = 'selected';
                              }
                           }
                           ?>
                        <option value="<?php echo $availableLanguage; ?>" <?php echo $selected; ?>><?php echo ucfirst($availableLanguage); ?></option>
                        <?php } ?>
                     </select>
                  </div>
                  <?php } ?>
               </div>
               <div class="col-md-6">
                  <?php $value=( isset($client) ? $client->address : ''); ?>
                  <?php echo render_textarea( 'address', 'client_address',$value); ?>
                  <?php $value=( isset($client) ? $client->city : ''); ?>
                  <?php echo render_input( 'city', 'client_city',$value); ?>
                  <?php $value=( isset($client) ? $client->state : ''); ?>
                  <?php echo render_input( 'state', 'client_state',$value); ?>
                  <?php $value=( isset($client) ? $client->zip : ''); ?>
                  <?php echo render_input( 'zip', 'client_postal_code',$value); ?>
                  <?php $countries= get_all_countries();
                     $customer_default_country = get_option('customer_default_country');
                     $selected =( isset($client) ? $client->country : $customer_default_country);
                     echo render_select( 'country',$countries,array( 'country_id',array( 'short_name')), 'clients_country',$selected,array('data-none-selected-text'=>_l('dropdown_non_selected_tex')));
                     ?>
                  <p class="mt-4">Save In Tally?</p>
                  <?php
                  $value = (isset($client) ? $client->in_tally : '');
                  echo '<div class="onoffswitch">
                        <input type="checkbox" name="in_tally" value="1" class="onoffswitch-checkbox" id="in_tally" data-id="in_tally" ' . ($value == 1 ? 'checked' : '') . '>
                        <label class="onoffswitch-label" for="in_tally"></label>
                     </div>';
                  ?>

               </div>
            </div>
         </div>
         <?php if(isset($client)){ ?>
         <div role="tabpanel" class="tab-pane" id="customer_admins">
         <?php if (is_subadmin() || !in_array($client->userid, array_column($customer_id, 'customer_id'))) { ?>
            <a href="#" data-toggle="modal" data-target="#customer_admins_assign" class="btn btn-info mbot30">
               <?php echo _l('assign_admin'); ?>
            </a>
         <?php } ?>

            <table class="table dt-table">
               <thead>
                  <tr>
                     <th><?php echo _l('staff_member'); ?></th>
                     <th><?php echo _l('customer_admin_date_assigned'); ?></th>
                     <?php if(is_admin()){ ?>
                        <th><?php echo _l('options'); ?></th>
                     <?php } ?>
                  </tr>
               </thead>
               <tbody>
                  <?php foreach($customer_admins as $c_admin){ ?>
                  <tr>
                     <td><a href="<?php echo admin_url('profile/'.$c_admin['staff_id']); ?>">
                        <?php echo staff_profile_image($c_admin['staff_id'], array(
                           'staff-profile-image-small',
                           'mright5'
                           ));
                           echo get_staff_full_name($c_admin['staff_id']); ?></a>
                     </td>
                     <td data-order="<?php echo $c_admin['date_assigned']; ?>"><?php echo _dt($c_admin['date_assigned']); ?></td>
                     <?php if(is_admin()){ ?>
                        <td>
                           <a href="<?php echo admin_url('clients/delete_customer_admin/'.$client->userid.'/'.$c_admin['staff_id']); ?>" class="btn btn-danger _delete btn-icon"><i class="fa fa-remove"></i></a>
                        </td>
                     <?php } ?>
                  </tr>
                  <?php } ?>
               </tbody>
            </table>
         </div>
         <?php } ?>
         <div role="tabpanel" class="tab-pane" id="billing_and_shipping">
            <div class="row">
               <div class="col-md-12">
                  <div class="row">
                     <div class="col-md-6">
                        <h4 class="no-mtop"><?php echo _l('billing_address'); ?> <a href="#" class="pull-right billing-same-as-customer"><small class="font-medium-xs"><?php echo _l('customer_billing_same_as_profile'); ?></small></a></h4>
                        <hr />
                        <?php $value=( isset($client) ? $client->billing_street : ''); ?>
                        <?php echo render_textarea( 'billing_street', 'billing_street',$value); ?>
                        <?php $value=( isset($client) ? $client->billing_city : ''); ?>
                        <?php echo render_input( 'billing_city', 'billing_city',$value); ?>
                        <?php $value=( isset($client) ? $client->billing_state : ''); ?>
                        <?php echo render_input( 'billing_state', 'billing_state',$value); ?>
                        <?php $value=( isset($client) ? $client->billing_zip : ''); ?>
                        <?php echo render_input( 'billing_zip', 'billing_zip',$value); ?>
                        <?php $selected=( isset($client) ? $client->billing_country : '' ); ?>
                        <?php echo render_select( 'billing_country',$countries,array( 'country_id',array( 'short_name')), 'billing_country',$selected,array('data-none-selected-text'=>_l('dropdown_non_selected_tex'))); ?>
                     </div>
                     <div class="col-md-6">
                        <h4 class="no-mtop">
                           <i class="fa fa-question-circle" data-toggle="tooltip" data-title="<?php echo _l('customer_shipping_address_notice'); ?>"></i>
                           <?php echo _l('shipping_address'); ?> <a href="#" class="pull-right customer-copy-billing-address"><small class="font-medium-xs"><?php echo _l('customer_billing_copy'); ?></small></a>
                        </h4>
                        <hr />
                        <?php $value=( isset($client) ? $client->shipping_street : ''); ?>
                        <?php echo render_textarea( 'shipping_street', 'shipping_street',$value); ?>
                        <?php $value=( isset($client) ? $client->shipping_city : ''); ?>
                        <?php echo render_input( 'shipping_city', 'shipping_city',$value); ?>
                        <?php $value=( isset($client) ? $client->shipping_state : ''); ?>
                        <?php echo render_input( 'shipping_state', 'shipping_state',$value); ?>
                        <?php $value=( isset($client) ? $client->shipping_zip : ''); ?>
                        <?php echo render_input( 'shipping_zip', 'shipping_zip',$value); ?>
                        <?php $selected=( isset($client) ? $client->shipping_country : '' ); ?>
                        <?php echo render_select( 'shipping_country',$countries,array( 'country_id',array( 'short_name')), 'shipping_country',$selected,array('data-none-selected-text'=>_l('dropdown_non_selected_tex'))); ?>
                     </div>
                     <?php if(isset($client) &&
                        (total_rows(db_prefix().'invoices',array('clientid'=>$client->userid)) > 0 || total_rows(db_prefix().'estimates',array('clientid'=>$client->userid)) > 0 || total_rows(db_prefix().'creditnotes',array('clientid'=>$client->userid)) > 0)){ ?>
                     <div class="col-md-12">
                        <div class="alert alert-warning">
                           <div class="checkbox checkbox-default">
                              <input type="checkbox" name="update_all_other_transactions" id="update_all_other_transactions">
                              <label for="update_all_other_transactions">
                              <?php echo _l('customer_update_address_info_on_invoices'); ?><br />
                              </label>
                           </div>
                           <b><?php echo _l('customer_update_address_info_on_invoices_help'); ?></b>
                           <div class="checkbox checkbox-default">
                              <input type="checkbox" name="update_credit_notes" id="update_credit_notes">
                              <label for="update_credit_notes">
                              <?php echo _l('customer_profile_update_credit_notes'); ?><br />
                              </label>
                           </div>
                        </div>
                     </div>
                     <?php } ?>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
   <?php echo form_close(); ?>
</div>
<?php if(isset($client)){ ?>
<?php if (has_permission('customers', '', 'create') || has_permission('customers', '', 'edit')) { ?>
<div class="modal fade" id="customer_admins_assign" tabindex="-1" role="dialog">
   <div class="modal-dialog">
      <?php echo form_open(admin_url('clients/assign_admins/'.$client->userid)); ?>
      <div class="modal-content">
         <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title"><?php echo _l('assign_admin'); ?></h4>
         </div>
         <div class="modal-body">
            <?php
               $selected = array();
               foreach($customer_admins as $c_admin){
                  array_push($selected,$c_admin['staff_id']);
               }
               echo render_select('customer_admins[]',$staff,array('staffid',array('firstname','lastname')),'',$selected,array('multiple'=>true),array(),'','',false); ?>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo _l('close'); ?></button>
            <button type="submit" class="btn btn-info"><?php echo _l('submit'); ?></button>
         </div>
      </div>
      <!-- /.modal-content -->
      <?php echo form_close(); ?>
   </div>
   <!-- /.modal-dialog -->
</div>
<!-- /.modal -->
<?php } ?>
<?php } ?>
<?php $this->load->view('admin/clients/client_group'); ?>
<script>
    // When the "Scan Card" button is clicked

   const frontCardInput = document.getElementById('frontCardInput');
   const backCardInput = document.getElementById('backCardInput');

   let frontBase64 = '';
   let backBase64 = '';

   function handleImageUpload(inputElement, isFront) 
   {
      inputElement.addEventListener('change', () => {
         const file = inputElement.files[0];
         if (file) {
               const reader = new FileReader();
               reader.onload = (event) => {
                  if (isFront) {
                     frontBase64 = event.target.result.split(',')[1]; // Save base64 string
                  } else {
                     backBase64 = event.target.result.split(',')[1];
                  }
               };
               reader.readAsDataURL(file);
         }
      });
   }

   handleImageUpload(frontCardInput, true);
   handleImageUpload(backCardInput, false);

   document.getElementById('extractButton').addEventListener('click', async () => {
      const apiKey = 'AIzaSyCnn2BrvV9z1Rj-tYrwpguKYutxqYN5S9s'; // Replace with your Google Vision API key
      const visionEndpoint = `https://vision.googleapis.com/v1/images:annotate?key=${apiKey}`;

      const requestBody = {
         requests: [{
                  image: {
                     content: frontBase64
                  },
                  features: [{
                     type: 'TEXT_DETECTION'
                  }]
               },
               {
                  image: {
                     content: backBase64
                  },
                  features: [{
                     type: 'TEXT_DETECTION'
                  }]
               }
         ]
      };

      try {
         const response = await fetch(visionEndpoint, {
               method: 'POST',
               headers: {
                  'Content-Type': 'application/json'
               },
               body: JSON.stringify(requestBody)
         });
         const result = await response.json();
         //   debugOutput.textContent = JSON.stringify(result, null, 2);

         const textFront = result.responses[0]?.textAnnotations[0]?.description || '';
         const textBack = result.responses[1]?.textAnnotations[0]?.description || '';
         text5 = (textFront + textBack);
         const companyMatch = text5.match(/([A-Z][a-z]*(?:\s[A-Z][a-z]*)*)\s(Pvt|Private|PVT|PVT\.|PVT\. LTD\.|Ltd|Limited|LIMITED)/i);;
         console.log("Company Name: " + companyMatch);

         fillForm(textFront + '\n' + textBack); // Combine and parse text
      } catch (error) {
         console.error('Error with Vision API:', error);
      }
   });



   const states = [
   'Andhra Pradesh', 'Arunachal Pradesh', 'Assam', 'Bihar', 'Chhattisgarh', 'Goa', 'Gujarat', 
   'Haryana', 'Himachal Pradesh', 'Jharkhand', 'Karnataka', 'Kerala', 'Madhya Pradesh', 
   'maharashtra', 'Manipur', 'Meghalaya', 'Mizoram', 'Nagaland', 'Odisha', 'Punjab', 
   'Rajasthan', 'Sikkim', 'Tamil Nadu', 'Telangana', 'Tripura', 'Uttar Pradesh', 
   'Uttarakhand', 'West Bengal'
   ];

   const cities = [
   'Ahmedabad', 'Bangalore', 'Chennai', 'Delhi','Thane', 'Hyderabad', 'Kolkata', 'Mumbai', 'Pune', 
   'Surat', 'Jaipur', 'Lucknow', 'Kanpur', 'Nagpur', 'Indore', 'Vadodara', 'Patna', 'Visakhapatnam', 
   'Bhopal', 'Agra', 'Madurai', 'Coimbatore', 'Vijayawada', 'Rajkot', 'Chandigarh', 'Mysore', 
   'Nashik', 'Faridabad', 'Meerut', 'Kochi', 'Guwahati', 'Jammu', 'Ranchi', 'Aurangabad', 
   'Dhanbad', 'Jabalpur', 'Kolkata', 'Noida'
   ];

   function fillForm(text) 
   {
      const nameMatch = text.match(/\b(?:.)?([A-Z][a-z]+(?:\s[A-Z][a-z]+){2})\b/);
      const phoneMatch = text.match(/\b(?:\+91\s?|91\s?)?\d{10}\b/);
      const companyMatch = text.match(/^[A-Z\s]+(?:PVT\.?\sLTD\.?|PRIVATE\sLIMITED|LTD\.?|SOLUTIONS)$/gmi);
      const websiteMatch = text.match(/\www.[^\s]+/);
      const addressMatch = text.match(/(?:Office|Suite|Flat|No\.|Floor)?\s*\d{1,5}[\w\s.,-]*,\s*(?:Opp\.|Near|Behind|Next to)?[\w\s.,-]+,\s*(?:Sector|Block)?\s*[-]?\s*\d*\w*,\s*[\w\s-]+(?:\s*-\s*\d{3}\s*\d{3})?[\w\s,.-]+/i);
      const stateMatch = text.match(new RegExp(`\\b(?:${states.join('|')})\\b`, 'i'));
      const cityMatch = text.match(new RegExp(`\\b(?:${cities.join('|')})\\b`, 'i'));
      const zipMatch = text.match(/\b\d{3}\s?\d{3}\b/);


      document.getElementById('name').value = nameMatch ? nameMatch[1].trim() : '';
      document.getElementById('phonenumber').value = phoneMatch ? phoneMatch[0] : '';
      document.getElementById('company').value = companyMatch ? companyMatch[0].trim() : '';
      document.getElementById('website').value = websiteMatch ? websiteMatch[0].trim() : '';
      document.getElementById('address').value = addressMatch ? addressMatch[0] : '';
      document.getElementById('state').value = stateMatch ? stateMatch[0] : '';
      document.getElementById('city').value = cityMatch ? cityMatch[0] : '';
      document.getElementById('zip').value = zipMatch ? zipMatch[0] : '';
   }


   function toggleScanPage() 
   {
      const scanPage = document.getElementById('scanPage');
      if (scanPage.style.maxHeight === '0px' || scanPage.style.maxHeight === '') {
         scanPage.style.maxHeight = scanPage.scrollHeight + 'px';
      } else {
         scanPage.style.maxHeight = '0px';
      }
   }

</script>