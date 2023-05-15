<?php
    defined('BASEPATH') or exit('No direct script access allowed');

    function checkfeedback($id)
    {
        $CI=&get_instance();
        $where['ticket_id'] = $id ;
        $result=$CI->ticket_email_template_model->checkAvailability('ticket_feedback',$where);
        echo $result;
    }


    /*End of file "ticket_email_template_helper.".php */