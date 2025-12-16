<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model 
{
    
   
    public function is_mobileExist($phone_number, $user_id=NULL)
    {
        $this->db->select('user_phone_number');
        $this->db->from('tb_user');
        if($phone_number != "")
            $this->db->where('user_phone_number', $phone_number);
        if($user_id != "")
            $this->db->where('user_id!=', $user_id);
        $this->db->where('status',1);
        $res = $this->db->get();
        if($res->num_rows() > 0)
        {
            $data = $res->row_array();
            $value = 1;
        }
        else $value = 0;
        return $value;
    }
    
    public function is_emailExist($email,$user_id)
    {
        $this->db->select('email_id');
        $this->db->from('tb_user');
        if($email != "")
            $this->db->where('email_id', $email);
        if($user_id != "")
            $this->db->where('user_id!=', $user_id);
        $this->db->where('status',1);
        $res = $this->db->get();
        //echo $this->db->last_query(); die;
        if($res->num_rows() > 0)
        {
            $data = $res->row_array();
            $value = 1;
        }
        else $value = 0;
        return $value;
    }
    public function user_active_deactive($user_id)
	{
		$this->db->select('status');
		$this->db->from('tb_user');
		$this->db->where('user_id', $user_id);
		$this->db->order_by('user_id', 'DESC');
		$this->db->limit(1);
		$res = $this->db->get();
	    if($res->num_rows() > 0)
	    {
	        $data = $res->row_array();
	        $ret = $data['status'];
	    }
	    else $ret = 0;
	    return $ret;
	}
    public function verify_otp($country_code,$phone_number,$otp)
    {
        $this->db->select('otp');
        $this->db->from('tb_otp_verification');
        $this->db->where('country_code',$country_code);
        $this->db->where('phone_number',$phone_number);
        $this->db->order_by('created_time','Desc');
        $this->db->limit(1);
        $res = $this->db->get(); 
       // print_r($this->db->last_query()); die;
       $data = $res->row_array();
            
        if($otp == $data['otp'])
        {
            
            return true;
        }
       else
            return false;
    }
    public function check_login($country_code,$phone_number)
    {
        $this->db->select('user_id');
        $this->db->from('tb_user');
        $this->db->where('country_code',$country_code);
        $this->db->where('phone_number',$phone_number);
        $res = $this->db->get(); 
    // print_r($this->db->last_query()); die;
        if($res->num_rows() > 0)
        {
            $data = $res->row_array();
            return $data['user_id'];
        }
       else
            return false;
    }
   
    
    public function subscription_plans($user_id)
    {
        $this->db->select('user_id');
        $this->db->from('user_subscriptions');
        $this->db->where('user_id',$user_id);
        $this->db->where('transaction_status','SUCCESS');
        $res = $this->db->get();
        if($res->num_rows() > 0)
        {
            $this->db->select('subscription_id,subscription_title,duration,cost');
            $this->db->from('subscription_plans');
            $this->db->where('cost !=','0');
            $ret = $this->db->get();
            return $ret->result_array();
        }
        else
        {
            $this->db->select('subscription_id,subscription_title,duration,cost');
            $this->db->from('subscription_plans');
            $this->db->where('cost !=','0');
            $ret = $this->db->get();
            return $ret->result_array();
        }
        
    }
    public function user_subscription_details($user_id)
    {
        $this->db->select('subscription_id,subscription_end_date');
        $this->db->from('user_subscriptions');
        $this->db->where('user_id',$user_id);
        $this->db->order_by('subscription_start_date','Desc');
        $this->db->limit(1);
        $res = $this->db->get();
        return $res->result_array();
    }
    public function get_user_details($user_id)
    {
        $this->db->select('tb_user.*,tb_state_list.state_id,tb_state_list.state,tb_city_list.city_name,tb_city_list.city_id');
        $this->db->from('tb_user');
        $this->db->join('tb_state_list', 'tb_user.state_id = tb_state_list.state_id', 'left');
        $this->db->join('tb_city_list', 'tb_user.city_id = tb_city_list.city_id', 'left');
        $this->db->where('user_id',$user_id);
        $res = $this->db->get();
        return $res->result_array();
    }
 
//      public function government_job_list($userId,$category_id,$sub_category_id,$pagination,$search_param)
//     {
//         $data = [];
//         $this->db->select('tb_government_jobs.govt_job_id,job_title,no_of_vacancies, qualification_ids,job_url,job_description,display_image,category_name,sub_category_name,DATE_FORMAT(tb_government_jobs.created_datetime,"%d %b %Y") as job_created_datetime,GROUP_CONCAT(tb_qualifications.qualification_name) as job_qualifications');
//         $this->db->from('tb_government_jobs');
//         $this->db->join('tb_category', 'tb_government_jobs.category_id = tb_category.category_id', 'left');
//         $this->db->join('tb_sub_category', 'tb_government_jobs.sub_category_id = tb_sub_category.sub_category_id', 'left');
        
//         $this->db->join('tb_government_job_qualification', 'tb_government_jobs.govt_job_id = tb_government_job_qualification.govt_job_id', 'left');
//         $this->db->join('tb_qualifications', 'tb_government_job_qualification.qualification_id = tb_qualifications.qualification_id');
         
//         $this->db->where('tb_government_jobs.category_id',$category_id);
//         $this->db->where('tb_government_jobs.sub_category_id',$sub_category_id);
//         if($search_param)  $this->db->like('tb_government_jobs.job_title', $search_param);
//         $this->db->group_by('tb_government_jobs.govt_job_id');
//         $this->db->order_by('tb_government_jobs.created_datetime','Desc');
        
        	

        
        
//         if($pagination['per_page'])
//             $this->db->limit($pagination['per_page'], $pagination['offset']);
//             $res = $this->db->get(); 
//         $data = $res->result_array();  
       
//         foreach($data as $key => $row)
// 		{
// 		    $iswishlisted = $this->Common_model->get_value('tb_whishlist',['user_id'=>$userId,'category_id' => $category_id,'sub_category_id' => $sub_category_id,'job_id'=>$row['govt_job_id']],'status');
		  
// 		    $data[$key]['is_wishlisted'] = ($iswishlisted == '')?0:$iswishlisted;
		    
// 		}
// 			return $data;
//     }
     public function government_job_list($userId,$category_id,$sub_category_id,$pagination,$search_param)
    {
        $data = [];
        $this->db->select('tb_government_jobs.govt_job_id,tb_government_jobs.user_id,job_title,job_url,job_description,display_image,category_name,sub_category_name,DATE_FORMAT(tb_government_jobs.created_datetime,"%d %b %Y") as job_created_datetime,u.full_name,u.user_image');
        $this->db->from('tb_government_jobs');
        $this->db->join('tb_user u', 'tb_government_jobs.user_id = u.user_id', 'left');

        $this->db->join('tb_category', 'tb_government_jobs.category_id = tb_category.category_id', 'left');
        $this->db->join('tb_sub_category', 'tb_government_jobs.sub_category_id = tb_sub_category.sub_category_id', 'left');
        $this->db->where('tb_government_jobs.status',1);


        $this->db->where('tb_government_jobs.category_id',$category_id);
        $this->db->where('tb_government_jobs.sub_category_id',$sub_category_id);
        
        if($search_param)  $this->db->like('tb_government_jobs.job_title', $search_param);
        $this->db->group_by('tb_government_jobs.govt_job_id');
        $this->db->order_by('tb_government_jobs.created_datetime','Desc');
        if($pagination['per_page'])
            $this->db->limit($pagination['per_page'], $pagination['offset']);
            $res = $this->db->get(); 
        $data = $res->result_array();  
       
        foreach($data as $key => $row)
		{
		    $iswishlisted = $this->Common_model->get_value('tb_whishlist',['user_id'=>$userId,'category_id' => $category_id,'sub_category_id' => $sub_category_id,'job_id'=>$row['govt_job_id']],'status');
		  
		    $data[$key]['is_wishlisted'] = ($iswishlisted == '')?0:$iswishlisted;
		    
		}
			return $data;
    }
     
public function private_job_list($userId, $category_id, $sub_category_id, $job_type, $pagination, $search_param)
{
    // $data = [];
    // $this->db->select('tb_private_jobs.private_job_id,tb_private_jobs.user_id,u.full_name,u.user_image, u.phone_number, job_title, no_of_vacancies, job_location, job_description, employer_name, display_image, job_type, category_name, sub_category_name, DATE_FORMAT(tb_private_jobs.created_datetime,"%d %b %Y") as job_created_datetime, tb_qualifications.qualification_id, qualification_ids, GROUP_CONCAT(tb_qualifications.qualification_name) as job_qualifications, tb_private_jobs.category_id, tb_private_jobs.sub_category_id');
    // $this->db->from('tb_private_jobs');
    //         $this->db->join('tb_user u', 'tb_private_jobs.user_id = u.user_id', 'left');

    // $this->db->join('tb_category', 'tb_private_jobs.category_id = tb_category.category_id', 'left');
    // $this->db->join('tb_sub_category', 'tb_private_jobs.sub_category_id = tb_sub_category.sub_category_id', 'left');

    // $this->db->join('tb_private_job_qualification', 'tb_private_jobs.private_job_id = tb_private_job_qualification.private_job_id', 'left');
    // $this->db->join('tb_qualifications', 'tb_private_job_qualification.qualification_id = tb_qualifications.qualification_id', 'left');

    // if (!empty($job_type)) {
    //     $this->db->where('tb_private_jobs.job_type', $job_type);
    // }

    // $this->db->where('tb_private_jobs.category_id', $category_id);
    // $this->db->where('tb_private_jobs.sub_category_id', $sub_category_id);

    // if ($search_param) {
    //     $this->db->like('tb_private_jobs.job_title', $search_param);
    // }
    
    // // Apply status=1 condition
    // $this->db->where('tb_private_jobs.status', 1);

    // $this->db->group_by('tb_private_jobs.private_job_id,tb_private_jobs.user_id, name, phone_number, tb_private_jobs.job_title, phone_number, no_of_vacancies, job_location, tb_private_jobs.job_description, employer_name, display_image, job_type, category_name, sub_category_name, tb_private_jobs.created_datetime, tb_qualifications.qualification_id, qualification_ids, tb_private_jobs.category_id, tb_private_jobs.sub_category_id');
    // $this->db->order_by('tb_private_jobs.created_datetime', 'desc');

    // if ($pagination['per_page']) {
    //     $this->db->limit($pagination['per_page'], $pagination['offset']);
    // }

    // $res = $this->db->get();
    // $data = $res->result_array();
    
    // foreach ($data as $key => $row) {
    //     $iswishlisted = $this->Common_model->get_value('tb_whishlist', ['user_id' => $userId, 'category_id' => $category_id, 'sub_category_id' => $sub_category_id, 'job_id' => $row['private_job_id']], 'status');
    //     $data[$key]['is_wishlisted'] = ($iswishlisted == '') ? 0 : $iswishlisted;

    //     $this->db->select('image_id, image_name');
    //     $this->db->from('tb_job_images');
    //     $this->db->where('job_id', $row['private_job_id']);
    //     $this->db->where('category_id', $row['category_id']);
    //     $this->db->where('sub_category_id', $row['sub_category_id']);
    //     $this->db->where('status', 1); // Apply status=1 condition
    //     $res1 = $this->db->get();
    //     $data[$key]['post_images'] = $res1->result_array();
    // }

    // return $data;
    
        $data = [];
    $this->db->select('
        tb_private_jobs.private_job_id,
        tb_private_jobs.user_id,
        u.full_name,
        u.user_image,
        u.phone_number,
        job_title,
        no_of_vacancies,
        job_location,
        job_description,
        employer_name,
        display_image,
        job_type,
        category_name,
        sub_category_name,
        DATE_FORMAT(tb_private_jobs.created_datetime,"%d %b %Y") as job_created_datetime,
        tb_private_jobs.category_id,
        tb_private_jobs.sub_category_id,
        GROUP_CONCAT(DISTINCT tb_qualifications.qualification_id) as qualification_ids,
        GROUP_CONCAT(DISTINCT tb_qualifications.qualification_name) as job_qualifications
    ');
    $this->db->from('tb_private_jobs');
    $this->db->join('tb_user u', 'tb_private_jobs.user_id = u.user_id', 'left');
    $this->db->join('tb_category', 'tb_private_jobs.category_id = tb_category.category_id', 'left');
    $this->db->join('tb_sub_category', 'tb_private_jobs.sub_category_id = tb_sub_category.sub_category_id', 'left');
    $this->db->join('tb_private_job_qualification', 'tb_private_jobs.private_job_id = tb_private_job_qualification.private_job_id', 'left');
    $this->db->join('tb_qualifications', 'tb_private_job_qualification.qualification_id = tb_qualifications.qualification_id', 'left');
    
    if (!empty($job_type)) {
        $this->db->where('tb_private_jobs.job_type', $job_type);
    }
    
    $this->db->where('tb_private_jobs.category_id', $category_id);
    $this->db->where('tb_private_jobs.sub_category_id', $sub_category_id);
    
    if ($search_param) {
        $this->db->like('tb_private_jobs.job_title', $search_param);
    }
    
    // Apply status=1 condition
    $this->db->where('tb_private_jobs.status', 1);
    
    $this->db->group_by('
        tb_private_jobs.private_job_id,
        tb_private_jobs.user_id,
        u.full_name,
        u.user_image,
        u.phone_number,
        job_title,
        no_of_vacancies,
        job_location,
        job_description,
        employer_name,
        display_image,
        job_type,
        category_name,
        sub_category_name,
        tb_private_jobs.created_datetime,
        tb_private_jobs.category_id,
        tb_private_jobs.sub_category_id
    ');
    $this->db->order_by('tb_private_jobs.created_datetime', 'desc');
    
    if ($pagination['per_page']) {
        $this->db->limit($pagination['per_page'], $pagination['offset']);
    }
    
    $res = $this->db->get();
    $data = $res->result_array();
    
    foreach ($data as $key => $row) {
        $iswishlisted = $this->Common_model->get_value('tb_whishlist', ['user_id' => $userId, 'category_id' => $category_id, 'sub_category_id' => $sub_category_id, 'job_id' => $row['private_job_id']], 'status');
        $data[$key]['is_wishlisted'] = ($iswishlisted == '') ? 0 : $iswishlisted;
    
        $this->db->select('image_id, image_name');
        $this->db->from('tb_job_images');
        $this->db->where('job_id', $row['private_job_id']);
        $this->db->where('category_id', $row['category_id']);
        $this->db->where('sub_category_id', $row['sub_category_id']);
        $this->db->where('status', 1); // Apply status=1 condition
        $res1 = $this->db->get();
        $data[$key]['post_images'] = $res1->result_array();
    }
    
    return $data;
}

 public function institute_job_list($userId, $category_id, $sub_category_id, $pagination, $search_param)
{
    $data = [];

    $this->db->select('tb_institute.institute_id,tb_institute.user_id, institute_name, about_institute, institute_location, display_image, category_name,u.full_name,u.user_image, sub_category_name, tb_institute.category_id, tb_institute.sub_category_id, DATE_FORMAT(tb_institute.created_datetime,"%d %b %Y") as job_created_datetime, tb_institute.courses_offered');
    $this->db->from('tb_institute');
            $this->db->join('tb_user u', 'tb_institute.user_id = u.user_id', 'left');

    $this->db->join('tb_category', 'tb_institute.category_id = tb_category.category_id', 'left');
    $this->db->join('tb_sub_category', 'tb_institute.sub_category_id = tb_sub_category.sub_category_id', 'left');

    if ($search_param) {
        $this->db->like('tb_institute.institute_name', $search_param);
    }

    if ($this->input->post('get_all_data') == 'Yes') {
        $this->db->group_by('tb_institute.institute_id');
    } else {
        $this->db->where('tb_institute.category_id', $category_id);
        $this->db->where('tb_institute.sub_category_id', $sub_category_id);
        $this->db->group_by('tb_institute.institute_id');
    }
    $this->db->where('tb_institute.status',1);
    $this->db->order_by('tb_institute.created_datetime', 'desc');

    if ($pagination['per_page']) {
        $this->db->limit($pagination['per_page'], $pagination['offset']);
    }

    $res = $this->db->get();  
    $data = $res->result_array();

    foreach ($data as $key => $row) {
        $iswishlisted = $this->Common_model->get_value('tb_whishlist', ['user_id' => $userId, 'category_id' => $category_id, 'sub_category_id' => $sub_category_id, 'job_id' => $row['institute_id']], 'status');
        $data[$key]['is_wishlisted'] = ($iswishlisted == '') ? "0" : $iswishlisted;

        $this->db->select('image_id, image_name');
        $this->db->from('tb_job_images');
        $this->db->where('job_id', $row['institute_id']);
        $this->db->where('category_id', $row['category_id']);
        $this->db->where('sub_category_id', $row['sub_category_id']);
        $this->db->where('status', 1);
        $res1 = $this->db->get();
        $data[$key]['post_images'] = $res1->result_array();
    }

    return $data;
}

     public function video_post_list($userId,$category_id,$sub_category_id,$pagination,$search_param)
    {
        $data = [];
        $this->db->select('tb_videos.video_id,tb_videos.user_id,tutorial_name,u.full_name,u.user_image,source,youtube_url,description,location,category_name,sub_category_name,tb_videos.category_id,tb_videos.sub_category_id,DATE_FORMAT(tb_videos.created_datetime,"%d %b %Y") as job_created_datetime');
        $this->db->from('tb_videos');
                $this->db->join('tb_user u', 'tb_videos.user_id = u.user_id', 'left');

        $this->db->join('tb_category', 'tb_videos.category_id = tb_category.category_id', 'left');
        $this->db->join('tb_sub_category', 'tb_videos.sub_category_id = tb_sub_category.sub_category_id', 'left');
        $this->db->where('tb_videos.status',1);
         if($this->input->post('get_all_data') == 'Yes') {
            $this->db->order_by('tb_videos.created_datetime','Desc');
         }else {
            $this->db->where('tb_videos.category_id',$category_id);
            $this->db->where('tb_videos.sub_category_id',$sub_category_id);
            
            $this->db->order_by('tb_videos.created_datetime','Desc');
         }
         if($search_param)  $this->db->like('tb_videos.tutorial_name', $search_param);
         if($pagination['per_page'])
            $this->db->limit($pagination['per_page'], $pagination['offset']);
        $res = $this->db->get(); 
        $data = $res->result_array();   
        foreach($data as $key => $row)
		{
		    // --- Generate YouTube thumbnail only ---
            $thumbnail = '';
            $video_id = null;
        
            if (!empty($row['youtube_url'])) {
                // Extract video ID from any YouTube URL format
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
        
            $data[$key]['video_thumbnail'] = $thumbnail;
            
        
		    $iswishlisted = $this->Common_model->get_value('tb_whishlist',['user_id'=>$userId,'category_id' => $category_id,'sub_category_id' => $sub_category_id,'job_id'=>$row['video_id']],'status');
		    $data[$key]['is_wishlisted'] = ($iswishlisted == '')?0:$iswishlisted;
		}
		return $data;
    }
    public function current_affairs_post_list($category_id,$sub_category_id,$pagination,$search_param)
    {
        $this->db->select('current_affairs_id,tb_current_affairs.user_id,tb_user.user_id,u.full_name,job_location,u.user_image,title,description,url,display_image,category_name,sub_category_name,DATE_FORMAT(tb_current_affairs.created_datetime,"%d %b %Y") as job_created_datetime, 22 as view_count');
        $this->db->from('tb_current_affairs');
                $this->db->join('tb_user u', 'tb_current_affairs.user_id = u.user_id', 'left');

        $this->db->join('tb_user', 'tb_current_affairs.user_id = tb_user.user_id', 'left');
        $this->db->join('tb_category', 'tb_current_affairs.category_id = tb_category.category_id', 'left');
        $this->db->join('tb_sub_category', 'tb_current_affairs.sub_category_id = tb_sub_category.sub_category_id', 'left');
        $this->db->where('tb_current_affairs.status',1);
        if($this->input->post('get_all_data') == 'Yes') {
        $this->db->order_by('tb_current_affairs.created_datetime','Desc');
        }else {
        $this->db->where('tb_current_affairs.category_id',$category_id);
        $this->db->where('tb_current_affairs.sub_category_id',$sub_category_id);
        $this->db->order_by('tb_current_affairs.created_datetime','Desc');
        }
        if($search_param)  $this->db->like('tb_current_affairs.title', $search_param);
        if($pagination['per_page'])
            $this->db->limit($pagination['per_page'], $pagination['offset']);
        $res = $this->db->get(); 
       // echo $this->db->last_query(); die;
        return $res->result_array();
    }
    public function results_post_list($pagination, $search_param, $userId)
{
    $this->db->select('results_id, exam_name, u.full_name,u.user_image,u.user_id,results_url,description, job_location,DATE_FORMAT(tb_results.created_datetime,"%d %b %Y") as created_datetime, modified_time, tb_results.status');
    $this->db->from('tb_results');
            $this->db->join('tb_user u', 'tb_results.user_id = u.user_id', 'left');
                    $this->db->where('tb_results.status',1);


    if ($search_param)  
        $this->db->like('exam_name', $search_param);
    $this->db->order_by('tb_results.created_datetime', 'DESC');
             if($search_param)  $this->db->like('tb_results.exam_name', $search_param);

    
    if ($pagination['per_page'])
        $this->db->limit($pagination['per_page'], $pagination['offset']);
    $res = $this->db->get(); 
    $results = $res->result_array();   
    
    foreach ($results as $key => $row) {
        // Get wishlisted status for the result
        $isWishlisted = $this->Common_model->get_value('tb_whishlist', [
            'user_id' => $userId,
            'category_id' => 7, // Assuming category ID for results is 7
            'sub_category_id' => 0, // Assuming there's no sub-category for results
            'job_id' => $row['results_id']
        ], 'status');
          
        // Set wishlisted status for the result
        $results[$key]['is_wishlisted'] = ($isWishlisted == '') ? "0" : $isWishlisted;
        $results[$key]['sub_category_id']="0";
        $results[$key]['image']="https://urcareer.co.in/admin/uploads/cat_res.svg";
    }
    
    return $results;
}

    //
    public function questionnaire_jobs_list($category_id,$sub_category_id,$pagination,$search_param)
    {
$this->db->select("questionnaire_id, tb_user.user_id, full_name, user_image, job_location, description,url,title,display_image, is_seen, category_name, sub_category_name, DATE_FORMAT(tb_questionnaire.created_datetime, '%d-%b-%Y') as job_created_datetime, tb_questionnaire.modified_time, tb_questionnaire.status");
        $this->db->from('tb_questionnaire ');
        $this->db->join('tb_user', 'tb_questionnaire.user_id = tb_user.user_id', 'left');
        $this->db->join('tb_category', 'tb_questionnaire.category_id = tb_category.category_id', 'left');
        $this->db->join('tb_sub_category', 'tb_questionnaire.sub_category_id = tb_sub_category.sub_category_id', 'left');
            $this->db->where('tb_questionnaire.status',1);

         if($this->input->post('get_all_data') == 'Yes') {
            $this->db->order_by('tb_questionnaire.created_datetime','Desc');
         }else{
        $this->db->where('tb_questionnaire.category_id',$category_id);
        $this->db->where('tb_questionnaire.sub_category_id',$sub_category_id);
        $this->db->order_by('tb_questionnaire.created_datetime','Desc');
         }
                  if($search_param)  $this->db->like('tb_questionnaire.title', $search_param);

         if($pagination['per_page'])
            $this->db->limit($pagination['per_page'], $pagination['offset']);
        $res = $this->db->get(); 
        //echo $this->db->last_query(); die;
        return $res->result_array();
    }
    //
    public function questionnaire_answers_list($post_id){
      $this->db->select('tb_answers.answer_id, tb_user.full_name, tb_answers.answer, DATE_FORMAT(tb_answers.created_datetime,"%d %b %Y")as created_datetime');
        $this->db->from('tb_answers');
        $this->db->join('tb_user', 'tb_answers.user_id = tb_user.user_id');
        $this->db->join('tb_questionnaire', 'tb_questionnaire.questionnaire_id = tb_answers.post_id');
        $this->db->where('tb_answers.post_id', $post_id);
   
        $query = $this->db->get();
        return $query->result();
        

        
    }
    
     public function questionnaire_mypost_list($userId,$pagination)
    {
        $this->db->select('questionnaire_id,tb_questionnaire.job_location,tb_user.user_id,full_name,user_image,url,description,display_image,is_seen,title,category_name,sub_category_name,DATE_FORMAT(tb_questionnaire.created_datetime,"%d %b %Y") as job_created_datetime,tb_questionnaire.modified_time,tb_questionnaire.status,tb_questionnaire.category_id,tb_questionnaire.sub_category_id');
        $this->db->from('tb_questionnaire');
        $this->db->join('tb_user', 'tb_questionnaire.user_id = tb_user.user_id', 'left');
        $this->db->join('tb_category', 'tb_questionnaire.category_id = tb_category.category_id', 'left');
        $this->db->join('tb_sub_category', 'tb_questionnaire.sub_category_id = tb_sub_category.sub_category_id', 'left');
        
        $this->db->where("tb_questionnaire.user_id",$userId);
        $this->db->where("tb_questionnaire.status",1);
        

         if($pagination['per_page'])
            $this->db->limit($pagination['per_page'], $pagination['offset']);
            $this->db->order_by('tb_questionnaire.created_datetime','desc');
        $res = $this->db->get(); #echo $this->db->last_query(); die;
        
        $data= $res->result_array();
          foreach ($data as $key => $row) {
        $this->db->select('image_id, image_name');
        $this->db->from('tb_job_images');
        $this->db->where('job_id', $row['book_id']);
        $this->db->where('category_id', $row['category_id']);
        $res1 = $this->db->get();
        $postImages = $res1->result_array();
        
       
            $data[$key]['post_images'] = $postImages;}
            return $data;
        
    }
    //
public function instant_jobs_list($category_id, $sub_category_id, $userId, $pagination)
{
    $this->db->select('tb_instant_jobs.instant_job_id,u.full_name,u.user_image,u.user_id, display_image, category_name, sub_category_name, DATE_FORMAT(tb_instant_jobs.created_datetime, "%d-%b-%Y") as job_created_datetime, tb_instant_jobs.status, tb_instant_jobs.category_id, tb_instant_jobs.sub_category_id');
    $this->db->from('tb_instant_jobs');
            $this->db->join('tb_user u', 'tb_instant_jobs.user_id = u.user_id', 'left');

    $this->db->join('tb_category', 'tb_instant_jobs.category_id = tb_category.category_id', 'left');
    $this->db->join('tb_sub_category', 'tb_instant_jobs.sub_category_id = tb_sub_category.sub_category_id', 'left');
    $this->db->where('tb_instant_jobs.status', 1);

    if ($this->input->post('get_all_data') == 'Yes') {
        $this->db->order_by('tb_instant_jobs.created_datetime', 'Desc');
    } else {
        $this->db->where('tb_instant_jobs.category_id', $category_id);
        $this->db->where('tb_instant_jobs.sub_category_id', $sub_category_id);
        $this->db->order_by('tb_instant_jobs.created_datetime', 'Desc');
    }

    if ($pagination['per_page']) {
        $this->db->limit($pagination['per_page'], $pagination['offset']);
    }

    $res = $this->db->get();
    $data = $res->result_array();
    foreach ($data as $key => $row) {
        $iswishlisted = $this->Common_model->get_value('tb_whishlist', [
            'user_id' => $userId,
            'category_id' => $row['category_id'],
            'sub_category_id' => $row['sub_category_id'],
            'job_id' => $row['instant_job_id']
        ], 'status');

        $data[$key]['is_wishlisted'] = ($iswishlisted == '') ? '0' : $iswishlisted;
    }

    return $data;
}

                      

   public function book_post_list($pagination, $userId,$search_param)
{
    $data = [];
    $this->db->select('tb_books_post.*,u.full_name,u.user_id,u.user_image');
    $this->db->from('tb_books_post');
    $this->db->join('tb_user u','tb_books_post.user_id = u.user_id','left');
    $this->db->order_by('tb_books_post.created_datetime', 'DESC');
    $this->db->where('tb_books_post.status',1);
     if($search_param)  $this->db->like('tb_books_post.book_title', $search_param);

    
    if ($pagination['per_page'])
        $this->db->limit($pagination['per_page'], $pagination['offset']);
    $res = $this->db->get(); 
    $data = $res->result_array();   
    
    foreach ($data as $key => $row) {
        // Get wishlisted status for the book
        $iswishlisted = $this->Common_model->get_value('tb_whishlist', [
            'user_id' => $userId,
            'category_id' => $row['category_id'], // Assuming this is the category ID of the book
            'sub_category_id' => 0, // Assuming this is the sub-category ID of the book
            'job_id' => $row['book_id']
        ], 'status');
          
        // Set wishlisted status for the book
        $data[$key]['is_wishlisted'] = ($iswishlisted == '') ? 0 : $iswishlisted;
        $data[$key]['sub-category_id']="0";
        
        
        
        // Get images for the book
        $this->db->select('image_id, image_name');
        $this->db->from('tb_job_images');
        $this->db->where('job_id', $row['book_id']);
        $this->db->where('category_id', 4);
        $this->db->where('status', 1);
        
        $res1 = $this->db->get();
        $data[$key]['post_images'] = $res1->result_array();
    }
    return $data;
}

    //
     public function my_post_listtt($userId,$pagination)
    {
  
        $this->db->select('job_title as title,job_description,display_image, tb_category.category_id,tb_category.category_name,  tb_sub_category.sub_category_id,tb_sub_category.sub_category_name,tb_government_jobs.created_datetime,modified_time,tb_government_jobs.status');
       // $this->db->distinct();
        $this->db->from("tb_government_jobs");
        $this->db->join('tb_category', 'tb_government_jobs.category_id = tb_category.category_id', 'left');
        $this->db->join('tb_sub_category', 'tb_government_jobs.sub_category_id = tb_sub_category.sub_category_id', 'left');
        $this->db->where("user_id",$userId);
        $query1 = $this->db->get_compiled_select(); 
    
        $this->db->select('job_title as title,job_description,display_image, tb_category.category_id,tb_category.category_name,  tb_sub_category.sub_category_id,tb_sub_category.sub_category_name,tb_private_jobs.created_datetime,modified_time,tb_private_jobs.status');
        //$this->db->distinct();
        $this->db->from("tb_private_jobs");
        $this->db->join('tb_category', 'tb_private_jobs.category_id = tb_category.category_id', 'left');
        $this->db->join('tb_sub_category', 'tb_private_jobs.sub_category_id = tb_sub_category.sub_category_id', 'left');
        $this->db->where("user_id",$userId);
        $query2 = $this->db->get_compiled_select();
        
       /* $this->db->select('institute_name as title,about_institute as job_description,display_image, tb_category.category_id,tb_category.category_name,  tb_sub_category.sub_category_id,tb_sub_category.sub_category_name,tb_institute.created_datetime,modified_time,tb_institute.status');
       // $this->db->distinct();
        $this->db->from("tb_institute");
        $this->db->join('tb_category', 'tb_institute.category_id = tb_category.category_id', 'left');
        $this->db->join('tb_sub_category', 'tb_institute.sub_category_id = tb_sub_category.sub_category_id', 'left');
        $this->db->where("user_id",$userId);
        $query3 = $this->db->get_compiled_select();
        
        $this->db->select('book_title as title,description as job_description,display_image, tb_books_post.created_datetime,modified_time,tb_books_post.status');
        //$this->db->distinct(); 
        $this->db->from("tb_books_post");
        $this->db->where("user_id",$userId);
        $query4 = $this->db->get_compiled_select();
        
        $this->db->select('title as title,description as job_description,display_image, tb_category.category_id,tb_category.category_name, tb_sub_category.sub_category_id,tb_sub_category.sub_category_name,tb_current_affairs.created_datetime,modified_time,tb_current_affairs.status');
        //$this->db->distinct(); 
        $this->db->from("tb_current_affairs");
        $this->db->join('tb_category', 'tb_current_affairs.category_id = tb_category.category_id', 'left');
        $this->db->join('tb_sub_category', 'tb_current_affairs.sub_category_id = tb_sub_category.sub_category_id', 'left');
        $this->db->where("user_id",$userId);
        $query5 = $this->db->get_compiled_select();
        
         $this->db->select('tutorial_name as title,description as job_description,youtube_url as display_image, video_id as category_id, video_id as sub_category_id,tb_category.category_id,tb_category.category_name, tb_sub_category.sub_category_id,tb_sub_category.sub_category_name,tb_videos.created_datetime,tb_videos.modified_time,tb_videos.status');
        //$this->db->distinct(); 
        $this->db->from("tb_videos");
        $this->db->join('tb_category', 'tb_videos.category_id = tb_category.category_id', 'left');
        $this->db->join('tb_sub_category', 'tb_videos.sub_category_id = tb_sub_category.sub_category_id', 'left');
        $this->db->where("user_id",$userId);
        $query6 = $this->db->get_compiled_select();
        
         $this->db->select('exam_name as title,results_url as job_description,results_url as display_image, results_id as category_id, results_id as sub_category_id,tb_results.created_datetime,modified_time,tb_results.status');
        //$this->db->distinct(); 
        $this->db->from("tb_results");
        $this->db->where("user_id",$userId);
        $query7 = $this->db->get_compiled_select();
        
        $this->db->select('description as title,description as job_description,image as display_image,  tb_category.category_id,tb_category.category_name,  tb_sub_category.sub_category_id,tb_sub_category.sub_category_name,tb_questionnaire.created_datetime,modified_time,tb_questionnaire.status');
        $this->db->from("tb_questionnaire");
        $this->db->join('tb_category', 'tb_questionnaire.category_id = tb_category.category_id', 'left');
        $this->db->join('tb_sub_category', 'tb_questionnaire.sub_category_id = tb_sub_category.sub_category_id', 'left');
        $this->db->where("user_id",$userId);
        $query8 = $this->db->get_compiled_select();
        
        $this->db->select('instant_job_id as title, instant_job_id as job_description,display_image,  tb_category.category_id,tb_category.category_name,  tb_sub_category.sub_category_id,tb_sub_category.sub_category_name,tb_instant_jobs.created_datetime,modified_time,tb_instant_jobs.status');
        $this->db->from("tb_instant_jobs");
         $this->db->join('tb_category', 'tb_instant_jobs.category_id = tb_category.category_id', 'left');
        $this->db->join('tb_sub_category', 'tb_instant_jobs.sub_category_id = tb_sub_category.sub_category_id', 'left');
        $this->db->where("user_id",$userId);
        $query9 = $this->db->get_compiled_select();*/
    
       /* if($pagination['per_page'])
        {
            $limit = ' LIMIT '.$pagination['offset'].', '.$pagination['per_page'].' ';
            
            $res = $this->db->query($query1 . ' UNION ' . $query2 . ' UNION ' . $query3.' UNION '. $query4.' UNION '. $query5.' UNION '. $query6.' UNION '. $query7. ' UNION '. $query8. ' UNION '. $query9.$limit);
        }
        else
        {
            $res = $this->db->query($query1 . ' UNION ' . $query2 . ' UNION ' . $query3.' UNION ' . $query4.' UNION ' . $query5.' UNION ' .  query6.' UNION ' . $query7. ' UNION '. $query8.' UNION '. query9);
        }*/
          //print_r($this->db->last_query());   die;
        $limit = ' LIMIT '.$pagination['offset'].', '.$pagination['per_page'].' ';
            
        $res = $this->db->query($query1 . ' UNION ' . $query2 .$limit);
        return $res->result_array();
        
        
    }
     public function my_post_list_backup($userId,$pagination)
    {
        $this->db->select('
        u.user_id,u.full_name,g.job_title,g.job_description,g.display_image,g.created_datetime,g.modified_time,g.status,
        p.job_title,p.job_description,p.display_image,
        i.institute_name,i.mobile,i.about_institute,i.institute_location,
        b.book_title,b.book_price,b.description,b.language
        ');
        $this->db->from("tb_user u");
        $this->db->join('tb_government_jobs g', 'u.user_id = g.user_id', 'left');
        $this->db->join('tb_private_jobs p', 'u.user_id = p.user_id', 'left');
         $this->db->join('tb_institute i', 'u.user_id = i.user_id', 'left');
        $this->db->join('tb_books_post b', 'u.user_id = b.user_id', 'left');
        
      
        $this->db->where("u.user_id",$userId);
        $res = $this->db->get();
        //echo $this->db->last_query(); die;
        return $res->result_array();
    }
    //
    public function comments($post_id)
    {
        $this->db->select('tb_post_comments.*,tb_user.full_name,IFNULL(tb_user.user_image,"") as user_image');
        $this->db->from('tb_post_comments');
        $this->db->join('tb_user','tb_user.user_id = tb_post_comments.user_id');
        $this->db->where('tb_post_comments.post_id',$post_id);
        $this->db->where('tb_post_comments.status',1);
        $this->db->order_by('tb_post_comments.created_datetime','desc');
        $res = $this->db->get();
       //echo $this->db->last_query(); die;
        return $res->result_array();
    }
    
    
    
    public function my_post_list($userId,$pagination)
    {
  
        $this->db->select('g.job_title,g.job_description,g.display_image, c.category_id,c.category_name,s.sub_category_id,s.sub_category_name,g.created_datetime,g.modified_time,g.status');
        $this->db->from("tb_government_jobs g");
        $this->db->join('tb_category c', 'g.category_id = c.category_id', 'left');
        $this->db->join('tb_sub_category s', 'g.sub_category_id = s.sub_category_id', 'left');
        $this->db->where("user_id",$userId);
        $query1 = $this->db->get_compiled_select(); 
        
        $this->db->select('p.job_title,p.job_description,p.display_image, c.category_id,c.category_name,  s.sub_category_id,s.sub_category_name,p.created_datetime,p.modified_time,p.status');
        $this->db->from("tb_private_jobs p");
        $this->db->join('tb_category c', 'p.category_id = c.category_id', 'left');
        $this->db->join('tb_sub_category s', 'p.sub_category_id = s.sub_category_id', 'left');
        $this->db->where("user_id",$userId);
        $query2 = $this->db->get_compiled_select();
    
        $this->db->select('i.institute_name,i.about_institute,i.display_image, c.category_id,c.category_name,s.sub_category_id,s.sub_category_name,i.created_datetime,i.modified_time,i.status');
        $this->db->from("tb_institute i");
        $this->db->join('tb_category c', 'i.category_id = c.category_id', 'left');
        $this->db->join('tb_sub_category s', 'i.sub_category_id = s.sub_category_id', 'left');
        $this->db->where("user_id",$userId);
        $query3 = $this->db->get_compiled_select();
        
        $this->db->select('book_title,description,display_image,null,null,null,null, created_datetime,modified_time,status');
        //$this->db->distinct(); 
        $this->db->from("tb_books_post ");
        $this->db->where("user_id",$userId);
        $query4 = $this->db->get_compiled_select();
        
        
        $this->db->select('ca.title,ca.description,ca.display_image, c.category_id,c.category_name, s.sub_category_id,s.sub_category_name,ca.created_datetime,ca.modified_time,ca.status');
        //$this->db->distinct(); 
        $this->db->from("tb_current_affairs ca");
        $this->db->join('tb_category c', 'ca.category_id = c.category_id', 'left');
        $this->db->join('tb_sub_category s', 'ca.sub_category_id = s.sub_category_id', 'left');
        $this->db->where("user_id",$userId);
        $query5 = $this->db->get_compiled_select();
        
        $this->db->select('tutorial_name,description,youtube_url,null,null,null,null,created_datetime,modified_time,status');
        //$this->db->distinct(); 
        $this->db->from("tb_videos");
        $this->db->where("user_id",$userId);
        $query6 = $this->db->get_compiled_select();
        
        $this->db->select('exam_name,results_url,url,null,null,null,null,created_datetime,modified_time,status');
        //$this->db->distinct(); 
        $this->db->from("tb_results");
        $this->db->where("user_id",$userId);
        $query7 = $this->db->get_compiled_select();
        
        $this->db->select('null,q.description,q.image as display_image,  c.category_id,c.category_name,  s.sub_category_id,s.sub_category_name,q.created_datetime,q.modified_time,q.status');
        $this->db->from("tb_questionnaire q");
        $this->db->join('tb_category c', 'q.category_id = c.category_id', 'left');
        $this->db->join('tb_sub_category s', 'q.sub_category_id = s.sub_category_id', 'left');
        $this->db->where("user_id",$userId);
        $query8 = $this->db->get_compiled_select();
        
        $this->db->select('null, in.display_image,  c.category_id,c.category_name,  s.sub_category_id,s.sub_category_name,in.created_datetime,in.modified_time,in.status');
        $this->db->from("tb_instant_jobs in");
         $this->db->join('tb_category c', 'in.category_id = c.category_id', 'left');
        $this->db->join('tb_sub_category s', 'in.sub_category_id = s.sub_category_id', 'left');
        $this->db->where("user_id",$userId);
        $query9 = $this->db->get_compiled_select();
        
        if($pagination['per_page'])
        {
            $limit = ' LIMIT '.$pagination['offset'].', '.$pagination['per_page'].' ';
            
            $res = $this->db->query($query1 . ' UNION ' . $query2 . ' UNION ' . $query3.' UNION '. $query4.' UNION '. $query5.' UNION '. $query6.' UNION '. $query7. ' UNION '. $query8. ' UNION '. $query9.$limit);
        }
        else
        {
            $res = $this->db->query($query1 . ' UNION ' . $query2 . ' UNION ' . $query3.' UNION ' . $query4.' UNION ' . $query5.' UNION ' .  query6.' UNION ' . $query7. ' UNION '. $query8.' UNION '. query9);
        }
          print_r($this->db->last_query());   die;
        
        return $res->result_array();
        
        
    }
    public function get_user_notifications($userId)
    {
        $this->db->select('n.*,u.user_id,u.full_name,IFNULL(u.user_image,"") as user_image,c.category_id,c.category_name,s.sub_category_id,s.sub_category_name');
        $this->db->from('tb_user_notifications n');
        $this->db->join('tb_user u','n.user_id = u.user_id');
        $this->db->join('tb_category c', 'n.category_id = c.category_id', 'left');
        $this->db->join('tb_sub_category s', 'n.sub_category_id = s.sub_category_id', 'left');
        $this->db->where('n.user_id',$userId);
        $this->db->where('n.isDeleted','0');
        $this->db->order_by('n.created_datetime','desc');
        $res = $this->db->get(); #echo $this->db->last_query(); die;
     
        return $res->result_array();
    }
    ////////////////////////////
    
    public function govt_my_post($userId,$pagination)
    {
        
        $this->db->select('g.govt_job_id,g.job_title,g.job_description,g.display_image,g.no_of_vacancies,g.qualification_ids,g.job_url,c.category_id,c.category_name,s.sub_category_id,s.sub_category_name,DATE_FORMAT(g.created_datetime,"%d %b %Y") as job_created_datetime,g.status');
        $this->db->from("tb_government_jobs g");
        $this->db->join('tb_category c', 'g.category_id = c.category_id', 'left');
        $this->db->join('tb_sub_category s', 'g.sub_category_id = s.sub_category_id', 'left');
        // $this->db->join('tb_government_job_qualification q', 'g.govt_job_id = q.govt_job_id', 'left'); GROUP_CONCAT(qs.qualification_name) as job_qualifications, (old)
        // $this->db->join('tb_qualifications qs', 'q.qualification_id = qs.qualification_id');
        $this->db->where("user_id",$userId);
        $this->db->where('g.status',1);
        if($pagination['per_page']) {
          $this->db->limit($pagination['per_page'], $pagination['offset']);
        }
        $this->db->order_by('g.created_datetime','desc');
        $this->db->group_by('g.govt_job_id');
        $query = $this->db->get();
        //  print_r($this->db->last_query());die;

             $data = $query->result_array();
               foreach ($data as $key => $row) {
            $this->db->select('image_id, image_name');
            $this->db->from('tb_job_images');
            $this->db->where('job_id', $row['govt_job_id']);
            $this->db->where('category_id', $row['category_id']);
            $this->db->where('sub_category_id', $row['sub_category_id']);
            $this->db->where('status', 1);
            $res1 = $this->db->get();
            $data[$key]['post_images'] = $res1->result_array();
        
    }
         
        
        return $data;
    }
  public function private_my_post($userId, $pagination)
{
    $data = [];

    $this->db->select('p.private_job_id, p.job_title, p.name, p.phone_number, p.no_of_vacancies, p.job_location, p.job_description, p.display_image, p.job_type, 
      c.category_id, c.category_name, s.sub_category_id, s.sub_category_name,DATE_FORMAT(p.created_datetime,"%d %b %Y") as job_created_datetime, p.modified_time, p.status,
      qs.qualification_id, qualification_ids, GROUP_CONCAT(qs.qualification_name) as job_qualifications');
    $this->db->from("tb_private_jobs p");
    $this->db->join('tb_category c', 'p.category_id = c.category_id', 'left');
    $this->db->join('tb_sub_category s', 'p.sub_category_id = s.sub_category_id', 'left');
    $this->db->join('tb_private_job_qualification q', 'p.private_job_id = q.private_job_id', 'left');
    $this->db->join('tb_qualifications qs', 'q.qualification_id = qs.qualification_id', 'left');
    $this->db->where("user_id", $userId);
    $this->db->where('p.status',1);

    if ($pagination['per_page']) {
        $this->db->limit($pagination['per_page'], $pagination['offset']);
    }

    $this->db->order_by('p.created_datetime', 'desc');
    $this->db->group_by('p.private_job_id, p.job_title, p.name, p.phone_number, p.no_of_vacancies, p.job_location, p.job_description, p.display_image, p.job_type, 
      c.category_id, c.category_name, s.sub_category_id, s.sub_category_name, p.created_datetime, p.status,
      qs.qualification_id, qualification_ids');

    $query = $this->db->get();

        $data = $query->result_array();

        foreach ($data as $key => $row) {
            $this->db->select('image_id, image_name');
            $this->db->from('tb_job_images');
            $this->db->where('job_id', $row['private_job_id']);
            $this->db->where('category_id', $row['category_id']);
            $this->db->where('sub_category_id', $row['sub_category_id']);
            $this->db->where('status', 1);
            $res1 = $this->db->get();
            $data[$key]['post_images'] = $res1->result_array();
        
    }

    return $data;
}

public function institute_my_post($userId, $pagination)
{
    $data = [];

    $this->db->select('i.institute_id, i.institute_name, i.mobile, i.about_institute, i.institute_location,i.courses_offered, i.display_image, c.category_id, c.category_name, s.sub_category_id, s.sub_category_name, DATE_FORMAT(i.created_datetime,"%d %b %Y") as job_created_datetime, i.status');//removed from here =>> co.course_id, GROUP_CONCAT(co.course_name) as courses_offered
    $this->db->from("tb_institute i");
    $this->db->join('tb_category c', 'i.category_id = c.category_id', 'left');
    $this->db->join('tb_sub_category s', 'i.sub_category_id = s.sub_category_id', 'left');
    // $this->db->join('tb_institute_post_courses_offered ico', 'i.institute_id = ico.institute_id', 'left');
    // $this->db->join('tb_courses_offered co', 'ico.course_id = co.course_id');

    $this->db->where("i.user_id", $userId);
    $this->db->where('i.status',1);

    if ($pagination['per_page']) {
        $this->db->limit($pagination['per_page'], $pagination['offset']);
    }

    $this->db->order_by('i.created_datetime', 'desc');
    $this->db->group_by('i.institute_id, i.institute_name, i.mobile, i.about_institute, i.institute_location, i.display_image, c.category_id, c.category_name, s.sub_category_id, s.sub_category_name, i.created_datetime, i.modified_time, i.status');// removed from here co.course_id

    $query = $this->db->get();

    // if ($query->num_rows() > 0) {
        $data = $query->result_array();

        foreach ($data as $key => $row) {
            $this->db->select('image_id, image_name');
            $this->db->from('tb_job_images');
            $this->db->where('job_id', $row['institute_id']);
            $this->db->where('category_id', $row['category_id']);
            $this->db->where('sub_category_id', $row['sub_category_id']);
            $this->db->where('status', 1);
            $res1 = $this->db->get();
            $data[$key]['post_images'] = $res1->result_array();
        }
    

    return $data;
}

public function book_my_post($userId, $pagination) 
{
    $this->db->select('tb_books_post.*, DATE_FORMAT(tb_books_post.created_datetime,"%d %b %Y") as job_created_datetime');
    $this->db->from("tb_books_post");
    $this->db->where("user_id", $userId);
    $this->db->where('tb_books_post.status',1);

    if ($pagination['per_page']) {
        $this->db->limit($pagination['per_page'], $pagination['offset']);
    }

    $this->db->order_by('created_datetime', 'desc');
    
    $query = $this->db->get();
    $data = $query->result_array();

    foreach ($data as $key => $row) {
        $this->db->select('image_id, image_name');
        $this->db->from('tb_job_images');
        $this->db->where('job_id', $row['book_id']);
        $this->db->where('category_id', $row['category_id']);
        $this->db->where('status', 1);
        $res1 = $this->db->get();
        $postImages = $res1->result_array();
        
         $data[$key]['post_images'] = $postImages;}
        

    return $data;
}

    public function video_my_post($userId,$pagination)
    {
       
        $this->db->select('video_id,tutorial_name,description,source,youtube_url,location,category_id,sub_category_id,DATE_FORMAT(created_datetime,"%d %b %Y") as job_created_datetime,status');
        $this->db->from("tb_videos");
        $this->db->where("user_id",$userId);
        $this->db->where('tb_videos.status',1);
        if($pagination['per_page'])
            $this->db->limit($pagination['per_page'], $pagination['offset']);
            $this->db->order_by('created_datetime','desc');
            
            $query = $this->db->get(); 
           
            $data = $query->result_array();  
            foreach($data as $key => $row)
    		{
    		    // --- Generate YouTube thumbnail only ---
                $thumbnail = '';
                $video_id = null;
            
                if (!empty($row['youtube_url'])) {
                    // Extract video ID from any YouTube URL format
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
            
                $data[$key]['video_thumbnail'] = $thumbnail;
    		}
       
        return $data;
    }
    public function current_affairs_my_post($userId,$pagination)
    {
        $data = [];
        $this->db->select('ca.current_affairs_id as post_current_affairs_id,ca.title as post_title,ca.description as post_description,ca.url as post_url,ca.job_location as post_location,ca.display_image as post_attachment, c.category_id,c.category_name, s.sub_category_id,s.sub_category_name,DATE_FORMAT(ca.created_datetime,"%d %b %Y") as job_created_datetime,ca.modified_time,ca.status');
        $this->db->from("tb_current_affairs ca");
        $this->db->join('tb_category c', 'ca.category_id = c.category_id', 'left');
        $this->db->join('tb_sub_category s', 'ca.sub_category_id = s.sub_category_id', 'left');
        $this->db->where("user_id",$userId);
        $this->db->where('ca.status',1);
        if($pagination['per_page'])
            $this->db->limit($pagination['per_page'], $pagination['offset']);
            $this->db->order_by('ca.created_datetime','desc');
        $query = $this->db->get(); 
           
         
           if ($query->num_rows() > 0) {  $data = $query->result_array();  
         
         foreach($data as $key => $row)
        {
            $iswishlisted = $this->Common_model->get_value('tb_whishlist',['status' =>1,'user_id'=>$userId,'category_id' => $row['category_id'],'sub_category_id' => $row['sub_category_id'],'job_id'=>$row['current_affairs_id']],'status');
            $data[$key]['is_wishlisted'] = ($iswishlisted == '')?0:$iswishlisted;
            
            $this->db->select('image_id, image_name');
            $this->db->from('tb_job_images');
            $this->db->where('job_id', $row['post_current_affairs_id']);
            $this->db->where('category_id', $row['category_id']);
            $this->db->where('sub_category_id', $row['sub_category_id']);
            $this->db->where('status', 1);
            $res1 = $this->db->get();
            $data[$key]['post_images'] = $res1->result_array();
        }  } //else { $data = NULL;  }
        return $data;
    } 
    public function results_my_post($userId,$pagination)
    {
        $this->db->select('results_id,exam_name,results_url,description,job_location,DATE_FORMAT(created_datetime,"%d %b %Y") as formatted_date,created_datetime,modified_time,status');
        $this->db->from("tb_results");
        $this->db->where("user_id",$userId);
        $this->db->where('tb_results.status',1);
        if ($pagination['per_page']) {
            $this->db->limit($pagination['per_page'], $pagination['offset']);
        }
        $this->db->order_by('created_datetime','desc');

        $query = $this->db->get(); 
           
          $data = $query->result_array();  

        return $data;
    }
    public function questionnaire_my_post($userId,$pagination)
    {
        $this->db->select('q.questionnaire_id as post_questionnaire_id,q.description as post_description,q.display_image as post_attachment,  c.category_id,c.category_name,  s.sub_category_id,s.sub_category_name,DATE_FORMAT(q.created_datetime,"%d %b %Y") as job_created_datetime,q.modified_time,q.status');
        $this->db->select('questionnaire_id,tb_user.user_id,full_name,user_image,description,display_image,is_seen,category_name,sub_category_name,tb_questionnaire.created_datetime as job_created_datetime,tb_questionnaire.modified_time,tb_questionnaire.status');
        $this->db->from("tb_questionnaire q");
        $this->db->join('tb_category c', 'q.category_id = c.category_id', 'left');
        $this->db->join('tb_sub_category s', 'q.sub_category_id = s.sub_category_id', 'left');
        $this->db->where("user_id",$userId);
        $this->db->where('q.status',1);
        if($pagination['per_page'])
            $this->db->limit($pagination['per_page'], $pagination['offset']);
            $this->db->order_by('q.created_datetime','desc');
        $query = $this->db->get(); 
           
          $data = $query->result_array();  
    
        return $data;
    }
    public function instant_my_post($userId,$pagination)
    {
        $this->db->select('in.instant_job_id,in.display_image,  c.category_id,c.category_name,  s.sub_category_id,s.sub_category_name,DATE_FORMAT(in.created_datetime,"%d %b %Y") as job_created_datetime,in.modified_time,in.status');
        $this->db->from("tb_instant_jobs in");
        $this->db->join('tb_category c', 'in.category_id = c.category_id', 'left');
        $this->db->join('tb_sub_category s', 'in.sub_category_id = s.sub_category_id', 'left');
        $this->db->where("user_id",$userId);
        $this->db->where('in.status',1);
        if($pagination['per_page'])
            $this->db->limit($pagination['per_page'], $pagination['offset']);
            $this->db->order_by('in.created_datetime','desc');
        $query = $this->db->get(); 
           
          $data = $query->result_array();  
           foreach ($data as $key => $row) {
            $this->db->select('image_id, image_name');
            $this->db->from('tb_job_images');
            $this->db->where('job_id', $row['instant_job_id']);
            $this->db->where('category_id', $row['category_id']);
            $this->db->where('sub_category_id', $row['sub_category_id']);
            $this->db->where('status', 1);
            $res1 = $this->db->get();
            $data[$key]['post_images'] = $res1->result_array();
        
    }

        return $data;
    }
    public function user_feedback_details($user_id)
    {
        $this->db->select('*');
        $this->db->from('tb_user_feedback');
        $this->db->where("user_id",$user_id);
        $this->db->order_by('modified_datetime','Desc');
        $this->db->limit(1);
        $res = $this->db->get();
        return $res->result_array();
    }
    public function contact_us($user_id)
    {
        $this->db->select('*');
        $this->db->from('contact_us');
        $this->db->where("user_id",$user_id);
        $this->db->order_by('created_datetime','Desc');
        $this->db->limit(1);
        $res = $this->db->get();
        return $res->result_array();
    }
    public function govt_wishlist($userId, $pagination)
{   
    $data = [];
    $this->db->select('u.full_name,u.user_image,w.wishlist_id,w.status as wish_status,g.govt_job_id,g.user_id,g.job_title,g.job_description,g.display_image,g.job_url, c.category_id,c.category_name,s.sub_category_id,s.sub_category_name,DATE_FORMAT(g.created_datetime,"%d %b %Y") as job_created_datetime,g.modified_time,g.status');
    $this->db->from("tb_whishlist w");
    $this->db->join('tb_government_jobs g', 'w.job_id = g.govt_job_id', 'left');
    $this->db->join('tb_category c', 'w.category_id = c.category_id', 'left');
    $this->db->join('tb_user u', 'g.user_id = u.user_id', 'left');
    $this->db->join('tb_sub_category s', 'w.sub_category_id = s.sub_category_id', 'left');
    $this->db->where("w.category_id", '1');
    $this->db->where("w.user_id", $userId);
    $this->db->where("w.status", '1');
    $this->db->where("g.govt_job_id IS NOT NULL"); // Filter out rows where govt_job_id is null
    if ($pagination['per_page']) {
        $this->db->limit($pagination['per_page'], $pagination['offset']);
    }
    $this->db->order_by('w.created_datetime', 'desc');
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
        $data = $query->result_array();
        foreach ($data as $key => $row) {
            $iswishlisted = $this->Common_model->get_value('tb_whishlist', ['status' => 1, 'user_id' => $userId, 'category_id' => $row['category_id'], 'sub_category_id' => $row['sub_category_id'], 'job_id' => $row['govt_job_id']], 'status');
            $data[$key]['is_wishlisted'] = ($iswishlisted == '') ? 0 : $iswishlisted;
            $this->db->select('image_id, image_name');
            $this->db->from('tb_job_images');
            $this->db->where('job_id', $row['govt_job_id']);
            $this->db->where('category_id', $row['category_id']);
            $this->db->where('sub_category_id', $row['sub_category_id']);
            $this->db->where('status', 1);
            $res1 = $this->db->get();
            $data[$key]['post_images'] = $res1->result_array();
        }
    }
    return $data;
}

    public function pvt_wishlist($userId,$pagination)
    {
        $data = [];
        $this->db->select('u.full_name,u.user_image,w.wishlist_id,w.status as wish_status,p.private_job_id,p.name,p.user_id,p.phone_number,p.job_title,p.no_of_vacancies,p.job_location,p.job_description,p.display_image,p.job_type, c.category_id,c.category_name,  s.sub_category_id,s.sub_category_name,DATE_FORMAT(p.created_datetime,"%d %b %Y") as job_created_datetime,p.modified_time,p.status');
        $this->db->from("tb_whishlist w");
        $this->db->join('tb_private_jobs p', 'w.job_id = p.private_job_id', 'left');
        $this->db->join('tb_category c', 'w.category_id = c.category_id', 'left');
                $this->db->join('tb_user u', 'p.user_id = u.user_id', 'left');

        $this->db->join('tb_sub_category s', 'w.sub_category_id = s.sub_category_id', 'left');
        $this->db->where("w.category_id",'2');
        $this->db->where("w.user_id",$userId);
            $this->db->where("p.private_job_id IS NOT NULL"); // Filter out rows where govt_job_id is null

        $this->db->where("w.status",'1');
        if($pagination['per_page'])
            $this->db->limit($pagination['per_page'], $pagination['offset']);
            $this->db->order_by('w.created_datetime','desc');
        $query = $this->db->get(); 
         if ($query->num_rows() > 0) {  $data = $query->result_array();  
         
         foreach($data as $key => $row)
		{
		    $iswishlisted = $this->Common_model->get_value('tb_whishlist',['status' =>1,'user_id'=>$userId,'category_id' => $row['category_id'],'sub_category_id' => $row['sub_category_id'],'job_id'=>$row['private_job_id']],'status');
		    $data[$key]['is_wishlisted'] = ($iswishlisted == '')?0:$iswishlisted;
		    
		    $this->db->select('image_id, image_name');
		    $this->db->from('tb_job_images');
		    $this->db->where('job_id', $row['private_job_id']);
		    $this->db->where('category_id', $row['category_id']);
		    $this->db->where('sub_category_id', $row['sub_category_id']);
		    $this->db->where('status', 1);
		    $res1 = $this->db->get();
		    $data[$key]['post_images'] = $res1->result_array();
		}  } //else { $data = NULL;  }
        return $data;
    }
    public function inst_wishlist($userId, $pagination)
{ 
    $data = [];
    $this->db->select('u.full_name,u.user_image,w.wishlist_id, w.status as wish_status, i.institute_id, i.institute_name,i.user_id, i.about_institute, i.mobile, i.institute_location, i.display_image, i.created_datetime as job_created_datetime, i.courses_offered, c.category_id, c.category_name, s.sub_category_id, s.sub_category_name, DATE_FORMAT(i.created_datetime,"%d %b %Y") as created_datetime, i.modified_time, i.status');
    $this->db->from('tb_whishlist w');
    $this->db->join('tb_institute i', 'w.job_id = i.institute_id', 'left');
    $this->db->join('tb_category c', 'w.category_id = c.category_id', 'left');
            $this->db->join('tb_user u', 'i.user_id = u.user_id', 'left');

    $this->db->join('tb_sub_category s', 'w.sub_category_id = s.sub_category_id', 'left');
    
    // $this->db->join('tb_institute_post_courses_offered', 'i.institute_id = tb_institute_post_courses_offered.institute_id', 'left');
    // $this->db->join('tb_courses_offered', 'tb_institute_post_courses_offered.course_id = tb_courses_offered.course_id');
    
    $this->db->where('w.category_id', '3');
    $this->db->where('i.institute_id IS NOT NULL');
    $this->db->where('w.user_id', $userId);
    $this->db->where('w.status', '1');
    
    if ($pagination['per_page']) {
        $this->db->limit($pagination['per_page'], $pagination['offset']);
    }
    
    // Group by all selected non-aggregated columns
    $this->db->group_by('w.wishlist_id, w.status, i.institute_id, i.institute_name, i.about_institute, i.mobile, i.institute_location, i.display_image, i.created_datetime,i.courses_offered, c.category_id, c.category_name, s.sub_category_id, s.sub_category_name, i.modified_time, i.status');
    
    $query = $this->db->get();

    if ($query->num_rows() > 0) {  
        $data = $query->result_array();  
        foreach($data as $key => $row)
        {
            $iswishlisted = $this->Common_model->get_value('tb_whishlist',['status' =>1,'user_id'=>$userId,'category_id' => $row['category_id'],'sub_category_id' => $row['sub_category_id'],'job_id'=>$row['institute_id']],'status');
            $data[$key]['is_wishlisted'] = ($iswishlisted == '') ? 0 : $iswishlisted;
            
            
            $this->db->select('image_id, image_name');
            $this->db->from('tb_job_images');
            $this->db->where('job_id', $row['institute_id']);
            $this->db->where('category_id', $row['category_id']);
            $this->db->where('sub_category_id', $row['sub_category_id']);
            $this->db->where('status', 1);
            $res1 = $this->db->get();
            $data[$key]['post_images'] = $res1->result_array();
        }
    } 
    return $data;
}

    public function video_wishlist($userId,$pagination)
    {
        $data = [];
        $this->db->select('u.full_name,u.user_image,w.wishlist_id,w.status as wish_status,video_id,v.user_id,tutorial_name,source,description,location,w.category_id,w.sub_category_id,youtube_url,DATE_FORMAT(v.created_datetime,"%d %b %Y") as job_created_datetime,v.modified_time,v.status');
        $this->db->from("tb_whishlist w");
        $this->db->join('tb_videos v', 'w.job_id = v.video_id', 'left');
        $this->db->join('tb_category c', 'w.category_id = c.category_id', 'left');
                $this->db->join('tb_user u', 'v.user_id = u.user_id', 'left');

        $this->db->join('tb_sub_category s', 'w.sub_category_id = s.sub_category_id', 'left');
        $this->db->where("w.category_id",'5');
        $this->db->where("w.user_id",$userId);
        $this->db->where("w.status",'1');
        $this->db->where("v.video_id IS NOT NULL");
        if($pagination['per_page'])
            $this->db->limit($pagination['per_page'], $pagination['offset']);
            $this->db->order_by('w.created_datetime','desc');
        $query = $this->db->get(); 
         if ($query->num_rows() > 0) {  $data = $query->result_array();  
         foreach($data as $key => $row)
		{
		    $iswishlisted = $this->Common_model->get_value('tb_whishlist',['status' =>1,'user_id'=>$userId,'category_id' => $row['category_id'],'sub_category_id' => $row['sub_category_id'],'job_id'=>$row['video_id']],'status');
		    $data[$key]['is_wishlisted'] = ($iswishlisted == '')?0:$iswishlisted;
		}  } //else { $data = NULL;  }
        return $data;
    }
    
      public function govt_home_screen_notification($userId)
    {
        
        $this->db->select('tb_government_jobs.govt_job_id,job_title,no_of_vacancies, qualification_ids,job_url,job_description,display_image,category_name,sub_category_name,tb_government_jobs.created_datetime as job_created_datetime,GROUP_CONCAT(tb_qualifications.qualification_name) as job_qualifications');
        $this->db->from('tb_government_jobs');
        $this->db->join('tb_category', 'tb_government_jobs.category_id = tb_category.category_id', 'left');
        $this->db->join('tb_sub_category', 'tb_government_jobs.sub_category_id = tb_sub_category.sub_category_id', 'left');
        
        $this->db->join('tb_government_job_qualification', 'tb_government_jobs.govt_job_id = tb_government_job_qualification.govt_job_id', 'left');
        $this->db->join('tb_qualifications', 'tb_government_job_qualification.qualification_id = tb_qualifications.qualification_id');
         
        $this->db->group_by('tb_government_jobs.govt_job_id');
        $this->db->order_by('tb_government_jobs.created_datetime','Desc');
        $this->db->limit('3');
        $res = $this->db->get();  //print_r($this->db->last_query());   die;
        $data = $res->result_array();   
     
		return $data;
    }
      public function fetchSubcategories($category_id) {
        // Query the database to fetch subcategories based on the given category ID
        $this->db->select('*');
        $this->db->from('tb_sub_category');
        $this->db->where('category_id', $category_id);
        $subcategories = $this->db->get()->result_array();
        return $subcategories;
    }
    
    ////////////////////////////

public function search($search_term,$userId) {
    $search_term = strtolower($search_term); // Convert search term to lowercase

    // Search categories
    $this->db->select('*');
    $this->db->from('tb_category');
    $this->db->like('LOWER(category_name)', $search_term);
    $categories = $this->db->get()->result_array();
    
    
    $this->db->select('*');
    $this->db->from('tb_category');
    $category = $this->db->get()->result_array();
    //print_r($category);die;
    

    // Search subcategories
    $this->db->select('*');
    $this->db->from('tb_sub_category');
    $this->db->like('LOWER(sub_category_name)', $search_term);
    $subcategories = $this->db->get()->result_array();
    
    //assign_table_names
    $category_post_tables = array(
    'Government Jobs' => 'tb_government_jobs',
    'Private Jobs' => 'tb_private_jobs',
    'Institutions' => 'tb_institute',
    'Books' => 'tb_books_post',
    'Videos' => 'tb_videos',
    'Current affairs' => 'tb_current_affairs',
    'Results' => 'tb_results',
    'Questionnarie' => 'tb_questionnaire',
    
    
);

    // Search posts in each category
    $posts = array();
    $category_post_fields = array(
        'Government Jobs' => 'job_title',
        'Private Jobs' => 'job_title',
        'Institutions' => 'institute_name',
        'Books' => 'book_title',
        'Videos' => 'tutorial_name',
        'Current affairs' => 'title',
        'Results' => 'exam_name',
        'Questionnarie' => 'title'
    );
foreach ($category as $category) {
    $category_name = $category['category_name'];
    if (isset($category_post_fields[$category_name])) {
        $field_name = $category_post_fields[$category_name];
        $table_name = $category_post_tables[$category_name];
        if ($this->db->table_exists($table_name)) {
            $this->db->select($table_name . '.*, ' . $table_name . '.created_datetime');
            //$this->db->select('c.category_name');
            //$this->db->select('s.sub_category_name');
            $this->db->from($table_name);

            $this->db->join('tb_category c', "$table_name.category_id = c.category_id", 'left');
            
            if($category_name!='Books' && $category_name!='Results'){
                $this->db->join('tb_sub_category s', "$table_name.sub_category_id = s.sub_category_id", 'left');
            }

            $this->db->where("$table_name.status", 1);
            $this->db->where("c.status", 1);
            if($category_name!='Books' && $category_name!='Results'){
                $this->db->where("s.status", 1);
            }

            $this->db->like('LOWER(' . $field_name . ')', $search_term);
            $this->db->or_like('LOWER(' . "c.category_name" . ')', $search_term);
            
            $this->db->order_by($table_name . '.created_datetime', 'DESC');
            
            $category_posts = $this->db->get()->result_array();
            // Filter out posts with status != 1
            foreach ($category_posts as $key => $post) {
                if ($post['status'] != 1) {
                    unset($category_posts[$key]);
                }
            }
            $posts = array_merge($posts, $category_posts);
        }
    }
}






     
    
    foreach ($posts as $key => $row) {
        

        
        $job_id_column = '';
        switch ($row['category_id']) {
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
 //print_r($row['user_id']);die;
// print_r($row['sub_category_id']);die;
//print_r($row[$job_id_column]);die;
//print_r($row['category_id']);die;
//print_r($job_id_column);
  $iswishlisted = $this->Common_model->get_value('tb_whishlist',['user_id'=>$userId,'category_id' => $row['category_id'],'job_id'=>$row[$job_id_column]],'status');
		  //print_r($iswishlisted);die;
		    $posts[$key]['is_wishlisted'] = ($iswishlisted == '')?'0':$iswishlisted;
        $this->db->select('image_id, image_name');
        $this->db->from('tb_job_images');
        $this->db->where('job_id', $row[$job_id_column]);
        $this->db->where('category_id', $row['category_id']);
        //$this->db->where('sub_category_id', $row['sub_category_id']);
        $this->db->where('status', 1);
        $res1 = $this->db->get();
        $posts[$key]['post_images'] = $res1->result_array();
                //print_r($posts[$key]['post_images']);

    }
     if (empty($posts)) {
        // Return an empty array
        return array();
    }
    

    // Combine search results
    $search_results =$posts;
    return $search_results;
}


     public function pvt_home_screen_notification($userId)
    {
      
        $this->db->select('tb_private_jobs.private_job_id,name,phone_number,job_title,phone_number,no_of_vacancies,job_location,job_description,display_image,job_type,category_name,sub_category_name,tb_private_jobs.created_datetime as job_created_datetime,GROUP_CONCAT(tb_qualifications.qualification_name) as job_qualifications');
        $this->db->from('tb_private_jobs');
        $this->db->join('tb_category', 'tb_private_jobs.category_id = tb_category.category_id', 'left');
        $this->db->join('tb_sub_category', 'tb_private_jobs.sub_category_id = tb_sub_category.sub_category_id', 'left');
        
        $this->db->join('tb_private_job_qualification', 'tb_private_jobs.private_job_id = tb_private_job_qualification.private_job_id', 'left');
        $this->db->join('tb_qualifications', 'tb_private_job_qualification.qualification_id = tb_qualifications.qualification_id');
         
        $this->db->group_by('tb_private_jobs.private_job_id');
        $this->db->order_by('tb_private_jobs.created_datetime','Desc');
        $this->db->limit('3');
        $res = $this->db->get(); 
        $data = $res->result_array();   
        
		
		return $data;
    }
    
    ///----- ---/////
    public function government_job_details($post_id,$userId,$category_id,$sub_category_id)
    {
        $data = [];
        $this->db->select('tb_government_jobs.govt_job_id,job_title,no_of_vacancies, qualification_ids,job_url,job_description,display_image,category_name,sub_category_name,tb_government_jobs.created_datetime as job_created_datetime,GROUP_CONCAT(tb_qualifications.qualification_name) as job_qualifications');
        $this->db->from('tb_government_jobs');
        $this->db->join('tb_category', 'tb_government_jobs.category_id = tb_category.category_id', 'left');
        $this->db->join('tb_sub_category', 'tb_government_jobs.sub_category_id = tb_sub_category.sub_category_id', 'left');
        
        $this->db->join('tb_government_job_qualification', 'tb_government_jobs.govt_job_id = tb_government_job_qualification.govt_job_id', 'left');
        $this->db->join('tb_qualifications', 'tb_government_job_qualification.qualification_id = tb_qualifications.qualification_id');
        $this->db->where('tb_government_jobs.govt_job_id',$post_id);
        $this->db->group_by('tb_government_jobs.govt_job_id');
        $res = $this->db->get();  //print_r($this->db->last_query());   die;
        $data = $res->result_array();   
        foreach($data as $key => $row)
		{
		    $iswishlisted = $this->Common_model->get_value('tb_whishlist',['user_id'=>$userId,'category_id' => $category_id,'sub_category_id' => $sub_category_id,'job_id'=>$row['govt_job_id']],'status');
		    $data[$key]['is_wishlisted'] = ($iswishlisted == '')?0:$iswishlisted;
		}
		return $data;
    }
     
     public function private_job_details($post_id,$userId,$category_id,$sub_category_id)
    {
        $data = [];
        $this->db->select('tb_private_jobs.private_job_id,name,phone_number,job_title,phone_number,no_of_vacancies,job_location,job_description,display_image,job_type,category_name,sub_category_name,tb_private_jobs.created_datetime as job_created_datetime,GROUP_CONCAT(tb_qualifications.qualification_name) as job_qualifications');
        $this->db->from('tb_private_jobs');
        $this->db->join('tb_category', 'tb_private_jobs.category_id = tb_category.category_id', 'left');
        $this->db->join('tb_sub_category', 'tb_private_jobs.sub_category_id = tb_sub_category.sub_category_id', 'left');
        $this->db->join('tb_private_job_qualification', 'tb_private_jobs.private_job_id = tb_private_job_qualification.private_job_id', 'left');
        $this->db->join('tb_qualifications', 'tb_private_job_qualification.qualification_id = tb_qualifications.qualification_id');
        $this->db->where('tb_private_jobs.private_job_id',$post_id);
        $res = $this->db->get(); 
        $data = $res->result_array();   
        foreach($data as $key => $row)
		{
		    $iswishlisted = $this->Common_model->get_value('tb_whishlist',['user_id'=>$userId,'category_id' => $category_id,'sub_category_id' => $sub_category_id,'job_id'=>$row['private_job_id']],'status');
		    $data[$key]['is_wishlisted'] = ($iswishlisted == '')?0:$iswishlisted;
		    
		    $this->db->select('image_id, image_name');
		    $this->db->from('tb_job_images');
		    $this->db->where('job_id', $row['private_job_id']);
		    $this->db->where('category_id', $row['category_id']);
		    $this->db->where('sub_category_id', $row['sub_category_id']);
		    $this->db->where('status', 1);
		    $res1 = $this->db->get();
		    $data[$key]['post_images'] = $res1->result_array();
		}
		
		return $data;
    }
     public function institute_job_details($post_id,$userId,$category_id,$sub_category_id)
    { 
         $data = [];
        $this->db->select('tb_institute.institute_id,institute_name,mobile,about_institute,institute_location,display_image,category_name,sub_category_name,tb_institute.category_id,tb_institute.sub_category_id,,tb_institute.created_datetime as job_created_datetime,GROUP_CONCAT(tb_courses_offered.course_name) as courses_offered');
        $this->db->from('tb_institute');
        $this->db->join('tb_category', 'tb_institute.category_id = tb_category.category_id', 'left');
        $this->db->join('tb_sub_category', 'tb_institute.sub_category_id = tb_sub_category.sub_category_id', 'left');
        
        $this->db->join('tb_institute_post_courses_offered', 'tb_institute.institute_id = tb_institute_post_courses_offered.institute_id', 'left');
        $this->db->join('tb_courses_offered', 'tb_institute_post_courses_offered.course_id = tb_courses_offered.course_id');
        $this->db->where('tb_institute.institute_id',$post_id);
        $res = $this->db->get(); #echo $this->db->last_query(); die;
        $data = $res->result_array();   
            foreach($data as $key => $row)
    		{
    		    $iswishlisted = $this->Common_model->get_value('tb_whishlist',['user_id'=>$userId,'category_id' => $category_id,'sub_category_id' => $sub_category_id,'job_id'=>$row['institute_id']],'status');
    		    $data[$key]['is_wishlisted'] = ($iswishlisted == '')?0:$iswishlisted;
    		    
    		    $this->db->select('image_id, image_name');
    		    $this->db->from('tb_job_images');
    		    $this->db->where('job_id', $row['institute_id']);
    		    $this->db->where('category_id', $row['category_id']);
    		    $this->db->where('sub_category_id', $row['sub_category_id']);
    		    $this->db->where('status', 1);
    		    $res1 = $this->db->get();
    		    $data[$key]['post_images'] = $res1->result_array();
    		}
    	return $data;
    } 
    public function book_job_details($post_id,$userId,$category_id,$sub_category_id)
    { 
        $data = [];
        $this->db->select('*');
        $this->db->from('tb_books_post');
        $this->db->where('book_id', $post_id);
        $res = $this->db->get(); 
        $data = $res->result_array();   
            foreach($data as $key => $row)
    		{
    		    $this->db->select('image_id, image_name');
    		    $this->db->from('tb_job_images');
    		    $this->db->where('job_id', $row['book_id']);
    		    $this->db->where('category_id', $row['category_id']);
    		    
    		    $this->db->where('status', 1);
    		    $res1 = $this->db->get();
    		    $data[$key]['post_images'] = $res1->result_array();
    		}
    		return $data;
    }
    
    public function video_post_details($post_id,$userId,$category_id,$sub_category_id)
    {
        $data = [];
        $this->db->select('tb_videos.video_id,tutorial_name,source,youtube_url,description,category_name,sub_category_name,tb_videos.category_id,tb_videos.sub_category_id,tb_videos.created_datetime as job_created_datetime');
        $this->db->from('tb_videos');
        $this->db->join('tb_category', 'tb_videos.category_id = tb_category.category_id', 'left');
        $this->db->join('tb_sub_category', 'tb_videos.sub_category_id = tb_sub_category.sub_category_id', 'left');
        $this->db->where('tb_videos.video_id',$post_id);

        $res = $this->db->get(); 
        $data = $res->result_array();   
        foreach($data as $key => $row)
		{
		   
		    // --- Generate YouTube thumbnail only ---
            $thumbnail = '';
            $video_id = null;
        
            if (!empty($row['youtube_url'])) {
                // Extract video ID from any YouTube URL format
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
        
            $data[$key]['video_thumbnail'] = $thumbnail;
            
		    $iswishlisted = $this->Common_model->get_value('tb_whishlist',['user_id'=>$userId,'category_id' => $category_id,'sub_category_id' => $sub_category_id,'job_id'=>$row['video_id']],'status');
		    $data[$key]['is_wishlisted'] = ($iswishlisted == '')?0:$iswishlisted;
		}
		return $data;
    }
    public function current_affairs_post_details($post_id,$userId,$category_id,$sub_category_id)
    {
        $this->db->select('current_affairs_id,tb_user.user_id,full_name,user_image,title,description,url,display_image,category_name,sub_category_name,tb_current_affairs.created_datetime as job_created_datetime');
        $this->db->from('tb_current_affairs');
        $this->db->join('tb_user', 'tb_current_affairs.user_id = tb_user.user_id', 'left');
        $this->db->join('tb_category', 'tb_current_affairs.category_id = tb_category.category_id', 'left');
        $this->db->join('tb_sub_category', 'tb_current_affairs.sub_category_id = tb_sub_category.sub_category_id', 'left');
        $this->db->where('tb_current_affairs.current_affairs_id',$post_id);
        $res = $this->db->get(); // echo $this->db->last_query(); die;
        return $res->result_array();
    }
     public function results_post_details($post_id,$userId,$category_id,$sub_category_id)
    {
        $this->db->select('results_id,exam_name,results_url,created_datetime,modified_time,status');
        $this->db->from('tb_results');
        $this->db->where('tb_current_affairs.results_id',$post_id);
        $res = $this->db->get();  // echo $this->db->last_query(); die;
        return $res->result_array();
    }
    public function questionnaire_job_details($post_id,$userId,$category_id,$sub_category_id)
    {
        $this->db->select('questionnaire_id,tb_user.user_id,full_name,user_image,description,display_image,is_seen,category_name,sub_category_name,tb_questionnaire.created_datetime as job_created_datetime,tb_questionnaire.modified_time,tb_questionnaire.status');
        $this->db->from('tb_questionnaire');
        $this->db->join('tb_user', 'tb_questionnaire.user_id = tb_user.user_id', 'left');
        $this->db->join('tb_category', 'tb_questionnaire.category_id = tb_category.category_id', 'left');
        $this->db->join('tb_sub_category', 'tb_questionnaire.sub_category_id = tb_sub_category.sub_category_id', 'left');
        $this->db->where('tb_questionnaire.questionnaire_id',$post_id);
        
        $res = $this->db->get(); //echo $this->db->last_query(); die;
        return $res->result_array();
    }
    public function instant_job_details($post_id,$userId,$category_id,$sub_category_id)
    {
        $this->db->select('tb_instant_jobs.instant_job_id,display_image,category_name,sub_category_name,tb_instant_jobs.created_datetime as job_created_datetime,tb_instant_jobs.status');
        $this->db->from('tb_instant_jobs');
        $this->db->join('tb_category', 'tb_instant_jobs.category_id = tb_category.category_id', 'left');
        $this->db->join('tb_sub_category', 'tb_instant_jobs.sub_category_id = tb_sub_category.sub_category_id', 'left');
        
        $this->db->where('tb_instant_jobs.instant_job_id',$post_id);
        
        $res = $this->db->get(); // echo $this->db->last_query(); die;
        return $res->result_array();
    }  
    
    
    public function get_all_govt_posts($userId,$search_param)
    {
        $this->db->select('tb_user.user_id,tb_government_jobs.*');
        $this->db->from('tb_user');
        $this->db->join('tb_government_jobs', 'tb_government_jobs.user_id = tb_user.user_id', 'left');
        // $this->db->join('tb_instant_jobs', 'tb_instant_jobs.user_id = tb_user.user_id', 'left');
        // $this->db->join('tb_current_affairs', 'tb_current_affairs.user_id = tb_user.user_id', 'left');
        // $this->db->join('tb_private_jobs', 'tb_private_jobs.user_id = tb_user.user_id', 'left');
        // $this->db->join('tb_videos', 'tb_videos.user_id = tb_user.user_id', 'left');
        $this->db->where('tb_user.user_id', $userId);
        $this->db->where('tb_government_jobs.user_id', $userId);
        $result = $this->db->get()->result_array();
        
        return $result;
    }
    
      public function get_all_private_posts($userId,$search_param)
    {
        $this->db->select('tb_user.user_id,tb_private_jobs.*');
        $this->db->from('tb_user');
        $this->db->join('tb_private_jobs', 'tb_private_jobs.user_id = tb_user.user_id', 'left');
        $this->db->where('tb_user.user_id', $userId);
        $this->db->where('tb_private_jobs.user_id', $userId);
        $result = $this->db->get()->result_array();
        
        return $result;
    }
    public function current_affairs_wishlist($userId,$pagination){
        $data=[];
        $this->db->select('u.full_name,u.user_image,w.wishlist_id,w.status as wish_status,ca.current_affairs_id,ca.user_id,ca.title as post_title,ca.description as post_description,ca.url as post_url,ca.job_location as post_location,ca.display_image as post_attachment,c.category_id,c.category_name,s.sub_category_id,s.sub_category_name,DATE_FORMAT(ca.created_datetime,"%d %b %Y") as job_created_datetime,ca.modified_time,ca.status');
        $this->db->from('tb_whishlist w'); 
        $this->db->join('tb_current_affairs ca','w.job_id=ca.current_affairs_id','left');
        $this->db->join('tb_category c', 'w.category_id = c.category_id', 'left');
                $this->db->join('tb_user u', 'ca.user_id = u.user_id', 'left');

        $this->db->join('tb_sub_category s', 'w.sub_category_id = s.sub_category_id', 'left');
        $this->db->where("w.category_id",'6');
        $this->db->where("w.user_id",$userId);
        $this->db->where("ca.current_affairs_id IS NOT NULL");
        $this->db->where("w.status",'1');
        if($pagination['per_page'])
            $this->db->limit($pagination['per_page'], $pagination['offset']);
            $this->db->order_by('w.created_datetime','desc');
        $query = $this->db->get(); 
         if ($query->num_rows() > 0) {  $data = $query->result_array();  
         
         foreach($data as $key => $row)
        {
            $iswishlisted = $this->Common_model->get_value('tb_whishlist',['status' =>1,'user_id'=>$userId,'category_id' => $row['category_id'],'sub_category_id' => $row['sub_category_id'],'job_id'=>$row['current_affairs_id']],'status');
            $data[$key]['is_wishlisted'] = ($iswishlisted == '')?0:$iswishlisted;
            
            $this->db->select('image_id, image_name');
            $this->db->from('tb_job_images');
            $this->db->where('job_id', $row['current_affairs_id']);
            $this->db->where('category_id', $row['category_id']);
            $this->db->where('sub_category_id', $row['sub_category_id']);
            $this->db->where('status', 1);
            $res1 = $this->db->get();
            $data[$key]['post_images'] = $res1->result_array();
        }  } //else { $data = NULL;  }
        return $data;
    }
    
    public function Questionnarie_wishlist($userId,$pagination){
        $data=[];
        $this->db->select('u.full_name,u.user_image,w.wishlist_id,w.status as is_wishlisted,q.user_id,q.questionnaire_id as post_questionnaire_id,q.description as post_description,q.display_image as post_attachment,q.job_location,q.title,q.is_seen,c.category_id,c.category_name,s.sub_category_id,s.sub_category_name,DATE_FORMAT(q.created_datetime,"%d %b %Y") as job_created_datetime,q.modified_time,q.status');
        $this->db->from('tb_whishlist w');
        $this->db->join('tb_questionnaire q','w.job_id=q.questionnaire_id','left');

        $this->db->join('tb_category c', 'w.category_id = c.category_id', 'left');
                $this->db->join('tb_user u', 'q.user_id = u.user_id', 'left');

        $this->db->join('tb_sub_category s', 'w.sub_category_id = s.sub_category_id', 'left');
        $this->db->where("w.category_id",'8');
        $this->db->where("w.user_id",$userId);
        $this->db->where("q.questionnaire_id IS NOT NULL");
        $this->db->where("w.status",'1');
        if($pagination['per_page'])
            $this->db->limit($pagination['per_page'], $pagination['offset']);
            $this->db->order_by('w.created_datetime','desc');
        $query = $this->db->get(); 
         if ($query->num_rows() > 0) {  $data = $query->result_array();  
         
         foreach($data as $key => $row)
        {
            // $iswishlisted = $this->Common_model->get_value('tb_whishlist',['status' =>1,'user_id'=>$userId,'category_id' => $row['category_id'],'sub_category_id' => $row['sub_category_id'],'job_id'=>$row['questionnarie_id']],'status');
            // $data[$key]['is_wishlisted'] = ($iswishlisted == '')?0:$iswishlisted;
            
            $this->db->select('image_id, image_name');
            $this->db->from('tb_job_images');
            $this->db->where('job_id', $row['post_questionnaire_id']);
            $this->db->where('category_id', $row['category_id']);
            $this->db->where('sub_category_id', $row['sub_category_id']);
            $this->db->where('status', 1);
            $res1 = $this->db->get();
            $data[$key]['post_images'] = $res1->result_array();
        }  } //else { $data = NULL;  }
        return $data;
    }
    
    public function instant_jobs_wishlist($userId,$pagination){
        $data=[];
        $this->db->select('u.full_name,u.user_image,w.wishlist_id,w.status as wish_status,i.instant_job_id,i.user_id,i.display_image,c.category_id,c.category_name,s.sub_category_id,s.sub_category_name,DATE_FORMAT(i.created_datetime,"%d %b %Y") as job_created_datetime,i.modified_time,i.status');
        $this->db->from('tb_whishlist w');
        $this->db->join('tb_instant_jobs i','w.job_id=i.instant_job_id','left');
        $this->db->join('tb_category c', 'w.category_id = c.category_id', 'left');
                $this->db->join('tb_user u', 'i.user_id = u.user_id', 'left');

        $this->db->join('tb_sub_category s', 'w.sub_category_id = s.sub_category_id', 'left');
        $this->db->where("w.category_id",'9');
        $this->db->where("w.user_id",$userId);
        $this->db->where("w.status",'1');
        $this->db->where("i.instant_job_id IS NOT NULL");
        if($pagination['per_page'])
            $this->db->limit($pagination['per_page'], $pagination['offset']);
            $this->db->order_by('w.created_datetime','desc');
        $query = $this->db->get(); 
         if ($query->num_rows() > 0) {  $data = $query->result_array();  
         
         foreach($data as $key => $row)
        {
            $iswishlisted = $this->Common_model->get_value('tb_whishlist',['status' =>1,'user_id'=>$userId,'category_id' => $row['category_id'],'sub_category_id' => $row['sub_category_id'],'job_id'=>$row['instant_job_id']],'status');
            $data[$key]['is_wishlisted'] = ($iswishlisted == '')?0:$iswishlisted;
            
            $this->db->select('image_id, image_name');
            $this->db->from('tb_job_images');
            $this->db->where('job_id', $row['instant_job_id']);
            $this->db->where('category_id', $row['category_id']);
            $this->db->where('sub_category_id', $row['sub_category_id']);
            $this->db->where('status', 1);
            $res1 = $this->db->get();
            $data[$key]['post_images'] = $res1->result_array();
        }  } //else { $data = NULL;  }
        return $data;
    }
    
    public function books_wishlist($userId,$pagination){
                    $data=[];
                    $this->db->select('u.full_name,u.user_image,w.wishlist_id,w.status as wish_status,b.book_id, b.book_title,b.user_id, b.description,b.language,b.location,book_price,
                               b.publisher, 
                               b.edition, 
                               b.display_image, 
                               c.category_id, 
                               c.category_name, 
                               DATE_FORMAT(b.created_datetime,"%d %b %Y") as created_datetime , 
                               b.modified_time, 
                               b.status');
            $this->db->from('tb_whishlist w');
            $this->db->join('tb_books_post b', 'w.job_id = b.book_id', 'left');
            $this->db->join('tb_category c', 'w.category_id = c.category_id', 'left');
                    $this->db->join('tb_user u', 'b.user_id = u.user_id', 'left');

            $this->db->where('w.category_id', '4');
            $this->db->where('w.user_id', $userId);
            $this->db->where('w.status', '1');
            if($pagination['per_page']) {
                $this->db->limit($pagination['per_page'], $pagination['offset']);
            }
            $this->db->order_by('w.created_datetime', 'desc');
            $query = $this->db->get();
            
                     if ($query->num_rows() > 0) {  $data = $query->result_array();  
                      //print_r($this->db->last_query());die;
                     foreach($data as $key => $row)
                    {
                        $iswishlisted = $this->Common_model->get_value('tb_whishlist',['status' =>1,'user_id'=>$userId,'category_id' => $row['category_id'],'job_id'=>$row['book_id']],'status');
                        $data[$key]['is_wishlisted'] = ($iswishlisted == '')?0:$iswishlisted;
                        
                        $this->db->select('image_id, image_name');
                        $this->db->from('tb_job_images');
                        $this->db->where('job_id', $row['book_id']);
                        $this->db->where('category_id', $row['category_id']);
          
            $this->db->where('status', 1);
            $res1 = $this->db->get();
            $data[$key]['post_images'] = $res1->result_array();
        }  } //else { $data = NULL;  }
        return $data;
    }
    
    public function results_wishlist($userId,$pagination){
        $data=[];
        $this->db->select('u.full_name,u.user_image,w.wishlist_id, 
        w.status as wish_status, 
        r.results_id, 
        r.user_id,
        r.exam_name, 
        r.results_url, 
        r.category_id,
        r.description,
        r.job_location,
        r.category_name, 
        DATE_FORMAT(r.created_datetime,"%d %b %Y") as created_datetime, 
        r.modified_time, 
        r.status');
$this->db->from('tb_whishlist w');
$this->db->join('tb_results r', 'w.job_id = r.results_id', 'left');
        $this->db->join('tb_user u', 'r.user_id = u.user_id', 'left');

$this->db->join('tb_category c', 'w.category_id = r.results_id', 'left');
$this->db->where('w.category_id', '7');
$this->db->where('w.user_id', $userId);
$this->db->where('w.status', '1');
$this->db->order_by('w.created_datetime', 'desc');
$query = $this->db->get();


         if ($query->num_rows() > 0) {  $data = $query->result_array(); 
         
         foreach($data as $key => $row)
        {
            $iswishlisted = $this->Common_model->get_value('tb_whishlist',['status' =>1,'user_id'=>$userId,'category_id' => $row['category_id'],'job_id'=>$row['results_id']],'status');
            $data[$key]['is_wishlisted'] = ($iswishlisted == '')?0:$iswishlisted;
            
            // $this->db->select('image_id, image_name');
            // $this->db->from('tb_job_images');
            // $this->db->where('job_id', $row['results_id']);
            // $this->db->where('category_id', $row['category_id']);
          
            // $this->db->where('status', 1);
            // $res1 = $this->db->get();
            // $data[$key]['post_images'] = $res1->result_array();
        }
      } //else { $data = NULL;  }
        return $data;

        
    }
// public function get_chat_data($user_id)
//     {
//         $data = [];
        
//         $where = "(c.sender_id = $user_id OR c.receiver_id = $user_id) AND c.status = 1";
//       // $where = "(c.sender_id = $receiver_id OR c.receiver_id = $user_id AND c.sender_id = $user_id OR c.receiver_id = $receiver_id) AND product_id = $product_id AND c.status = 1";
        
//         $this->db->select('c.sender_id,c.receiver_id,c.chat_id, c.message, c.is_read, c.datetime, c.status, concat(u.first_name, " ", u.last_name) as username, p.name as title,p.country, p.job_id, p.price, p.user_id as recipient_id,
//         IFNULL(CONCAT("'.SITE_URL.'uploads/products/", p.display_image),"") as product_image, IFNULL(CONCAT("'.SITE_URL.'uploads/users/", u.image),"") as user_image');
//         $this->db->from('chat c');
//         $this->db->join('user u', 'u.user_id = c.sender_id');
//         $this->db->join('product p', 'p.product_id = c.product_id');
//         $this->db->where($where);
//         $this->db->order_by('datetime', 'DESC');
//         $res = $this->db->get();
// 	    $data = $res->result_array();
// 	   // print_r($this->db->last_query()); die;
// 		foreach($data as $key1 => $row1)
// 	    { 
// 	        if($user_id == $row1['recipient_id']) { $recipient_id = $user_id;  } else{ $recipient_id = $row1['recipient_id']; }
//             //$recipient_id = $row1['sender_id'];
//             $sql = 'SELECT `user`.`user_id` as receiver_id,concat(user.first_name, " ", user.last_name) as receivername, IFNULL(CONCAT("'.SITE_URL.'uploads/users/", user.image),"") as receiver_image, created_time as user_created_time
//                 FROM `user`
//                 WHERE `user_id` = '.$recipient_id.' ';
//                 $res1 = $this->db->query($sql);
//                 $data[$key1]['receiver_details'] = $res1->result_array();
//             $data[$key1]['unread_count'] = count($this->Common_model->get_data('chat_responses', ['chat_id' => $row1['chat_id'],'receiver_id'=>$user_id,'is_read' =>'0'], 'response_id'));
//           //print_r($this->db->last_query()); die;
//           // if($user_id == $row1['receiver_id'])
// 	           //$data[$key1]['display_name'] =$row1['username']; //}else { $data[$key1]['display_name'] =$row1['username'];  }
// 	    } 
// 	    	//die;	return $res->result_array();
//     	return $data;
//     }
    
    public function get_chat_data($user_id)
    {
        $data = [];
        
       // Construct SQL query condition
        $where = "(c.sender_id = $user_id OR c.receiver_id = $user_id) AND c.status = 1";
        $this->db->select('c.sender_id, c.receiver_id, c.chat_id, c.job_id, c.message, c.is_read, c.datetime, c.status, c.category_id, 
            CASE 
                WHEN c.category_id IN (4, 7) THEN 0
                ELSE c.sub_category_id
            END as sub_category_id,
            sender.full_name as sender_name, receiver.full_name as receiver_name, 
            IFNULL(CONCAT("'.SITE_URL.'uploads/user_images/", sender.user_image),"") as sender_image, 
            IFNULL(CONCAT("'.SITE_URL.'uploads/user_images/", receiver.user_image),"") as receiver_image');
        $this->db->from('tb_chat c');
        $this->db->join('tb_user sender', 'sender.user_id = c.sender_id');
        $this->db->join('tb_user receiver', 'receiver.user_id = c.receiver_id');
        $this->db->where($where);
        $this->db->order_by('datetime', 'DESC');
        $res = $this->db->get();

    
    
    
    
        $chat_data = $res->result_array();
        
        // print_r($chat_data);die;
        
    
        foreach($chat_data as $key1 => $row1)
        { 
            $category_id = $row1['category_id'];
            $sub_category_id = $row1['sub_category_id'];
            $job_id=$row1['job_id'];
    
            // Determine the table name based on the category_id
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
    
            // Determine the job ID column based on the category_id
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
            }                             $sub_category_id = $job['category_id'] == '4' ? 0 : $job['sub_category_id'];
    
    
            if (!isset($category_post_tables[$category_id]) || !isset($category_post_fields[$category_id]) || empty($job_id_column)) {
                // Handle invalid category
                continue; // Skip this chat entry and move to the next one
            }
    
            $category_table = $category_post_tables[$category_id];
            $category_field = $category_post_fields[$category_id];
    
            // Construct SQL query to fetch job details based on category_id and sub_category_id
         $this->db->select('c.'.$category_field.' as job_title, c.'.$job_id_column.' as job_id
               ');
            $this->db->from($category_table.' c');
             $this->db->where($job_id_column,$job_id);
            
            //print_r($job_id_column);die;
            
    
            // Check if the category requires sub_category_id
            if ($category_id != 4 && $category_id!=7) {
                $this->db->join('tb_sub_category sc', 'c.sub_category_id = sc.sub_category_id');
                $this->db->where('sc.category_id', $category_id);
        }
            
            $job_res = $this->db->get();
            //print_r($this->db->last_query());die;
            $job_data = $job_res->row_array();
            //print_r($job_data);die;
    
            if (!$job_data) {
                // Handle case where job data is not found
                continue; // Skip this chat entry and move to the next one
            }
    
            // Merge job data with chat data
            $chat_data[$key1] = array_merge($row1, $job_data);
        } 
    //print_r($chat_data);die;
        return $chat_data;
    }
    public function get_fcm($receiver_id)
    {
        $this->db->select('u.full_name as username, IFNULL(CONCAT("'.SITE_URL.'uploads/user_images/", u.user_image),"") as user_image, u.phone_number as mobile,u.device_token,u.device_type');
        $this->db->from('tb_user u');
        $this->db->where('u.user_id', $receiver_id);
        $this->db->where('u.status!=', 0);
        $res = $this->db->get();
    	return	$data = $res->result_array();
    }
    public function get_chat_responses($user_id, $receiver_id, $job_id, $category_id, $sub_category_id)
    {
        $data = [];
    
        // Constructing the WHERE clause
        $where = "(c.sender_id = $user_id AND c.receiver_id = $receiver_id OR c.sender_id = $receiver_id AND c.receiver_id = $user_id) AND job_id = $job_id AND category_id = $category_id AND c.status = 1";
    
        // Query to fetch chat_id based on the WHERE clause
        $this->db->select('c.chat_id');
        $this->db->from('tb_chat c');
        $this->db->where($where);
        $res = $this->db->get();
        $data1 = $res->row_array();
        $chat_id = $data1['chat_id'];
    
        // Query to fetch chat responses based on chat_id
        $this->db->select('c.chat_id, c.message, c.sender_id, c.receiver_id, c.datetime, concat(u.full_name) as username, ct.category_id, 
    
        IFNULL(CONCAT("'.SITE_URL.'uploads/users/", u.user_image),"") as user_image, IFNULL(CONCAT("'.SITE_URL.'uploads/chat_images/", c.attachment),"") as attachment,c.is_read');
        $this->db->from('tb_chat_responses c');
        $this->db->join('tb_user u', 'u.user_id = c.sender_id');
        $this->db->join('tb_category ct', 'c.category_id = ct.category_id');
    if ($category_id != 4 && $category_id != 7) {
            // Join tb_sub_category only if category_id is not 4 or 7
            $this->db->join('tb_sub_category s', 's.sub_category_id = c.sub_category_id');
        }    $this->db->where('c.chat_id', $chat_id);
        $this->db->order_by('datetime');
        $res1 = $this->db->get();
        $data = $res1->result_array();
    
        foreach ($data as $key1 => $row1) {
            $data[$key1]['type'] = ($row1['sender_id'] == $user_id) ? "Outgoing" : "Incoming";
        }
    
        return $data;
    }
    
     public function deleteUserAndPosts($user_id) {
        $this->db->trans_start(); // Start transaction

        // Define the category post tables and their corresponding job ID columns
        $category_post_tables = array(
            1 => ['table' => 'tb_government_jobs', 'job_id_column' => 'govt_job_id', 'folder' => 'government_jobs'],
            2 => ['table' => 'tb_private_jobs', 'job_id_column' => 'private_job_id', 'folder' => 'private_jobs'],
            3 => ['table' => 'tb_institute', 'job_id_column' => 'institute_id', 'folder' => 'institutions'],
            4 => ['table' => 'tb_books_post', 'job_id_column' => 'book_id', 'folder' => 'book_images'],
            5 => ['table' => 'tb_videos', 'job_id_column' => 'video_id', 'folder' => 'videos'], // Adjust if needed
            6 => ['table' => 'tb_current_affairs', 'job_id_column' => 'current_affairs_id', 'folder' => 'current_affairs'],
            7 => ['table' => 'tb_results', 'job_id_column' => 'results_id', 'folder' => 'results'], // Adjust if needed
            8 => ['table' => 'tb_questionnaire', 'job_id_column' => 'questionnaire_id', 'folder' => 'questionnaire'],
            9 => ['table' => 'tb_instant_jobs', 'job_id_column' => 'instant_job_id', 'folder' => 'instant_jobs'] // Adjust as needed
        );
        // Initialize an array to hold image paths
        $image_paths = [];

        try {
            // Loop through each category to delete associated posts and collect images
            foreach ($category_post_tables as $category_id => $info) {
                $table_name = $info['table'];
                $job_id_column = $info['job_id_column'];

                // Fetch image paths from the tb_job_images table
                $this->db->select('image_name'); // Adjust column name if needed
                $this->db->from('tb_job_images');
                $this->db->where('user_id', $user_id);
                $this->db->where("job_id IN (SELECT $job_id_column FROM $table_name WHERE user_id = $user_id)");
                $query = $this->db->get();

                 // Collect image paths
                if ($query->num_rows() > 0) {
                    foreach ($query->result() as $row) {
                        // Construct the full path for the image
                        $image_paths[] = FCPATH . "uploads/$folder_name/" . $row->image_name; // Adjust the base path as necessary
                    }
                }

                // Delete the posts from the current category
                $this->db->delete($table_name, ['user_id' => $user_id]);
            }

            // Delete the user
            $this->db->delete('tb_user', ['user_id' => $user_id]);

            // Complete transaction
            $this->db->trans_complete();

            // Check if the transaction was successful
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Could not complete the transaction.');
            }

           // Delete the images from the server
            foreach ($image_paths as $image_path) {
                if (file_exists($image_path)) {
                    unlink($image_path); // Delete the file from the server
                }
            }

            return ['success' => true];
        } catch (Exception $e) {
            $this->db->trans_rollback(); // Rollback transaction
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

}
?>