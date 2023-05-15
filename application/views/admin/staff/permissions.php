<div class="table-responsive">
   <table class="table table-bordered roles no-margin">
      <thead>
         <tr>
            <th>Feature</th>
            <th>Capabilities</th>
         </tr>
      </thead>
      <tbody>
<?php
if (isset($member)) {
    $is_admin = is_admin($member->staffid);
}

// Loop through all available features
foreach (get_available_staff_permissions($funcData) as $feature => $permission) {

    // ✅ Skip feature if current staff is subadmin and has no permissions at all on this feature
    if (!isset($is_admin) || !$is_admin) {
         if (!staff_can('view', $feature) &&
            !staff_can('view_own', $feature) &&
            !staff_can('create', $feature) &&
            !staff_can('edit', $feature) &&
            !staff_can('delete', $feature)) {
            continue; // Skip this feature for subadmins
        }
    }
    ?>
    <tr data-name="<?php echo $feature; ?>">
        <td><b><?php echo $permission['name']; ?></b></td>
        <td>
            <?php if (isset($permission['before'])) echo $permission['before']; ?>

            <?php foreach ($permission['capabilities'] as $capability => $name) {
                $checked = '';
                $disabled = '';

                // ✅ Subadmin check: disable capability if they don't have it
                if ((!isset($is_admin) || !$is_admin) && !staff_can($capability, $feature)) {
                    $disabled = ' disabled ';
                }

                // ✅ Pre-check if member already has this permission
                if ((isset($member) && staff_can($capability, $feature, $member->staffid))
                    || (isset($role) && has_role_permission($role->roleid, $capability, $feature))) {
                    $checked = ' checked ';
                }

                // ✅ Additional logic for view/view_own combination (keep your original logic)
                if ((isset($is_admin) && $is_admin) ||
                    (is_array($name) && isset($name['not_applicable']) && $name['not_applicable']) ||
                    (
                        ($capability == 'view_own' || $capability == 'view'
                            && array_key_exists('view_own', $permission['capabilities'])
                            && array_key_exists('view', $permission['capabilities']))
                        &&
                        ((isset($member)
                            && staff_can(($capability == 'view' ? 'view_own' : 'view'), $feature, $member->staffid))
                            ||
                            (isset($role)
                                && has_role_permission($role->roleid, ($capability == 'view' ? 'view_own' : 'view'), $feature))
                        )
                    )
                ) {
                    $disabled = ' disabled ';
                }
                ?>
                <div class="checkbox">
                    <input
                        <?php if ($capability == 'view') { ?> data-can-view <?php } ?>
                        <?php if ($capability == 'view_own') { ?> data-can-view-own <?php } ?>
                        <?php if (is_array($name) && isset($name['not_applicable']) && $name['not_applicable']) { ?> data-not-applicable="true" <?php } ?>
                        type="checkbox"
                        <?php echo $checked; ?>
                        class="capability"
                        id="<?php echo $feature . '_' . $capability; ?>"
                        name="permissions[<?php echo $feature; ?>][]"
                        value="<?php echo $capability; ?>"
                        <?php echo $disabled; ?>>
                    <label for="<?php echo $feature . '_' . $capability; ?>">
                        <?php echo !is_array($name) ? $name : $name['name']; ?>
                    </label>
                    <?php
                    if (isset($permission['help']) && array_key_exists($capability, $permission['help'])) {
                        echo '<i class="fa fa-question-circle" data-toggle="tooltip" data-title="' . $permission['help'][$capability] . '"></i>';
                    }
                    ?>
                </div>
            <?php } ?>

            <?php if (isset($permission['after'])) echo $permission['after']; ?>
        </td>
    </tr>
<?php } ?>
</tbody>

   </table>
</div>
