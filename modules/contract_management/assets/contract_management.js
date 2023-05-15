$(function(){
   $('.table-contracts').on('draw.dt',function(){
      if($('button.btn-bulk-edit-custom').length==0){
         $(`<button class="btn btn-default btn-bulk-edit-custom buttons-collection btn-default-dt-options" tabindex="0" aria-controls="contracts" type="button" aria-haspopup="true" aria-expanded="false"><span>Bulk Action</span></button>`).insertBefore('.btn-dt-reload');
      }
   })

   $(document).on('click', '.btn-bulk-edit-custom', function(event) {
      event.preventDefault();
      if (confirm(app.lang.confirm_action_prompt)==true) {
         var table_contract = $('table.table-contracts');
         var rows = table_contract.find('tbody tr');
         var ids = [];
         $.each(rows, function () {
             var checkbox = $($(this).find('td').eq(0)).find('input');
             if (checkbox.prop('checked') === true) {
                 ids.push(checkbox.val());
             }
         });
         $.ajax({
            url: admin_url+'contract_management/contract_management/contract_bulk_mail_send',
            type: 'POST',
            data: {cid:ids},
         })
         .done(function() {
            
         });       
      }
      else{
         return false;
      }
   });

})