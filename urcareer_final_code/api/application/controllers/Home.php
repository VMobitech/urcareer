<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

	public function index()
	{
		$data['parent_page'] = 'home';
		$data['cur_page'] = 'home';
		$data['page_title'] = 'RedRhino Admin | Home';
		
		$this->load->view('home', $data);
	}
	
	public function verify_email()
	{
        $old_email = base64_decode($this->uri->segment(2));
        $new_email = base64_decode($this->uri->segment(3));
        
        $res = $this->Common_model->update_data('residents', ['resident_email' => $new_email], ['resident_email' => $old_email]);
        
        if($res)
        {
            $data['status'] = 1;
        }
        else
        {
            $data['status'] = 2;
        }
        
        $this->load->view('success_email', $data);
	}
	
	public function reset_password()
	{
        $resident_id = $this->uri->segment(2);
        $token = $this->uri->segment(3);
        
        $reset_pwd_token = $this->Common_model->get_value('residents', ['resident_id' => $resident_id], 'reset_pwd_token');
        
        if($token != $reset_pwd_token)
        {
            $data['status'] = 2;
        }
        else
        {
            $data['status'] = 1;
            $data['resident_id'] = $resident_id;
        }
        
        $this->load->view('reset_password', $data);
	}
	
	public function post_reset_password()
	{
        $resident_id = $this->input->post('resident_id');
        $password = $this->input->post('password');
        
        if($resident_id == ''){
            redirect(SITE_URL);
            exit;
        }
        
        $data = ['resident_password' => SHA1($password), 'reset_pwd_token' => uniqid(), 'auth_token' => uniqid(), 'is_email_verified' => 'Yes'];
        
        $this->Common_model->update_data('residents', $data, ['resident_id' => $resident_id]);
        
        redirect(SITE_URL.'Home/success');
	}
	
	public function security_reset_password()
	{
        $security_person_id = $this->uri->segment(2);
        
        if($security_person_id == ''){
            redirect(SITE_URL);
            exit;
        }
        
        $token = $this->uri->segment(3);
        
        $reset_pwd_token = $this->Common_model->get_value('security_persons', ['security_person_id' => $security_person_id], 'reset_pwd_token');
        
        if($token != $reset_pwd_token)
        {
            $data['status'] = 2;
        }
        else
        {
            $data['status'] = 1;
            $data['security_person_id'] = $security_person_id;
        }
        
        $this->load->view('security_reset_password', $data);
	}
	
	public function post_security_reset_password()
	{
        $security_person_id = $this->input->post('security_person_id');
        $password = $this->input->post('password');
        
        if($security_person_id == ''){
            redirect(SITE_URL);
            exit;
        }
        
        $data = ['password' => SHA1($password), 'reset_pwd_token' => uniqid(), 'auth_token' => uniqid()];
        
        $this->Common_model->update_data('security_persons', $data, ['security_person_id' => $security_person_id]);
        
        redirect(SITE_URL.'Home/success');
	}
	
	public function success()
	{
        $this->load->view('success');
	}
	
	public function test_notification()
	{
	    #$user_devices = get_resident_token();
	    $user_devices = get_security_person_token();

        if (count($user_devices)>0)
        {
            $device_tokens = [];
            foreach ($user_devices as $val) 
            {
                if ($val['device_token'] != "") 
                {
                    array_push($device_tokens, $val['device_token']);
                }
            }
        
            if (count($device_tokens) > 0) 
            {
                $body = "TEST NOTIFICATION";
                
                $params = array(
                    'title'     => 'RedRhino',
                    'body'      => $body
                );
        
                $notification = sendNotification($device_tokens, $params);
            }
        }
	}
	
	public function test_mail()
	{
	    $to = $_GET['to'];
	    send_email($to, "Test", "testing..");
	}
}
