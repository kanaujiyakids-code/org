<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Add Subadmin Option
 *
 * @param string  $key       Setting key (unique per subadmin)
 * @param string  $value     Setting value
 * @param integer $autoload  Whether to autoload (default 1)
 *
 * @return bool
 */


/**
 * Get Subadmin Option
 *
 * @param string $key
 * @return mixed|null
 */
function get_subadmin_option($key)
{
    $CI =& get_instance();

    // Admins fallback to global options

    $subadmin_id = get_subadmin_id();
    if (!$subadmin_id) {
        return null;
    }

    $CI->db->where('subadmin_id', $subadmin_id);
    $CI->db->where('setting_key', $key);
    $row = $CI->db->get('tblsubadmin_settings')->row();

    return $row ? $row->setting_value : null;
}

/**
 * Update Subadmin Option
 *
 * @param string  $key
 * @param string  $value
 * @param integer $autoload (optional)
 *
 * @return bool
 */
function add_subadmin_option($key, $value = '', $autoload = 1)
{
    $CI =& get_instance();

    $subadmin_id = get_subadmin_id();
    

    // Prevent duplicates
    if (subadmin_option_exists($key, $subadmin_id)) {
        return false;
    }

    $data = [
        'subadmin_id'   => $subadmin_id,
        'setting_key'   => $key,
        'setting_value' => $value,
    ];

    // Add autoload if column exists
    if ($CI->db->field_exists('autoload', 'tblsubadmin_settings')) {
        $data['autoload'] = $autoload;
    }

    $CI->db->insert('tblsubadmin_settings', $data);

    return $CI->db->insert_id() ? true : false;
}

// ✅ Add this new version right below
function update_subadmin_option($key, $value, $autoload = null)
{
    $CI =& get_instance();
    $subadmin_id = get_subadmin_id();
    if (!$subadmin_id) {
        return false;
    }

    $data = ['setting_value' => $value];

    if ($autoload !== null && $CI->db->field_exists('autoload', 'tblsubadmin_settings')) {
        $data['autoload'] = $autoload;
    }

    // Check if this key already exists for the subadmin
    $CI->db->where('subadmin_id', $subadmin_id);
    $CI->db->where('setting_key', $key);
    $exists = $CI->db->get('tblsubadmin_settings')->row();

    if ($exists) {
        // Update existing
        $CI->db->where('subadmin_id', $subadmin_id);
        $CI->db->where('setting_key', $key);
        $CI->db->update('tblsubadmin_settings', $data);
        return $CI->db->affected_rows() > 0;
    } else {
        // Insert new if not exists
        $data['subadmin_id']   = $subadmin_id;
        $data['setting_key']   = $key;
        if ($CI->db->field_exists('autoload', 'tblsubadmin_settings') && !isset($data['autoload'])) {
            $data['autoload'] = 1;
        }
        $CI->db->insert('tblsubadmin_settings', $data);
        return $CI->db->insert_id() ? true : false;
    }
}


/**
 * Delete Subadmin Option
 *
 * @param string $key
 * @return bool
 */
function delete_subadmin_option($key)
{
    $CI =& get_instance();

    $subadmin_id = get_subadmin_id();
    if (!$subadmin_id) {
        return false;
    }

    $CI->db->where('subadmin_id', $subadmin_id);
    $CI->db->where('setting_key', $key);
    $CI->db->delete('tblsubadmin_settings');

    return $CI->db->affected_rows() > 0;
}

/**
 * Check if Subadmin Option Exists
 *
 * @param string $key
 * @param int    $subadmin_id
 * @return bool
 */
function subadmin_option_exists($key, $subadmin_id)
{
    return total_rows('tblsubadmin_settings', [
        'subadmin_id' => $subadmin_id,
        'setting_key' => $key,
    ]) > 0;
}

/**
 * Get Current Subadmin ID
 *
 * Helper to auto-detect the subadmin from the logged-in staff
 *
 * @return int|null
 */

