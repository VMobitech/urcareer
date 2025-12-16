<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once (APPPATH . 'libraries/REST_Controller.php');

class User extends REST_Controller {  

    public $check_active;  // 0->deleted,1->active,2->deleted
    public $auth_token;  
    public function __construct() {

        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('notifications');
        
        date_default_timezone_set("Asia/Kolkata");//UTC //Asia/Kolkata
        error_reporting(0);
         
    }
    
    

    public function send_otp_post()
    {
        
        $error_array = array();        
        if($this->post('phone_number') == FALSE){
            $msg = "Mobile Number is required";
            $error_array['phone_number'] = $msg;
        }
        
        if(count($error_array) == 0)
        {  
            $phone_number = $this->post('phone_number');
            //directly to home screen -- existing user
            if($this->post('phone_number') == '9701937744')
            { 
                $otp = '0342';
            }else {
                $otp = generate_otp();
            }
            
            $phone_number = $this->post('phone_number');
            $country_code = $this->post('country_code');
            $saveOtp =  $this->Common_model->insert_data('tb_otp_verification',['country_code'=>$country_code,'phone_number'=> $phone_number,'otp' => $otp,'created_time' =>date('Y-m-d H:i:s')]);
            //$message = '[#] '.$otp.' is the OTP to verify your mobile number with UrCareer. ';
            //$message = 'Dear customer, '.$otp.' is the OTP for your UrCareer account authentication.-Versatile Mobitech';
              //$message = $otp.' is the OTP to verify your mobile number with URCAREER.';
              $message = 'Welcome to Urcareer! Your One-Time Password (OTP) for account verification is '.$otp.'. Please enter this code to complete your registration process. Thank you for choosing UCREER!';
            //print_r($message); //die;
            send_sms($this->post('phone_number'), $message);
            
            $responseArray['status'] = STATUS_OK;
            $responseArray['message'] = "OTP sent successfully";
            $responseArray['otp'] = $otp;
            echo json_encode($responseArray);exit;
            
           
        }else{
            $response['status'] = STATUS_BAD_REQUEST;
            $response['message'] = $error_array;
            echo json_encode($response);exit;
        }

       
        //echo json_encode($responseArray);exit;
    }

public function verify_otp_post()
{
     $error_array = array();        
         if($this->post('country_code') == FALSE){
            $msg = "Mobile Number is required";
            $error_array['country_code'] = $msg;
        }
        if($this->post('phone_number') == FALSE){
            $msg = "Mobile Number is required";
            $error_array['phone_number'] = $msg;
        }
       
        if($this->post('device_token') == FALSE){
            $msg = "Device Token is required";
            $error_array['device_token'] = $msg;
        }
        if($this->post('device_type') == FALSE){
            $msg = "Device Type is required";
            $error_array['device_type'] = $msg;
        }
        
    if(count($error_array) == 0)
        {  
            $otp = $this->post('otp');
            $country_code = $this->post('country_code');
            $phone_number = $this->post('phone_number');
            $verifyOtp =  $this->User_model->verify_otp($country_code,$phone_number,$otp);
            if($verifyOtp == false)
            {
                $responseArray['status'] = STATUS_BAD_REQUEST;
                $responseArray['message'] = "Incorrect OTP";
                echo json_encode($responseArray);exit;
            }
            else
            {
                
                $userStatus =  $this->Common_model->get_value('tb_user',['phone_number' => $this->post('phone_number')],'status');
                $userId = $this->User_model->check_login($country_code,$phone_number); 
                if($userStatus == 2 && $userId != false)
                {
                    $responseArray['status'] = STATUS_UNAUTHORIZED;
                    $responseArray['message'] = "Your account deactivated. Please contact administrator";
                    echo json_encode($responseArray);exit;
                }
                else if($userId != false)
                {
                    $login_token = $userId.md5(uniqid(rand(), true));
                    $this->Common_model->update_data('tb_user', ['device_token' => $this->post('device_token'),'login_token' =>$login_token], ['user_id' => $userId]);
                    
                    $responseArray['status'] = STATUS_OK;
                    $responseArray['flag'] = "ExistedUser";
                    $responseArray['message'] = "Existed User Login successful & OTP Verified Successfully";
                    $responseArray['user_details'] = $this->Common_model->get_data('tb_user',['user_id' => $userId]);
                   // $responseArray['user_details'] = $this->User_model->user_details($userId);
                    echo json_encode($responseArray);exit;
                }
                else
                {
                    $login_token = $userId.md5(uniqid(rand(), true));
                        $post_data = [
                        'country_code' => $this->post('country_code'), 
                        'phone_number' => $this->post('phone_number'),  
                        'device_token' => $this->post('device_token'),
                        'login_token' => $login_token,
                        'device_type'=> $this->post('device_type'),
                        'is_active'=> '1',
                        'created_datetime' => date('Y-m-d H:i:s')
                        ];
                    $last_insertedId = $this->Common_model->insert_data('tb_user', $post_data);
                    $responseArray['user_details'] = $this->Common_model->get_data('tb_user',['user_id' => $last_insertedId]);
                    $responseArray['status'] = STATUS_OK;
                    $responseArray['flag'] = "NewUser";
                    $responseArray['message'] = "New User Login successful & OTP Verified Successfully.";
                    echo json_encode($responseArray);exit;
                }
                    
                    
            }//verifyOtp else close
            
           
        }//error_count close

        $responseArray['status'] = STATUS_BAD_REQUEST;
        $responseArray['message'] = $error_array;
        echo json_encode($responseArray);exit;
}
public function delete_account_get(){
    // $headers=$this->input->request_headers();
    // $validate_token = validate_token($headers['Userid'],$headers['Token']);
    // $userId = $headers['Userid'];
    // if(validate_token ==FALSE){
    //     $responseArray['status']=401;
    //     $responseArray['message']="Inavalid Session or Token Mismatched";
    //     echo json_encode($responseArray);exit;
    // }
    // else{
    //      $user_status = $this->User_model->user_active_deactive($headers['Userid']);
    //     if($user_status == 2)
    //     {
    //         $responseArray['status'] = STATUS_UNAUTHORIZED;
    //         $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
    //         echo json_encode($responseArray);exit;
    //     }
    //     else{
    //         $result = $this->Common_model->update_data('tb_user', array('status' => 2), array('user_id' => $userId));
    //         //print_r($result);
    //         if($result==1){
                $responseArray['status']=200;
                $responseArray['message']= 'Account deleted Successfully';
                echo json_encode($responseArray);exit;
    //         }
    //         else{
    //             $responseArray['status']=STATUS_BAD_REQUEST;
    //             $responseArray['message']= 'Account deletion unsuccessful';
    //             echo json_encode($responseArray);exit;
                
    //         }
            
    //     }

        
    // }
}

public function user_signup_post()
{
    
    $headers = $this->input->request_headers();     
    $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
    $userId = $headers['Userid'];
    if($validate_token == FALSE)
    {
        $responseArray['status'] = 401;
	    $responseArray['message'] = "Invalid Session or Token Mismatched";
	    echo json_encode($responseArray);exit;
    }
    else
    {  
         $user_status = $this->User_model->user_active_deactive($headers['Userid']);
        if($user_status == 2)
        {
            $responseArray['status'] = STATUS_UNAUTHORIZED;
            $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
            echo json_encode($responseArray);exit;
        }else{    
            $error_array =array();
            if($this->post('full_name') == FALSE){
                $msg = "Full Name is required";
                $error_array['full_name'] = $msg;
            }
            if($this->post('email_id') == FALSE){
                $msg = "Email Id is required";
                $error_array['email_id'] = $msg;
            }
             if($this->post('gender') == FALSE){
                $msg = "Gender is required";
                $error_array['gender'] = $msg;
            }
             if($this->post('dob') == FALSE){
                $msg = "Date of Birth is required";
                $error_array['dob'] = $msg;
            }
            else{
                $dob=date_create($this->post('dob'));
                $current_date=date_create();
                $age=date_diff($dob,$current_date)->y;
                if($age <15){
                    $msg = "Age must be above 15 years";
                    $error_array['dob']=$msg;
                }
            }
            //  if($this->post('qualification_id') == FALSE){
            //     $msg = "Qualification is required";
            //     $error_array['qualification_id'] = $msg;
            // }
            if($this->post('state_id') == FALSE){
                $msg = "State is required";
                $error_array['state_id'] = $msg;
            }
            if($this->post('city_id') == FALSE){
                $msg = "City is required";
                $error_array['city_id'] = $msg;
            }
        
        if(count($error_array) == 0)
        {  
           
                
                $userEmailId = $this->User_model->is_emailExist($this->post('email_id'),$headers['Userid']);
                if($userEmailId != 0)
                {
                    $responseArray['status'] = STATUS_CONFLICT;
                    $responseArray['message'] = "Email id already Existed, pls enter other one";
                    echo json_encode($responseArray);exit;
                }
                else
                {   $dob = $this->input->post('dob');

                    // Convert the date format to 'Y-m-d'
                    $formatted_dob = date('Y-m-d', strtotime($dob));
                    
                    // Now you can store $formatted_dob in your database or use it as needed
                    $hash = md5( rand(0,1000) ); // Generate random 32 character hash and assign it to a local variable.// Example output: f4552671f8909587cf485ea990207f3b
                    $post_data = ['full_name'   => $this->input->post('full_name'),
                                 'email_id'     => $this->input->post('email_id'),
                                 'gender'       => $this->input->post('gender'),
                                 'dob'          => $formatted_dob,


                                 'qualification_id' => $this->input->post('qualification_id'),
                                 'state_id'     => $this->input->post('state_id'),
                                 'city_id'      => $this->input->post('city_id'),
                                 'hash_code'    => $hash
                                ];
                        $this->Common_model->update_data('tb_user', $post_data, ['user_id' => $userId]);
                        
                        
                         if(@$_FILES['user_image']['name']!='')
                        {
                            $config['file_name'] = date('YmdHis').'.'.get_file_extension($_FILES['user_image']['name']);
                            $uploadPath = './uploads/user_images/';
                            $config['upload_path'] = $uploadPath;
                            $config['allowed_types'] = 'jpg|png|jpeg';
                            $this->load->library('upload', $config);
                            $this->upload->initialize($config);
                           if ( ! $this->upload->do_upload('user_image'))
                            { $error_array['user_image'] = $this->upload->display_errors();}
                            $data['user_image'] = $config['file_name'];
                        }
                        else
                        {
                            $data['user_image'] = $this->Common_model->get_value('tb_user',['user_id' =>$headers['Userid']],'user_image');
                        }  
                         $user_post = $this->Common_model->update_data('tb_user', $data,['user_id' => $headers['Userid']]);
                        
                        
                        $responseArray['user_details'] = $this->Common_model->get_data('tb_user',['user_id' => $userId]);
                        //start verify Email 
                        $to      = $this->input->post('email_id'); // Send email to our user
                        $subject = 'Signup | Verification'; // Give the email a subject 
                        $message = '
                         
                        Thanks for signing up!
                        Your account has been created, you can login with the following credentials after you have activated your account by pressing the url below.
                      
                        fullname: '.$this->input->post('full_name').'
                      
                        Please click this link to activate your account:
                        https://urcareer.co.in/api/verifyemail?user_id='.$userId.'&email='.$this->input->post('email_id').'&hash='.$hash.'
                        '; // Our message above including the link
                        $headers = 'From:akhil.lingala@versatilemobitech.com' . "\r\n"; // Set from headers //noreply@yourwebsite.com
                        mail($to, $subject, $message, $headers); // Send our email
                    
                    //End verify Email 
                    $responseArray['status'] = STATUS_OK;
                    $responseArray['message'] = "Your account has been made,Please verify it by clicking the activation link that has been send to your email";
                    echo json_encode($responseArray);exit;
                } 
            
            
        }
        $responseArray['status'] = STATUS_BAD_REQUEST;
        $responseArray['message'] = $error_array;
        echo json_encode($responseArray);exit;
        }
    }
        
}
    
     public function verifyemail_get()
    {
        //print_r($_GET);// die;
        $email_id = $this->input->get('email_id');
        $hash = $this->input->get('hash');
        $userId = $this->input->get('user_id');
        
        $verify_email_verification = $this->Common_model->get_value('tb_user',['user_id'=>$userId,'email_id'=>$email_id,'hash_code'=>$hash,'status' => 1],'user_id');
        if($verify_email_verification > 0)
        {
            $this->Common_model->update_data('tb_user', ['is_verify'=>'YES'], ['user_id' => $userId]);
            $responseArray['status'] = STATUS_OK;
            $responseArray['message'] = "We have a match, activate the account";
            echo json_encode($responseArray);exit;
        }else{
            $responseArray['status'] = STATUS_BAD_REQUEST;
            $responseArray['message'] = "invalid url or account has already been activated.";
            echo json_encode($responseArray);exit;
        }
    }

    public function support_get()
    {
        $contact = $this->Common_model->get_data('tb_contact_us',['status' => 1],'');
        $responseArray['status'] = STATUS_OK;
        $responseArray['message'] = "Success";
        $responseArray['contact'] = $contact;
        echo json_encode($responseArray);exit;
    }
    public function privacy_policy_get()
    {
        $privacy = $this->Common_model->get_data('tb_privacy_policy',['status'=>1],'');
        $responseArray['status']=STATUS_OK;
        $responseArray['message']="success";
        $responseArray['privacy_policy']=$privacy;
        echo json_encode($responseArray);exit;

    }
public function terms_and_conditions_get()
{
    $terms = $this->Common_model->get_data('tb_terms_and_conditions', ['status' => 1], '');
    
    // Assuming $terms is an array of terms and conditions, loop through each term
    foreach ($terms as &$term) {
        if (is_array($term)) {
            foreach ($term as &$content) {
                // Only allow safe HTML tags
                $content = strip_tags($content, '<p><br><b><i><strong><em><ul><ol><li><a>');
            }
        } else {
            $term = strip_tags($term, '<p><br><b><i><strong><em><ul><ol><li><a>');
        }
    }

    $responseArray['status'] = STATUS_OK;
    $responseArray['message'] = "success";
    $responseArray['privacy_policy'] = $terms;
    echo json_encode($responseArray);exit;
}


    public function about_us_get()
    {
        $about = $this->Common_model->get_data('tb_about_us',['status'=>1],'');
        $responseArray['status']=STATUS_OK;
        $responseArray['message']="success";
        $responseArray['privacy_policy']=$about;
        echo json_encode($responseArray);exit;

    }
    
    public function states_get()
    {
        $states = $this->Common_model->get_data('tb_state_list',['status' => 1],'');
        $responseArray['status'] = STATUS_OK;
        $responseArray['message'] = "Success";
        $responseArray['states'] = $states;
        echo json_encode($responseArray);exit;
    }
    
    public function city_by_state_post()
    {
        $citys = $this->Common_model->get_data('tb_city_list',['state_id' => $this->input->post('state_id'),'status' => 1],'');
        $responseArray['status'] = STATUS_OK;
        $responseArray['message'] = "Success";
        $responseArray['citys'] = $citys;
        echo json_encode($responseArray);exit;
    }
     public function qualifications_get()
    {
        $qualifications = $this->Common_model->get_data('tb_qualifications',['status' => 1],'');
        $responseArray['status'] = STATUS_OK;
        $responseArray['message'] = "Success";
        $responseArray['qualifications'] = $qualifications;
        echo json_encode($responseArray);exit;
    }
     public function institute_category_get()
    {
        $institute_category = $this->Common_model->get_data('tb_sub_category',['category_id'=> 3,'status' => 1],'sub_category_id,category_id,sub_category_description,sub_category_image,sub_category_name,created_datetime,status');
        $responseArray['status'] = STATUS_OK;
        $responseArray['message'] = "Success";
        $responseArray['institute_category'] = $institute_category;
        echo json_encode($responseArray);exit;
    }
    public function courses_by_institute_post()
    {
        $institute_category = $this->Common_model->get_data('tb_courses_offered',['sub_category_id'=> $this->input->post('sub_category_id'),'status' => 1],'');
        $responseArray['status'] = STATUS_OK;
        $responseArray['message'] = "Success";
        $responseArray['institute_category'] = $institute_category;
        echo json_encode($responseArray);exit;
    }
    public function video_category_get()
    {
        $video_category = $this->Common_model->get_data('tb_sub_category',['category_id'=> 5,'status' => 1],'sub_category_id,category_id,sub_category_description,sub_category_name,sub_category_image,created_datetime,status');
        $responseArray['status'] = STATUS_OK;
        $responseArray['message'] = "Success";
        $responseArray['video_category'] = $video_category;
        echo json_encode($responseArray);exit;
    }
    public function current_affairs_category_get()
    {
        $current_affairs_category = $this->Common_model->get_data('tb_sub_category',['category_id'=> 6,'status' => 1],'sub_category_id,category_id,sub_category_description,sub_category_image,sub_category_name,created_datetime,status');
        $responseArray['status'] = STATUS_OK;
        $responseArray['message'] = "Success";
        $responseArray['current_affairs_category'] = $current_affairs_category;
        echo json_encode($responseArray);exit;
    }
  
    // public function category_post()
    // {
    //     $category = $this->Common_model->get_data('tb_category',['status' => 1],'');
    //     $responseArray['status'] = STATUS_OK;
    //     $responseArray['message'] = "Success";
    //     $responseArray['category'] = $category;
    //     echo json_encode($responseArray);exit;
    // }
    public function category_post()
    {
        $category = $this->Common_model->get_data('tb_category',['status' => 1],'');
        $banner = $this->Common_model->get_data('tb_banners',['status' => 1],'');
        foreach($category as &$cat){
            $cat['sub_category_id']=99;
        }

        $responseArray['status'] = STATUS_OK;
        $responseArray['message'] = "Success";
        $responseArray['category'] = $category;
        $responseArray['banner'] = $banner;
        echo json_encode($responseArray);exit;
    }
    public function sub_category_post()
    {
        
        $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
             $error_array =array();
            if($this->post('category_id') == FALSE)
            {
                $msg = "Category Id is required";
                $error_array['category_id'] = $msg;
            }
                
            if(count($error_array) == 0)
            {  
                $sub_category = $this->Common_model->get_data('tb_sub_category',['category_id'=>$this->post('category_id'),'status' => 1],'','sub_category_id');
                $responseArray['status'] = STATUS_OK;
                $responseArray['message'] = "Success";
                $responseArray['sub_category'] = $sub_category;
                
                echo json_encode($responseArray);exit;
            }   
                
                $responseArray['status'] = STATUS_BAD_REQUEST;
                $responseArray['message'] = $error_array;
                echo json_encode($responseArray);exit;
            
        }
        
    }
        public function global_search_post() {
        // Retrieve search term from the request
        $search_term = $this->input->post('q');
        $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];

        // Perform search across categories, subcategories, and posts
        $search_results = $this->User_model->search($search_term,$userId);
        if(count($search_results)>0){
            $responseArray['status'] = 200;
            $responseArray['message'] = 'success';
            $responseArray['posts'] = $search_results;
            echo json_encode($responseArray);exit;
        }
        else{
            $responseArray['status'] = 400;
            $responseArray['message'] = 'No posts found';
            echo json_encode($responseArray);exit;
            
        }

        // Return search results as JSON response
        // $this->output
        //     ->set_content_type('application/json')
        //     ->set_output(json_encode($search_results));
    }
    //view_profile
    public function view_profile_get()
    {
        $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
          $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_UNAUTHORIZED;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
            }else{
                    $responseArray['user_images'] = USER_IMAGES;
                    $responseArray['status'] = STATUS_OK;
                    $responseArray['message'] = "Success";
                    $responseArray['user_details'] = $this->User_model->get_user_details($userId);                       
                    echo json_encode($responseArray);exit;
                
            }
        }
        
    }
    public function latest_jobs_post(){
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        $user_id = $headers['Userid'];
    
        if ($validate_token == FALSE) {
            $responseArray['status'] = 401;
            $responseArray['message'] = "Invalid Session or Token Mismatched";
            echo json_encode($responseArray);exit;
        } else {
            $user_status = $this->User_model->user_active_deactive($user_id);
            if ($user_status == 2) {
                $responseArray['status'] = STATUS_UNAUTHORIZED;
                $responseArray['message'] = 'Account with this number Deactivated. Please contact Administrator ';
                echo json_encode($responseArray);exit;
            } else {
                $govt_jobs_fields = 'govt_job_id,user_id,job_title, no_of_vacancies,qualification_ids, job_url, job_description AS description, display_image,category_id, sub_category_id,  created_datetime,DATE(modified_time) AS modified_time ,status';
                $questionnaire_fields = 'questionnaire_id, user_id, description, display_image, category_id, title AS job_title, job_location, url, is_seen, sub_category_id,  created_datetime,DATE(modified_time) AS modified_time , status';
                $current_affairs_fields = 'current_affairs_id, user_id, title AS job_title, description, url, job_location, display_image, category_id, sub_category_id,  created_datetime,DATE(modified_time) AS modified_time , status';
                $private_jobs_fields = 'private_job_id, user_id, name, phone_number, job_title, job_description AS description, employer_name, display_image, qualification_ids, job_type, no_of_vacancies, job_location, category_id, sub_category_id, created_datetime, status';
                //$private_jobs_fields = 'private_job_id, user_id, name, phone_number, job_title, job_description AS description, employer_name, display_image, tb_qualifications.qualification_name AS qualification_name, job_type, no_of_vacancies, job_location, category_id, sub_category_id, created_datetime, status';

// Fetch private jobs with qualification names


                // Fetch all posts from different categories
                $latest_govt_jobs = $this->Common_model->get_data('tb_government_jobs', ["status" => 1], $govt_jobs_fields, 'created_datetime');
                $latest_pvt_jobs = $this->Common_model->get_data('tb_private_jobs', ["status" => 1], $private_jobs_fields, 'created_datetime');
                //$latest_pvt_jobs = $this->Common_model->get_data('tb_private_jobs', ["status" => 1], $private_jobs_fields, 'created_datetime', [], [], ['tb_qualifications' => 'tb_private_jobs.qualification_ids = tb_qualifications.qualification_id']);

                $latest_inst_jobs = $this->Common_model->get_data('tb_institute', ["status" => 1],'*,created_datetime,DATE(modified_time) AS modified_time');
                $latest_books = $this->Common_model->get_data('tb_books_post', ["status" => 1], '*,created_datetime,DATE(modified_time) AS modified_time');
                $latest_videos = $this->Common_model->get_data('tb_videos', ["status" => 1], '*,created_datetime,DATE(modified_time) AS modified_time', 'created_datetime');
                $latest_videos = $this->Common_model->get_data('tb_videos', ["status" => 1], '*,created_datetime,DATE(modified_time) AS modified_time', 'created_datetime');
                foreach ($latest_videos as $key => $row) 
                {
                    
                    $thumbnail = '';
                    $video_id = null;
                
                    if (!empty($row['youtube_url'])) 
                    {
                        // Extract video ID from different YouTube URL formats
                        if (preg_match('/youtu\.be\/([^?&]+)/', $row['youtube_url'], $matches)) {
                            $video_id = $matches[1];
                        } elseif (preg_match('/youtube\.com.*[?&]v=([^&]+)/', $row['youtube_url'], $matches)) {
                            $video_id = $matches[1];
                        } elseif (preg_match('/youtube\.com\/shorts\/([^?&]+)/', $row['youtube_url'], $matches)) {
                            $video_id = $matches[1];
                        }
                
                        if ($video_id) {
                            $thumbnail = "https://img.youtube.com/vi/{$video_id}/hqdefault.jpg";
                        }
                    }
                
                    // Append the thumbnail to the current video row
                    $latest_videos[$key]['video_thumbnail'] = $thumbnail;
                }

                $latest_currentAff = $this->Common_model->get_data('tb_current_affairs', ["status" => 1], $current_affairs_fields, 'created_datetime');
                $latest_results = $this->Common_model->get_data('tb_results', ["status" => 1], '*, created_datetime,DATE(modified_time) AS modified_time', 'created_datetime');
                $latest_questionnaire = $this->Common_model->get_data('tb_questionnaire', ["status" => 1],$questionnaire_fields , 'created_datetime');
                // print_r($latest_questionnaire);exit;
                $latest_insta_job = $this->Common_model->get_data('tb_instant_jobs', ["status" => 1], '*,created_datetime,DATE(modified_time) AS modified_time', 'created_datetime');
                
                // Combine all posts
                $all_posts = array_merge($latest_govt_jobs, $latest_pvt_jobs, $latest_inst_jobs, $latest_books, $latest_videos, $latest_currentAff, $latest_results, $latest_questionnaire, $latest_insta_job);
                
                
                // Sort posts by created_datetime in descending order
                usort($all_posts, function($a, $b) {
                    return strtotime($b['created_datetime']) - strtotime($a['created_datetime']);
                });
                
                // Slice the array to get the latest 20 posts
                $latest_jobs = array_slice($all_posts, 0, 20);
                
                if ($latest_jobs) {
                    $responseArray['status'] = STATUS_OK;
                    $responseArray['message'] = "Latest Jobs Found";
                   

                $responseArray['LatestJobs'] = $latest_jobs;
                    foreach ($latest_jobs as $key => $job) {
                    // Determine the correct job ID based on the category
                            $job_id = '';
                            switch ($job['category_id']) {
                                case '1': // Government Jobs
                                    $job_id = $job['govt_job_id'];
                                    break;
                                case '2': // Private Jobs
                                    $job_id = $job['private_job_id'];
                                    break;
                                case '3': // Institute Jobs
                                    $job_id = $job['institute_id'];
                                    break;
                                case '4':
                                    $job_id = $job['book_id'];
                                    break;
                                case '5':
                                    $job_id = $job['video_id'];
                                    break;
                                case '6':
                                    $job_id = $job['current_affairs_id'];
                                    break;
                                case '7':
                                    $job_id = $job['results_id'];
                                    break;
                                case '8':
                                    $job_id = $job['questionnaire_id'];
                                    break;
                                case '9':
                                    $job_id = $job['instant_job_id'];
                                    break;
                                // Add cases for other categories as needed
                                default:
                                    // Handle default case
                                    break;
                            }
                            
                    $category_id = $job['category_id'];
                    $sub_category_id = $job['sub_category_id'];
                    
                    $iswishlisted = $this->Common_model->get_value('tb_whishlist', ['user_id'=>$user_id, 'category_id' => $category_id,  'job_id'=>$job_id], 'status');

                    $latest_jobs[$key]['is_wishlisted'] = ($iswishlisted == '') ? 0 : $iswishlisted;
                
                            // $sub_category_id = $job['category_id'] == '4' ? 0 : $job['sub_category_id'];

                            // Fetch images for the current job
                            $this->db->select('image_id, image_name');
                            $this->db->from('tb_job_images');
                            $this->db->where('job_id', $job_id);
                            $this->db->where('category_id', $job['category_id']);
                            //$this->db->where('sub_category_id', $job['sub_category_id']);
                            $this->db->where('status', 1); // Apply status=1 condition
                            $res1 = $this->db->get();
                            $data[$key]['post_images'] = $res1->result_array();
                    
                            // Add post_images array to the job
                            $latest_jobs[$key]['post_images'] = $data[$key]['post_images'];
                        }
                   
                
                    $responseArray['LatestJobs'] = $latest_jobs;
                
                } else {
                    $responseArray['status'] = STATUS_BAD_REQUEST;
                    $responseArray['message'] = "No Jobs Found";
                }
                
                echo json_encode($responseArray);exit;

            }
        }
    }
    public function wishlist_view_post(){
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        $userId = $headers['Userid'];
        
        if($validate_token == FALSE){
            $responseArray['status']= 401;
            $responseArray['message'] = 'Invalid Session or Token Mismatched';
            echo json_encode($respomseArray);
        }
        else{
            $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            if($user_status ==2 ){
                $responseArray['status'] = STATUS_UNAUTHORIZED;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
            }else{
                $error_array=array();
                if($this->post('category_id') == FALSE){$msg='category_id is required';$error_array['category_id'] = $msg;}
                //if($this->post('sub_category_id') == FALSE){$msg='sub_category_id is required';$error_array['sub_category_id'] = $msg;}
                if($this->post('job_id') == FALSE){$msg='job_id is required';$error_array['job_id'] = $msg;}
                
                if(count($error_array)==0){
                $category_id= $this->post('category_id');
                $job_id= $this->post('job_id');
                //print_r($category_id);
                
                $category_table='';
                switch ($category_id) {
                    case 1: // Government Jobs
                        $category_table = 'tb_government_jobs';
                        break;
                    case 2: // Private Jobs
                        $category_table = 'tb_private_jobs';
                        break;
                    case 3: // Institution Jobs
                        $category_table = 'tb_institute';
                        break;
                    case 4: // Books
                        $category_table = 'tb_books_post';
                        break;
                    case 5: // Videos
                        $category_table = 'tb_videos';
                        break;
                    case 6: // Current Affairs
                        $category_table = 'tb_current_affairs';
                        break;
                    case 7: // Results
                        $category_table = 'tb_results';
                        break;
                    case 8: // Questionnaire
                        $category_table = 'tb_questionnaire';
                        break;
                    case 9:
                        $category_table = 'tb_instant_jobs';
                    // Add cases for other categories as needed
                    default:
                        // Handle default case
                        break;
                 } 
                 //print_r($category_table);
                $job_id_column = '';
                switch ($category_id) {
                    case 1: // Government Jobs
                        $job_id_column = 'govt_job_id';
                        break;
                    case 2: // Private Jobs
                        $job_id_column = 'private_job_id';
                        break;
                    case 3: // Institution Jobs
                        $job_id_column = 'institute_id';
                        break;
                    case 4: // Books
                        $job_id_column = 'book_id';
                        break;
                    case 5: // Videos
                        $job_id_column = 'video_id';
                        break;
                    case 6: // Current Affairs
                        $job_id_column = 'current_affairs_id';
                        break;
                    case 7: // Results
                        $job_id_column = 'results_id';
                        break;
                    case 8: // Questionnaire
                        $job_id_column = 'questionnaire_id';
                        break;
                    case 9: // Questionnaire
                        $job_id_column = 'instant_job_id';
                        break;
                    // Add cases for other categories as needed
                    default:
                        // Handle default case
                        break;
                }   
                
            if ($category_table == 'tb_private_jobs') {
                $this->db->select('tb_private_jobs.*');
                $this->db->select('tb_qualifications.qualification_name AS qualification_name');
                $this->db->select('DATE_FORMAT(' . $category_table . '.created_datetime, "%d %b %Y") as job_created_datetime', false);
                $this->db->join('tb_qualifications', 'FIND_IN_SET(tb_qualifications.qualification_id, ' . $category_table . '.qualification_ids)', 'left');
            } else {
                $this->db->select("$category_table.*");
                $this->db->select('DATE_FORMAT(created_datetime, "%d %b %Y") as job_created_datetime', false);
            }
            
            $this->db->from($category_table); 
            $this->db->where($job_id_column, $job_id);
            $sql = $this->db->get();
            $result = $sql->result_array();
            // Use $sql instead of $this->db
            $iswishlisted = $this->Common_model->get_value('tb_whishlist',['user_id'=>$userId,'category_id' => $category_id,'job_id'=>$job_id],'status');
		  //print_r($iswishlisted);die;
		    $result[0]['is_wishlisted'] = ($iswishlisted == '')?'0':$iswishlisted;
		    $this->db->select('image_id, image_name');
            $this->db->from('tb_job_images');
            $this->db->where('job_id', $job_id);
            $this->db->where('category_id',$category_id);
            // $this->db->where('user_id',$userId);
            if($result[0]['sub_category_id'])
            {
               $this->db->where('sub_category_id', $result[0]['sub_category_id']);  
            }
            //
            $this->db->where('status', 1);
            $res1 = $this->db->get();
            $result[0]['post_images'] = $res1->result_array();
    
            $data[0]['post_images'] = $data[$key]['post_images'];
            if(count($result)>0)
            {
                $responseArray['status']=200;
                $responseArray['message']='Success';
                $responseArray['data']=$result;
                echo json_encode($responseArray);exit;
            }
            else{
                $responseArray['status']=401;
                $responseArray['message']='No post found';
               echo json_encode($responseArray);exit;
            }
                 
            }
            else{
                $responseArray['status'] = STATUS_BAD_REQUEST;
                $responseArray['message'] = $error_array;
                echo json_encode($responseArray);exit;
            }
            }
        }
    }
    
    public function government_job_post_post() {
    
    $headers = $this->input->request_headers();     
    $validate_token = validate_token($headers['Userid'], $headers['Token']);
    
    $userId = $headers['Userid'];
    if ($validate_token == FALSE) {
        $responseArray['status'] = 401;
        $responseArray['message'] = "Invalid Session or Token Mismatched";
        echo json_encode($responseArray);exit;
    } else {  
        $user_status = $this->User_model->user_active_deactive($headers['Userid']);
        if ($user_status == 2) {
            $responseArray['status'] = STATUS_UNAUTHORIZED;
            $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
            echo json_encode($responseArray);exit;
        } else {     
            $error_array = array();
            if ($this->post('category_id') == FALSE) { 
                $msg = "Category Id is required";
                $error_array['category_id'] = $msg; 
            }
            if ($this->post('sub_category_id') == FALSE) { 
                $msg = "Sub Category Id is required";
                $error_array['sub_category_id'] = $msg; 
            }
            if ($this->post('job_title') == FALSE) { 
                $msg = "Job Title is required";
                $error_array['job_title'] = $msg; 
            }
            if ($this->post('job_url') == FALSE) { 
                $msg = "Job URL is required";
                $error_array['job_url'] = $msg; 
            }

            if (count($error_array) == 0) {  

                define('COOLDOWN_PERIOD', 10); // For example, 10 seconds cooldown period
                $lastRequestTime = $this->Common_model->get_last_time_value('tb_government_jobs', array('user_id' => $userId), 'created_datetime');
                if($lastRequestTime!=null){
                $currentTimestamp = date('Y-m-d H:i:s');
                $rithik=($currentTimestamp - $lastRequestTime);
                // print_r($lastRequestTime);
                // print_r($currentTimestamp);
                // print_r($rithik);
                $lastRequestDateTime = new DateTime($lastRequestTime);
                $currentDateTime = new DateTime($currentTimestamp);
                
                // Calculate the difference
                $timeDifference = $currentDateTime->getTimestamp() - $lastRequestDateTime->getTimestamp();
                if ($timeDifference < COOLDOWN_PERIOD) {
                    // print_r('ifff');
                    $responseArray['status'] = STATUS_TOO_MANY_REQUESTS;
                    $responseArray['message'] = "Too many requests. Please try again later.";
                    echo json_encode($responseArray);exit;
                }} 
                    $post_data = [ 
                        'user_id' => $headers['Userid'],
                        'job_title' => $this->post('job_title'), 
                        'no_of_vacancies' => $this->post('no_of_vacancies'),
                        'qualification_ids' => $this->post('qualification_ids'),
                        'job_url' => $this->input->post('job_url'),
                        'job_description' => $this->post('job_description'),
                        'category_id' => $this->post('category_id'),
                        'sub_category_id' => $this->post('sub_category_id'),
                        'created_datetime' => date('Y-m-d H:i:s')
                    ]; 
                    $lastInsertedId =  $this->Common_model->insert_data('tb_government_jobs', $post_data); 
                    
                    $qualification_ids = $this->post('qualification_ids');
                    $qualification_idsArray = explode(',', $qualification_ids);
                    foreach ($qualification_idsArray as $value) {
                        $Qdata = [ 
                            'govt_job_id' => $lastInsertedId, 
                            'qualification_id' => $value
                        ]; 
                        $insertQualification = $this->Common_model->insert_data('tb_government_job_qualification', $Qdata); 
                    }

                    if (@$_FILES['job_image']['name'] != '') {    
                        $this->load->library('upload');
                        $image = array();
                        $ImageCount = count($_FILES['job_image']['name']);
                        for ($i = 0; $i < $ImageCount; $i++) {
                            $_FILES['file']['name']       = date('YmdHis').$i.'.'.get_file_extension($_FILES['job_image']['name'][$i]);
                            $_FILES['file']['type']       = $_FILES['job_image']['type'][$i];
                            $_FILES['file']['tmp_name']   = $_FILES['job_image']['tmp_name'][$i];
                            $_FILES['file']['error']      = $_FILES['job_image']['error'][$i];
                            $_FILES['file']['size']       = $_FILES['job_image']['size'][$i];
                
                            $uploadPath = './uploads/government_jobs/';
                            $config['upload_path'] = $uploadPath;
                            $config['allowed_types'] = 'jpg|jpeg|png|gif';
                
                            $this->load->library('upload', $config);
                            $this->upload->initialize($config);
                
                            if ($this->upload->do_upload('file')) {
                                $imageData = $this->upload->data();
                                $image = $imageData['file_name'];
                                
                                $images = [
                                    'user_id' => $headers['Userid'],
                                    'job_id' => $lastInsertedId,
                                    'image_name' => $image,
                                    'category_id' => $this->input->post('category_id'), 
                                    'sub_category_id' => $this->input->post('sub_category_id'),
                                    'created_datetime' => date('Y-m-d H:i:s')
                                ];
                                $this->Common_model->insert_data('tb_job_images', $images);
                                
                                // Updating first image as display image
                                $this->Common_model->update_data('tb_government_jobs', ['display_image' => $image], ['govt_job_id' => $lastInsertedId]);
                            }
                        }       
                    }    
                    
                    $responseArray['status'] = STATUS_OK;
                    $responseArray['message'] = "Post Added Successfully";
                    echo json_encode($responseArray);exit;
                }
            
            $responseArray['status'] = STATUS_BAD_REQUEST;
            $responseArray['message'] = $error_array;
            echo json_encode($responseArray);exit;
        }
    }
}

     public function private_job_post_post()
    {
        
        $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
          $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_UNAUTHORIZED;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
            }else{
                    
                    $error_array =array();
                    if($this->post('category_id') == FALSE){ $msg = "Category Id is required";$error_array['category_id'] = $msg; }
                    if($this->post('sub_category_id') == FALSE){ $msg = "Sub Category Id is required";$error_array['sub_category_id'] = $msg; }
                    //if($this->post('name') == FALSE){ $msg = "Name is required";$error_array['name'] = $msg; }
                   // if($this->post('mobile') == FALSE){ $msg = "Mobile is required";$error_array['mobile'] = $msg; }
                    if($this->post('job_title') == FALSE){ $msg = "Job Title is required";$error_array['job_title'] = $msg; } 
                    if($this->post('job_description') == FALSE){ $msg = "Job description is required";$error_array['job_description'] = $msg; }
                    //if($this->post('no_of_vacancies') == FALSE){ $msg = "Vacancies is required";$error_array['no_of_vacancies'] = $msg; }
                    if($this->post('qualification_ids') == FALSE){ $msg = "Qualification is required";$error_array['qualification_ids'] = $msg; }
                    if($this->post('job_type') == FALSE){ $msg = "Job type is required";$error_array['job_type'] = $msg; }
                    if($this->post('job_location') == FALSE){ $msg = "Job location is required";$error_array['job_location'] = $msg; }

                    if(count($error_array) == 0)
                    {   
                         define('COOLDOWN_PERIOD', 10); // For example, 10 seconds cooldown period
                $lastRequestTime = $this->Common_model->get_last_time_value('tb_private_jobs', array('user_id' => $userId), 'created_datetime');
                if($lastRequestTime!=null){
                $currentTimestamp = date('Y-m-d H:i:s');
                $rithik=($currentTimestamp - $lastRequestTime);
                // print_r($lastRequestTime);
                // print_r($currentTimestamp);
                // print_r($rithik);
                $lastRequestDateTime = new DateTime($lastRequestTime);
                $currentDateTime = new DateTime($currentTimestamp);
                
                // Calculate the difference
                $timeDifference = $currentDateTime->getTimestamp() - $lastRequestDateTime->getTimestamp();
                if ($timeDifference < COOLDOWN_PERIOD) {
                    // print_r('ifff');
                    $responseArray['status'] = STATUS_TOO_MANY_REQUESTS;
                    $responseArray['message'] = "Too many requests. Please try again later.";
                    echo json_encode($responseArray);exit;
                } }
                        $post_data = [ 'user_id' => $headers['Userid'],
                                //  'name' =>$this->post('name'),
                                //  'phone_number' => $this->post('mobile'),
                                 'job_title'   => $this->post('job_title'),
                                 'job_description' => $this->post('job_description'),
                                 'no_of_vacancies'     => $this->post('no_of_vacancies'),
                                 'qualification_ids' => $this->post('qualification_ids'),
                                 'job_type'     => $this->post('job_type'),
                                 'job_location' => $this->post('job_location'),
                                 'category_id'     => $this->post('category_id'),
                                 'sub_category_id'     => $this->post('sub_category_id'),
                                 'created_datetime' => date('Y-m-d H:i:s')
                                ];  
                                //print_r($post_data); die; 
                        $lastInsertedId =  $this->Common_model->insert_data('tb_private_jobs', $post_data); 
                        
                        $qualification_ids = $this->post('qualification_ids');
                        $qualification_idsArray = explode(',',$qualification_ids);
						   foreach($qualification_idsArray as $value)
						   {
						       $Qdata = [ 'private_job_id'     => $lastInsertedId, 'qualification_id' => $value]; 
						       $insertQualification = $this->Common_model->insert_data('tb_private_job_qualification', $Qdata); 
						   }
                    
                    
                        if(@$_FILES['job_image']['name']!='')
                        {    
                              $this->load->library('upload');
                            $image = array();
                            $ImageCount = count($_FILES['job_image']['name']);
                           
                            for($i = 0; $i < $ImageCount; $i++)
                            {
                                $_FILES['file']['name']       = date('YmdHis').$i.'.'.get_file_extension($_FILES['job_image']['name'][$i]);
                                $_FILES['file']['type']       = $_FILES['job_image']['type'][$i];
                                $_FILES['file']['tmp_name']   = $_FILES['job_image']['tmp_name'][$i];
                                $_FILES['file']['error']      = $_FILES['job_image']['error'][$i];
                                $_FILES['file']['size']       = $_FILES['job_image']['size'][$i];
                    
                                $uploadPath = './uploads/private_jobs/';
                                $config['upload_path'] = $uploadPath;
                                $config['allowed_types'] = 'jpg|jpeg|png|gif';
                    
                                $this->load->library('upload', $config);
                                $this->upload->initialize($config);
                    
                                if($this->upload->do_upload('file')){
                                    
                                    $imageData = $this->upload->data();
                                    $image = $imageData['file_name'];
                                    
                                    
                                    $images = ['user_id' => $headers['Userid'],'job_id' => $lastInsertedId,'image_name' => $image,'category_id' => $this->input->post('category_id'), 'sub_category_id' => $this->input->post('sub_category_id'),'created_datetime' => date('Y-m-d H:i:s')];
                                    $this->Common_model->insert_data('tb_job_images', $images);
                                    
                                    /* updating first image as display image*/
                                    $this->Common_model->update_data('tb_private_jobs', ['display_image' => $image], ['private_job_id' => $lastInsertedId]);
                                }
                            }       
                        }    
                        
                        
                        $responseArray['status'] = STATUS_OK;
                        $responseArray['message'] = "Post Added Successfully";
                        echo json_encode($responseArray);exit;
                     } 
                        
                        $responseArray['status'] = STATUS_BAD_REQUEST;
                        $responseArray['message'] = $error_array;
                        echo json_encode($responseArray);exit;
                    
            }
            
        }
    }
    
    public function institute_post_post()
    {
        
        $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
          $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_UNAUTHORIZED;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
            }else{
                    
                    $error_array =array();
                    if($this->post('category_id') == FALSE){ $msg = "Category Id is required";$error_array['category_id'] = $msg; }
                    if($this->post('sub_category_id') == FALSE){ $msg = "Sub Category Id is required";$error_array['sub_category_id'] = $msg; }
                    if($this->post('institute_name') == FALSE){ $msg = "Name is required";$error_array['institute_name'] = $msg; }
                    //if($this->post('mobile') == FALSE){ $msg = "Mobile is required";$error_array['mobile'] = $msg; }
                    //if($this->post('institute_category') == FALSE){ $msg = "Institute Category is required";$error_array['institute_category'] = $msg; } 
                    if($this->post('about_institute') == FALSE){ $msg = "description is required";$error_array['about_institute'] = $msg; }
                    if($this->post('courses_offered') == FALSE){ $msg = "Courses is required";$error_array['courses_offered'] = $msg; }
                    if($this->post('institute_location') == FALSE){ $msg = "Job location is required";$error_array['institute_location'] = $msg; }

                    if(count($error_array) == 0)
                    {   
                        define('COOLDOWN_PERIOD', 10); // For example, 10 seconds cooldown period
                        $lastRequestTime = $this->Common_model->get_last_time_value('tb_institute', array('user_id' => $userId), 'created_datetime');
                        if($lastRequestTime){
                        $currentTimestamp = date('Y-m-d H:i:s');
                        $rithik=($currentTimestamp - $lastRequestTime);
                       
                        $lastRequestDateTime = new DateTime($lastRequestTime);
                        $currentDateTime = new DateTime($currentTimestamp);
                        
                        // Calculate the difference
                        $timeDifference = $currentDateTime->getTimestamp() - $lastRequestDateTime->getTimestamp();
                        if ($timeDifference < COOLDOWN_PERIOD) {
                            // print_r('ifff');
                            $responseArray['status'] = STATUS_TOO_MANY_REQUESTS;
                            $responseArray['message'] = "Too many requests. Please try again later.";
                            echo json_encode($responseArray);exit;
                        }}
                                $post_data = [ 'user_id' => $headers['Userid'],
                                         'institute_name' =>$this->post('institute_name'),
                                         //'mobile' => $this->post('mobile'),
                                        // 'institute_category'   => $this->input->post('institute_category'),
                                         'about_institute' => $this->post('about_institute'),
                                         'courses_offered'     => $this->post('courses_offered'),
                                         'institute_location' => $this->post('institute_location'),
                                         'category_id'     => $this->post('category_id'),
                                         'sub_category_id'     => $this->post('sub_category_id'),
                                         'created_datetime' => date('Y-m-d H:i:s'),
                                         'modified_time' => date('Y-m-d H:i:s')
                                        ];  
                                      
                                $lastInsertedId =  $this->Common_model->insert_data('tb_institute', $post_data); 
                            
                                $courses_offered_ids = $this->post('courses_offered');
                                $courses_idsArray = explode(',',$courses_offered_ids);
        						   foreach($courses_idsArray as $value)
        						   {
        						       $inst_data = [ 'institute_id'     => $lastInsertedId, 'course_id' => $value]; 
        						       $insertQualification = $this->Common_model->insert_data('tb_institute_post_courses_offered', $inst_data); 
        						   }
        						   
                                if(@$_FILES['job_image']['name']!='')
                                {    
                                      $this->load->library('upload');
                                    $image = array();
                                    $ImageCount = count($_FILES['job_image']['name']);
                                   
                                    for($i = 0; $i < $ImageCount; $i++)
                                    {
                                        $_FILES['file']['name']       = date('YmdHis').$i.'.'.get_file_extension($_FILES['job_image']['name'][$i]);
                                        $_FILES['file']['type']       = $_FILES['job_image']['type'][$i];
                                        $_FILES['file']['tmp_name']   = $_FILES['job_image']['tmp_name'][$i];
                                        $_FILES['file']['error']      = $_FILES['job_image']['error'][$i];
                                        $_FILES['file']['size']       = $_FILES['job_image']['size'][$i];
                            
                                        $uploadPath = './uploads/institutions/';
                                        $config['upload_path'] = $uploadPath;
                                        $config['allowed_types'] = 'jpg|jpeg|png|gif';
                            
                                        $this->load->library('upload', $config);
                                        $this->upload->initialize($config);
                            
                                        if($this->upload->do_upload('file')){
                                            
                                            $imageData = $this->upload->data();
                                            $image = $imageData['file_name'];
                                            
                                            $images = ['user_id' => $headers['Userid'],'job_id' => $lastInsertedId,'image_name' => $image,'category_id' => $this->input->post('category_id'), 'sub_category_id' => $this->input->post('sub_category_id'),'created_datetime' => date('Y-m-d H:i:s')];
                                            $this->Common_model->insert_data('tb_job_images', $images);
                                            
                                            /* updating first image as display image*/
                                            $this->Common_model->update_data('tb_institute', ['display_image' => $image], ['institute_id' => $lastInsertedId]);
                                        }
                                    }       
                                }
                                
                                $responseArray['status'] = STATUS_OK;
                                $responseArray['message'] = "Post Added Successfully";
                                echo json_encode($responseArray);exit;
                     
                    }else{
                        $responseArray['status'] = STATUS_BAD_REQUEST;
                        $responseArray['message'] = $error_array;
                        echo json_encode($responseArray);exit;
                    }
            }
            
        }
    }
    public function video_post_post()
    {
        
        $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
          $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_UNAUTHORIZED;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
            }else{
                    
                    $error_array =array();
                    if($this->post('category_id') == FALSE){ $msg = "Category Id is required";$error_array['category_id'] = $msg; }
                    if($this->post('sub_category_id') == FALSE){ $msg = "Sub Category Id is required";$error_array['sub_category_id'] = $msg; }
                    if($this->post('tutorial_name') == FALSE){ $msg = "Name is required";$error_array['tutorial_name'] = $msg; }
                    //if($this->post('video_category') == FALSE){ $msg = "video category required";$error_array['video_category'] = $msg; }
                    //if($this->post('source') == FALSE){ $msg = "source is required";$error_array['source'] = $msg; }
                    if($this->post('youtube_url') == FALSE){ $msg = "youtube URL is required";$error_array['youtube_url'] = $msg; }
                    if($this->post('description') == FALSE){ $msg = "description is required";$error_array['description'] = $msg; }
                    if($this->post('location') == FALSE){ $msg = "Location is required";$error_array['Location'] = $msg; }


                    if(count($error_array) == 0)
                    {   
                         define('COOLDOWN_PERIOD', 10); // For example, 10 seconds cooldown period
                $lastRequestTime = $this->Common_model->get_last_time_value('tb_videos', array('user_id' => $userId), 'created_datetime');
                if($lastRequestTime){
                $currentTimestamp = date('Y-m-d H:i:s');
                $rithik=($currentTimestamp - $lastRequestTime);
                // print_r($lastRequestTime);
                // print_r($currentTimestamp);
                // print_r($rithik);
                $lastRequestDateTime = new DateTime($lastRequestTime);
                $currentDateTime = new DateTime($currentTimestamp);
                
                // Calculate the difference
                $timeDifference = $currentDateTime->getTimestamp() - $lastRequestDateTime->getTimestamp();
                if ($timeDifference < COOLDOWN_PERIOD) {
                    // print_r('ifff');
                    $responseArray['status'] = STATUS_TOO_MANY_REQUESTS;
                    $responseArray['message'] = "Too many requests. Please try again later.";
                    echo json_encode($responseArray);exit;
                } }
                        $post_data = [ 'user_id' => $headers['Userid'],
                                 'tutorial_name' =>$this->post('tutorial_name'),
                                // 'video_category' => $this->input->post('video_category'),
                                 //'source' => $this->post('source'),
                                 'youtube_url'     => $this->post('youtube_url'),
                                 'description' => $this->post('description'),
                                 'location' => $this->post('location'),
                                 'category_id'     => $this->post('category_id'),
                                 'sub_category_id'     => $this->post('sub_category_id'),
                                 'created_datetime' => date('Y-m-d H:i:s'),
                                 'modified_time' => date('Y-m-d H:i:s')
                                ];  
                             
                        $lastInsertedId =  $this->Common_model->insert_data('tb_videos', $post_data); 
                    
                        $responseArray['status'] = STATUS_OK;
                        $responseArray['message'] = "Post Added Successfully";
                        echo json_encode($responseArray);exit;
                      
                    }
                        $responseArray['status'] = STATUS_BAD_REQUEST;
                        $responseArray['message'] = $error_array;
                        echo json_encode($responseArray);exit;
                    
            }
            
        }
    }
    
    public function current_affairs_post_post()
    {
        
        $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
          $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_UNAUTHORIZED;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
            }else{
                    
                    $error_array =array();
                    if($this->post('category_id') == FALSE){ $msg = "Category Id is required";$error_array['category_id'] = $msg; }
                    if($this->post('sub_category_id') == FALSE){ $msg = "Sub Category Id is required";$error_array['sub_category_id'] = $msg; }
                    //if($this->post('current_affairs_category') == FALSE){ $msg = "Current Affairs is required";$error_array['current_affairs_category'] = $msg; }
                    if($this->post('title') == FALSE){ $msg = "Title is required";$error_array['title'] = $msg; }
                    if($this->post('description') == FALSE){ $msg = "description is required";$error_array['description'] = $msg; } 
                    if($this->post('url') == FALSE){ $msg = "url is required";$error_array['url'] = $msg; }
                    if($this->post('job_location')==FALSE){$msg="Job location is required";$error_array['job_location']=$msg;}

                    

                    if(count($error_array) == 0)
                    {   
                         define('COOLDOWN_PERIOD', 10); // For example, 10 seconds cooldown period
                $lastRequestTime = $this->Common_model->get_last_time_value('tb_current_affairs', array('user_id' => $userId), 'created_datetime');
                                if($lastRequestTime){

                $currentTimestamp = date('Y-m-d H:i:s');
                $rithik=($currentTimestamp - $lastRequestTime);
                // print_r($lastRequestTime);
                // print_r($currentTimestamp);
                // print_r($rithik);
                $lastRequestDateTime = new DateTime($lastRequestTime);
                $currentDateTime = new DateTime($currentTimestamp);
                
                // Calculate the difference
                $timeDifference = $currentDateTime->getTimestamp() - $lastRequestDateTime->getTimestamp();
                if ($timeDifference < COOLDOWN_PERIOD) {
                    // print_r('ifff');
                    $responseArray['status'] = STATUS_TOO_MANY_REQUESTS;
                    $responseArray['message'] = "Too many requests. Please try again later.";
                    echo json_encode($responseArray);exit;
                } }
                        $post_data = [ 'user_id' => $headers['Userid'],
                                 //'current_affairs_category' =>$this->input->post('current_affairs_category'),
                                 'title' => $this->post('title'),
                                 'description'   => $this->post('description'),
                                 'url' => $this->input->post('url'),
                                 'category_id'     => $this->post('category_id'),
                                 'sub_category_id'     => $this->post('sub_category_id'),
                                 'job_location'=>$this->post('job_location'),
                                 'created_datetime' => date('Y-m-d H:i:s'),
                                 'modified_time' => date('Y-m-d H:i:s')
                                ];  
                                
                        $lastInsertedId =  $this->Common_model->insert_data('tb_current_affairs', $post_data); 
                    
                     if(isset($_FILES['job_image']['name']) && $_FILES['job_image']['error'] === UPLOAD_ERR_OK)
                        {    
                            $this->load->library('upload');
                        
                            // Setting up upload configuration
                            $uploadPath = './uploads/current_affairs/';
                            $config['upload_path'] = $uploadPath;
                            $config['allowed_types'] = 'jpg|jpeg|png|gif';
                        
                            $this->upload->initialize($config); // Initialize only once
                        
                            if($this->upload->do_upload('job_image')){
                                $imageData = $this->upload->data();
                                $extension = pathinfo($imageData['file_name'], PATHINFO_EXTENSION);
                                $newFileName = date('YmdHis') . $i . '.' . $extension;
                                
                                // Rename the uploaded file
                                rename($uploadPath . $imageData['file_name'], $uploadPath . $newFileName);
                        
                                // Insert image data into the database
                                $images = [
                                    'user_id' => $headers['Userid'],
                                    'job_id' => $lastInsertedId,
                                    'image_name' => $newFileName,
                                    'category_id' => $this->input->post('category_id'),
                                    'sub_category_id' => $this->input->post('sub_category_id'),
                                    'created_datetime' => date('Y-m-d H:i:s')
                                ];
                                $this->Common_model->insert_data('tb_job_images', $images);
                        
                                // Update current affairs record with the uploaded image
                                $this->Common_model->update_data('tb_current_affairs', ['display_image' => $newFileName], ['current_affairs_id' => $lastInsertedId]);
                                
                                // Success response
                                // $responseArray['status'] = STATUS_OK;
                                // $responseArray['message'] = "Image Uploaded Successfully";
                                // echo json_encode($responseArray);exit;
                            }
                            else {
                                // Handle upload failure
                                // $error = array('error' => $this->upload->display_errors());
                                // // You might want to handle the error appropriately
                                // $responseArray['status'] = STATUS_BAD_REQUEST;
                                // $responseArray['message'] = $error;
                                // echo json_encode($responseArray);exit;
                            }
                        }
                       


                        
                        
                        $responseArray['status'] = STATUS_OK;
                        $responseArray['message'] = "Post Added Successfully";
                        echo json_encode($responseArray);exit;
                        
                        
                    }   
                        
                        $responseArray['status'] = STATUS_BAD_REQUEST;
                        $responseArray['message'] = $error_array;
                        echo json_encode($responseArray);exit;
                    
            }
            
        }
    }
    //results_post
    public function results_post_post()
    {
        
        $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
          $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_UNAUTHORIZED;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
            }else{
                    
                    $error_array =array();
                    if($this->post('category_id') == FALSE){ $msg = "Category Id is required";$error_array['category_id'] = $msg; }
                    if($this->post('exam_name') == FALSE){ $msg = "Exam Name is required";$error_array['exam_name'] = $msg; }
                    if($this->post('results_url') == FALSE){ $msg = "Results url is required";$error_array['results_url'] = $msg; }
                    if($this->post('description') == FALSE){ $msg = "Description is required";$error_array['description'] = $msg; }
                    if($this->post('job_location') == FALSE){ $msg = "Job Location is required";$error_array['job_location'] = $msg; }
           

                    if(count($error_array) == 0)
                    {   
                         define('COOLDOWN_PERIOD', 10); // For example, 10 seconds cooldown period
                $lastRequestTime = $this->Common_model->get_last_time_value('tb_results', array('user_id' => $userId), 'created_datetime');
                if($lastRequestTime){

                $currentTimestamp = date('Y-m-d H:i:s');
                $rithik=($currentTimestamp - $lastRequestTime);
                // print_r($lastRequestTime);
                // print_r($currentTimestamp);
                // print_r($rithik);
                $lastRequestDateTime = new DateTime($lastRequestTime);
                $currentDateTime = new DateTime($currentTimestamp);
                
                // Calculate the difference
                $timeDifference = $currentDateTime->getTimestamp() - $lastRequestDateTime->getTimestamp();
                if ($timeDifference < COOLDOWN_PERIOD) {
                    // print_r('ifff');
                    $responseArray['status'] = STATUS_TOO_MANY_REQUESTS;
                    $responseArray['message'] = "Too many requests. Please try again later.";
                    echo json_encode($responseArray);exit;
                } }
                        $post_data = [ 'user_id' => $headers['Userid'],
                                 'exam_name' =>$this->input->post('exam_name'),
                                 'results_url' => $this->input->post('results_url'),
                                 'created_datetime' => date('Y-m-d H:i:s'),
                                 'category_id'     => $this->post('category_id'),
                                 //rithik_changes
                                 'description'=>$this->input->post('description'),
                                 'job_location'=>$this->input->post('job_location')
                                ];  
                             
                        $lastInsertedId =  $this->Common_model->insert_data('tb_results', $post_data); 
                    
                        $responseArray['status'] = STATUS_OK;
                        $responseArray['message'] = "Post Added Successfully";
                        echo json_encode($responseArray);exit;
                    }   
                        
                        $responseArray['status'] = STATUS_BAD_REQUEST;
                        $responseArray['message'] = $error_array;
                        echo json_encode($responseArray);exit;
                    
            }
            
        }
    }
    
     public function questionnaire_post_post()
    {
        
        $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
          $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_UNAUTHORIZED;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
            }else{
                    date_default_timezone_set("Asia/Kolkata");

// Get the current date and time
                    $currentDateTimeques = date('Y-m-d H:i:s');

                    $error_array =array();
                    if($this->post('title') == FALSE){ $msg = "Title is required";$error_array['title'] = $msg; }
                    if($this->post('description') == FALSE){ $msg = "description is required";$error_array['description'] = $msg; }

                    if($this->post('job_location') == FALSE){ $msg = "Job Location is required";$error_array['job_location'] = $msg; }
                    if($this->post('url') == FALSE){ $msg = "url is required";$error_array['url'] = $msg; }


                    if($this->post('category_id') == FALSE){ $msg = "Category Id is required";$error_array['category_id'] = $msg; }
                    if($this->post('sub_category_id') == FALSE){ $msg = "Sub Category Id is required";$error_array['sub_category_id'] = $msg; }
                    
               

                    if(count($error_array) == 0)
                    {   
                         define('COOLDOWN_PERIOD', 10);
                $lastRequestTime = $this->Common_model->get_last_time_value('tb_questionnaire', array('user_id' => $userId), 'created_datetime');
                if($lastRequestTime){

                $currentTimestamp = date('Y-m-d H:i:s');
                $rithik=($currentTimestamp - $lastRequestTime);
                // print_r($lastRequestTime);
                // print_r($currentTimestamp);
                // print_r($rithik);
                $lastRequestDateTime = new DateTime($lastRequestTime);
                $currentDateTime = new DateTime($currentTimestamp);
                
                // Calculate the difference
                $timeDifference = $currentDateTime->getTimestamp() - $lastRequestDateTime->getTimestamp();
                if ($timeDifference < COOLDOWN_PERIOD) {
                    // print_r('ifff');
                    $responseArray['status'] = STATUS_TOO_MANY_REQUESTS;
                    $responseArray['message'] = "Too many requests. Please try again later.";
                    echo json_encode($responseArray);exit;
                } }
                        $post_data = [ 'user_id'    => $headers['Userid'],
                                 'description'      => $this->input->post('description'),
                                 'category_id'      => $this->input->post('category_id'),
                                 'sub_category_id'  => $this->input->post('sub_category_id'),
                                 'title'            =>$this->input->post('title'),
                                 'job_location'     =>$this->input->post('job_location'),
                                 'url'              =>$this->input->post('url'),
                                 'created_datetime' =>$currentDateTimeques,
                                 'modified_time'    =>$currentDateTimeques
                                ];  
                             
                        $lastInsertedId =  $this->Common_model->insert_data('tb_questionnaire', $post_data); 
                    // old
                    // if(@$_FILES['job_image']['name']!='')
                    //     {    
                    //         $this->load->library('upload');
                    //         $image = array();
                    //         $ImageCount = count($_FILES['job_image']['name']);
                           
                    //         for($i = 0; $i < $ImageCount; $i++)
                    //         {
                    //             // print_r($_FILES['job_image']['name'][$i]);die;
                    //             $_FILES['file']['name']       = date('YmdHis').$i.'.'.get_file_extension($_FILES['job_image']['name'][$i]);
                    //             $_FILES['file']['type']       = $_FILES['job_image']['type'][$i];
                    //             $_FILES['file']['tmp_name']   = $_FILES['job_image']['tmp_name'][$i];
                    //             $_FILES['file']['error']      = $_FILES['job_image']['error'][$i];
                    //             $_FILES['file']['size']       = $_FILES['job_image']['size'][$i];
                                
                    //             $config['file_name'] = date('YmdHis').'.'.get_file_extension($_FILES['job_image']['name'][$i]);
                    //             $uploadPath = './uploads/questionnaire/';
                    //             $config['upload_path'] = $uploadPath;
                    //             $config['allowed_types'] = '*';
                    
                    //             $this->load->library('upload', $config);
                    //             $this->upload->initialize($config);
                                   
                    //             if($this->upload->do_upload('job_image')){
                                     
                    //                 $imageData = $this->upload->data();
                    //                 $image = $imageData['file_name'];
                                  
                    //                 $images = ['user_id' => $headers['Userid'],'job_id' => $lastInsertedId,'image_name' => $image,'category_id' => $this->input->post('category_id'), 'sub_category_id' => $this->input->post('sub_category_id'),'created_datetime' => date('Y-m-d H:i:s')];
                    //                 $this->Common_model->insert_data('tb_job_images', $images);
                                   
                    //                 /* updating first image as display image*/
                    //                 $this->Common_model->update_data('tb_questionnaire', ['display_image' => $image], ['questionnaire_id' => $lastInsertedId]);
                    //             }
                    //         }       
                    //     } 
                    
                    // new by nagender
                    if (@$_FILES['job_image']['name'] != '') {    
                        $this->load->library('upload');
                        $image = array();
                        $ImageCount = count($_FILES['job_image']['name']);
                        
                        for ($i = 0; $i < $ImageCount; $i++) {
                            // Set individual file properties for each iteration
                            $_FILES['file']['name'] = $_FILES['job_image']['name'][$i];
                            $_FILES['file']['type'] = $_FILES['job_image']['type'][$i];
                            $_FILES['file']['tmp_name'] = $_FILES['job_image']['tmp_name'][$i];
                            $_FILES['file']['error'] = $_FILES['job_image']['error'][$i];
                            $_FILES['file']['size'] = $_FILES['job_image']['size'][$i];
                            
                            $config['file_name'] = date('YmdHis') . $i . '.' . get_file_extension($_FILES['job_image']['name'][$i]);
                            $uploadPath = './uploads/questionnaire/';
                            $config['upload_path'] = $uploadPath;
                            $config['allowed_types'] = '*';
                    
                            $this->load->library('upload', $config);
                            $this->upload->initialize($config);
                    
                            // Perform the upload for each file
                            if ($this->upload->do_upload('file')) {  // Pass 'file' as the field name, not 'job_image'
                                $imageData = $this->upload->data();
                                $image = $imageData['file_name'];
                    
                                // Save the image in the database
                                $images = [
                                    'user_id' => $headers['Userid'],
                                    'job_id' => $lastInsertedId,
                                    'image_name' => $image,
                                    'category_id' => $this->input->post('category_id'),
                                    'sub_category_id' => $this->input->post('sub_category_id'),
                                    'created_datetime' => date('Y-m-d H:i:s')
                                ];
                                $this->Common_model->insert_data('tb_job_images', $images);
                                
                                // Update first image as display image
                                if ($i == 0) { // If it's the first image
                                    $this->Common_model->update_data('tb_questionnaire', ['display_image' => $image], ['questionnaire_id' => $lastInsertedId]);
                                }
                            }
                        }       
                    }
                    
                        $responseArray['status'] = STATUS_OK;
                        $responseArray['message'] = "Post Added Successfully";
                        echo json_encode($responseArray);exit;
                    }   
                    
                        $responseArray['status'] = STATUS_BAD_REQUEST;
                        $responseArray['message'] = $error_array;
                        echo json_encode($responseArray);exit;
                    
            }
            
        }
    }
    

public function instant_job_post_post()
{
    $headers = $this->input->request_headers();
    $validate_token = validate_token($headers['Userid'], $headers['Token']);

    $userId = $headers['Userid'];
    if ($validate_token == FALSE) {
        $responseArray['status'] = 401;
        $responseArray['message'] = "Invalid Session or Token Mismatched";
        echo json_encode($responseArray);exit;
    } else {
        $user_status = $this->User_model->user_active_deactive($headers['Userid']);
        if ($user_status == 2) {
            $responseArray['status'] = STATUS_UNAUTHORIZED;
            $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
            echo json_encode($responseArray);exit;
        } else {
            $error_array = array();
            if ($this->post('category_id') == FALSE) {
                $msg = "Category Id is required";
                $error_array['category_id'] = $msg;
            }
            if ($this->post('sub_category_id') == FALSE) {
                $msg = "Sub Category Id is required";
                $error_array['sub_category_id'] = $msg;
            }

            if (count($error_array) == 0) {
                define('COOLDOWN_PERIOD', 10); // For example, 10 seconds cooldown period
                $lastRequestTime = $this->Common_model->get_last_time_value('tb_instant_jobs', array('user_id' => $userId), 'created_datetime');
                                if($lastRequestTime){

                $currentTimestamp = date('Y-m-d H:i:s');
                $lastRequestDateTime = new DateTime($lastRequestTime);
                $currentDateTime = new DateTime($currentTimestamp);

                // Calculate the difference
                $timeDifference = $currentDateTime->getTimestamp() - $lastRequestDateTime->getTimestamp();
                if ($timeDifference < COOLDOWN_PERIOD) {
                    $responseArray['status'] = STATUS_TOO_MANY_REQUESTS;
                    $responseArray['message'] = "Too many requests. Please try again later.";
                    echo json_encode($responseArray);exit;
                } }
                    $data = [];
                    $image = [];
                    $count = count($_FILES['job_image']['name']);
                    for ($i = 0; $i < $count; $i++) {
                        if (!empty($_FILES['job_image']['name'][$i])) {
                            $_FILES['file']['name'] = $_FILES['job_image']['name'][$i];
                            $_FILES['file']['type'] = $_FILES['job_image']['type'][$i];
                            $_FILES['file']['tmp_name'] = $_FILES['job_image']['tmp_name'][$i];
                            $_FILES['file']['error'] = $_FILES['job_image']['error'][$i];
                            $_FILES['file']['size'] = $_FILES['job_image']['size'][$i];

                            $config['upload_path'] = './uploads/instant_jobs/';
                            $config['allowed_types'] = 'jpg|jpeg|png|gif';
                            $config['max_size'] = '0';
                            $config['file_name'] = $_FILES['job_image']['name'][$i];

                            $this->load->library('upload', $config);
                            $this->upload->initialize($config);
                            $this->upload->do_upload('file');
                            $uploadData = $this->upload->data();
                            $uploadData[$i]['file_name'] = $uploadData['file_name'];
                            $image[] = $uploadData['file_name'];
                        }
                    }
                    $fileData = implode(',', $image);

                    $post_data = [
                        'user_id' => $headers['Userid'],
                        'display_image' => $fileData,
                        'category_id' => $this->post('category_id'),
                        'sub_category_id' => $this->post('sub_category_id'),
                        'created_datetime' => date('Y-m-d H:i:s'),
                        'modified_time' => date('Y-m-d H:i:s')
                    ];
                    $res = $this->Common_model->insert_data('tb_instant_jobs', $post_data);

                    $images = [
                        'user_id' => $headers['Userid'],
                        'job_id' => $res,
                        'image_name' => $fileData,
                        'category_id' => $this->input->post('category_id'),
                        'sub_category_id' => $this->input->post('sub_category_id'),
                        'created_datetime' => date('Y-m-d H:i:s')
                    ];

                    $this->Common_model->insert_data('tb_job_images', $images);

                    if ($res != 0) {
                        $responseArray['status'] = STATUS_OK;
                        $responseArray['message'] = "Post added successfully ";
                        echo json_encode($responseArray);exit;
                    } else {
                        $responseArray['status'] = STATUS_OK;
                        $responseArray['message'] = "Something went wrong ";
                       echo json_encode($responseArray);exit;
                    
                }
            } else {
                $responseArray['status'] = STATUS_BAD_REQUEST;
                $responseArray['message'] = $error_array;
                echo json_encode($responseArray);exit;
            }

            $responseArray['status'] = STATUS_OK;
            $responseArray['message'] = "Post Added Successfully";
            echo json_encode($responseArray);exit;
        }
        $responseArray['status'] = STATUS_BAD_REQUEST;
        $responseArray['message'] = $error_array;
        echo json_encode($responseArray);exit;
    }
}


    
    
    public function government_job_list_post()
    {
        
        $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
          $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_UNAUTHORIZED;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
            }else{ 
                //
                  $error_array =array();
                    if($this->post('category_id') == FALSE){ $msg = "Category Id is required";$error_array['category_id'] = $msg; }
                    if($this->post('sub_category_id') == FALSE){ $msg = "Sub Category Id is required";$error_array['sub_category_id'] = $msg; }


                    if(count($error_array) == 0)
                    {   
                        $offset = ($this->post('page_no') - 1) * $this->post('per_page');
                        $pagination = ['per_page' => $this->post('per_page'), 'offset' =>$offset];
                        $search_param =  $this->post('search_param');
                        
                        $responseArray['government_job_list'] = $this->User_model->government_job_list($userId,$this->post('category_id'),$this->post('sub_category_id'),$pagination,$search_param);
                        $responseArray['government_job_images_path'] = GOVERNMENT_JOB_IMAGES_PATH;
                        $responseArray['count'] = 0;
                        $responseArray['status'] = STATUS_OK;
                        $responseArray['message'] = "Success";
                        echo json_encode($responseArray);exit;
                    }   
                        
                        $responseArray['status'] = STATUS_BAD_REQUEST;
                        $responseArray['message'] = $error_array;
                        echo json_encode($responseArray);exit;
                }
        }
        
    }
     public function private_job_list_post()
    {
        
        $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
          $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_UNAUTHORIZED;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
            }else{ 
                //
                  $error_array =array();
                    if($this->post('category_id') == FALSE){ $msg = "Category Id is required";$error_array['category_id'] = $msg; }
                    if($this->post('sub_category_id') == FALSE){ $msg = "Sub Category Id is required";$error_array['sub_category_id'] = $msg; }


                    if(count($error_array) == 0)
                    {   
                        $offset = ($this->post('page_no') - 1) * $this->post('per_page');
                        $pagination = ['per_page' => $this->post('per_page'), 'offset' =>$offset];
                        $search_param =  $this->post('search_param');
                        $responseArray['private_job_list'] = $this->User_model->private_job_list($userId,$this->post('category_id'),$this->post('sub_category_id'),$this->post('job_type'),$pagination,$search_param);
                        $responseArray['private_job_images_path'] = PRIVATE_JOB_IMAGES_PATH;
                        $responseArray['status'] = STATUS_OK;
                        $responseArray['message'] = "Success";
                        echo json_encode($responseArray);exit;
                    }   
                        
                        $responseArray['status'] = STATUS_BAD_REQUEST;
                        $responseArray['message'] = $error_array;
                        echo json_encode($responseArray);exit;
                
                
            }
        }
        
    }
    public function institute_job_list_post()
    {
        
        $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
          $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_UNAUTHORIZED;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
            }else{ 
                
                  $error_array =array();
                    if($this->post('category_id') == FALSE){ $msg = "Category Id is required";$error_array['category_id'] = $msg; }
                    if($this->post('sub_category_id') == FALSE){ $msg = "Sub Category Id is required";$error_array['sub_category_id'] = $msg; }


                    if(count($error_array) == 0)
                    {   
                        $offset = ($this->post('page_no') - 1) * $this->post('per_page');
                        $pagination = ['per_page' => $this->post('per_page'), 'offset' =>$offset];
                        $search_param =  $this->post('search_param');
                        $responseArray['institute_job_list'] = $this->User_model->institute_job_list($userId,$this->post('category_id'),$this->post('sub_category_id'),$pagination,$search_param);
                        $responseArray['institute_job_images_path'] = INSTITUTE_JOB_IMAGE_PATH;
                        $responseArray['status'] = STATUS_OK;
                        $responseArray['message'] = "Success";
                        echo json_encode($responseArray);exit;
                   }else{
                        
                        $responseArray['status'] = STATUS_BAD_REQUEST;
                        $responseArray['message'] = $error_array;
                        echo json_encode($responseArray);exit;}
                
                
            }
        }
        
    }
    public function video_post_list_post()
    {
        
        $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
          $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_UNAUTHORIZED;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
            }else{ 
                
                  /*$error_array =array();
                    if($this->post('category_id') == FALSE){ $msg = "Category Id is required";$error_array['category_id'] = $msg; }
                    if($this->post('sub_category_id') == FALSE){ $msg = "Sub Category Id is required";$error_array['sub_category_id'] = $msg; }


                    if(count($error_array) == 0)
                    { */ 
                        $offset = ($this->post('page_no') - 1) * $this->post('per_page');
                        $pagination = ['per_page' => $this->post('per_page'), 'offset' =>$offset];
                        $search_param =  $this->post('search_param');
                        $responseArray['video_post_list'] = $this->User_model->video_post_list($userId,$this->post('category_id'),$this->post('sub_category_id'),$pagination,$search_param);
                        $responseArray['status'] = STATUS_OK;
                        $responseArray['message'] = "Success";
                        echo json_encode($responseArray);exit;
                 //   }   
                        
                        $responseArray['status'] = STATUS_BAD_REQUEST;
                        $responseArray['message'] = $error_array;
                        echo json_encode($responseArray);exit;
                
                
            }
        }
        
    }
    public function current_affairs_post_list_post()
    {
        
        $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
          $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_UNAUTHORIZED;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
            }else{ 
                //
                  $error_array =array();
                    if($this->post('category_id') == FALSE){ $msg = "Category Id is required";$error_array['category_id'] = $msg; }
                    if($this->post('sub_category_id') == FALSE){ $msg = "Sub Category Id is required";$error_array['sub_category_id'] = $msg; }


                    if(count($error_array) == 0)
                    {   
                        //////////////
                        
                        $posts = array(); 
                        # get posts of user which are not reported, 
                        //$result = $this->User_model->posts($user_id);
                        $search_param =  $this->post('search_param');
                        $offset = ($this->post('page_no') - 1) * $this->post('per_page');
                        $pagination = ['per_page' => $this->post('per_page'), 'offset' =>$offset];
                        $result = $this->User_model->current_affairs_post_list($this->post('category_id'),$this->post('sub_category_id'),$pagination,$search_param); 
                        //print_r($result); die;
                        if(count($result)>0)
                        {
                            foreach($result as $res)
                            {
                               $a = array(); 
                               //$isliked = $this->Common_model->get_value('tb_post_likes',['user_id'=>$userId,'post_id'=>$res['current_affairs_id']],'status');
                               $iswishlisted = $this->Common_model->get_value('tb_whishlist',['user_id'=>$userId,'category_id' => $this->post('category_id'),'sub_category_id' => $this->post('sub_category_id'),'job_id'=>$res['current_affairs_id']],'status');
                                
                               $a['post_current_affairs_id'] = $res['current_affairs_id'];
                               $a['post_user_id'] = $res['user_id'];
                               $a['post_title'] = $res['title'];
                               $a['post_description'] = $res['description'];
                               $a['post_url'] = $res['url'];
                               $a['post_userfullname'] = $res['full_name'];
                               $a['post_location'] = $res['job_location'];
                               
                               $a['post_attachment'] = ($res['display_image'] == '')?'':$res['display_image'];
                               $a['post_user_image'] = ($res['user_image']=='')?'':$res['user_image'];
                               $a['current_affairs_image_path'] = CURRENT_AFFAIRS_IMAGE_PATH;
                               $a['user_images'] = USER_IMAGES;
                               $a['job_created_datetime'] = ($res['job_created_datetime']);
                               $a['is_wishlisted'] = ($iswishlisted == '')?"0":$iswishlisted;
                               //$a['is_liked'] = ($isliked == '')?0:$isliked;
                              // $a['total_likes'] = count($this->Common_model->get_data('tb_post_likes',['post_id' => $res['current_affairs_id'],'category_id' => $this->post('category_id'),'sub_category_id' => $this->post('sub_category_id'),'status' => 1],''));
                              
                               array_push($posts,$a);
                            }
                           
                        }
                        
                        $responseArray['status'] = STATUS_OK;
                        $responseArray['message'] = "Success";
                        $responseArray['posts'] = $posts;
                        echo json_encode($responseArray);exit;
                        ///////////////
                    }   
                        
                        $responseArray['status'] = STATUS_BAD_REQUEST;
                        $responseArray['message'] = $error_array;
                        echo json_encode($responseArray);exit;
             }
        }
        
    }  
     public function results_post_list_post()
    {
        
        $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
          $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_UNAUTHORIZED;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
            }else{ 
                
              //  if(count($error_array) == 0)
                   // {   
                        $offset = ($this->post('page_no') - 1) * $this->post('per_page');
                        $pagination = ['per_page' => $this->post('per_page'), 'offset' =>$offset];
                        $search_param =  $this->post('search_param');
                        $responseArray['results_post_list'] = $this->User_model->results_post_list($pagination,$search_param,$userId);                       
                        $responseArray['status'] = STATUS_OK;
                        $responseArray['message'] = "Success";
                        echo json_encode($responseArray);exit;
                   // }
                 }
        }
        
    }
    public function questionnaire_answer_submit_post()
    {
        $headers = $this->input->request_headers();
        $validate_token= validate_token($headers['Userid'],$headers['Token']);
        $userId = $headers['Userid'];
        if($validate_token == FALSE){
            $responseArray['status']=401;
            $responseArray['message'] = "Token mismatched or Invalid session";
            echo json_encode($responseArray);exit;
            
            
        }
        else{
            $user_status= $this->User_model->user_active_deactive($headers['Userid']);
            if($user_status == 2){
                $responseArray['status']=STATUS_UNAUTHORIZED;
                $responseArray['message']="Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
            }
            else{
                $error_array=array();
                if($this->post('category_id')==FALSE){
                    $msg='category_id is required';
                    $error_array['category_id']=$msg;
                    
                }
                if($this->post('sub_category_id')== FALSE){
                    $msg='sub-catgeory_id is required';
                    $error_array['sub_category_id']=$msg;
                    
                }
                if($this->post('post_id')==FALSE){
                    $msg = 'post_id is required';
                    $error_array['post_id']=$msg;
                }
                if(count($error_array)==0){
                    $post_id=$this->input->post('post_id');

                    $post_data = [
                    'post_id' => $this->post('post_id'),
                    'user_id' => $headers['Userid'],
                    'answer' => $this->post('answer'),
                    'category_id' => $this->post('category_id'),
                    'sub_category_id' => $this->post('sub_category_id'),
                   // 'created_datetime' => date('d-M-Y H:i:s'),
                    ];
                    
                    
                    $result=$this->db->insert('tb_answers',$post_data);
                    $responseArray['status']=STATUS_OK;
                    $responseArray['message']='Data inserted successfully';
                    echo json_encode($responseArray);exit;
                    
                }
                
                
            }
            $responseArray['status'] = STATUS_BAD_REQUEST;
                $responseArray['message'] = $error_array;
                echo json_encode($responseArray);exit;
        }
        
    }
    public function questionnaire_answers_list_post(){
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'],$headers['Token']);
        $user_id=$headers['Userid'];
        if($validate_token == FALSE){
            $responseArray['status']=401;
            $responseArray['message']= "Token invalid or inavalid session";
            echo json_encode($responseArray);exit;
        }
        else{
          $user_status = $this->User_model->user_active_deactive($headers['Userid']);
          if($user_status==2){
              $responseArray['status'] = STATUS_UNAUTHORIZED;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
          }
          else{
              $error_array =array();
                    if($this->post('category_id') == FALSE){ $msg = "Category Id is required";$error_array['category_id'] = $msg; }
                    if($this->post('sub_category_id') == FALSE){ $msg = "Sub Category Id is required";$error_array['sub_category_id'] = $msg; }
                    if($this->post('post_id') == FALSE){ $msg = "Post Id is required";$error_array['sub_category_id'] = $msg; }
                    $post_id=$this->post('post_id');
                    if(count($error_array)==0){
                         $offset = ($this->post('page_no') - 1) * $this->post('per_page');
                        $pagination = ['per_page' => $this->post('per_page'), 'offset' =>$offset];
                        $result = $this->User_model->questionnaire_answers_list($post_id); 
                        
                          $responseArray['status'] = STATUS_OK;
                        $responseArray['message'] = "Success";
                        $responseArray['postid']=$post_id;
                        $responseArray['answers'] = $result;
                        echo json_encode($responseArray);exit;
                        

                        
                    }
                    
          }
        }
        
        
    }
    
    
    
    public function questionnaire_post_list_post()
    {
        
        $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
          $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_UNAUTHORIZED;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
                
            }else{ 
                 $error_array =array();
                    if($this->post('category_id') == FALSE){ $msg = "Category Id is required";$error_array['category_id'] = $msg; }
                    if($this->post('sub_category_id') == FALSE){ $msg = "Sub Category Id is required";$error_array['sub_category_id'] = $msg; }


                    if(count($error_array) == 0)
                    {
                        
                        $posts = array(); $comment = array();
                        # get posts of user which are not reported, 
                        //$result = $this->User_model->posts($user_id);
                        $offset = ($this->post('page_no') - 1) * $this->post('per_page');
                        $pagination = ['per_page' => $this->post('per_page'), 'offset' =>$offset];
                        $search_param =  $this->post('search_param');

                        $result = $this->User_model->questionnaire_jobs_list($this->post('category_id'),$this->post('sub_category_id'),$pagination,$search_param); 
                        //print_r($result); die;
                        if(count($result)>0)
                        
                        {
                            foreach($result as $res)
                            {
                               $a = array(); 
                               $isliked = $this->Common_model->get_value('tb_post_likes',['user_id'=>$userId,'post_id'=>$res['questionnaire_id'],'category_id' => $this->post('category_id'),'sub_category_id' => $this->post('sub_category_id')],'status');
                               $iswishlisted = $this->Common_model->get_value('tb_whishlist',['user_id'=>$userId,'category_id' => $this->post('category_id'),'sub_category_id' => $this->post('sub_category_id'),'job_id'=>$res['questionnaire_id']],'status');
                              
                               $a['post_questionnaire_id'] = $res['questionnaire_id'];
                               $a['post_user_id'] = $res['user_id'];
                               $a['description'] = $res['description'];
                               $a['post_userfullname'] = $res['full_name'];
                               $a['title'] = $res['title'];
                               $a['url'] = $res['url'];
                               
                               $a['post_attachment'] = ($res['display_image'] == '')?'':$res['display_image'];
                               $a['post_user_image'] = ($res['user_image']=='')?'':$res['user_image'];
                               $a['questionnaire_image_path'] = QUESTIONNAIRE_IMAGE_PATH;
                               $a['user_images'] = USER_IMAGES;
                               $a['job_location']=$res['job_location'];
                               $a['job_created_datetime'] = ($res['job_created_datetime']);
                               $a['is_wishlisted'] = ($iswishlisted == '')?"0":$iswishlisted;
                                array_push($posts,$a);

                               }

                              
                            }
                             $responseArray['status'] = STATUS_OK;
                        $responseArray['message'] = "Success";
                        $responseArray['posts'] = $posts;
                       // $responseArray['count'] = count($result);
                        echo json_encode($responseArray);exit;
                            
                           
                        }
                        
                       
                       
                    }
                }
                $responseArray['status'] = STATUS_BAD_REQUEST;
                $responseArray['message'] = $error_array;
                echo json_encode($responseArray);exit;
        }
        
    
    
    //
    public function instant_jobs_list_post()
    {
        
        $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
          $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_UNAUTHORIZED;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
                
            }else{ 
                 $error_array =array();
                    if($this->post('category_id') == FALSE){ $msg = "Category Id is required";$error_array['category_id'] = $msg; }
                    if($this->post('sub_category_id') == FALSE){ $msg = "Sub Category Id is required";$error_array['sub_category_id'] = $msg; }


                    if(count($error_array) == 0)
                    {
                        $offset = ($this->post('page_no') - 1) * $this->post('per_page');
                        $pagination = ['per_page' => $this->post('per_page'), 'offset' =>$offset];
                        $responseArray['instant_jobs_post_list'] = $this->User_model->instant_jobs_list($this->post('category_id'),$this->post('sub_category_id'),$userId,$pagination);                       
                        $responseArray['instant_jobs_image_path'] = INSTANT_JOBS_IMAGE_PATH;
                        
                        // Decode display_image if it exists in the response
                        if (isset($responseArray['instant_jobs_post_list']) && is_array($responseArray['instant_jobs_post_list'])) {
                            foreach ($responseArray['instant_jobs_post_list'] as &$post) {
                                if (isset($post['display_image'])) {
                                    $post['display_image'] = ($post['display_image']);
                                }
                            }
                        }
                        
                        $responseArray['status'] = STATUS_OK;
                        $responseArray['message'] = "Success";
                        echo json_encode($responseArray);exit;
                        
                     }
                }
                $responseArray['status'] = STATUS_BAD_REQUEST;
                $responseArray['message'] = $error_array;
                echo json_encode($responseArray);exit;
        }
        
    }
    //
     public function add_books_post_post()
    {
        
        $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
          $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_UNAUTHORIZED;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
            }else{
                    
                    $error_array =array();
                    if($this->post('book_title') == FALSE){ $msg = "Book Title is required";$error_array['book_title'] = $msg; }
                    if($this->post('book_price') == FALSE){ $msg = "book_price is required";$error_array['book_price'] = $msg; }
                    if($this->post('description') == FALSE){ $msg = "description is required";$error_array['description'] = $msg; }
                    //if($this->post('language') == FALSE){ $msg = "Job URL is required";$error_array['language'] = $msg; }
                    //if($this->post('publisher') == FALSE){ $msg = "publisher is required";$error_array['publisher'] = $msg; }
                    //if($this->post('edition') == FALSE){ $msg = "edition is required";$error_array['edition'] = $msg; }
                    if($this->post('location') == FALSE){ $msg = "location is required";$error_array['Location'] = $msg; }
                    

                    if(count($error_array) == 0)
                    {  
                         define('COOLDOWN_PERIOD', 10); // For example, 10 seconds cooldown period
                $lastRequestTime = $this->Common_model->get_last_time_value('tb_books_post', array('user_id' => $userId), 'created_datetime');
                if($lastRequestTime!=null){
                $currentTimestamp = date('Y-m-d H:i:s');
                $rithik=($currentTimestamp - $lastRequestTime);
                // print_r($lastRequestTime);
                // print_r($currentTimestamp);
                // print_r($rithik);
                $lastRequestDateTime = new DateTime($lastRequestTime);
                $currentDateTime = new DateTime($currentTimestamp);
                
                // Calculate the difference
                $timeDifference = $currentDateTime->getTimestamp() - $lastRequestDateTime->getTimestamp();
                if ($timeDifference < COOLDOWN_PERIOD) {
                    // print_r('ifff');
                    $responseArray['status'] = STATUS_TOO_MANY_REQUESTS;
                    $responseArray['message'] = "Too many requests. Please try again later.";
                    echo json_encode($responseArray);exit;
                }} 
                        $post_data = [ 'user_id' => $headers['Userid'],
                                 'book_title'   => $this->post('book_title'), 
                                 'book_price'     => $this->post('book_price'),
                                 'description' => $this->post('description'),
                                 'location' => $this->post('location'),
                                 'category_id'=>4,
                                 'created_datetime' => date('Y-m-d H:i:s')
                                ];  
                         $lastInsertedId =  $this->Common_model->insert_data('tb_books_post', $post_data); 
                       
                        
                       if(!empty($_FILES['display_image']['name'])) {    
                            $this->load->library('upload');
                            $image = array();

                            $ImageCount = count($_FILES['display_image']['name']);
                        
                            // Load library and initialize upload configuration
                            $config['upload_path']   = './uploads/book_images/';
                            $config['allowed_types'] = '*';
                            $this->upload->initialize($config);
                        
                            for($i = 0; $i < $ImageCount; $i++) {
                                // Set upload file name with unique timestamp
                                $file_name = date('YmdHis').$i.'.'.pathinfo($_FILES['display_image']['name'][$i], PATHINFO_EXTENSION);
                        
                                $_FILES['file']['name']     = $file_name;
                                $_FILES['file']['type']     = $_FILES['display_image']['type'][$i];
                                $_FILES['file']['tmp_name'] = $_FILES['display_image']['tmp_name'][$i];
                                $_FILES['file']['error']    = $_FILES['display_image']['error'][$i];
                                $_FILES['file']['size']     = $_FILES['display_image']['size'][$i];
                        
                                if($this->upload->do_upload('file')) {
                                    $imageData = $this->upload->data();
                                    $image = $imageData['file_name'];
                                    $data = [
                                        'user_id'         => $headers['Userid'],
                                        'job_id'          => $lastInsertedId,
                                        'image_name'      => $image,
                                        'category_id'     => '4', 
                                        'created_datetime'=> date('Y-m-d H:i:s')
                                    ];
                        
                                    $this->Common_model->insert_data('tb_job_images', $data);
                        
                                    // Update first image as display image
                                    if ($i === 0) {
                                        $this->Common_model->update_data('tb_books_post', ['display_image' => $image], ['book_id' => $lastInsertedId]);
                                    }
                                } else {
                                    // Handle upload error if necessary
                                    $uploadError = $this->upload->display_errors();
                                    // Handle error according to your application logic
                                    // For example, log the error or display a user-friendly message
                                }
                            }
                        }  
                        	   
                        $responseArray['status'] = STATUS_OK;
                        $responseArray['message'] = "Post Added Successfully";
                        echo json_encode($responseArray);exit;
                    }   
                        
                        $responseArray['status'] = STATUS_BAD_REQUEST;
                        $responseArray['message'] = $error_array;
                        echo json_encode($responseArray);exit;
                    
            }
            
        }
    }
    public function book_list_post()
    {
        
        $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
          $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_UNAUTHORIZED;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
            }else{ 
                
              //  if(count($error_array) == 0)
                   // {   
                        $offset = ($this->post('page_no') - 1) * $this->post('per_page');
                        $pagination = ['per_page' => $this->post('per_page'), 'offset' =>$offset];
                        $search_param=$this->post('search_param');
                        $responseArray['Books_post_list'] = $this->User_model->book_post_list($pagination,$userId,$search_param);  
                        $responseArray['book_images_path'] = BOOK_IMAGES;
                        $responseArray['status'] = STATUS_OK;
                        $responseArray['message'] = "Success";
                        echo json_encode($responseArray);exit;
                   // }
                 }
        }
        
    }
    public function add_wishlist_post()
    {
        
        $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
          $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_UNAUTHORIZED;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
            }else{
                    
                    $error_array =array();
                    
                    // $sub_category_id = $this->Common_model->get_value('tb_sub_category', ['category_id'=>$this->post('category_id')], 'sub_category_id');
                     $sub_category_id = $this->db->get_where('tb_sub_category', ['category_id'=>$this->post('category_id')])->result();
                    
                    if(count($sub_category_id)!=0){
                        if($this->post('sub_category_id') == FALSE){ $msg = "Sub Category Id is required";$error_array['sub_category_id'] = $msg; }
                    }
                    if($this->post('job_id') == FALSE){ $msg = "job id is required";$error_array['job_id'] = $msg; }
                    if($this->post('category_id') == FALSE){ $msg = "Category Id is required";$error_array['category_id'] = $msg; }
                    //if($this->post('sub_category_id') == FALSE){ $msg = "Sub Category Id is required";$error_array['sub_category_id'] = $msg; }
                    //if($this->post('status') == FALSE){ $msg = "status is required";$error_array['status'] = $msg; }

                    if(count($error_array) == 0)
                    {   
                        if($this->post('status') == 1)
                            {
                                 $sub_category_id = $this->db->get_where('tb_sub_category', ['category_id'=>$this->post('category_id')])->result();
                    
                                if(count($sub_category_id)==0){
                                   $sub_category_id =  'NULL';
                                }else{
                                   $sub_category_id=$this->post('sub_category_id');
                                }
                                $post_data = [ 'user_id' => $headers['Userid'],
                                 'job_id' =>$this->post('job_id'),
                                 'category_id' => $this->post('category_id'),
                                 'sub_category_id' => $sub_category_id,
                                 'created_datetime'  => date('Y-m-d H:i:s')
                                ]; 
                                
                                $check_wishlist = $this->Common_model->get_value('tb_whishlist', ['user_id' => $headers['Userid'],'job_id' =>$this->post('job_id'),'category_id' => $this->post('category_id'),  'sub_category_id' => $this->post('sub_category_id')], 'wishlist_id');
                                
                                if($check_wishlist)
                                {
                                    $this->Common_model->update_data('tb_whishlist', ['status' => 1], ['wishlist_id' => $check_wishlist]);
                                    $responseArray['status'] = STATUS_OK;
                                    $responseArray['wishlist_status'] = 1;
                                    $responseArray['message'] = 'Added to wishlist';
                                    echo json_encode($responseArray);exit;
                                }
                                else
                                {
                                    $this->Common_model->insert_data('tb_whishlist', $post_data);
                                    
                                    $responseArray['status'] = STATUS_OK;
                                    $responseArray['wishlist_status'] = 1;
                                    $responseArray['message'] = 'Added to wishlist';
                                    echo json_encode($responseArray);exit;
                                }
                            }
                            else
                            {
                                $this->Common_model->update_data('tb_whishlist', ['status' => 0], ['job_id' => $this->post('job_id'), 'user_id' => $headers['Userid']]);
                                
                                $responseArray['status'] = STATUS_OK;
                                $responseArray['wishlist_status'] = 0;
                                $responseArray['message'] = 'Removed from wishlist';
                                echo json_encode($responseArray);exit;
                            }

                    }   
                        
                        $responseArray['status'] = STATUS_BAD_REQUEST;
                        $responseArray['message'] = $error_array;
                        echo json_encode($responseArray);exit;
                    
            }
            
        }
    }
   
    
    public function edit_profile_post()
    {
        
        $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
          $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_UNAUTHORIZED;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
            }else{
                    
                    $error_array =array();
                    if($this->post('full_name') == FALSE){ $msg = "full_name is required";$error_array['full_name'] = $msg; }
                    if($this->post('email_id') == FALSE){ $msg = "email id is required";$error_array['email_id'] = $msg; }
                    if($this->post('gender') == FALSE){ $msg = "gender is required";$error_array['gender'] = $msg; }
                    if($this->post('dob') == FALSE){ $msg = "dob is required";$error_array['dob'] = $msg; } //
                    //if($this->post('qualification_id') == FALSE){ $msg = "qualification_id is required";$error_array['qualification_id'] = $msg; }
                    if($this->post('city_id') == FALSE){ $msg = "city_id is required";$error_array['city_id'] = $msg; }
                    if($this->post('state_id') == FALSE){ $msg = "state_id is required";$error_array['state_id'] = $msg; }
                    
                    if(count($error_array) == 0)
                    {  
                    $emailExists = 0;
                   
                    if($this->post('email_id') != ''){
                        $emailExists = $this->User_model->is_emailExist($this->post('email_id'),$headers['Userid']);
                    }
                       if($emailExists == 1 )
                    {
                        
                        $responseArray['status'] = STATUS_BAD_REQUEST;
                        $responseArray['message'] = "This email is already registered with us.";
                        echo json_encode($responseArray);exit;
                    } else {
                       
                         $data = [ 'user_id' => $headers['Userid'],
                         'full_name' =>$this->post('full_name'),
                         'email_id' => $this->post('email_id'),
                         'gender' => $this->post('gender'),
                         'dob' => $this->post('dob'),
                         //'qualification_id' => $this->post('qualification_id'),
                         'city_id' => $this->post('city_id'),
                         'state_id' => $this->post('state_id'),
                       
                        ]; 
                         if(@$_FILES['user_image']['name']!='')
                        {
                            $config['file_name'] = date('YmdHis').'.'.get_file_extension($_FILES['user_image']['name']);
                            $uploadPath = './uploads/user_images/';
                            $config['upload_path'] = $uploadPath;
                            $config['allowed_types'] = 'jpg|png|jpeg';
                            $this->load->library('upload', $config);
                            $this->upload->initialize($config);
                           if ( ! $this->upload->do_upload('user_image'))
                            { $error_array['user_image'] = $this->upload->display_errors();}
                            $data['user_image'] = $config['file_name'];
                        }
                        else
                        {
                            $data['user_image'] = $this->Common_model->get_value('tb_user',['user_id' =>$headers['Userid']],'user_image');
                        }  
                         $user_post = $this->Common_model->update_data('tb_user', $data,['user_id' => $headers['Userid']]);
                          //print_r($this->db->last_query());die;
                    
                    $responseArray['status'] = STATUS_OK;
                    $responseArray['message'] = "Updated Successfully";
                    echo json_encode($responseArray);exit;
                    }
                       
                    }   
                        
                    $responseArray['status'] = STATUS_BAD_REQUEST;
                    $responseArray['message'] = $error_array;
                    echo json_encode($responseArray);exit;
                    
            }
            
        }
    }
    //like_post//
    public function user_like_story_post()
    {
        
        $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
          $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_UNAUTHORIZED;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
            }else{
                    
                    $error_array =array();
                    if($this->post('post_id') == FALSE){ $msg = "post_id is required";$error_array['post_id'] = $msg; }
                    if($this->post('category_id') == FALSE){ $msg = "category_id is required";$error_array['category_id'] = $msg; }
                    if($this->post('sub_category_id') == FALSE){ $msg = "sub_category_id is required";$error_array['sub_category_id'] = $msg; }

                    if(count($error_array) == 0)
                    {   
                        
                        $check_if_exists = $this->Common_model->get_value('tb_post_likes',['user_id' => $headers['Userid'],'post_id' =>$this->post('post_id')],'post_like_id'); 
                      
                      
                        if(empty($check_if_exists)) 
                        {
                           $post_data = [ 
                                'post_id' => $this->post('post_id'),
                                'user_id' => $headers['Userid'],
                                'category_id' =>$this->post('category_id'), 
                                'sub_category_id' =>$this->post('sub_category_id'),
                                'created_time' => date('Y-m-d H:i:s')
                                ];  
                            $post_hide = $this->Common_model->insert_data('tb_post_likes', $post_data);
                        }
                        else
                        { 
                            
                             $post_data = [
                                'status' => $this->post('like_status'),
                                'created_time' => date('Y-m-d H:i:s')
                                ]; 
                            $post_hide = $this->Common_model->update_data('tb_post_likes', $post_data,['user_id' => $headers['Userid'],'post_id' => $this->post('post_id')]);    
                        }   
                            $liked_person_name = getUserName($userId); 
                            $getPostOwnerDetails = getPostOwnerDetails($this->post('post_id'),$this->post('category_id'));
                            $post_owner_device_token = $getPostOwnerDetails['device_token'];
                            $post_owner_device_type = $getPostOwnerDetails['device_type'];
                             $params = [
                                'title'     => 'You have a new like' ,
                                'body'      => $liked_person_name. ' likes your post',
                                'post_id' => $this->post('post_id'),
                                'type' => 1,
                               
                            ]; 
                            
                              $notification = [
                                    'user_id' => $getPostOwnerDetails['user_id'],
                                    'title'     => 'You have a new like' ,
                                    'body'      => $liked_person_name. ' likes your post',
                                    'post_id' => $this->post('post_id'),
                                    'type' => 1,
                                    'category_id' =>$this->post('category_id'), 
                                    'sub_category_id' =>$this->post('sub_category_id'),
                                    'created_datetime' => date('Y-m-d H:i:s')
                                ];
                                if($getPostOwnerDetails['user_id'] != $headers['Userid']) {
                            $user_notifications = $this->Common_model->insert_data('tb_user_notifications', $notification);
                            //send notification//
                            $notify_responce =  sendNotification($post_owner_device_type,$post_owner_device_token, $params);
                                }else {
                                    $user_notifications = 1;
                                }
                                //print_r($user_notifications); die;
                            if($user_notifications){
                                $responseArray['status'] = STATUS_OK;
                                $responseArray['message'] = "Success";
                                echo json_encode($responseArray);exit; 
                            }else{
                                $responseArray['status'] = STATUS_BAD_REQUEST;
                                $responseArray['message'] = $error_array;
                                echo json_encode($responseArray);exit; 
                            }
                        
                    }//count
            
                }
        }
    }
     public function my_post_post()
    {
        
        $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
          $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_UNAUTHORIZED;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
            }else{ 
                
               
                    $offset = ($this->post('page_no') - 1) * $this->post('per_page');
                    $pagination = ['per_page' => $this->post('per_page'), 'offset' =>$offset];
                    //$responseArray['results_post_list'] = $this->User_model->my_post_list($userId,$pagination);  
                    //$responseArray['book_images_path'] = BOOK_IMAGES;
                    $data['govt_post'] = $this->User_model->govt_my_post($userId,$pagination);
                    $data['private_post'] = $this->User_model->private_my_post($userId,$pagination);
                    $data['institute_my_post'] = $this->User_model->institute_my_post($userId,$pagination);
                    $data['book_my_post'] = $this->User_model->book_my_post($userId,$pagination);
                    $data['video_my_post'] = $this->User_model->video_my_post($userId,$pagination);
                    $data['current_affairs_my_post'] = $this->User_model->current_affairs_my_post($userId,$pagination);
                    $data['results_my_post'] = $this->User_model->results_my_post($userId,$pagination);
                   // $data['questionnaire_my_post'] = $this->User_model->questionnaire_my_post($userId,$pagination);
                   $result = $this->User_model->questionnaire_mypost_list($userId, $pagination);
                    $posts = array(); // Initialize posts array outside the loop
                    if ($result != null) {
                        foreach ($result as $res) {  
                            $a = array(); 
                            $isliked = $this->Common_model->get_value('tb_post_likes', [
                                'user_id' => $userId,
                                'post_id' => $res['questionnaire_id'],
                                'category_id' => $res['category_id'],
                                'sub_category_id' => $res['sub_category_id']
                            ], 'status');
                            
                            $iswishlisted = $this->Common_model->get_value('tb_whishlist', [
                                'user_id' => $userId,
                                'category_id' => $res['category_id'],
                                'sub_category_id' => $res['sub_category_id'],
                                'job_id' => $res['questionnaire_id']
                            ], 'status');
                            
                            $a['post_questionnaire_id'] = $res['questionnaire_id'];
                            $a['post_user_id'] = $res['user_id'];
                            $a['post_category_id'] = $res['category_id'];
                            $a['post_sub_category_id'] = $res['sub_category_id'];
                            $a['title'] = $res['title'];
                            $a['description'] = $res['description'];
                            $a['url'] = $res['url'];
                            $a['post_userfullname'] = $res['full_name'];
                            $a['post_attachment'] = ($res['display_image'] == '') ? '' : $res['display_image'];
                            $a['post_user_image'] = ($res['user_image'] == '') ? '' : $res['user_image'];
                            $a['questionnaire_image_path'] = QUESTIONNAIRE_IMAGE_PATH;
                            $a['user_images'] = USER_IMAGES;
                            $a['job_created_datetime'] = $res['job_created_datetime'];
                            $a['job_location'] = $res['job_location'];
                            $a['is_wishlisted'] = ($iswishlisted == '') ? 0 : $iswishlisted;
                            $a['is_liked'] = ($isliked == '') ? 0 : $isliked;
                            $a['total_likes'] = count($this->Common_model->get_data('tb_post_likes', [
                                'post_id' => $res['questionnaire_id'],
                                'category_id' => $res['category_id'],
                                'sub_category_id' => $res['sub_category_id'],
                                'status' => 1
                            ], ''));
                            
                            $comments = $this->User_model->comments($res['questionnaire_id']);
                            $a['total_comments'] = count($comments);
                            $comment = array();
                            if ($a['total_comments'] > 0) {
                                foreach ($comments as $comm) {
                                    $c = array();
                                    $c['post_comment_id'] = $comm['post_comment_id'];
                                    $c['post_id'] = $comm['post_id'];
                                    $c['user_id'] = $comm['user_id'];
                                    $c['comment'] = $comm['comment'];
                                    $c['full_name'] = $comm['full_name'];
                                    $c['comment_user_image'] = ($comm['user_image'] == '') ? '' : $comm['user_image'];
                                    $c['comment_created_time'] = $comm['created_datetime'];
                                    array_push($comment, $c);
                                }
                            }
                            $a['comments'] = $comment;
                    
                            // Fetch images for the post
                            $this->db->select('image_id, image_name');
                            $this->db->from('tb_job_images');
                            $this->db->where('job_id', $res['questionnaire_id']);
                            $this->db->where('category_id', $res['category_id']);
                            $this->db->where('sub_category_id', $res['sub_category_id']);
                            $this->db->where('status', 1);
                            $res1 = $this->db->get();
                            $a['post_images'] = $res1->result_array();
                            
                            // Reset query builder for the next loop iteration
                            $this->db->reset_query();
                    
                            array_push($posts, $a);
                        }
                    }

                        $data['questionnaire_my_post'] = $posts;

                    
                    $data['instant_my_post'] = $this->User_model->instant_my_post($userId,$pagination);
                    
                    
                    $responseArray['status'] = STATUS_OK;
                    $responseArray['message'] = "Success";
                    $responseArray['my_post'] = $data;
                    $responseArray['government_job_images_path'] = GOVERNMENT_JOB_IMAGES_PATH;
                    $responseArray['private_job_images_path'] = PRIVATE_JOB_IMAGES_PATH;
                    $responseArray['institute_job_image_path'] = INSTITUTE_JOB_IMAGE_PATH;
                    $responseArray['current_affairs_image_path'] = CURRENT_AFFAIRS_IMAGE_PATH;
                    $responseArray['questionnaire_image_path'] = QUESTIONNAIRE_IMAGE_PATH;
                    $responseArray['instant_jobs_image_path'] = INSTANT_JOBS_IMAGE_PATH;
                    $responseArray['book_images'] = BOOK_IMAGES;
                    
                    
                    // echo json_encode($responseArray);exit;
                    echo json_encode($responseArray);exit;
                   
                }
        }
        
    }
    
    public function user_comment_story_post()
    {
        $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
          $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_UNAUTHORIZED;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
            }else{ 
                $error_array = array();      
                 if($this->post('post_id') == FALSE){ $msg = "post_id is required";$error_array['post_id'] = $msg; }
                 if($this->post('category_id') == FALSE){ $msg = "category_id is required";$error_array['category_id'] = $msg; }
                 if($this->post('sub_category_id') == FALSE){ $msg = "sub category_id is required";$error_array['sub_category_id'] = $msg; }
                if(count($error_array) == 0)
                {   
                    $post_data = [
                    'post_id' => $this->post('post_id'),
                    'user_id' => $headers['Userid'],
                    'comment' => $this->post('comment'),
                    'category_id' => $this->post('category_id'),
                    'sub_category_id' => $this->post('sub_category_id'),
                    'created_datetime' => date('Y-m-d H:i:s')
                    ];
                   $query_post_comments = $this->Common_model->insert_data('tb_post_comments', $post_data);
                   
                    $liked_person_name = getUserName($userId); 
                    $getPostOwnerDetails = getPostOwnerDetails($this->post('post_id'),$this->post('category_id'));
                     //print_r($getPostOwnerDetails); die;
                    $post_owner_device_token = $getPostOwnerDetails['device_token'];
                    $post_owner_device_type = $getPostOwnerDetails['device_type'];
                    if($userId != $getPostOwnerDetails['user_id']) 
                    {
                         $params = [
                            'title'     => 'You have a new comment' ,
                            'body'      => $liked_person_name. ' commented your post',
                            'post_id' => $this->post('post_id'),
                            'type' => 2,
                        ];
                       
                        $notification = [
                            'user_id' => $getPostOwnerDetails['user_id'],
                            'title'     => 'You have a new comment' ,
                            'body'      => $liked_person_name. ' commented your post',
                            'post_id' => $this->post('post_id'),
                            'type' => 2,
                            'category_id' =>$this->post('category_id'), 
                            'sub_category_id' =>$this->post('sub_category_id'),
                            'created_datetime' => date('Y-m-d H:i:s')
                            
                        ];
                       // print_r($notification); die;
                        $this->Common_model->insert_data('tb_user_notifications', $notification);
                        $notify_responce =  sendNotification($post_owner_device_type,$post_owner_device_token, $params);
                            
                    
                   }
                        $responseArray['status'] = STATUS_OK;
                        $responseArray['message'] = "Success";
                        echo json_encode($responseArray);exit; 
                
                    
                }
                $responseArray['status'] = STATUS_BAD_REQUEST;
                $responseArray['message'] = $error_array;
                echo json_encode($responseArray);exit;
            }
        }
        
    }
    //post_comments
     public function post_comments_post()
    {
        $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
          $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_UNAUTHORIZED;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
            }else{ 
                $error_array = array();      
                 if($this->post('post_id') == FALSE){ $msg = "post_id is required";$error_array['post_id'] = $msg; }
                 if($this->post('category_id') == FALSE){ $msg = "category_id is required";$error_array['category_id'] = $msg; }
                 if($this->post('sub_category_id') == FALSE){ $msg = "sub_category_id is required";$error_array['sub_category_id'] = $msg; }
                if(count($error_array) == 0)
                {   
                    $comment = array();
                    $comments = $this->User_model->comments($this->post('post_id'));
                   // print_r($comments); die;
                    if(count($comments) > 0)
                    {
                        foreach($comments as $comm)
                        {
                           // echo $comm['post_comment_id']; die;
                           $c = array();
                           $c['post_comment_id'] = $comm['post_comment_id'];
                           $c['post_id'] = $comm['post_id'];
                           $c['user_id'] = $comm['user_id'];
                           $c['comment'] = $comm['comment'];
                           $c['full_name'] = $comm['full_name'];
                           $c['comment_user_image'] = ($comm['user_image']=='')?'':$comm['user_image'];
                           $c['comment_created_time'] = $comm['created_datetime'];
                           array_push($comment,$c);
                        }
                    }
                    $responseArray['status'] = STATUS_OK;
                    $responseArray['message'] = "Success";
                    $responseArray['post_comments'] = $comment;
                    echo json_encode($responseArray);exit;
               }
                $responseArray['status'] = STATUS_BAD_REQUEST;
                $responseArray['message'] = $error_array;
                echo json_encode($responseArray);exit;
            }
        }
        
    }
    //
    
    public function user_delete_story_post()
    {
        $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
          $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_UNAUTHORIZED;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
            }else{ 
                $error_array = array();      
                 if($this->post('post_id') == FALSE){ $msg = "post_id is required";$error_array['post_id'] = $msg; }
                 if($this->post('category_id') == FALSE){ $msg = "category_id is required";$error_array['category_id'] = $msg; }
                 if($this->post('sub_category_id') == FALSE){ $msg = "sub_category_id is required";$error_array['sub_category_id'] = $msg; }
                if(count($error_array) == 0)
                {   
                   
                  /* if($post_user_id == $userId)
                    {
                        $post_data = $this->Common_model->update_data('posts',['status' =>2], ['post_id' => $this->post('post_id')]);
                        $responseArray['status'] = STATUS_OK;
                        $responseArray['message'] = "Success";
                        echo json_encode($responseArray);exit;
                    
                    }
                    else
                    {
                        $responseArray['status'] = STATUS_BAD_REQUEST;
                        $responseArray['message'] = 'You are not owner of this post';
                        echo json_encode($responseArray);exit;
                    }*/
               }
                $responseArray['status'] = STATUS_BAD_REQUEST;
                $responseArray['message'] = $error_array;
                echo json_encode($responseArray);exit;
            }
        }
        
    }
    
    //user_notifications
    public function user_notifications_get()
    {
        $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
          $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_UNAUTHORIZED;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
            }else{
                   $update_notifications = $this->Common_model->update_data('tb_user_notifications',['isSeen' =>1],['user_id'=>$userId,'isSeen' =>0]);
                    $user_notifications =  $this->User_model->get_user_notifications($userId);                       
                    #print_r($user_notifications); die;
                    $notifications = array();
                     if(count($user_notifications)>0)
                        {
                            foreach($user_notifications as $res)
                            {
                               $a = array(); 
                                  $a['notify_id'] = $res['notify_id'];
                                  $a['user_id'] = $res['user_id'];
                                  $a['type'] = $res['type'];
                                  $a['title'] = $res['title'];
                                  $a['body'] = $res['body'];
                                  $a['isSeen'] = $res['isSeen'];
                                  $a['isDeleted'] = $res['isDeleted'];
                                  $a['category_id'] = $res['category_id'];
                                  $a['category_name'] = $res['category_name'];
                                  $a['sub_category_id'] = $res['sub_category_id'];
                                  $a['sub_category_name'] = $res['sub_category_name'];
                                  $a['created_datetime'] = time_elapsed_string($res['created_datetime']);
                                if($res['category_id'] == '1'){
                                  $data1 = $this->Common_model->get_data('tb_government_jobs',['govt_job_id' => $res['post_id']],'govt_job_id,job_title');
                                  //echo $this->db->last_query(); //die;
                                  $a['post_id']   = $data1[0]['govt_job_id'];
                                  $a['job_title'] = $data1[0]['job_title'];
                                  
                                }else if($res['category_id'] == '2'){
                                  $data2 = $this->Common_model->get_data('tb_private_jobs',['private_job_id' => $res['post_id']],'private_job_id,name,job_title');
                               // echo $this->db->last_query(); //die;
                                  $a['post_id']   = $data2[0]['private_job_id'];
                                  $a['name']      = $data2[0]['name'];
                                  $a['job_title'] = $data2[0]['job_title'];
                                  
                                }else if($res['category_id'] == '3'){
                                  $data2 = $this->Common_model->get_data('tb_institute',['institute_id' => $res['post_id']],'institute_id,institute_name');
                                // echo $this->db->last_query(); die;
                                  $a['post_id']   = $data2[0]['institute_id'];
                                  $a['institute_name']      = $data2[0]['institute_name'];

                                }else if($res['category_id'] == '4'){
                                  $data2 = $this->Common_model->get_data('tb_books_post',['book_id' => $res['post_id']],'book_id,book_title');
                                  //echo $this->db->last_query(); die;
                                  $a['post_id']   = $data2[0]['book_id'];
                                  $a['book_title']      = $data2[0]['book_title'];

                                } else if($res['category_id'] == '5'){
                                  $data2 = $this->Common_model->get_data('tb_videos',['video_id' => $res['post_id']],'video_id,tutorial_name');
                                  $a['post_id']   = $data2[0]['video_id'];
                                  $a['tutorial_name']      = $data2[0]['tutorial_name'];

                                } else if($res['category_id'] == '6'){
                                  $data2 = $this->Common_model->get_data('tb_current_affairs',['current_affairs_id' => $res['post_id']],'current_affairs_id,title');
                                 //echo $this->db->last_query();// die;
                                  $a['post_id']   = $data2[0]['current_affairs_id'];
                                  $a['title']      = $data2[0]['title'];

                                } else if($res['category_id'] == '7'){
                                  $data2 = $this->Common_model->get_data('tb_results',['results_id' => $res['post_id']],'results_id,exam_name');
                                 // echo $this->db->last_query(); die;
                                  $a['post_id']   = $data2[0]['results_id'];
                                  $a['exam_name']      = $data2[0]['exam_name'];

                                }else if($res['category_id'] == '8'){
                                 //echo $this->db->last_query(); die;
                                  $data2 = $this->Common_model->get_data('tb_questionnaire',['questionnaire_id' => $res['post_id']],'questionnaire_id,description');
                                  $a['post_id']   = $data2[0]['questionnaire_id'];
                                  $a['description'] = $data2[0]['description'];
                                  
                                }else if($res['category_id'] == '9'){
                                  $data2 = $this->Common_model->get_data('tb_instant_jobs',['instant_job_id' => $res['post_id']],'instant_job_id,display_image');
                                  //echo $this->db->last_query(); die;
                                  $a['post_id']   = $data2[0]['instant_job_id'];
                                  $a['display_image'] = $data2[0]['display_image'];
                                  $a['instant_jobs_image_path'] = INSTANT_JOBS_IMAGE_PATH;
                                }
                                array_push($notifications,$a);
                            }
                           
                        }
                        
                        $responseArray['status'] = STATUS_OK;
                        $responseArray['notification_list'] = $notifications;
                        $responseArray['message'] = "Success";
                        echo json_encode($responseArray);exit;
            }
        }
        
    }
    
    ////
    public function user_feedback_post()
    {
        $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
          $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_UNAUTHORIZED;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
            }else{ 
                
                $post_data = [
                        'user_id' => $userId, 
                        'rating' => $this->post('rating'), 
                        'description' => $this->post('description'), 
                        'feedback_data' => $this->post('feedback_data'),
                        'created_datetime' => date('Y-m-d H:i:s'),
                        'modified_datetime' => date('Y-m-d H:i:s')
                        ];
                        
                 $check_if_exists = $this->Common_model->get_value('tb_user_feedback',['user_id' => $userId],'id'); 
                    if(empty($check_if_exists)) 
                    { 
                        $last_insertedId = $this->Common_model->insert_data('tb_user_feedback', $post_data);
                        $responseArray['data'] = $this->User_model->user_feedback_details($userId);
                        $responseArray['status'] = STATUS_OK;
                        $responseArray['message'] = "Feedback added successfully";
                        echo json_encode($responseArray);exit;
                    }else {
                        $this->Common_model->update_data('tb_user_feedback', $post_data, ['user_id' => $userId]);
                        $responseArray['feedback_data'] = $this->User_model->user_feedback_details($userId);
                        $responseArray['status'] = STATUS_OK;
                        $responseArray['message'] = "Feedback updated successfully";
                        echo json_encode($responseArray);exit;
                    }       
                        
               
                    $responseArray['status'] = STATUS_BAD_REQUEST;
                    $responseArray['message'] = $error_array;
                    echo json_encode($responseArray);exit;
               
                
            }
        }
        
    }
    public function contact_us_list_post()
    {
        $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
          $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_UNAUTHORIZED;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
            }else{ 
                
                $post_data = [
                        'user_id' => $userId, 
                        'subject' => $this->post('subject'), 
                        'message' => $this->post('message'), 
                        'created_datetime' => date('Y-m-d H:i:s')
                        ];
                        
                 $check_if_exists = $this->Common_model->get_value('tb_user_feedback',['user_id' => $userId],'id'); 
                // if(empty($check_if_exists)) 
                // { 
                    $last_insertedId = $this->Common_model->insert_data('contact_us', $post_data);
                    $responseArray['data'] = $this->User_model->contact_us($userId);
                    $responseArray['status'] = STATUS_OK;
                    $responseArray['message'] = "Thank You For Contacting Us";
                    echo json_encode($responseArray);exit;
                
            }
        }
        
    }
    
    ///////////////////
    public function user_report_post_post()
    {
        $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
          $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_UNAUTHORIZED;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
            }else{ 
                
                    $data = ['post_id' => $this->post('post_id'), 'user_id' => $userId, 'keyword' => $this->post('keyword'),'comment' => $this->post('comment'),'category_id' => $this->post('category_id'),'sub_category_id' => $this->post('sub_category_id'),'created_datetime'=>date('Y-m-d H:i:s')];
                    //print_r($data); die;
                    $check_if_exists = $this->Common_model->get_value('tb_reported_posts',['user_id' => $userId,'post_id' => $this->post('post_id'),'category_id' => $this->post('category_id'),'sub_category_id' => $this->post('sub_category_id')],'report_id'); 
                    if(($check_if_exists)) 
                    { 
                        $responseArray['status'] = STATUS_CONFLICT;
                        $responseArray['message'] = "Already reported";
                        echo json_encode($responseArray);exit;
                    } else {
                        
                        
                        $last_insertedId =  $this->Common_model->insert_data('tb_reported_posts', $data);
                       
                        if($last_insertedId){
                            $responseArray['status'] = STATUS_OK;
                            $responseArray['message'] = "Succesfully reported";
                            echo json_encode($responseArray);exit;
                        }else {
                            $responseArray['status'] = STATUS_BAD_REQUEST;
                            $responseArray['message'] = $error_array;
                            echo json_encode($responseArray);exit;
                        }
                        
                    }
            }
        }
        
    }
    
     public function user_unlike_story_post()
    {
        $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
          $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_UNAUTHORIZED;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
            }else{
                 $post_id =  $this->input->post('post_id');
                $post_data = [ 'status' =>'0'];
                $this->Common_model->update_data('tb_post_likes', $post_data, ['user_id' => $userId,'post_id'=>$post_id]); 
               
                //$responseArray['feedback_data'] = $this->User_model->user_feedback_details($userId);
                $responseArray['status'] = STATUS_OK;
                $responseArray['message'] = "Unlike post successfully";
                echo json_encode($responseArray);exit;
            }
        }
        
    }

     public function user_edit_government_post_post()
    {
        $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
            $error_array =array();
            if($this->post('category_id') == FALSE){ $msg = "Category Id is required";$error_array['category_id'] = $msg; }
            if($this->post('sub_category_id') == FALSE){ $msg = "Sub Category Id is required";$error_array['sub_category_id'] = $msg; }
            if($this->post('job_title') == FALSE){ $msg = "Job Title is required";$error_array['job_title'] = $msg; }
            // if($this->post('no_of_vacancies') == FALSE){ $msg = "Vacancies is required";$error_array['no_of_vacancies'] = $msg; }
            // if($this->post('qualification_ids') == FALSE){ $msg = "Qualification is required";$error_array['qualification_ids'] = $msg; }
            if($this->post('job_url') == FALSE){ $msg = "Job URL is required";$error_array['job_url'] = $msg; }

            if(count($error_array) == 0)
            {   
                $govt_job_id = $this->post('govt_job_id');
                
                $post_data = [ 'user_id' => $headers['Userid'],
                               'job_title'   => $this->post('job_title'), 
                               'no_of_vacancies'     => $this->post('no_of_vacancies'),
                               'qualification_ids' => $this->post('qualification_ids'),
                               'job_url'     => $this->post('job_url'),
                               'job_description'     => $this->post('job_description'),
                               'category_id'     => $this->post('category_id'),
                               'sub_category_id'     => $this->post('sub_category_id'),
                               'created_datetime' => date('Y-m-d H:i:s'),
                               'modified_time' => date('Y-m-d H:i:s')
                                ]; 
                    
                $this->Common_model->update_data('tb_government_jobs', $post_data, ['govt_job_id' => $govt_job_id]);
              
                $qualification_ids = $this->post('qualification_ids');
                    $qualification_idsArray = explode(',',$qualification_ids);
					   foreach($qualification_idsArray as $value)
					   {
					       $Qdata = [ 'govt_job_id'     => $govt_job_id, 'qualification_id' => $value]; 
					      
					     $check_if_exists = $this->Common_model->get_value('tb_government_job_qualification',['govt_job_id' =>$govt_job_id],'gjq_id'); 
    					    if(empty($check_if_exists)) 
                            { 
                                $insertQualification = $this->Common_model->insert_data('tb_government_job_qualification', $Qdata); 
                            }else{
                                
                                 $this->Common_model->update_data('tb_government_job_qualification', ['qualification_id' => $value], ['govt_job_id' => $govt_job_id]);
                            }
					  
					   } 
					   
				
    			 if(@$_FILES['job_image']['name'])
                {
                    $this->load->library('upload');
                    $image = array();
                    $ImageCount = count(@$_FILES['job_image']['name']);
                   
                    for($i = 0; $i < $ImageCount; $i++)
                    {
                        $_FILES['file']['name']       = date('YmdHis').$i.'.'.get_file_extension($_FILES['job_image']['name'][$i]);
                        $_FILES['file']['type']       = $_FILES['job_image']['type'][$i];
                        $_FILES['file']['tmp_name']   = $_FILES['job_image']['tmp_name'][$i];
                        $_FILES['file']['error']      = $_FILES['job_image']['error'][$i];
                        $_FILES['file']['size']       = $_FILES['job_image']['size'][$i];
            
                        $uploadPath = './uploads/government_jobs/';
                        $config['upload_path'] = $uploadPath;
                        $config['allowed_types'] = 'jpg|jpeg|png|gif';
            
                        $this->load->library('upload', $config);
                        $this->upload->initialize($config);
            
                        if($this->upload->do_upload('file')){
                            
                            $imageData = $this->upload->data();
                            $image = $imageData['file_name'];
                            
                            $images = ['user_id' => $headers['Userid'],'job_id' => $govt_job_id,'image_name' => $image,'category_id' => $this->post('category_id'), 'sub_category_id' => $this->post('sub_category_id'),'created_datetime' => date('Y-m-d H:i:s')];
                            $this->Common_model->insert_data('tb_job_images', $images);
                            
                            /* updating first image as display image*/
                            $this->Common_model->update_data('tb_government_jobs', ['display_image' => $image], ['govt_job_id' => $govt_job_id]);
                        }
                    }
                }
                 $responseArray['status'] = STATUS_OK;
                 $responseArray['message'] = "Post Updated Successfully";
                 echo json_encode($responseArray);exit;
                }   
                        
                $responseArray['status'] = STATUS_BAD_REQUEST;
                $responseArray['message'] = $error_array;
                echo json_encode($responseArray);exit;
        }
        
    }

     public function user_edit_private_post_post()
    {
        $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
            $error_array =array();
                    if($this->post('category_id') == FALSE){ $msg = "Category Id is required";$error_array['category_id'] = $msg; }
                    if($this->post('sub_category_id') == FALSE){ $msg = "Sub Category Id is required";$error_array['sub_category_id'] = $msg; }
                    // if($this->post('name') == FALSE){ $msg = "Name is required";$error_array['name'] = $msg; }
                    // if($this->post('mobile') == FALSE){ $msg = "Mobile is required";$error_array['mobile'] = $msg; }
                    if($this->post('job_title') == FALSE){ $msg = "Job Title is required";$error_array['job_title'] = $msg; } 
                    if($this->post('job_description') == FALSE){ $msg = "Job description is required";$error_array['job_description'] = $msg; }
                    //if($this->post('no_of_vacancies') == FALSE){ $msg = "Vacancies is required";$error_array['no_of_vacancies'] = $msg; }
                    if($this->post('qualification_ids') == FALSE){ $msg = "Qualification is required";$error_array['qualification_ids'] = $msg; }
                    if($this->post('job_type') == FALSE){ $msg = "Job type is required";$error_array['job_type'] = $msg; }
                    if($this->post('job_location') == FALSE){ $msg = "Job location is required";$error_array['job_location'] = $msg; }

                    if(count($error_array) == 0)
                    {   
                        $private_job_id =  $this->post('private_job_id');
                        $post_data = [ 'user_id' => $headers['Userid'],
                                 //'name' =>$this->input->post('name'),
                                 //'phone_number' => $this->input->post('mobile'),
                                 'job_title'   => $this->post('job_title'),
                                 'job_description' => $this->post('job_description'),
                                 'no_of_vacancies'     => $this->post('no_of_vacancies'),
                                 'qualification_ids' => $this->post('qualification_ids'),
                                 'job_type'     => $this->post('job_type'),
                                 'job_location' => $this->post('job_location'),
                                 'category_id'     => $this->post('category_id'),
                                 'sub_category_id'     => $this->post('sub_category_id'),
                                 'created_datetime' => date('Y-m-d H:i:s'),
                                 'modified_time' => date('Y-m-d H:i:s')
                                ];  
                                //print_r($post_data); die; 
                    
                $this->Common_model->update_data('tb_private_jobs', $post_data, ['private_job_id' => $private_job_id]);
              
                $qualification_ids = $this->post('qualification_ids');
                    $qualification_idsArray = explode(',',$qualification_ids);
					   foreach($qualification_idsArray as $value)
					   {
					       $Qdata = [ 'private_job_id'     => $private_job_id, 'qualification_id' => $value]; 
					      
					     $check_if_exists = $this->Common_model->get_value('tb_private_job_qualification',['private_job_id' =>$private_job_id],'pjq_id'); 
    					    if(empty($check_if_exists)) 
                            { 
                                $insertQualification = $this->Common_model->insert_data('tb_private_job_qualification', $Qdata); 
                            }else{
                                
                                 $this->Common_model->update_data('tb_private_job_qualification', ['qualification_id' => $value], ['private_job_id' => $private_job_id]);
                            }
					  
					   } 
					   
				
    			 if(@$_FILES['job_image']['name'])
                {
                    $this->load->library('upload');
                    $image = array();
                    $ImageCount = count(@$_FILES['job_image']['name']);
                   
                    for($i = 0; $i < $ImageCount; $i++)
                    {
                        $_FILES['file']['name']       = date('YmdHis').$i.'.'.get_file_extension($_FILES['job_image']['name'][$i]);
                        $_FILES['file']['type']       = $_FILES['job_image']['type'][$i];
                        $_FILES['file']['tmp_name']   = $_FILES['job_image']['tmp_name'][$i];
                        $_FILES['file']['error']      = $_FILES['job_image']['error'][$i];
                        $_FILES['file']['size']       = $_FILES['job_image']['size'][$i];
            
                        $uploadPath = './uploads/private_jobs/';
                        $config['upload_path'] = $uploadPath;
                        $config['allowed_types'] = 'jpg|jpeg|png|gif';
            
                        $this->load->library('upload', $config);
                        $this->upload->initialize($config);
            
                        if($this->upload->do_upload('file')){
                            
                            $imageData = $this->upload->data();
                            $image = $imageData['file_name'];
                            
                            $images = ['user_id' => $headers['Userid'],'job_id' => $private_job_id,'image_name' => $image,'category_id' => $this->post('category_id'), 'sub_category_id' => $this->post('sub_category_id'),'created_datetime' => date('Y-m-d H:i:s')];
                            $this->Common_model->insert_data('tb_job_images', $images);
                            
                            /* updating first image as display image*/
                            $this->Common_model->update_data('tb_private_jobs', ['display_image' => $image], ['private_job_id' => $private_job_id]);
                        }
                    }
                }
                 $responseArray['status'] = STATUS_OK;
                 $responseArray['message'] = "Post Updated Successfully";
                 echo json_encode($responseArray);exit;
                }   
                        
                $responseArray['status'] = STATUS_BAD_REQUEST;
                $responseArray['message'] = $error_array;
                echo json_encode($responseArray);exit;
        }
        
    }
    
    //  public function user_edit_book_post()
    //     {
    //         $headers = $this->input->request_headers();     
    //         $validate_token = validate_token($headers['Userid'], $headers['Token']);
       
    //         $userId = $headers['Userid'];
    //         if($validate_token == FALSE)
    //         {
    //             $responseArray['status'] = 401;
    //     	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    //     	    echo json_encode($responseArray);exit;
    //         }
    //         else
    //         {  
    //             $error_array =array();
    //             if($this->post('book_title') == FALSE){ $msg = "Book Title is required";$error_array['book_title'] = $msg; }
    //             if($this->post('book_price') == FALSE){ $msg = "book_price is required";$error_array['book_price'] = $msg; }
    //             if($this->post('description') == FALSE){ $msg = "description is required";$error_array['description'] = $msg; }
    //             //if($this->post('language') == FALSE){ $msg = "Job URL is required";$error_array['language'] = $msg; }
    //             //if($this->post('publisher') == FALSE){ $msg = "publisher is required";$error_array['publisher'] = $msg; }
    //             if($this->post('location') == FALSE){ $msg = "location is required";$error_array['location'] = $msg; }
    
    //                 if(count($error_array) == 0)
    //                 {   
    //                     $book_id =  $this->post('book_id');
    //                     $category_id = $this->post('category_id');
    //                     $post_data = [ 'user_id' => $headers['Userid'],
    //                                  'book_title'   => $this->post('book_title'), 
    //                                  'book_price'     => $this->post('book_price'),
    //                                  'description' => $this->post('description'),
    //                                  //'language'     => $this->input->post('language'),
    //                                  //'publisher'     => $this->input->post('publisher'),
    //                                  //'edition'     => $this->input->post('edition'),
    //                                  'location'     => $this->post('location'),
    //                                  'created_datetime' => date('Y-m-d H:i:s'),
    //                                  'modified_time' => date('Y-m-d H:i:s')
    //                                 ];  

    //              if(isset($_FILES['display_image']['name']) && !empty($_FILES['display_image']['name'])) {

    //             //   $this->Common_model->delete_record('tb_job_images', ['job_id' => $book_id,'category_id'=>$category_id]);  
                        
    //                 $this->load->library('upload');
    //                 $image = array();
    //                 $ImageCount = count(@$_FILES['display_image']['name']);

    //                 for($i = 0; $i < $ImageCount; $i++)
    //                 {
    //                     $_FILES['file']['name']       = date('YmdHis').$i.'.'.get_file_extension($_FILES['display_image']['name'][$i]);
    //                     $_FILES['file']['type']       = $_FILES['display_image']['type'][$i];
    //                     $_FILES['file']['tmp_name']   = $_FILES['display_image']['tmp_name'][$i];
    //                     $_FILES['file']['error']      = $_FILES['display_image']['error'][$i];
    //                     $_FILES['file']['size']       = $_FILES['display_image']['size'][$i];
            
    //                     $uploadPath = './uploads/book_images/';
    //                     $config['upload_path'] = $uploadPath;
    //                     $config['allowed_types'] = 'jpg|jpeg|png|gif';
            
    //                     $this->load->library('upload', $config);
    //                     $this->upload->initialize($config);
                        
                        
            
    //                     if($this->upload->do_upload('file')){
                            
    //                         $imageData = $this->upload->data();
    //                         $image = $imageData['file_name'];
                            
    //                         $images = ['user_id' => $headers['Userid'],'job_id' => $book_id,'image_name' => $image,'category_id' => $this->post('category_id'),'created_datetime' => date('Y-m-d H:i:s')];
    //                         $this->Common_model->insert_data('tb_job_images', $images);
                            
    //                         /* updating first image as display image*/
    //                         $this->Common_model->update_data('tb_books_post', ['display_image' => $image], ['book_id' => $book_id]);
    //                         log_message('error', 'Book ID: '.$book_id);
    //                         log_message('error', 'Update Query: '.$this->db->last_query());
    //                         log_message('error', 'DB Error: '.json_encode($this->db->error()));

    //                     }
    //                 }
    //             }else{
    //                 $responseArray['status'] = 400;
    //                 $responseArray['message'] = "Display image feild is required";
    //                 echo json_encode($responseArray);exit;
    //             }
                
    //             $this->Common_model->update_data('tb_books_post', $post_data, ['book_id' => $book_id]);

    //             $responseArray['status']  = STATUS_OK;
    //             $responseArray['message'] = "Post Updated Successfully";
    //             echo json_encode($responseArray);exit;

    //             }   
                            
    //                 $responseArray['status'] = STATUS_BAD_REQUEST;
    //                 $responseArray['message'] = $error_array;
    //                 echo json_encode($responseArray);exit;
    //         }
            
    //     }
        
        public function user_edit_book_post()
        {
            $headers = $this->input->request_headers();     
            $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
            $userId = $headers['Userid'];
            if($validate_token == FALSE)
            {
                $responseArray['status'] = 401;
                $responseArray['message'] = "Invalid Session or Token Mismatched";
                echo json_encode($responseArray);exit;
            }
            else
            {  
                $error_array = array();
                if($this->post('book_title') == FALSE){ $msg = "Book Title is required";$error_array['book_title'] = $msg; }
                if($this->post('book_price') == FALSE){ $msg = "book_price is required";$error_array['book_price'] = $msg; }
                if($this->post('description') == FALSE){ $msg = "description is required";$error_array['description'] = $msg; }
                if($this->post('location') == FALSE){ $msg = "location is required";$error_array['location'] = $msg; }
        
                if(count($error_array) == 0)
                {   
                    $book_id =  $this->post('book_id');
                    $category_id = $this->post('category_id');
                    $post_data = [ 
                        'user_id' => $headers['Userid'],
                        'book_title' => $this->post('book_title'), 
                        'book_price' => $this->post('book_price'),
                        'description' => $this->post('description'),
                        'location' => $this->post('location'),
                        'modified_time' => date('Y-m-d H:i:s')
                    ];  
        
                    // ✅ Image upload only if provided
                    if(isset($_FILES['display_image']['name']) && !empty($_FILES['display_image']['name'][0])) 
                    {
                        $this->load->library('upload');
                        $ImageCount = count($_FILES['display_image']['name']);
        
                        for($i = 0; $i < $ImageCount; $i++)
                        {
                            $_FILES['file']['name']     = date('YmdHis').$i.'.'.get_file_extension($_FILES['display_image']['name'][$i]);
                            $_FILES['file']['type']     = $_FILES['display_image']['type'][$i];
                            $_FILES['file']['tmp_name'] = $_FILES['display_image']['tmp_name'][$i];
                            $_FILES['file']['error']    = $_FILES['display_image']['error'][$i];
                            $_FILES['file']['size']     = $_FILES['display_image']['size'][$i];
        
                            $uploadPath = './uploads/book_images/';
                            $config['upload_path'] = $uploadPath;
                            $config['allowed_types'] = 'jpg|jpeg|png|gif';
        
                            $this->upload->initialize($config);
        
                            if($this->upload->do_upload('file'))
                            {
                                $imageData = $this->upload->data();
                                $image = $imageData['file_name'];
        
                                $images = [
                                    'user_id' => $headers['Userid'],
                                    'job_id' => $book_id,
                                    'image_name' => $image,
                                    'category_id' => $category_id,
                                    'created_datetime' => date('Y-m-d H:i:s')
                                ];
        
                                $this->Common_model->insert_data('tb_job_images', $images);
        
                                // update display image only for first upload
                                if($i == 0){
                                    $this->Common_model->update_data('tb_books_post', ['display_image' => $image], ['book_id' => $book_id]);
                                }
        
                                // log_message('error', 'Book ID: '.$book_id);
                                // log_message('error', 'Update Query: '.$this->db->last_query());
                                // log_message('error', 'DB Error: '.json_encode($this->db->error()));
                            }
                        }
                    }
        
                    // ✅ Always update the main post data (even if no image uploaded)
                    $this->Common_model->update_data('tb_books_post', $post_data, ['book_id' => $book_id]);
        
                    $responseArray['status']  = STATUS_OK;
                    $responseArray['message'] = "Post Updated Successfully";
                    echo json_encode($responseArray);exit;
                }   
                                
                $responseArray['status'] = STATUS_BAD_REQUEST;
                $responseArray['message'] = $error_array;
                echo json_encode($responseArray);exit;
            }
        }


     public function user_edit_questionnaire_post()
        {
            $headers = $this->input->request_headers();     
            $validate_token = validate_token($headers['Userid'], $headers['Token']);
       
            $userId = $headers['Userid'];
            if($validate_token == FALSE)
            {
                $responseArray['status'] = 401;
        	    $responseArray['message'] = "Invalid Session or Token Mismatched";
        	    echo json_encode($responseArray);exit;
            }
            else
            {  
                $error_array =array();
               if($this->post('title') == FALSE){ $msg = "Title is required";$error_array['title'] = $msg; }
                    if($this->post('description') == FALSE){ $msg = "description is required";$error_array['description'] = $msg; }
                    if($this->post('job_location') == FALSE){ $msg = "Job Location is required";$error_array['job_location'] = $msg; }
                    if($this->post('url') == FALSE){ $msg = "url is required";$error_array['url'] = $msg; }
                    if($this->post('category_id') == FALSE){ $msg = "Category Id is required";$error_array['category_id'] = $msg; }
                    if($this->post('sub_category_id') == FALSE){ $msg = "Sub Category Id is required";$error_array['sub_category_id'] = $msg; }
    
                    if(count($error_array) == 0)
                    {   
                        $questionnaire_id =  $this->post('questionnaire_id');
                       $post_data = [ 'user_id'    => $headers['Userid'],
                                 'description'      => $this->post('description'),
                                 'category_id'      => $this->post('category_id'),
                                 'sub_category_id'  => $this->post('sub_category_id'),
                                 'title'            =>$this->post('title'),
                                 'job_location'     =>$this->post('job_location'),
                                 'url'              =>$this->post('url'),
                                 'created_datetime' => date('Y-m-d H:i:s '),
                                 'modified_time'    => date('Y-m-d H:i:s ')
                                ]; 
                                //print_r($post_data); die; 
                    if(@$_FILES['display_image']['name']!='')
                        {
                            $config['file_name'] = date('YmdHis').'.'.get_file_extension($_FILES['display_image']['name']);
                            $config['upload_path'] = './uploads/questionnaire/';
                            $config['allowed_types'] = '*';
                            $this->load->library('upload', $config);
                            $this->upload->initialize($config);
                           if ( ! $this->upload->do_upload('display_image'))
                            { $error_array = $this->upload->display_errors();}
                           
                            $post_data['display_image'] = $config['file_name'];
                        }
                        else
                        {
                           $post_data['display_image'] = $this->Common_model->get_value('tb_questionnaire',['questionnaire_id' =>$questionnaire_id],'display_image');
                        } 
                       // print_r($post_data); die;
                $this->Common_model->update_data('tb_questionnaire', $post_data, ['questionnaire_id' => $questionnaire_id]);
              
                
    			
    		
                 $responseArray['status'] = STATUS_OK;
                 $responseArray['message'] = "Post Updated Successfully";
                 echo json_encode($responseArray);exit;
                }   
                            
                    $responseArray['status'] = STATUS_BAD_REQUEST;
                    $responseArray['message'] = $error_array;
                    echo json_encode($responseArray);exit;
            }
            
        }
     public function user_edit_current_affairs_post()
        {
            $headers = $this->input->request_headers();     
            $validate_token = validate_token($headers['Userid'], $headers['Token']);
       
            $userId = $headers['Userid'];
            if($validate_token == FALSE)
            {
                $responseArray['status'] = 401;
        	    $responseArray['message'] = "Invalid Session or Token Mismatched";
        	    echo json_encode($responseArray);exit;
            }
            else
            {  
                $error_array =array();
                      if($this->post('category_id') == FALSE){ $msg = "Category Id is required";$error_array['category_id'] = $msg; }
                    if($this->post('sub_category_id') == FALSE){ $msg = "Sub Category Id is required";$error_array['sub_category_id'] = $msg; }
                    //if($this->post('current_affairs_category') == FALSE){ $msg = "Current Affairs is required";$error_array['current_affairs_category'] = $msg; }
                    if($this->post('title') == FALSE){ $msg = "Title is required";$error_array['title'] = $msg; }
                    if($this->post('description') == FALSE){ $msg = "description is required";$error_array['description'] = $msg; } 
                    if($this->post('url') == FALSE){ $msg = "Url is required";$error_array['url'] = $msg; }
                    if($this->post('job_location')==FALSE){$msg="Job location is required";$error_array['job_location']=$msg;}
    
                    if(count($error_array) == 0)
                    {   
                        $current_affairs_id =  $this->post('current_affairs_id');
                     $post_data = [ 'user_id' => $headers['Userid'],
                                 //'current_affairs_category' =>$this->input->post('current_affairs_category'),
                                 'title' => $this->post('title'),
                                 'description'   => $this->post('description'),
                                 'url' => $this->input->post('url'),
                                 'category_id'     => $this->post('category_id'),
                                 'sub_category_id'     => $this->post('sub_category_id'),
                                 'job_location'=>$this->post('job_location'),
                                 'created_datetime' => date('Y-m-d H:i:s'),
                                 'modified_time' => date('Y-m-d H:i:s')
                                ];    
                                //print_r($post_data); die; 
                        if (!empty($_FILES['display_image']['name'])) {
                            // Load the 'upload' library
                            $this->load->library('upload');
                        
                            // Configure the upload settings
                            $config['file_name'] = date('YmdHis') . '.' . pathinfo($_FILES['display_image']['name'], PATHINFO_EXTENSION);
                            $config['upload_path'] = './uploads/current_affairs/';
                            $config['allowed_types'] = 'jpg|jpeg|png|gif';
                            
                        
                            // Initialize the upload library with the config
                            $this->upload->initialize($config);
                        
                            // Attempt to upload the file
                            if (!$this->upload->do_upload('display_image')) {
                                // Handle the error if the upload fails
                                $error_array = $this->upload->display_errors();
                            } else {
                                // Retrieve the file name if the upload is successful
                                $post_data['display_image'] = $config['file_name'];
                            }
                        } else {
                            // Retrieve the existing image if no new image is uploaded
                            $post_data['display_image'] = $this->Common_model->get_value('tb_current_affairs', ['current_affairs_id' => $current_affairs_id], 'display_image');
                        }
                       // print_r($post_data); die;
                // $this->Common_model->update_data('tb_current_affairs', $post_data, ['current_affairs_id' => $current_affairs_id]);
                // Update tb_current_affairs
$this->Common_model->update_data('tb_current_affairs', $post_data, ['current_affairs_id' => $current_affairs_id]);

// ---- Ensure tb_job_images has the updated image ----
if (!empty($post_data['display_image'])) {
    $existing_image = $this->db->get_where('tb_job_images', [
        'job_id' => $current_affairs_id,
        'category_id' => $this->post('category_id'),
        'sub_category_id' => $this->post('sub_category_id'),
    ])->row_array();

    if ($existing_image) {
        // Update existing record
        $this->Common_model->update_data('tb_job_images', [
            'image_name' => $post_data['display_image'],
            'status' => 1
        ], ['image_id' => $existing_image['image_id']]);
    } else {
        // Insert new record
        $this->Common_model->insert_data('tb_job_images', [
            'job_id' => $current_affairs_id,
            'category_id' => $this->post('category_id'),
            'sub_category_id' => $this->post('sub_category_id'),
            'image_name' => $post_data['display_image'],
            'status' => 1
        ]);
    }
}

                
    			
    		
                 $responseArray['status'] = STATUS_OK;
                 $responseArray['message'] = "Post Updated Successfully";
                 echo json_encode($responseArray);exit;
                }   
                            
                    $responseArray['status'] = STATUS_BAD_REQUEST;
                    $responseArray['message'] = $error_array;
                    echo json_encode($responseArray);exit;
            }
            
        }
     public function user_edit_result_post()
        {
            $headers = $this->input->request_headers();     
            $validate_token = validate_token($headers['Userid'], $headers['Token']);
       
            $userId = $headers['Userid'];
            if($validate_token == FALSE)
            {
                $responseArray['status'] = 401;
        	    $responseArray['message'] = "Invalid Session or Token Mismatched";
        	    echo json_encode($responseArray);exit;
            }
            else
            {  
                $error_array =array();
               if($this->post('category_id') == FALSE){ $msg = "Category Id is required";$error_array['category_id'] = $msg; }
                    if($this->post('exam_name') == FALSE){ $msg = "Exam Name is required";$error_array['exam_name'] = $msg; }
                    if($this->post('results_url') == FALSE){ $msg = "Results url is required";$error_array['results_url'] = $msg; }
                    if($this->post('description') == FALSE){ $msg = "Description is required";$error_array['description'] = $msg; }
                    if($this->post('job_location') == FALSE){ $msg = "Job Location is required";$error_array['job_location'] = $msg; }
    
                    if(count($error_array) == 0)
                    {   
                            $results_id =  $this->input->post('results_id');

                       $post_data = [ 'user_id' => $headers['Userid'],
                                 'exam_name' =>$this->input->post('exam_name'),
                                 'results_url' => $this->input->post('results_url'),
                                 'created_datetime' => date('Y-m-d H:i:s'),
                                 'category_id'     => $this->post('category_id'),
                                 //rithik_changes
                                 'description'=>$this->input->post('description'),
                                 'job_location'=>$this->input->post('job_location')
                                ]; 
                             
                $this->Common_model->update_data('tb_results', $post_data, ['results_id' => $results_id]);
              
                
    			
    		
                 $responseArray['status'] = STATUS_OK;
                 $responseArray['message'] = "Post Updated Successfully";
                 echo json_encode($responseArray);exit;
                }   
                            
                    $responseArray['status'] = STATUS_BAD_REQUEST;
                    $responseArray['message'] = $error_array;
                    echo json_encode($responseArray);exit;
            }
            
        }
    
    public function user_edit_video_post()
    {
        
        $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
          $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_UNAUTHORIZED;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
            }else{
                    
                    $error_array =array();
                    if($this->post('category_id') == FALSE){ $msg = "Category Id is required";$error_array['category_id'] = $msg; }
                    if($this->post('sub_category_id') == FALSE){ $msg = "Sub Category Id is required";$error_array['sub_category_id'] = $msg; }
                    if($this->post('tutorial_name') == FALSE){ $msg = "Name is required";$error_array['tutorial_name'] = $msg; }
                    //if($this->post('video_category') == FALSE){ $msg = "video category required";$error_array['video_category'] = $msg; }
                    if($this->post('location') == FALSE){ $msg = "location is required";$error_array['location'] = $msg; }
                    if($this->post('youtube_url') == FALSE){ $msg = "youtube URL is required";$error_array['youtube_url'] = $msg; }
                    if($this->post('description') == FALSE){ $msg = "description is required";$error_array['description'] = $msg; }

                    if(count($error_array) == 0)
                    {   
                       $video_id =  $this->post('video_id');
                        $post_data = [ 'user_id' => $headers['Userid'],
                                 'tutorial_name' =>$this->post('tutorial_name'),
                                // 'video_category' => $this->input->post('video_category'),
                                 //'source' => $this->input->post('source'),
                                 'location' => $this->post('location'),
                                 'youtube_url'     => $this->post('youtube_url'),
                                 'description' => $this->post('description'),
                                 'category_id'     => $this->post('category_id'),
                                 'sub_category_id'     => $this->post('sub_category_id'),
                                 'created_datetime' => date('Y-m-d H:i:s'),
                                 'modified_time' => date('Y-m-d H:i:s')
                                ];  
                            // print_r($post_data); die;
                      $this->Common_model->update_data('tb_videos', $post_data,['video_id' => $video_id]); 
                    
                        $responseArray['status'] = STATUS_OK;
                        $responseArray['message'] = "Post Updated Successfully";
                        echo json_encode($responseArray);exit;
                    }   
                        
                        $responseArray['status'] = STATUS_BAD_REQUEST;
                        $responseArray['message'] = $error_array;
                        echo json_encode($responseArray);exit;
                    
            }
            
        }
    }
    
    public function user_edit_institute_post()
    {
        $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
            $error_array =array();
                    if($this->post('category_id') == FALSE){ $msg = "Category Id is required";$error_array['category_id'] = $msg; }
                    if($this->post('sub_category_id') == FALSE){ $msg = "Sub Category Id is required";$error_array['sub_category_id'] = $msg; }
                    if($this->post('institute_name') == FALSE){ $msg = "Name is required";$error_array['institute_name'] = $msg; }
                    //if($this->post('mobile') == FALSE){ $msg = "Mobile is required";$error_array['mobile'] = $msg; }
                    //if($this->post('institute_category') == FALSE){ $msg = "Institute Category is required";$error_array['institute_category'] = $msg; } 
                    if($this->post('about_institute') == FALSE){ $msg = "description is required";$error_array['about_institute'] = $msg; }
                    if($this->post('courses_offered') == FALSE){ $msg = "Courses is required";$error_array['courses_offered'] = $msg; }
                    if($this->post('institute_location') == FALSE){ $msg = "Job location is required";$error_array['institute_location'] = $msg; }

                    if(count($error_array) == 0)
                    {   
                        $institute_id =  $this->post('institute_id');
                        $category_id = $this->post('category_id');
                        $post_data = [ 'user_id' => $headers['Userid'],
                                 'institute_name' =>$this->post('institute_name'),
                                 //'mobile' => $this->input->post('mobile'),
                                // 'institute_category'   => $this->input->post('institute_category'),
                                 'about_institute' => $this->post('about_institute'),
                                 'courses_offered'     => $this->post('courses_offered'),
                                 'institute_location' => $this->post('institute_location'),
                                 'category_id'     => $this->post('category_id'),
                                 'sub_category_id'     => $this->post('sub_category_id'),
                                 'created_datetime' => date('Y-m-d H:i:s'),
                                 'modified_time' => date('Y-m-d H:i:s')
                                ];  
                                //print_r($_FILES['job_image']); die; 
                                
                    
                $this->Common_model->update_data('tb_institute', $post_data, ['institute_id' => $institute_id]);
              
                /*$qualification_ids = $this->post('qualification_ids');
                    $qualification_idsArray = explode(',',$qualification_ids);
					   foreach($qualification_idsArray as $value)
					   {
					       $Qdata = [ 'private_job_id'     => $private_job_id, 'qualification_id' => $value]; 
					      
					     $check_if_exists = $this->Common_model->get_value('tb_private_job_qualification',['private_job_id' =>$private_job_id],'pjq_id'); 
    					    if(empty($check_if_exists)) 
                            { 
                                $insertQualification = $this->Common_model->insert_data('tb_private_job_qualification', $Qdata); 
                            }else{
                                
                                 $this->Common_model->update_data('tb_private_job_qualification', ['qualification_id' => $value], ['private_job_id' => $private_job_id]);
                            }
					  
					   }  */
					   
				
                if(isset($_FILES['job_image']['name']) && !empty($_FILES['job_image']['name'])) 
                {
            
                    // $this->Common_model->delete_record('tb_job_images', ['job_id' => $institute_id,'category_id'=>$category_id]);                
                    $this->load->library('upload');
                    $image = array();
                    $ImageCount = count(@$_FILES['job_image']['name']);

                    for($i = 0; $i < $ImageCount; $i++)
                    {
                        $_FILES['file']['name']       = date('YmdHis').$i.'.'.get_file_extension($_FILES['job_image']['name'][$i]);
                        $_FILES['file']['type']       = $_FILES['job_image']['type'][$i];
                        $_FILES['file']['tmp_name']   = $_FILES['job_image']['tmp_name'][$i];
                        $_FILES['file']['error']      = $_FILES['job_image']['error'][$i];
                        $_FILES['file']['size']       = $_FILES['job_image']['size'][$i];
            
                        $uploadPath = './uploads/institutions/';
                        $config['upload_path'] = $uploadPath;
                        $config['allowed_types'] = 'jpg|jpeg|png|gif';
            
                        $this->load->library('upload', $config);
                        $this->upload->initialize($config);
            
                        if($this->upload->do_upload('file')){
                            
                            $imageData = $this->upload->data();
                            $image = $imageData['file_name'];
                            
                            $images = ['user_id' => $headers['Userid'],'job_id' => $institute_id,'image_name' => $image,'category_id' => $this->post('category_id'), 'sub_category_id' => $this->post('sub_category_id'),'created_datetime' => date('Y-m-d H:i:s')];
                            $this->Common_model->insert_data('tb_job_images', $images);
                            
                            /* updating first image as display image*/
                            $this->Common_model->update_data('tb_institute', ['display_image' => $image], ['institute_id' => $institute_id]);
                        }
                    }
                }else{
                    $responseArray['status'] = 400;
                    $responseArray['message'] = "Job image feild is required";
                    echo json_encode($responseArray);exit;
                }
                 $responseArray['status'] = STATUS_OK;
                 $responseArray['message'] = "Post Updated Successfully";
                 echo json_encode($responseArray);exit;
                }   
                        
                $responseArray['status'] = STATUS_BAD_REQUEST;
                $responseArray['message'] = $error_array;
                echo json_encode($responseArray);exit;
        }
        
    }
    
     public function wishlist_post()
    {
        
        $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
          $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_UNAUTHORIZED;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
            }else{ 
                    $offset = ($this->post('page_no') - 1) * $this->post('per_page');
                    $pagination = ['per_page' => $this->post('per_page'), 'offset' =>$offset];
                    $data['govt_post'] = $this->User_model->govt_wishlist($userId,$pagination);
                    $data['private_post'] = $this->User_model->pvt_wishlist($userId,$pagination);
                    $data['institute_my_post'] = $this->User_model->inst_wishlist($userId,$pagination);
                    $data['video_my_post'] = $this->User_model->video_wishlist($userId,$pagination);
                    $data['current_affairs_my_post'] = $this->User_model->current_affairs_wishlist($userId,$pagination);
                    $data['Questionnarie_my_post'] = $this->User_model->Questionnarie_wishlist($userId,$pagination);
                    $data['instant_job_my_post'] = $this->User_model->instant_jobs_wishlist($userId,$pagination);
                    $data['books_my_post'] = $this->User_model->books_wishlist($userId,$pagination);
                   
                    $data['results_my_post'] = $this->User_model->results_wishlist($userId,$pagination);
                    $responseArray['whishlist'] = $data;
                     
                    $responseArray['government_job_images_path'] = GOVERNMENT_JOB_IMAGES_PATH;
                    $responseArray['private_job_images_path'] = PRIVATE_JOB_IMAGES_PATH;
                    $responseArray['institute_job_image_path'] = INSTITUTE_JOB_IMAGE_PATH;
                    $responseArray['current_affairs_image_path'] = CURRENT_AFFAIRS_IMAGE_PATH;
                    $responseArray['questionnaire_image_path'] = QUESTIONNAIRE_IMAGE_PATH;
                    $responseArray['instant_jobs_image_path'] = INSTANT_JOBS_IMAGE_PATH;
                    $responseArray['book_images'] = BOOK_IMAGES; 
                    
                    $responseArray['status'] = STATUS_OK;
                    $responseArray['message'] = "Success";
                   
                    echo json_encode($responseArray);exit;
                   
                }
        }
    }
    
    public function home_screen_notifications_post()
    {
        
        $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
          $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_UNAUTHORIZED;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
            }else{ 
                    
                    $data['govt_post'] = $this->User_model->govt_home_screen_notification($userId);
                    $data['private_post'] = $this->User_model->pvt_home_screen_notification($userId);
                    
                    $result = array_merge($data['govt_post'], $data['private_post']);
                    $responseArray['home_screen_notifications'] = $result; //$data;
                    $responseArray['government_job_images_path'] = GOVERNMENT_JOB_IMAGES_PATH;
                    $responseArray['private_job_images_path'] = PRIVATE_JOB_IMAGES_PATH;
                    
                    $responseArray['status'] = STATUS_OK;
                    $responseArray['message'] = "Success";

                    echo json_encode($responseArray);exit;
                   
                }
        }
    }
    //
    //post-details
    public function post_details_post()
    {
        $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
          $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_UNAUTHORIZED;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
            }else{ 
                   $post_id =  $this->post('post_id');
                   $category_id =  $this->post('category_id');
                   $sub_category_id =  $this->post('sub_category_id');
                    if($category_id == '1'){
                        $responseArray['post_details'] = $this->User_model->government_job_details($post_id,$userId,$category_id,$sub_category_id);
                        $responseArray['government_job_images_path'] = GOVERNMENT_JOB_IMAGES_PATH;
                        $responseArray['status'] = STATUS_OK;
                        $responseArray['message'] = "Success";
                        echo json_encode($responseArray);exit;
                                  
                    }else if($category_id == '2'){
                        $responseArray['post_details'] = $this->User_model->private_job_details($post_id,$userId,$category_id,$sub_category_id);
                        $responseArray['private_job_images_path'] = PRIVATE_JOB_IMAGES_PATH;
                        $responseArray['status'] = STATUS_OK;
                        $responseArray['message'] = "Success";
                        echo json_encode($responseArray);exit;          
                                  
                    }else if($category_id == '3'){
                        $responseArray['post_details'] = $this->User_model->institute_job_details($post_id,$userId,$category_id,$sub_category_id);
                        $responseArray['institute_job_images_path'] = INSTITUTE_JOB_IMAGE_PATH;
                        $responseArray['status'] = STATUS_OK;
                        $responseArray['message'] = "Success";
                        echo json_encode($responseArray);exit;             

                    }else if($category_id == '4'){
                        $responseArray['post_details'] = $this->User_model->book_job_details($post_id,$userId,$category_id,$sub_category_id);
                        $responseArray['book_images'] = BOOK_IMAGES;
                        $responseArray['status'] = STATUS_OK;
                        $responseArray['message'] = "Success";
                        echo json_encode($responseArray);exit;           

                    } else if($category_id == '5'){
                        $responseArray['post_details'] = $this->User_model->video_post_details($post_id,$userId,$category_id,$sub_category_id);
                        $responseArray['status'] = STATUS_OK;
                        $responseArray['message'] = "Success";
                        echo json_encode($responseArray);exit;       

                    } else if($category_id == '6'){
                        $responseArray['post_details'] = $this->User_model->current_affairs_post_details($post_id,$userId,$category_id,$sub_category_id);
                        $responseArray['current_affairs_image_path'] = CURRENT_AFFAIRS_IMAGE_PATH;
                        $responseArray['status'] = STATUS_OK;
                        $responseArray['message'] = "Success";
                        echo json_encode($responseArray);exit;             
                
                    } else if($category_id == '7'){
                        $responseArray['post_details'] = $this->User_model->results_post_details($post_id,$userId,$category_id,$sub_category_id);
                        $responseArray['status'] = STATUS_OK;
                        $responseArray['message'] = "Success";
                        echo json_encode($responseArray);exit;         

                    }else if($category_id == '8'){
                        $responseArray['post_details'] = $this->User_model->questionnaire_job_details($post_id,$userId,$category_id,$sub_category_id);
                        $responseArray['questionnaire_image_path'] = QUESTIONNAIRE_IMAGE_PATH;
                        $responseArray['status'] = STATUS_OK;
                        $responseArray['message'] = "Success";
                        echo json_encode($responseArray);exit;          
                                  
                    }else if($category_id == '9'){
                        $responseArray['post_details'] = $this->User_model->instant_job_details($post_id,$userId,$category_id,$sub_category_id);
                        $responseArray['instant_jobs_image_path'] = INSTANT_JOBS_IMAGE_PATH;
                        $responseArray['status'] = STATUS_OK;
                        $responseArray['message'] = "Success";
                        echo json_encode($responseArray);exit;                   
                    }
            }
        }
    }
    public function notification_count_post()
    {
         $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
          $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_UNAUTHORIZED;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
            }else{ 
                
                $notif_count = count($this->Common_model->get_data('tb_user_notifications',['user_id' => $userId,'isSeen ' => 0,'isdeleted' =>'0']));
                if($notif_count > 0) { $count = $notif_count; } else { $count = '0';}
                $responseArray['notifications_unseen_count'] = $count;
                $responseArray['status'] = STATUS_OK;
                $responseArray['message'] = "Success";
                echo json_encode($responseArray);exit;
            } 
            
        }
    }
    public function delete_notification_post()
    {
         $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
          $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_UNAUTHORIZED;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
            }else{ 
                
                $this->Common_model->update_data('tb_user_notifications', ['isDeleted' =>'1'], ['notify_id' => $this->post('notify_id')]);
                $responseArray['status'] = STATUS_OK;
                $responseArray['message'] = "Notification Deleted Successfully";
                echo json_encode($responseArray);exit;
            } 
            
        }
    }
    
    // Delete Images when Post Edit//
     public function delete_images_post()
    {
         $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
             $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_UNAUTHORIZED;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
            }else{
                $error_array = array();
                if($this->post('deleted_images') == FALSE){$msg = "Delete image Id is required";$error_array['deleted_images'] = $msg;}
                
                if(count($error_array) == 0)
               {
                 $deleted_images = $this->post('deleted_images');
                 $deleted_imagesArray = explode(',',$deleted_images);
                   foreach($deleted_imagesArray as $value)
                   {
                       $this->Common_model->update_data('tb_job_images', ['status' => 2], ['image_id' => $value]);
                   }
                $responseArray['status'] = STATUS_OK;
                $responseArray['message'] = "Success";
                echo json_encode($responseArray);exit;
               }else{
                    $responseArray['status'] = STATUS_BAD_REQUEST;
                    $responseArray['message'] = $error_array;
                    echo json_encode($responseArray);exit;
               }
            }
            
        }
    }
     // Support
     public function contactUs_post()
    {
        $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
             $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_UNAUTHORIZED;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
            }else{
                
                $contactUs =   $this->Common_model->get_data('tb_support',[]);
                
                $responseArray['contactUs'] = $contactUs;
                $responseArray['status'] = STATUS_OK;
                $responseArray['message'] = "Success";
                echo json_encode($responseArray);exit;
            }
            
        }
    }
    
    public function delete_posts_post()
    {
        $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
            $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_UNAUTHORIZED;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
            }else{
                
                $category_name =  $this->post('category_name');
                $job_id =  $this->post('job_id');
                
                if($category_name == 'Government Jobs')
                {
                    $this->db->where('govt_job_id', $job_id);
                    $this->db->delete('tb_government_jobs');
                    
                    $this->db->where('job_id',$job_id);
                    $this->db->delete('tb_chat');
                    
                    $this->db->where('job_id',$job_id);
                    $this->db->delete('tb_chat_responses');
                    

                    $responseArray['status'] = STATUS_OK;
                    $responseArray['message'] = "Government Job Deleted Successfully";
                    echo json_encode($responseArray);exit;
                     
                }elseif($category_name == 'Private Jobs')
                {
                    $this->db->where('private_job_id', $job_id);
                    $this->db->delete('tb_private_jobs');
                    
                     $this->db->where('job_id',$job_id);
                    $this->db->delete('tb_chat');
                    
                    $this->db->where('job_id',$job_id);
                    $this->db->delete('tb_chat_responses');
                    
                    $responseArray['status'] = STATUS_OK;
                    $responseArray['message'] = "Private Job Deleted Successfully";
                    echo json_encode($responseArray);exit;
                    
                }elseif($category_name == 'Institutions')
                {
                    $this->db->where('institute_id', $job_id);
                    $this->db->delete('tb_institute');
                    
                     $this->db->where('job_id',$job_id);
                    $this->db->delete('tb_chat');
                    
                    $this->db->where('job_id',$job_id);
                    $this->db->delete('tb_chat_responses');
                    
                    $responseArray['status'] = STATUS_OK;
                    $responseArray['message'] = "Institution Deleted Successfully";
                    echo json_encode($responseArray);exit;
                    
                }elseif($category_name == 'Books')
                {
                    $this->db->where('book_id', $job_id);
                    $this->db->delete('tb_books_post');
                    
                     $this->db->where('job_id',$job_id);
                    $this->db->delete('tb_chat');
                    
                    $this->db->where('job_id',$job_id);
                    $this->db->delete('tb_chat_responses');
                    
                    $responseArray['status'] = STATUS_OK;
                    $responseArray['message'] = "Book Post Deleted Successfully";
                    echo json_encode($responseArray);exit;
                }elseif($category_name == 'Videos')
                {
                    
                    $this->db->where('video_id', $job_id);
                    $this->db->delete('tb_videos');
                    
                     $this->db->where('job_id',$job_id);
                    $this->db->delete('tb_chat');
                    
                    $this->db->where('job_id',$job_id);
                    $this->db->delete('tb_chat_responses');
                    
                    $responseArray['status'] = STATUS_OK;
                    $responseArray['message'] = "Video Deleted Successfully";
                    echo json_encode($responseArray);exit;
                    
                }elseif($category_name == 'Current affairs')
                {
                    $this->db->where('current_affairs_id', $job_id);
                    $this->db->delete('tb_current_affairs');
                    
                     $this->db->where('job_id',$job_id);
                    $this->db->delete('tb_chat');
                    
                    $this->db->where('job_id',$job_id);
                    $this->db->delete('tb_chat_responses');
                    
                    $responseArray['status'] = STATUS_OK;
                    $responseArray['message'] = "CurrentAffair Deleted Successfully";
                    echo json_encode($responseArray);exit;
                    
                }elseif($category_name == 'Results')
                {
                    $this->db->where('results_id', $job_id);
                    $this->db->delete('tb_results');
                    
                     $this->db->where('job_id',$job_id);
                    $this->db->delete('tb_chat');
                    
                    $this->db->where('job_id',$job_id);
                    $this->db->delete('tb_chat_responses');
                    
                    $responseArray['status'] = STATUS_OK;
                    $responseArray['message'] = "Result Deleted Successfully";
                    echo json_encode($responseArray);exit;
                    
                }elseif($category_name == 'Questionnarie')
                {
                    $this->db->where('questionnaire_id', $job_id);
                    $this->db->delete('tb_questionnaire');
                    
                     $this->db->where('job_id',$job_id);
                    $this->db->delete('tb_chat');
                    
                    $this->db->where('job_id',$job_id);
                    $this->db->delete('tb_chat_responses');
                    
                    $responseArray['status'] = STATUS_OK;
                    $responseArray['message'] = "Questionnarie Deleted Successfully";
                    echo json_encode($responseArray);exit;
                    
                }elseif($category_name == 'Insta Jobs/Posts')
                {
                    
                    $this->db->where('instant_job_id', $job_id);
                    $this->db->delete('tb_instant_jobs');
                    
                     $this->db->where('job_id',$job_id);
                    $this->db->delete('tb_chat');
                    
                    $this->db->where('job_id',$job_id);
                    $this->db->delete('tb_chat_responses');
                    
                    $responseArray['status'] = STATUS_OK;
                    $responseArray['message'] = "Instant Deleted Successfully";
                    echo json_encode($responseArray);exit;
                    
                }else{
                    $responseArray['status'] = 400;
                    $responseArray['message'] = "Category Name is required";
                    echo json_encode($responseArray);exit;
                }
                
            }
            
        }
    }
//     public function delete_posts_post() //this code is for changing status=2 if user deletes his post
// {
//     $headers = $this->input->request_headers();     
//     $validate_token = validate_token($headers['Userid'], $headers['Token']);

//     $userId = $headers['Userid'];
//     if($validate_token == FALSE)
//     {
//         $responseArray['status'] = 401;
//         $responseArray['message'] = "Invalid Session or Token Mismatched";
//         echo json_encode($responseArray);exit;
//     }
//     else
//     {  
//         $user_status = $this->User_model->user_active_deactive($headers['Userid']);
        
//         if($user_status == 2)
//         {
//             $responseArray['status'] = STATUS_UNAUTHORIZED;
//             $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
//             echo json_encode($responseArray);exit;
//         }
//         else
//         {
//             $category_name = $this->post('category_name');
//             $job_id = $this->post('job_id');
            
//             // Assuming you have a 'status' field in each of your database tables
            
//             // Update the status to 2 instead of deleting
//             $data = array('status' => 2);

//             switch ($category_name) {
//                 case 'Government Jobs':
//                     $this->db->where('govt_job_id', $job_id);
//                     $this->db->update('tb_government_jobs', $data);
//                     break;
//                 case 'Private Jobs':
//                     $this->db->where('private_job_id', $job_id);
//                     $this->db->update('tb_private_jobs', $data);
//                     break;
//                 case 'Institutions':
//                     $this->db->where('institute_id', $job_id);
//                     $this->db->update('tb_institute', $data);
//                     break;
//                 case 'Books':
//                     $this->db->where('book_id', $job_id);
//                     $this->db->update('tb_books_post', $data);
//                     break;
//                 case 'Videos':
//                     $this->db->where('video_id', $job_id);
//                     $this->db->update('tb_videos', $data);
//                     break;
//                 case 'Current affairs':
//                     $this->db->where('current_affairs_id', $job_id);
//                     $this->db->update('tb_current_affairs', $data);
//                     break;
//                 case 'Results':
//                     $this->db->where('results_id', $job_id);
//                     $this->db->update('tb_results', $data);
//                     break;
//                 case 'Questionnarie':
//                     $this->db->where('questionnaire_id', $job_id);
//                     $this->db->update('tb_questionnaire', $data);
//                     break;
//                 case 'Insta Jobs/Posts':
//                     $this->db->where('instant_job_id', $job_id);
//                     $this->db->update('tb_instant_jobs', $data);
//                     break;
//                 default:
//                     $responseArray['status'] = 400;
//                     $responseArray['message'] = "Invalid Category Name";
//                     echo json_encode($responseArray);exit;
//                     return;
//             }

//             $responseArray['status'] = STATUS_OK;
//             $responseArray['message'] = "{$category_name} Post Updated Successfully";
//             echo json_encode($responseArray);exit;
//         }
//     }
// }

    public function view_all_posts_post()
    {
        $headers = $this->input->request_headers();     
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
   
        $userId = $headers['Userid'];
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
            $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_UNAUTHORIZED;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
            }else{
                
                $search_param = $this->post('search_param');
                $get_all_govt_posts = $this->User_model->get_all_govt_posts($userId,$search_param);
                $get_all_private_posts = $this->User_model->get_all_private_posts($userId,$search_param);
                
                // if(count($all_products)>0)
                // {
                    
                    $data['all_govt_posts'] = $get_all_govt_posts;
                    $data['all_private_posts'] = $get_all_private_posts;
                    $responseArray['status'] = STATUS_OK;
            	    $responseArray['message'] = "Data fetched";
            	    $responseArray['my_posts'] = $data;
            	    
            	    echo json_encode($responseArray);exit;
                // }else{
                //     $responseArray['status'] = 400;
            	   // $responseArray['message'] = "No Data Found";
            	   // echo json_encode($responseArray);exit;
                // }
            }
        }
    }
    public function send_message_post()//donerithik
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        $user_id=$headers['Userid'];
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "User already signed in another device";
    	    echo json_encode($responseArray);exit;
        }
        
        if($this->input->post() == FALSE)
        {
            $_POST = json_decode(file_get_contents("php://input"),true);
        }
        
    	$this->form_validation->set_rules('job_id', 'Job ID', 'required');
    	$this->form_validation->set_rules('recipient_id', 'Recipient ID', 'required');
        $this->form_validation->set_rules('category_id','Category_Id','required');
        //$this->form_validation->set_rules('sub_category_id','Sub_Category_Id','required');
        
    	//$this->form_validation->set_rules('message', 'Message', 'required');
    	
    	if($this->form_validation->run() == FALSE)
    	{
    		$error_code=1;
    		$error_message=validation_errors();
    	}
    	if(@$error_code==1)
    	{
    		$responseArray['status'] = STATUS_BAD_REQUEST;
	    	$responseArray['message'] = strip_tags($error_message);
    	}
        else
        {
                        $currentDateTime = date("Y-m-d H:i:s");

            $user_id = $headers['Userid'];
            $receiver_id = $this->post('recipient_id');
            $job_id = $this->post('job_id');
            $category_id=$this->post('category_id');
            $sub_category_id=$this->post('sub_category_id');

                $where = "(c.sender_id = $user_id AND c.receiver_id = $receiver_id  OR c.sender_id = $receiver_id AND c.receiver_id = $user_id ) AND job_id = $job_id  AND c.category_id=$category_id AND c.sub_category_id = $sub_category_id AND c.status = 1" ;
           
         
            $this->db->select('c.chat_id');
            $this->db->from('tb_chat c');
            $this->db->where($where);
            $res = $this->db->get();
            $data1 = $res->row_array();
    		$existing_chat_id = $data1['chat_id'];
		   
            if($existing_chat_id!="")
            {
                $chat_id = $existing_chat_id;
                //updating latest message in main table
                if ($existing_chat_id != "") {
                    // If chat already exists, update message, sender_id, and receiver_id in tb_chat
                    $chat_id = $existing_chat_id;
                    $update_data = [
                        'message' => $this->post('message') ? $this->post('message') : "Image",
                        'sender_id' => $headers['Userid'],
                        'is_read' =>"0",
                        'receiver_id' => $this->post('recipient_id'),
                        'datetime'=>date('Y-m-d H:i:s'),
                    ];
                    $this->Common_model->update_data('tb_chat', $update_data, ['chat_id' => $chat_id]);
                }
            }
            else
            {
                $data = [
                    'sender_id' => $headers['Userid'],
                    'receiver_id' => $this->post('recipient_id'),
                    'job_id' => $this->post('job_id'),
                    'category_id'=>$this->post('category_id'),
                    'sub_category_id'=>$this->post('sub_category_id'),
                    'message' => $this->post('message'),
                    'datetime' =>$currentDateTime,
                    'is_read' => "0",
                    
                    
                ];
                
                $chat_id = $this->Common_model->insert_data('tb_chat', $data);
            }
            
            $data = [
                'chat_id' => $chat_id,
                'job_id' => $this->post('job_id'),
                'category_id'=>$this->post('category_id'),
                'sub_category_id'=> $this->post('sub_category_id'),
                'sender_id' => $headers['Userid'],
                'receiver_id' => $this->post('recipient_id'),
                'message' => $this->post('message')?$this->post('message'):"",
                                    'datetime' =>$currentDateTime,

            ];
            
              if(@$_FILES['attachment']['name']!='')
            {
                $config['file_name'] = date('YmdHis').'.'.get_file_extension($_FILES['attachment']['name']);
                $config['upload_path'] = './uploads/chat_images/';
                $config['allowed_types'] = 'gif|jpg|png';
                $this->load->library('upload', $config);
                $this->upload->initialize($config);
                $this->upload->do_upload('attachment');
                $fileData = $this->upload->data();
                $data['attachment'] = $config['file_name'];
            }
            else
            {
                $data['attachment'] = NULL;
            }
                    $chat_image_path = SITE_URL.'uploads/chat_images/';
                    $get_fcm = $this->User_model->get_fcm($receiver_id);
                    log_message('error', 'Fetched FCM: ' . json_encode($get_fcm));
                     $registrationIds = array();
		             $user_data = $this->User_model->get_user_details($user_id);
        	   	     $sender_name = $user_data[0]["full_name"]; 
        	   	     $notification_data['title'] = $user_data[0]["first_name"]; 
        	         $notification_data['body'] = 'has Messaged you';
    	             $notification_data['user_image_path'] = SITE_URL.'uploads/user_images/';
    	             $notification_data['user_image'] = $user_data[0]["user_image"];
        	   	     $notification_data['chat_image_path'] = SITE_URL.'uploads/chat_images/';
        	   	     $notification_data['attachment'] = $data['attachment'];
        	   	     $notification_data['chat_id'] = $data['chat_id'];
        	   	     $notification_data['job_id'] = $data['job_id'];
        	   	     $notification_data['category_id'] = $data['category_id'];
        	   	     $notification_data['sub_category_id'] = $data['sub_category_id'];
        	   	    $notification_data['sender_id'] = $headers['Userid'];
        	   	    $notification_data['receiver_id'] = $data['receiver_id'];
        	   	    $notification_data['message'] = $data['message'];
        	   	    

        	   	    
        	   	    $device_type = $get_fcm[0]["device_type"];
            		array_push($registrationIds, $get_fcm[0]["device_token"]);
                    $category_post_tables = array(
                        1 => 'tb_government_jobs',
                        2 => 'tb_private_jobs',
                        3 => 'tb_institute',
                        4 => 'tb_books_post',
                        5 => 'tb_videos',
                        6 => 'tb_current_affairs',
                        7 => 'tb_results',
                        8 => 'tb_questionnaire',
                    );
                    
                    // Determine the field name for job titles based on the category_id
                    $category_post_fields = array(
                        1 => 'job_title',
                        2 => 'job_title',
                        3 => 'institute_name',
                        4 => 'book_title',
                        5 => 'tutorial_name',
                        6 => 'title',
                        7 => 'exam_name',
                        8 => 'title'
                    );
                  

                    
                    // Assuming you want to fetch the name of the post based on job_id
                    // You'll need to adjust the table name based on the category_id
                    $category_id = $this->post('category_id'); // Assuming you have category_id in your request data
                $job_id = $this->post('job_id'); // Assuming you have job_id in your request data
                
                if(isset($category_post_tables[$category_id]) && isset($category_post_fields[$category_id])) {
                    $table_name = $category_post_tables[$category_id];
                    $field_name = $category_post_fields[$category_id];
                    
                    // Ensure that $job_id_column is correctly initialized before using it
                    $job_id_column = '';
                    switch ($category_id) {
                        case 1: // Government Jobs
                            $job_id_column = 'govt_job_id';
                            break;
                        case 2: // Private Jobs
                            $job_id_column = 'private_job_id';
                            break;
                        case 3: // Institution Jobs
                            $job_id_column = 'institute_id';
                            break;
                        case 4: // Books
                            $job_id_column = 'book_id';
                            break;
                        case 5: // Videos
                            $job_id_column = 'video_id';
                            break;
                        case 6: // Current Affairs
                            $job_id_column = 'current_affairs_id';
                            break;
                        case 7: // Results
                            $job_id_column = 'results_id';
                            break;
                        case 8: // Questionnaire
                            $job_id_column = 'questionnaire_id';
                            break;
                        // Add cases for other categories as needed
                        default:
                            // Handle default case
                            break;
                    }
                
                    // Fetch the post name based on job_id from the corresponding table
                    $post_name = $this->Common_model->get_value($table_name, array($job_id_column => $job_id), $field_name);
                    
                    // print_r($table_name);
                    // print_r($job_id_column);
                    // print_r($job_id);
                    //print_r($post_name);die;
                } else {
                    // Handle the case where category_id is invalid
                    $post_name = '';
                }


                  
                   $message_res = [
                        "title" =>  $post_name,
                        "description" => $sender_name." ". "is trying to contact you.",
                        "direction"=>"chat_screen"
                    ];
                    
                    
                 $token = implode('',$registrationIds);
                //  print_r($token);
                //  print_r($message_res);die;
                //  if($device_type == "IOS")
                //  {
                //       $this->notifications->sendFcm('AAAAtZgXJMk:APA91bG7xJWxafxZDyx9HDp5YLVFx_nkT5TezU4y5TuXtOszQhS8LfG5Msu8Iqtr7FQ_dmlnre2Iahr3kTr0s7NIGG2x5W79TDc19ROytuUFQKcwv8OeiVELbFk6ntg8dareCNIU34a_', $message_res,  $token);
                //  }else if($device_type == "ANDROID")
                //  {
                //       $this->notifications->sendFcm('AAAAtZgXJMk:APA91bG7xJWxafxZDyx9HDp5YLVFx_nkT5TezU4y5TuXtOszQhS8LfG5Msu8Iqtr7FQ_dmlnre2Iahr3kTr0s7NIGG2x5W79TDc19ROytuUFQKcwv8OeiVELbFk6ntg8dareCNIU34a_',$message_res,$token);
                     
                //  }
                
            // --- Firebase Push (Direct inline) ---
                $serviceAccountFile = '/home/urcareerco/public_html/admin/firebase-key.json';
                log_message('error', 'Firebase Key Path: ' . $serviceAccountFile);
                if (file_exists($serviceAccountFile)) {
                    $serviceAccount = json_decode(file_get_contents($serviceAccountFile), true);
                    $projectId = $serviceAccount['project_id'];
                
                    // --- Create JWT ---
                    $header = ['alg' => 'RS256', 'typ' => 'JWT'];
                    $now = time();
                    $claim = [
                        'iss' => $serviceAccount['client_email'],
                        'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
                        'aud' => 'https://oauth2.googleapis.com/token',
                        'iat' => $now,
                        'exp' => $now + 3600
                    ];
                
                    $base64UrlHeader = rtrim(strtr(base64_encode(json_encode($header)), '+/', '-_'), '=');
                    $base64UrlClaim = rtrim(strtr(base64_encode(json_encode($claim)), '+/', '-_'), '=');
                    openssl_sign("$base64UrlHeader.$base64UrlClaim", $signature, $serviceAccount['private_key'], 'sha256');
                    $jwt = "$base64UrlHeader.$base64UrlClaim." . rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');
                
                    // --- Get Access Token ---
                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL, 'https://oauth2.googleapis.com/token');
                    curl_setopt($ch, CURLOPT_POST, true);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
                        'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                        'assertion' => $jwt
                    ]));
                    $response = curl_exec($ch);
                    curl_close($ch);
                
                    $tokenResponse = json_decode($response, true);
                    $accessToken = $tokenResponse['access_token'] ?? '';
                    
                    log_message('error', 'Access Token Response: ' . json_encode($tokenResponse));
                    log_message('error', 'Access Token Extracted: ' . $accessToken);
                
                    if ($accessToken) {
                        $url = "https://fcm.googleapis.com/v1/projects/$projectId/messages:send";
                
                        $notification = [
                            'message' => [
                                'token' => $token,
                                'notification' => [
                                    'title' => $message_res['title'],
                                    'body' => $message_res['description']
                                ],
                                'data' => [
                                    'direction' => $message_res['direction'],
                                    'sender_id' => $headers['Userid'],
                                    'receiver_id' => $data['receiver_id'],
                                    'chat_id' => $data['chat_id'],
                                    'job_id' => $data['job_id'],
                                    'category_id' => $data['category_id'],
                                    'sub_category_id' => $data['sub_category_id']
                                ]
                            ]
                        ];
                
                        // ✅ Add this log to check which token is being used
                        log_message('error', 'Push Token Used: ' . $token);
                
                        $ch = curl_init($url);
                        curl_setopt_array($ch, [
                            CURLOPT_POST => true,
                            CURLOPT_HTTPHEADER => [
                                "Authorization: Bearer $accessToken",
                                'Content-Type: application/json'
                            ],
                            CURLOPT_RETURNTRANSFER => true,
                            CURLOPT_POSTFIELDS => json_encode($notification),
                            CURLOPT_SSL_VERIFYPEER => false,
                        ]);
                        $result = curl_exec($ch);
                
                        // ✅ ADD THESE LOGS **IMMEDIATELY AFTER** curl_exec
                        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                        log_message('error', 'FCM HTTP Code: ' . $httpCode);
                        log_message('error', 'FCM Response: ' . $result);
                        curl_close($ch);
                    }
                }


            
           
                                
               
            $chat_id = $this->Common_model->insert_data('tb_chat_responses', $data);
            
            //$responseArray['Notif_Responce'] = $result;
            $responseArray['chat_image_path'] = SITE_URL.'uploads/chat_images/';
            $responseArray['Notif_data'] = $data;
            $responseArray['status'] = STATUS_OK;
            $responseArray['message'] = 'Message sent successfully';
            echo json_encode($responseArray);exit;
        }
        echo json_encode($responseArray);exit;
    }
    
//     public function chat_read_post()
// {
//     $headers = $this->input->request_headers();
//     $validate_token = validate_token($headers['Userid'], $headers['Token']);
    
//     if($validate_token == FALSE)
//     {
//         $responseArray['status'] = 401;
//         $responseArray['message'] = "User already signed in another device";
//         echo json_encode($responseArray);exit;
//     }
//     else
//     {  
//         $user_status = $this->User_model->user_active_deactive($headers['Userid']);
        
//         if($user_status == 2)
//         {
//             $responseArray['status'] = STATUS_INVALID_USER;
//             $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
//             echo json_encode($responseArray);exit;
//         }
//         else
//         { 
//             $this->db->select('sender_id, receiver_id, message, is_read');
//             $this->db->from('tb_chat');
//             $this->db->where(array('is_read' => '0', 'receiver_id' => $headers['Userid']));
//             $this->db->group_by('sender_id, receiver_id, message, is_read'); // Concatenated all columns into one parameter
//             $list =  $this->db->get()->result();
            
            
//             $count = count($list);
//             if ($count>0) {
//                 // Update is_read flag to mark messages as read
//                 $this->db->where(array('is_read' => '0', 'receiver_id' => $headers['Userid']));
//                 $this->db->update('tb_chat', array('is_read' => '1'));
//                  $responseArray['status'] = STATUS_OK;
//             $responseArray['message'] = "Success ";
//             echo json_encode($responseArray);exit;
//             }
//             else{
                
//                 $responseArray['status'] = STATUS_OK;
//             $responseArray['message'] = "No count found ";
//             echo json_encode($responseArray);exit;
//             }

            
            
            
//         }
//     }
// }
    public function get_chat_count_post()
{
    $headers = $this->input->request_headers();
    $validate_token = validate_token($headers['Userid'], $headers['Token']);
    
    if($validate_token == FALSE)
    {
        $responseArray['status'] = 401;
        $responseArray['message'] = "User already signed in another device";
        echo json_encode($responseArray);exit;
    }
    else
    {  
        $user_status = $this->User_model->user_active_deactive($headers['Userid']);
        
        if($user_status == 2)
        {
            $responseArray['status'] = STATUS_INVALID_USER;
            $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
            echo json_encode($responseArray);exit;
        }
        else
        { 
            $this->db->select('sender_id, receiver_id, message, is_read');
            $this->db->from('tb_chat');
            $this->db->where(array('is_read' => '0', 'receiver_id' => $headers['Userid']));
            $this->db->group_by('sender_id, receiver_id, message, is_read'); // Concatenated all columns into one parameter
            $list =  $this->db->get()->result();
            
            
            $count = count($list);
            // print_r($count);die;
            
            if($count>0){
                $countFlag =$count;
                 $responseArray['status'] = STATUS_OK;
            $responseArray['message'] = "Success";
            $responseArray['count'] = $countFlag; // No need to wrap $count in double quotes
            echo json_encode($responseArray);exit;
            }
            else{
                $countFlag= $count;
                 $responseArray['status'] = STATUS_OK;
            $responseArray['message'] = "Success";
            $responseArray['count'] = $countFlag; // No need to wrap $count in double quotes
            echo json_encode($responseArray);exit;

            }
           
        }
    }
}
    public function clear_notifications_post(){
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        $userId = $headers['Userid'];
        
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
            $responseArray['message'] = "User already signed in another device";
            echo json_encode($responseArray);exit;
        }
        else
        {  
            $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_INVALID_USER;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
            }
            else{
              // Check if there are any records to delete
                $this->db->where('user_id', $userId);
                $query = $this->db->get('tb_user_notifications');
                
                // Count the number of records
                $count = $query->num_rows();
                // print_r($count);die;
                if ($count > 0) {
                    // Delete the records
                    $this->db->where('user_id', $userId);
                    $this->db->delete('tb_user_notifications');
                
                    // Set response
                    $responseArray['status'] = 200;
                    $responseArray['message'] = 'success';
                    echo json_encode($responseArray);exit;
                } else {
                    // No records found for deletion
                    $responseArray['status'] = 400;
                    $responseArray['message'] = 'No records found for deletion';
            echo json_encode($responseArray);exit;

                }


                
                
            
            }
        
    }
    }
    public function get_response_count_post()
{
    $headers = $this->input->request_headers();
    $validate_token = validate_token($headers['Userid'], $headers['Token']);
    
    if($validate_token == FALSE)
    {
        $responseArray['status'] = 401;
        $responseArray['message'] = "User already signed in another device";
        echo json_encode($responseArray);exit;
    }
    else
    {  
        $user_status = $this->User_model->user_active_deactive($headers['Userid']);
        
        if($user_status == 2)
        {
            $responseArray['status'] = STATUS_INVALID_USER;
            $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
            echo json_encode($responseArray);exit;
        }
        else
        { $category_id=$this->input->post('category_id');
          $job_id=$this->input->post('job_id');
            
            $this->db->select('sender_id, receiver_id, message, is_read');
            $this->db->from('tb_chat_responses');
            $this->db->where(array('is_read' => '0', 'receiver_id' => $headers['Userid'],'category_id' => $category_id,'job_id'=>$job_id));
            $this->db->group_by('sender_id, receiver_id, message, is_read'); // Concatenated all columns into one parameter
            $list =  $this->db->get()->result();
            
            $count = count($list);
            $responseArray['status'] = STATUS_OK;
            $responseArray['message'] = "Success";
            $responseArray['count'] = $count; // No need to wrap $count in double quotes
            echo json_encode($responseArray);exit;
        }
    }
}

        public function read_chat_count_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "User already signed in another device";
    	    echo json_encode($responseArray);exit;
        }
        else
        {  
            $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_INVALID_USER;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
            }else{ 
                 $error_array =array();
                    if($this->post('category_id') == FALSE){ $msg = "Category Id is required";$error_array['category_id'] = $msg; }
                    if($this->post('receiver_id') == FALSE){ $msg = "receiver_id  is required";$error_array['receiver_id'] = $msg; }
                    if($this->post('job_id') == FALSE){ $msg = "job_id is required";$error_array['job_id'] = $msg; }
                    //if($this->post('category_id') == FALSE){ $msg = "Category Id is required";$error_array['category_id'] = $msg; }
                   
                    

                    if(count($error_array) == 0)
                    {   
                 $category_id=$this->input->post('category_id');
          $job_id=$this->input->post('job_id');
          $receiver_id=$this->input->post('receiver_id');
            
                
                $data = array('is_read' => '1'); 
                $this->db->where('receiver_id',$receiver_id);
                $this->db->where('category_id', $category_id);
                $this->db->where('job_id', $job_id);
                $this->db->where('is_read', '0');
                $this->db->update('tb_chat', $data);
                // print_r($this->db->last_query());die;
               
                $responseArray['status'] = STATUS_OK;
                $responseArray['message'] = "Success";
                echo json_encode($responseArray);exit;
                
            }
        }
    }}
public function read_response_count_post()
{
    $headers = $this->input->request_headers();
    $validate_token = validate_token($headers['Userid'], $headers['Token']);
    
    if($validate_token == FALSE)
    {
        $responseArray['status'] = 401;
        $responseArray['message'] = "User already signed in another device";
        echo json_encode($responseArray);exit;
    }
    else
    {  
        $user_status = $this->User_model->user_active_deactive($headers['Userid']);
        
        if($user_status == 2)
        {
            $responseArray['status'] = STATUS_INVALID_USER;
            $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
            echo json_encode($responseArray);exit;
        }
        else
        { 
            $category_id = $this->input->post('category_id');
            $chat_id = $this->input->post('chat_id');
            $job_id = $this->input->post('job_id');
            
            $data = array('is_read' => '1'); 
            $this->db->where('receiver_id', $headers['Userid']);
            $this->db->where('category_id', $category_id);
            $this->db->where('job_id', $job_id);
            $this->db->where('chat_id', $chat_id);
            $this->db->where('is_read', '0');
            $this->db->update('tb_chat_responses', $data);
            
            $this->db->where('category_id', $category_id);
            $this->db->where('job_id', $job_id);
            $this->db->where('chat_id', $chat_id);
            $this->db->where('is_read', '0');
            $this->db->update('tb_chat', $data);
            
            $responseArray['status'] = STATUS_OK;
            $responseArray['message'] = "Success";
            echo json_encode($responseArray);exit;
            
        }
    }
}

     public function unread_chat_responses_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "User already signed in another device";
    	    echo json_encode($responseArray);exit;
        }
        else
        { 
            $data['unread_count'] = count($this->Common_model->get_data('tb_chat_responses', ['receiver_id'=>$headers['Userid'],'is_read' =>'0'], 'response_id'));
                
            $responseArray['status'] = STATUS_OK;
            $responseArray['data'] = $data;
            echo json_encode($responseArray);exit;
        }
        echo json_encode($responseArray);exit; 
    }
      
      
      
      
    public function chat_list_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
    
        if ($validate_token == FALSE) {
            $responseArray['status'] = 401;
            $responseArray['message'] = "User already signed in another device";
            echo json_encode($responseArray);exit;
        } else {
            $user_status = $this->User_model->user_active_deactive($headers['Userid']);
    
            if ($user_status == 2) {
                $responseArray['status'] = STATUS_INVALID_USER;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                echo json_encode($responseArray);exit;
            } else {
                $job_id = $this->post('job_id');
    
                // Fetch list of unread messages
                $this->db->select('*');
                $this->db->from('tb_chat_responses');
                $this->db->where(array('is_read' => '0', 'receiver_id' => $headers['Userid'],));
                
                $list = $this->db->get()->result();
    
                // Fetch chat data
                $res = $this->User_model->get_chat_data($headers['Userid']);
                
    
                // Iterate through chat data to add unread count
                foreach ($res as &$row) {
                    $unread_count = 0;
                    foreach ($list as $message) {
                        if ($message->sender_id == $row['sender_id'] && $message->job_id == $row['job_id'] && $message->category_id ==$row['category_id']) {
                            $unread_count++;
                        }
                    }
                    $row['unread_count'] = (string)$unread_count;
        
                }
    
                if ($res) {
                    $responseArray['chat_count'] = (count($list) > 0) ? "Yes" : "No";
                    $responseArray['status'] = STATUS_OK;
                    $responseArray['data'] = $res;
                } else {
                    $responseArray['chat_count'] = (count($list) > 0) ? "Yes" : "No";
                    $responseArray['status'] = STATUS_BAD_REQUEST;
                    $responseArray['message'] = 'No data';
                }
    
                echo json_encode($responseArray);exit;
            }
        }
    }

    public function chat_responses_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "User already signed in another device";
    	    echo json_encode($responseArray);exit;
        }
        
        if($this->input->post() == FALSE)
        {
            $_POST = json_decode(file_get_contents("php://input"),true);
        }
        
    	$this->form_validation->set_rules('job_id', 'Job ID', 'required');
    	$this->form_validation->set_rules('category_id', 'Category ID', 'required');
    	$this->form_validation->set_rules('sub_category_id', 'Sub_category ID', 'required');
    	$this->form_validation->set_rules('receiver_id', 'Receiver ID', 'required');
    //	$this->form_validation->set_rules('chat_id', 'Chat ID', 'required');
    	
    	if($this->form_validation->run() == FALSE)
    	{
    		$error_code=1;
    		$error_message=validation_errors();
    	}
    	if(@$error_code==1)
    	{
    		$responseArray['status'] = STATUS_BAD_REQUEST;
	    	$responseArray['message'] = strip_tags($error_message);
    	}
        else
        {
            $category_post_tables = array(
                        1 => 'tb_government_jobs',
                        2 => 'tb_private_jobs',
                        3 => 'tb_institute',
                        4 => 'tb_books_post',
                        5 => 'tb_videos',
                        6 => 'tb_current_affairs',
                        7 => 'tb_results',
                        8 => 'tb_questionnaire',
                    );
                    
                    // Determine the field name for job titles based on the category_id
                    $category_post_fields = array(
                        1 => 'job_title',
                        2 => 'job_title',
                        3 => 'institute_name',
                        4 => 'book_title',
                        5 => 'tutorial_name',
                        6 => 'title',
                        7 => 'exam_name',
                        8 => 'title'
                    );
                  

                    
                    // Assuming you want to fetch the name of the post based on job_id
                    // You'll need to adjust the table name based on the category_id
                    $category_id = $this->post('category_id'); // Assuming you have category_id in your request data
                    $sub_category_id = $this->post('sub_category_id');
                    // print_r($sub_category_id);die;
                $job_id = $this->post('job_id'); // Assuming you have job_id in your request data
                
                if(isset($category_post_tables[$category_id])) {
                    $table_name = $category_post_tables[$category_id];
                    // $field_name = $category_post_fields[$category_id];
                    
                    // Ensure that $job_id_column is correctly initialized before using it
                    $job_id_column = '';
                    switch ($category_id) {
                        case 1: // Government Jobs
                            $job_id_column = 'govt_job_id';
                            break;
                        case 2: // Private Jobs
                            $job_id_column = 'private_job_id';
                            break;
                        case 3: // Institution Jobs
                            $job_id_column = 'institute_id';
                            break;
                        case 4: // Books
                            $job_id_column = 'book_id';
                            break;
                        case 5: // Videos
                            $job_id_column = 'video_id';
                            break;
                        case 6: // Current Affairs
                            $job_id_column = 'current_affairs_id';
                            break;
                        case 7: // Results
                            $job_id_column = 'results_id';
                            break;
                        case 8: // Questionnaire
                            $job_id_column = 'questionnaire_id';
                            break;
                        // Add cases for other categories as needed
                        default:
                            // Handle default case
                            break;
                    }
                
                    // Fetch the post name based on job_id from the corresponding table
                    $job_status = $this->Common_model->get_value($table_name, array($job_id_column => $job_id), 'status');
                }
                // print_r($table_name);
                // print_r($job_id_column);
                // print_r($job_id);
                // print_r($post_status);
                //  die;
            // $product_status = $this->Common_model->get_value('product', ['product_id' => $this->post('product_id')], 'status');
            $res = $this->User_model->get_chat_responses($headers['Userid'], $this->post('receiver_id'), $this->post('job_id'),$category_id,$sub_category_id);
             //print_r($res);die;
            
            if($res)
            {
                $responseArray['status'] = STATUS_OK;
                $responseArray['job_id'] = $this->post('job_id');
                $responseArray['job_status'] = $job_status;
                $responseArray['data'] = $res;
                echo json_encode($responseArray);exit;
            }
            else
            { 
                $responseArray['status'] = STATUS_BAD_REQUEST;
                $responseArray['message'] = 'No data';
                echo json_encode($responseArray);exit;
            }
        }
        echo json_encode($responseArray);exit;
    }
    
    public function read_chat_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "User already signed in another device";
    	    echo json_encode($responseArray);exit;
        }
        
        if($this->input->post() == FALSE)
        {
            $_POST = json_decode(file_get_contents("php://input"),true);
        }
        
    	$this->form_validation->set_rules('chat_id', 'Chat ID', 'required');
    	
    	if($this->form_validation->run() == FALSE)
    	{
    		$error_code=1;
    		$error_message=validation_errors();
    	}
    	if(@$error_code==1)
    	{
    		$responseArray['status'] = STATUS_BAD_REQUEST;
	    	$responseArray['message'] = strip_tags($error_message);
    	}
        else
        { 
            //echo $headers['Userid']; 
            //print_r($_POST); die;
          // $res = $this->Common_model->update_data('chat', ['is_read' => '1'], ['chat_id' => $this->post('chat_id')]);
            //$re = $this->Common_model->get_data('chat_responses', ['chat_id' => $this->post('chat_id'),'sender_id' =>$headers['Userid'],'is_read'=>'0']);
            
          $res = $this->User_model->get_where_data($this->post('chat_id'),$headers['Userid']);
          
          // $res = $this->User_model->get_where_data($this->post('chat_id'),$this->post('receiver_id'));
            //print_r($res); die; //print_r($this->db->last_query()); die;
           
         if($res != 0)
            {
                $get_fcm = $this->User_model->get_fcm($this->post('receiver_id'));
                $registrationIds = array();
                
                $notification_data['chat_id'] = $this->post('chat_id');
    	   	    $notification_data['job_id'] = $this->post('job_id');
    	   	    $notification_data['category_id'] = $this->post('category_id');
    	   	    $notification_data['sub_category_id'] = $this->post('sub_category_id');
    	   	    $notification_data['sender_id'] = $headers['Userid'];
    	   	    $notification_data['receiver_id'] = $this->post('receiver_id');
                $notification_data['type'] = "yes_chat_window";
                 
                //array_push($registrationIds, $get_fcm[0]["device_token"]);
               // $fields = array( 'registration_ids' => $registrationIds,'data' => array ('sound' => 'default','content_available' => true,'priority' => 'high' ),
                                // 'data' => $notification_data
                           // );
                 $device_type = $get_fcm[0]["device_type"];
            		array_push($registrationIds, $get_fcm[0]["device_token"]);
            		
            		if($device_type == "IOS")
            		{
            		     $fields = array( 'registration_ids' => $registrationIds,
                                        'notification' => 
                                            array ('sound' => 'default','content_available' => true,'priority' => 'high' ),
                                     'data' => $notification_data
                                  
                                );
            		}
            		
            		//old
            // 	if($device_type == "ANDROID"){
            //         $fields = array( 'registration_ids' => $registrationIds,
            //                             'data' => array ('sound' => 'default','content_available' => true,'priority' => 'high' ),
            //                          'data' => $notification_data
                                     
            //                     );
            //   }elseif($device_type == "IOS"){
                  
            //         $fields = array( 'registration_ids' => $registrationIds,
            //                             'notification' => 
            //                                 array ('sound' => 'default','content_available' => true,'priority' => 'high' ),
            //                          'data' => $notification_data
                                  
            //                     );
                  
            //   }
                           
                $headerss = array
        		(
        			'Authorization: key= AAAAtZgXJMk:APA91bG7xJWxafxZDyx9HDp5YLVFx_nkT5TezU4y5TuXtOszQhS8LfG5Msu8Iqtr7FQ_dmlnre2Iahr3kTr0s7NIGG2x5W79TDc19ROytuUFQKcwv8OeiVELbFk6ntg8dareCNIU34a_ ',
        			'Content-Type: application/json'
        		); 
            
            		//print_r($fields); die;
                	#Send Reponse To FireBase Server    
            	 	$ch = curl_init();
            		curl_setopt($ch,CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
            		curl_setopt($ch,CURLOPT_POST, true);
            		curl_setopt($ch,CURLOPT_HTTPHEADER, $headerss);
            		curl_setopt($ch,CURLOPT_RETURNTRANSFER, true);
            		curl_setopt($ch,CURLOPT_SSL_VERIFYPEER, false);   
            		curl_setopt($ch,CURLOPT_POSTFIELDS, json_encode($fields));
            		$result = curl_exec($ch);
            		curl_close($ch);  
            		#Echo Result Of FireBase Server 
    	            //  echo $result; die; 
    	            foreach($res as $key => $row)
            		{
            		   $response_id = $row['response_id'];
            		   $this->Common_model->update_data('chat_responses', ['is_read' =>'1'], ['response_id' => $response_id]);
            	  	} 
            }
           
            
            $responseArray['status'] = STATUS_OK;
            $responseArray['messa=[=[e'] = 'success';
           // $responseArray['result'] = $result;
            echo json_encode($responseArray);exit;
        }
        echo json_encode($responseArray);exit;
    }
    
    public function delete_chat_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "User already signed in another device";
    	    echo json_encode($responseArray);exit;
        }
        
        if($this->input->post() == FALSE)
        {
            $_POST = json_decode(file_get_contents("php://input"),true);
        }
        
    	$this->form_validation->set_rules('chat_id', 'Chat ID', 'required');
    	
    	if($this->form_validation->run() == FALSE)
    	{
    		$error_code=1;
    		$error_message=validation_errors();
    	}
    	if(@$error_code==1)
    	{
    		$responseArray['status'] = STATUS_BAD_REQUEST;
	    	$responseArray['message'] = strip_tags($error_message);
    	}
        else
        {
            $this->Common_model->update_data('tb_chat', ['status' => 2], ['chat_id' => $this->post('chat_id')]);
            
            $responseArray['status'] = STATUS_OK;
            $responseArray['message'] = 'Deleted successfully';
            echo json_encode($responseArray);exit;
        }
        echo json_encode($responseArray);exit;
    }
    
    public function delete_account_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
    
        if ($validate_token == FALSE) {
            $responseArray['status'] = 401;
            $responseArray['message'] = "User already signed in another device";
            echo json_encode($responseArray);exit;
        } else {
            $user_status = $this->User_model->user_active_deactive($headers['Userid']);
    
            if ($user_status == 2) {
                $responseArray['status'] = STATUS_INVALID_USER;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
               echo json_encode($responseArray);exit;
            } else {
                 $result = $this->User_model->deleteUserAndPosts($headers['Userid']);
        
                if ($result['success']) {
                    
                    $responseArray['status'] = STATUS_OK;
                    $responseArray['message'] = 'Account Deleted successfully';
                    echo json_encode($responseArray);exit;
                   
                } else {
                    $responseArray['status'] = 400;
                    $responseArray['message'] = $result['message'];
                    echo json_encode($responseArray);exit;
                    
                }
            }
        }
    }

}