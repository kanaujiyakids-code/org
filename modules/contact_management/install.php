<?php
    defined('BASEPATH') or exit('No direct script access allowed');

    add_option('contact_management_enabled', 1);

$CI->db->query('CREATE OR REPLACE VIEW contact_report AS
SELECT SQL_CALC_FOUND_ROWS
    1,
    company,
    CONCAT(firstname, " ", lastname) AS full_name,
    email,
    title,
    '.db_prefix().'contacts.phonenumber AS phone,
    '.db_prefix().'contacts.active AS contact_active,
    last_login,
    (
    SELECT
        GROUP_CONCAT(
            CONCAT(firstname, " ", lastname) SEPARATOR ","
        )
    FROM
        '.db_prefix().'customer_admins
    JOIN '.db_prefix().'staff ON '.db_prefix().'staff.staffid = '.db_prefix().'customer_admins.staff_id
    WHERE
        customer_id = '.db_prefix().'clients.userid
    ORDER BY
        CONCAT(firstname, " ", lastname) ASC
) AS sales_executive_name,
id,
'.db_prefix().'clients.userid
FROM
    '.db_prefix().'contacts
LEFT JOIN '.db_prefix().'clients ON '.db_prefix().'contacts.userid = '.db_prefix().'clients.userid');




    /*End of file install.php */