<?php defined('BASEPATH') or exit('No direct script access allowed');



// function get_customer_admin(){
//     $CI =& get_instance();
//     $query = $CI->db->group_by('customer_admins.staff_id,staff.staffid')->select('DISTINCT(staff_id),customer_id,firstname,lastname')->join(db_prefix().'staff',db_prefix().'staff.staffid='.db_prefix().'customer_admins.staff_id','LEFT')->get(db_prefix().'customer_admins');
//     if($query){
//         return $query->result_array();
//     }else{
//     return [];}
// }

function get_customer_admin()
{
    $CI =& get_instance();
    $query = $CI->db->group_by('customer_admins.staff_id,staff.staffid')
                    ->select('DISTINCT(staff_id),customer_id,firstname,lastname')
                    ->join(db_prefix().'staff', db_prefix().'staff.staffid = '.db_prefix().'customer_admins.staff_id', 'LEFT')
                    ->where(db_prefix().'staff.active', 1) // Added where condition
                    ->get(db_prefix().'customer_admins');

    if($query){
        return $query->result_array();
    }else{
        return [];
    }
}

function get_all_customer_admin()
{
    $CI =& get_instance();
    $query = $CI->db
        ->group_by('customer_admins.staff_id,staff.staffid')
        ->select('DISTINCT(staff_id),customer_id,firstname,lastname')
        ->join(db_prefix() . 'staff', db_prefix() . 'staff.staffid=' . db_prefix() . 'customer_admins.staff_id', 'LEFT')
        ->get(db_prefix() . 'customer_admins');
    
    if ($query) {
        return $query->result_array();
    } else {
        return [];
    }
}

function get_staff_admin()
{
    $CI =& get_instance();
    $query = $CI->db
        ->where(db_prefix() . 'staff.active', 1) // Added WHERE condition
        ->select('staffid,firstname,lastname')
        ->get(db_prefix() . 'staff');
    
    if ($query) {
        return $query->result_array();
    } else {
        return [];
    }
}

function get_customer_admin_name($customer_id)

{

    $CI =& get_instance();

    if(!empty($customer_id)){

        $CI->load->model('staff_model');

        $CI->load->model('clients_model');

        $admin = get_customer_admins_by_id($customer_id);

        if($admin){

            $staff = $CI->staff_model->get($admin->staff_id);

            if($staff){

                return $staff->firstname.' '.$staff->lastname;

            }

        }

    }

}



function get_customer_admins_by_id($id)

{

    $CI =& get_instance();

    $CI->db->where('customer_id', $id);

    return $CI->db->get(db_prefix() . 'customer_admins')->row();

}



function get_clients_city()

{

    $CI =& get_instance();

    $CI->db->distinct();

    $CI->db->where('city !=','');

    return $CI->db->select('city')->get(db_prefix() . 'clients')->result_array();   

}



function get_clients_state()

{

    $CI =& get_instance();

    $CI->db->distinct();

    $CI->db->where('state !=','');

    return $CI->db->select('state')->get(db_prefix() . 'clients')->result_array();

}



function get_clients_zip()

{

    $CI =& get_instance();

    $CI->db->distinct();

    $CI->db->where('zip !=','');

    return $CI->db->select('zip')->get(db_prefix() . 'clients')->result_array();

}



function get_proposal_relation_data($rel_id,$rel_type)

{

    $CI =& get_instance();

    $CI->load->model(CONTRACT_MANAGEMENT_MODULE.'/contract_management_model','cmd');

    return $CI->cmd->get_relation_data_values($rel_id,$rel_type);

}



function get_customers() 

{

    $CI = &get_instance();

    return $CI->db->get(db_prefix().'clients')->result_array();

}



function get_contracts_types()

{

    $CI = &get_instance();

    return $CI->db->get(db_prefix().'contracts_types')->result_array();  

}







    /*End of file "contract_management_helper.".php */