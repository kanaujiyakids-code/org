<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Custom_email_settings extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('custom_email_settings_model','ces_model');        
    }

    public function index()
	{
		if ($this->input->is_ajax_request()) {
			// Directly use the string instead of the constant
			$this->app->get_table_data(module_views_path('custom_email_settings', 'tables/custom_email_settings'));
		}
		$data['title'] = "Email Settings";
		$this->load->view('table_html', $data);
	}

    public function email($id='')
    {
    	if(is_numeric($id)){
    		$settings = $this->ces_model->get_setting($id);
    		$data['settings'] = [
    			'id'=>$settings->id,
    			'template_name'=>$settings->template_name,
    			'settings'=>json_decode($settings->email_settings),
    			'is_default'=>$settings->is_default
    		];
    		$data['title'] = _l('edit_template',$settings->template_name);
    	}else{
    		$data['title'] = _l('add_new_template');
    	}
    	$this->load->view('settings_form',$data);
    }

    public function save($id="")
    {
    	$posted_data = $this->input->post();
    	$data['template_name'] = $posted_data['template_name'];
    	$data['email_settings'] = json_encode([
	        'mail_engine'=>$posted_data['mail_engine'],
	        'email_protocol'=>$posted_data['email_protocol'],
	        'smtp_encryption'=>$posted_data['smtp_encryption'],
	        'smtp_host'=>$posted_data['smtp_host'],
	        'smtp_port'=>$posted_data['smtp_port'],
	        'smtp_email'=>$posted_data['smtp_email'],
	        'smtp_username'=>$posted_data['smtp_username'],
	        'smtp_password'=>$this->encryption->encrypt($posted_data['smtp_password']),
	        'bcc_emails'=>$posted_data['bcc_emails'],
	        'smtp_email_charset'=>$posted_data['smtp_email_charset']
	    ]);
	    $data['is_default'] = 0;
	    if($posted_data['is_default']){
	    	$data['is_default'] = 1;
	    }
	    $this->ces_model->detach_defaults();
	    if(is_numeric($id)){
	    	if($this->ces_model->update($data,['id'=>$id])){
	    		set_alert('success',_l('updated_successfully',_l('custom_email_settings')));    	    		
	    	}else{
	    		set_alert('danger',_l('something_went_wrong'));
	    	}
	    	redirect(admin_url('custom_email_settings/email/'.$id));	    	
	    }
	    if($this->ces_model->add($data)){
	    	set_alert('success',_l('added_successfully',_l('custom_email_settings')));
	    }else{
	    	set_alert('danger',_l('something_went_wrong'));
	    }

	    if($data['is_default']){
	    	update_subadmin_option('mail_engine',$posted_data['mail_engine']);
	        update_subadmin_option('email_protocol',$posted_data['email_protocol']);
	        update_subadmin_option('smtp_encryption',$posted_data['smtp_encryption']);
	        update_subadmin_option('smtp_host',$posted_data['smtp_host']);
	        update_subadmin_option('smtp_port',$posted_data['smtp_port']);
	        update_subadmin_option('smtp_email',$posted_data['smtp_email']);
	        update_subadmin_option('smtp_username',$posted_data['smtp_username']);
	        update_subadmin_option('smtp_password',$posted_data['smtp_password']);
	        update_subadmin_option('bcc_emails',$posted_data['bcc_emails']);
	        update_subadmin_option('smtp_email_charset',$posted_data['smtp_email_charset']);
	    }

	    redirect(admin_url('custom_email_settings'));
    }

    public function delete($id)
    {
    	$settings = $this->ces_model->get_setting($id);
    	if($settings->is_default){
    		set_alert('danger',_l('cant_delete_default',_l('custom_email_settings')));
    	}else{
	    	if($this->ces_model->delete($id)){
	    		set_alert('success',_l('deleted',_l('custom_email_settings')));
	    	}else{
	    		set_alert('danger',_l('problem_deleting'));
	    	}
    	}
    	redirect(admin_url('custom_email_settings'));
    }

    public function make_default($id)
    {
    	$this->ces_model->detach_defaults();
    	if($this->ces_model->update(['is_default'=>1],['id'=>$id])){
    		set_alert('success',_l('updated_successfully',_l('custom_email_settings')));
    		$default_settings=json_decode($this->ces_model->get_setting($id)->email_settings);    		
	        update_subadmin_option('mail_engine',$default_settings->mail_engine);
	        update_subadmin_option('email_protocol',$default_settings->email_protocol);
	        update_subadmin_option('smtp_encryption',$default_settings->smtp_encryption);
	        update_subadmin_option('smtp_host',$default_settings->smtp_host);
	        update_subadmin_option('smtp_port',$default_settings->smtp_port);
	        update_subadmin_option('smtp_email',$default_settings->smtp_email);
	        update_subadmin_option('smtp_username',$default_settings->smtp_username);
	        update_subadmin_option('smtp_password',$this->encryption->decrypt($default_settings->smtp_password));
	        update_subadmin_option('bcc_emails',$default_settings->bcc_emails);
	        update_subadmin_option('smtp_email_charset',$default_settings->smtp_email_charset);    
    	}else{
    		set_alert('danger',_l('something_went_wrong'));
    	}
    	redirect(admin_url('custom_email_settings'));
    }

    public function test_email()
    {
    	$posted_data=$this->input->post();
    	$default_settings = json_decode($this->ces_model->get_setting($posted_data['template_id'])->email_settings);

    	
    	$email_config['useragent'] = $default_settings->mail_engine;
        $email_config['protocol'] = $default_settings->email_protocol;
        $email_config['smtp_host'] = $default_settings->smtp_host;
        $email_config['smtp_user'] = $default_settings->smtp_username;
        $email_config['smtp_pass'] = $this->encryption->decrypt($default_settings->smtp_password);
        $email_config['smtp_port'] = $default_settings->smtp_port;
        $email_config['smtp_crypto'] = $default_settings->smtp_encryption;
        $email_config['charset'] = $default_settings->smtp_email_charset;


		$this->email->initialize($email_config);
    	  
    	$template           = new StdClass();
        $template->message  = get_subadmin_option('email_header') . 'This is test SMTP email. <br />If you received this message that means that your SMTP settings is set correctly.' . get_subadmin_option('email_footer');
        $template->fromname = get_subadmin_option('companyname') != '' ? get_subadmin_option('companyname') : 'TEST';
        $template->subject  = 'SMTP Setup Testing';

        $template = parse_email_template($template);
                
        if ($default_settings->mail_engine == 'phpmailer') {
            $this->email->set_debug_output(function ($err) {
                if (!isset($GLOBALS['debug'])) {
                    $GLOBALS['debug'] = '';
                }
                $GLOBALS['debug'] .= $err . '<br />';

                return $err;
            });

            $this->email->set_smtp_debug(3);
        }

        $this->email->set_newline(config_item('newline'));
        $this->email->set_crlf(config_item('crlf'));

        $this->email->from(get_subadmin_option('smtp_email'), $template->fromname);
        $this->email->to($posted_data['email']);

        $systemBCC = $default_settings->bcc_emails;

        if ($systemBCC != '') {
            $this->email->bcc($systemBCC);
        }

        $this->email->subject($template->subject);
        $this->email->message($template->message);

        if ($this->email->send(true)) {
            set_alert('success', 'Seems like your SMTP settings is set correctly. Check your email now.');            
        } else {
            set_debug_alert('<h1>Your SMTP settings are not set correctly here is the debug log.</h1><br />' . $this->email->print_debugger() . (isset($GLOBALS['debug']) ? $GLOBALS['debug'] : ''));            
        }
        echo json_encode(true);
    }
}





/* End of file Custom_email_settings.php */