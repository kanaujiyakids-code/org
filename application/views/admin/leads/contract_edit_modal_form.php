<style>
    select:focus {
        outline: none;
        box-shadow: none;
        background-color: white !important; /* Or any other color */
        color: black !important;
    }
</style>
<div class="row">
<?php echo form_open('admin/leads/update_contract'); ?>
    <div class="form-group col-lg-4">
        <label for="client" class="control-label"><span class="text-danger">* </span><?php echo _l('contract_client_string'); ?></label>
        <input type="text" id="client" value="<?php echo $leads_contracts->company; ?>" class="form-control" data-width="100%">
        <input type="hidden" name="lead" value="<?php echo $lead->id; ?>">
    </div>
    <div class="col-lg-4">
        <?php $value = (isset($leads_contracts) ? $leads_contracts->subject : ''); ?>
        <i class="fa fa-question-circle pull-left" data-toggle="tooltip" title="<?php echo _l('contract_subject_tooltip'); ?>"></i>
        <?php echo render_input('subject','contract_subject',$value); ?>
    </div>
    <div class="form-group col-lg-4">
        <label for="contract_value"><?php echo _l('contract_value'); ?></label>
        <div class="input-group" data-toggle="tooltip" title="<?php echo isset($leads_contracts) && $leads_contracts->signed == 1 ? '' : _l('contract_value_tooltip'); ?>">
            <input type="number" class="form-control" name="contract_value" value="<?php if(isset($leads_contracts)){echo $leads_contracts->contract_value; }?>"<?php echo isset($contract) && $contract->signed == 1 ? ' disabled' : ''; ?>>
            <div class="input-group-addon">
            <?php echo $base_currency->symbol; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
    <label for="contract_type">Contract Type</label>
        <select style="height: 36px; border-radius: 5px;" name="contract_type" class="input-group col-lg-12" id="contract_type">
            <option value="">Select option</option>
            <?php $selected = (isset($leads_contracts) ? $leads_contracts->contract_type : ''); ?>
            <?php foreach ($types as $type): ?>
                <option value="<?php echo $type['id']; ?>" <?php echo ($selected == $type['id']) ? 'selected' : ''; ?>>
                    <?php echo $type['name']; ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="col-lg-4">
        <?php $value = (isset($leads_contracts) ? _d($leads_contracts->dateend) : ''); ?>
        <?php echo render_date_input(
            'dateend',
            'contract_end_date',
            $value,
            ); ?>
    </div>
    <div class="form-group no-mbot col-lg-4" id="inputTagsWrapper">
        <label for="tags" class="control-label"><i class="fa fa-tag" aria-hidden="true"></i> <?php echo _l('tags'); ?></label>
        <input type="text" class="tagsinput" id="tags" name="tags" value="<?php echo prep_tags_input(get_tags_in($lead->id,'lead_contract')) ; ?>" data-role="tagsinput">
    </div>
    <div class="col-lg-12" style="display: flex; justify-content: flex-end;">
        <button type="submit" id="submit" style="width: 124px;" class="btn btn-info">
            <?php echo _l('submit'); ?>
        </button>
    </div>

    <input type="hidden" name="id" value="<?php echo isset($leads_contracts) ? $leads_contracts->id : ''; ?>">
<?php echo form_close(); ?>
</div>
