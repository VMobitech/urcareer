<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

function getDefaultPerPageRecords()
{
    return 10;
}

function assets_url($excludeSlash=false) {
    $assetsUrl = SITE_URL1.'assets';
    if(!$excludeSlash)
    $assetsUrl .= '/';
    return $assetsUrl;
}

function gt_encode($id){
    $CI = & get_instance();
    return str_replace(array('/'), array('asdf99797'),$CI->encrypt->encode($id));
}

function gt_decode($id){
    $CI = & get_instance();
    $id=str_replace(array('asdf99797',' '), array('/','+'), $id);
    return $CI->encrypt->decode($id);
}

function get_paginationConfig() {
    //config for bootstrap pagination class integration
    $config = array();
    $config['full_tag_open'] = '<ul class="pagination justify-content-center">';
    $config['full_tag_close'] = '</ul>';
    $config['first_link'] = false;
    $config['last_link'] = false;
    $config['first_tag_open'] = '<li class="page-item">';
    $config['first_tag_close'] = '</li>';
    $config['prev_link'] = '&laquo';
    $config['prev_tag_open'] = '<li class="prev page-item">';
    $config['prev_tag_close'] = '</li>';
    $config['next_link'] = '&raquo';
    $config['next_tag_open'] = '<li  class="page-item">';
    $config['next_tag_close'] = '</li>';
    $config['last_tag_open'] = '<li  class="page-item">';
    $config['last_tag_close'] = '</li>';
    $config['cur_tag_open'] = '<li class="active page-item"><a href="#" class="page-link">';
    $config['cur_tag_close'] = '</a></li>';
    $config['num_tag_open'] = '<li>';
    $config['num_tag_close'] = '</li>';
    $config['first_url'] = 0;

    return $config;
}

/**
 * Send email
 * 
 * 
 */
// function send_email( $to,$subject = "---", $body,$cc=NULL,$from='noreply@versatilemobitech.mobi',$from_name='Red Rhino', $bcc=NULL, $replyto=NULL,  $attachments=[])
// {
//     $ci = & get_instance();
//     $ci->load->helper('email');
//     $ci->load->library('email');

//     $config['protocol'] = 'smtp';
//   // $config['smtp_host'] = 'dedrealy.secureserver.net';
//     $config['smtp_port'] = '465';
//     $config['smtp_timeout'] = '7';
//   // $config['smtp_user'] = 'redrhino@versatilemobitech.mobi';
//     //$config['smtp_pass'] = 'Vmtech@2020';
//     $config['charset'] = 'utf-8';
//     $config['newline'] = "\r\n";
//     $config['mailtype'] = 'html'; // or html
//     $config['validation'] = TRUE; // bool whether to validate email or not      

//     $ci->email->initialize($config);
//     $email_object = $ci->email;

//     $email_object->from($from,$from_name);
//     $email_object->to($to);
//     $email_object->cc($cc);
//     $email_object->subject($subject);
//     $email_object->message($body);
//     $email_object->bcc($bcc);
//     $email_object->reply_to($replyto);
    
//     if(count($attachments)>0){
//         foreach($attachments as $temp_name=>$path){
//             $email_object->attach($path, 'attachment',$temp_name);
//         }
//     }
//     $status = $email_object->send();
//     return $status;
//     echo $ci->email->print_debugger();
//     $email_object->clear(TRUE);
// }

function date_difference ($date1timestamp, $date2timestamp) {
    $all = round(($date1timestamp - $date2timestamp) / 60);
    $d = floor ($all / 1440);
    $h = floor (($all - $d * 1440) / 60);
    $m = $all - ($d * 1440) - ($h * 60);
    //Since you need just hours and mins
    return array('hours'=>$h, 'mins'=>$m);
}

function get_client_ip() {
    $ipaddress = '';
    if (isset($_SERVER['HTTP_CLIENT_IP']))
        $ipaddress = $_SERVER['HTTP_CLIENT_IP'];
    else if(isset($_SERVER['HTTP_X_FORWARDED_FOR']))
        $ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
    else if(isset($_SERVER['HTTP_X_FORWARDED']))
        $ipaddress = $_SERVER['HTTP_X_FORWARDED'];
    else if(isset($_SERVER['HTTP_FORWARDED_FOR']))
        $ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
    else if(isset($_SERVER['HTTP_FORWARDED']))
        $ipaddress = $_SERVER['HTTP_FORWARDED'];
    else if(isset($_SERVER['REMOTE_ADDR']))
        $ipaddress = $_SERVER['REMOTE_ADDR'];
    else
        $ipaddress = 'UNKNOWN';
    return $ipaddress;
}

function getOS($user_agent) {

    $os_platform    =   "Unknown OS Platform";
    $os_array       =   array(
                            '/windows nt 6.2/i'     =>  'Windows 8',
                            '/windows nt 6.1/i'     =>  'Windows 7',
                            '/windows nt 10.0/i'    =>  'Windows 10',
                            '/windows nt 6.0/i'     =>  'Windows Vista',
                            '/windows nt 5.2/i'     =>  'Windows Server 2003/XP x64',
                            '/windows nt 5.1/i'     =>  'Windows XP',
                            '/windows xp/i'         =>  'Windows XP',
                            '/windows nt 5.0/i'     =>  'Windows 2000',
                            '/windows me/i'         =>  'Windows ME',
                            '/win98/i'              =>  'Windows 98',
                            '/win95/i'              =>  'Windows 95',
                            '/win16/i'              =>  'Windows 3.11',
                            '/macintosh|mac os x/i' =>  'Mac OS X',
                            '/mac_powerpc/i'        =>  'Mac OS 9',
                            '/linux/i'              =>  'Linux',
                            '/ubuntu/i'             =>  'Ubuntu',
                            '/iphone/i'             =>  'iPhone',
                            '/ipod/i'               =>  'iPod',
                            '/ipad/i'               =>  'iPad',
                            '/android/i'            =>  'Android',
                            '/blackberry/i'         =>  'BlackBerry',
                            '/webos/i'              =>  'Mobile'
                         );

    foreach ($os_array as $regex => $os_platform) {
        if (preg_match($regex, $user_agent)) {
            return $os_platform;
        }
    }
}


function getBrowser($user_agent) {

    $browser        =   "Unknown Browser";
    $browser_array  =   array(
                             '/msie/i'       =>  'Internet Explorer',
                             '/firefox/i'    =>  'Firefox',
                             '/safari/i'     =>  'Safari',
                             '/chrome/i'     =>  'Chrome',
                             '/opera/i'      =>  'Opera',
                             '/netscape/i'   =>  'Netscape',
                             '/maxthon/i'    =>  'Maxthon',
                             '/konqueror/i'  =>  'Konqueror',
                             '/mobile/i'     =>  'Handheld Browser'
                       );

    foreach ($browser_array as $regex => $browser) {
      if (preg_match($regex, $user_agent)) {
         return $browser;
      }
    }
}/**
 * uploading DOcument
 * @$file_name = 'userfile',
 * @$new_name = will take by default random name, 
 * @$upload_path = 'uploads/', 
 * @$types = 'gif|jpg|png|jpeg|pdf|doc|doc', 
 * @$max_size = 2048
 * 
 * returns:file name
 */
function file_upload($file_name = 'userfile', $new_name = NULL, $upload_path = 'uploads/',$display_errors=TRUE, $types = 'gif|jpg|png|jpeg|pdf|doc|docx|xls|xlsx', $max_size = 2048) {

    $ci = & get_instance();
    $ci->load->helper('string');
    $date = new DateTime();
    $time = $date->getTimestamp();
    $u = $time * random_string('numeric', 4);
    if ($new_name == NULL) {
        $new_name = get_unique_name();
    }
    //$config['file_name']=date('YmdHis').'_'.$u."-".random_string('numeric',4);
    $config['file_name'] = $new_name;
    $config['upload_path'] = './' . $upload_path;
    $config['allowed_types'] = $types;
    $config['max_size'] = $max_size;
    //$config['max_width'] = 1024;
    //$config['max_height'] = 768;
   
    $ci->load->library('upload', $config);

    if (!$ci->upload->do_upload($file_name)) {
       
        $error = array('error' => $ci->upload->display_errors()
                );
        //$ci->load->view('upload_form', $error); 
        if($display_errors){
             return $error;
        }
    } else {
       
        $data = array('upload_data' => $ci->upload->data());
        return $data['upload_data']['file_name'];
    }
}

function get_file_extension($file_name)
{
    if($file_name!='')
    {
        $arr = explode('.',$file_name);
        return $arr[count($arr)-1];
    }
}

function get_unique_name() {
    $ci = & get_instance();

    $ci->load->helper('string');
    $date = new DateTime();
    $time = $date->getTimestamp();
    $u = $time;
    return date('YmdHis') . '_' . random_string('alnum', 10);
    ;
}

function get_percentage($total,$per){
    return (($total*$per)/100);
}

function convert_number_to_words($number) {
//$number = 190908100.25;
   $no = round($number);
   $point = round($number - $no, 2) * 100;
   $hundred = null;
   $digits_1 = strlen($no);
   $i = 0;
   $str = array();
   $words = array('0' => '', '1' => 'one', '2' => 'two',
    '3' => 'three', '4' => 'four', '5' => 'five', '6' => 'six',
    '7' => 'seven', '8' => 'eight', '9' => 'nine',
    '10' => 'ten', '11' => 'eleven', '12' => 'twelve',
    '13' => 'thirteen', '14' => 'fourteen',
    '15' => 'fifteen', '16' => 'sixteen', '17' => 'seventeen',
    '18' => 'eighteen', '19' =>'nineteen', '20' => 'twenty',
    '30' => 'thirty', '40' => 'forty', '50' => 'fifty',
    '60' => 'sixty', '70' => 'seventy',
    '80' => 'eighty', '90' => 'ninety');
   $digits = array('', 'hundred', 'thousand', 'lakh', 'crore');
   while ($i < $digits_1) {
     $divider = ($i == 2) ? 10 : 100;
     $number = floor($no % $divider);
     $no = floor($no / $divider);
     $i += ($divider == 10) ? 1 : 2;
     if ($number) {
        $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
        $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
        $str [] = ($number < 21) ? $words[$number] .
            " " . $digits[$counter] . $plural . " " . $hundred
            :
            $words[floor($number / 10) * 10]
            . " " . $words[$number % 10] . " "
            . $digits[$counter] . $plural . " " . $hundred;
     } else $str[] = null;
  }
  $str = array_reverse($str);
  $result = implode('', $str);
  $points = ($point) ?
    "." . $words[$point / 10] . " " . 
          $words[$point = $point % 10] : '';
  return $result . "Rupees  " . $points . " ";
}

function indian_format_price($price) 
{
    $str=strrev($price);
    $len = strlen($str);
    if($len>3)
    {
        $str1 = substr($str,0,3);
        $str = preg_replace('/'.$str1.'/','',$str,1);
        $str1.=',';
        $str2 = '';
        while(strlen($str)>2)
        {
            $substr = substr($str,0,2);
            $str = preg_replace('/'.$substr.'/','',$str,1);
            $str2.=$substr.',';
        }
        $mainstr = $str1.$str2.$str;
        //echo $mainstr;
        $finalPrice = strrev($mainstr);
        
    }
    else
    {
        $finalPrice = $price;
         
    }
    return $finalPrice;
}

function generatePassword($password, $username)
{
    $password= substr($password, 0, 2);
    $name = substr($username, 0, 2);
    $pass = $password.$name;
    //echo $pass.'<br>';
    return $pass;
}

function getTimeDiffInSeconds($timestamp1,$timestamp2){
    //echo strtotime($timestamp2).'-'.strtotime($timestamp1).'<br>';
    $sec_diff = strtotime($timestamp2)-strtotime($timestamp1);
    //echo $ms_diff.'--<br>';
    return abs($sec_diff);
}

function DateFormatAM($timestamp)
{
    if($timestamp != '')
    {
        $time = strtotime($timestamp);
        return date('d M Y h:i A',$time);
    }
    else return '';
}

function DateFormat($timestamp)
{
    if($timestamp != '')
    {
        $time = strtotime($timestamp);
        return date('dMY',$time);
    }
    else return '';
}

function sendNotification($device_type, $deviceTokens, $params = "") {

    $CI = & get_instance();
    $api_access_key = SERVER_KEY;
    $params['token'] = uniqid();
    $params['sound'] = 'default';
    
 
        $fields = array(
            'registration_ids' => array($deviceTokens),
            'priority' => 'high',
        );
        
        if($device_type == 'Android')
        {
            //android
            $fields['data'] = $params;
            $fields['notification'] = $params;
        }
        else
        {
            //ios
            $fields['notification'] = $params;
        }
  

    $headers = array(
        'Authorization: key=' . $api_access_key,
        'Content-Type: application/json'
    );
    #Send Reponse To FireBase Server
    try {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
        $result = curl_exec($ch);
      # print_r($result); die;
        curl_close($ch);
    } catch (Exception $e) {
        echo 'Caught exception: ',  $e->getMessage(), "\n";
    }
}

function sendNotificationAndroid($deviceTokens, $params = "") {

    $CI = & get_instance();
    $api_access_key = RESIDENTAPP_SERVER_KEY;
    
    $params['token'] = uniqid();
    $params['sound'] = 'default';
    
    $fields = array(
        'registration_ids' => $deviceTokens,
        'priority' => 'high',
        'data' => $params, //Android
        'notification' => $params, //iOS
    );

    $headers = array(
        'Authorization: key=' . $api_access_key,
        'Content-Type: application/json'
    );
    #Send Reponse To FireBase Server
    try {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
        $result = curl_exec($ch);
    //print_r($result); die;
        curl_close($ch);
    } catch (Exception $e) {
        echo 'Caught exception: ',  $e->getMessage(), "\n";
    }
}

function sendNotificationOnlyDataPayloadAndroid($deviceTokens, $params = "") 
{
    $CI = & get_instance();
    $api_access_key = RESIDENTAPP_SERVER_KEY;
    
    $params['token'] = uniqid();
    $params['sound'] = 'default';
    
    $fields = array(
        'registration_ids' => $deviceTokens,
        'priority' => 'high',
        'data' => $params, //Android
    );

    $headers = array(
        'Authorization: key=' . $api_access_key,
        'Content-Type: application/json'
    );
    #Send Reponse To FireBase Server
    try {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
        $result = curl_exec($ch);
        #print_r($result); die;
        curl_close($ch);
    } catch (Exception $e) {
        echo 'Caught exception: ',  $e->getMessage(), "\n";
    }   
}

function generate_otp()
{        
    $n=4;  
    $iDigits = "135792468";   
    $iOtp = ""; 
  
    for ($i = 1; $i <= $n; $i++) { 
        $iOtp .= substr($iDigits, (rand()%(strlen($iDigits))), 1); 
    }    
    return $iOtp;
}
// textlocal
// function send_sms($numbers, $message)
// {
//     $apiKey = urlencode('3i8G8pLiJBo-KV5NGizYpa5gqlBjjJqjnslD00tV7B'); //versatile SMS API
    
//     $numbers = array($numbers);
//     $sender = urlencode('UCREER');
//     $message = rawurlencode($message);
    
//     $numbers = implode(',', $numbers);
    
//     // Prepare data for POST request
//     $data = array('apikey' => $apiKey, 'numbers' => $numbers, "sender" => $sender, "message" => $message);
    
//     // Send the POST request with cURL
//     $ch = curl_init('https://api.textlocal.in/send/');
//     curl_setopt($ch, CURLOPT_POST, true);
//     curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
//     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
//     $response = curl_exec($ch);
    
//     //print_r($response); die;
//     curl_close($ch);
// }


// BULKSMSGATEWAY
function send_sms($mobile_number, $message)
{
    $username = "VersatileITSolutions";
    $password = "Mobitech@456";
    $sender = "UCREER"; // Sender ID
    $template_id = '1707171575111711849';

    $url = "http://api.bulksmsgateway.in/sendmessage.php?" . http_build_query([
        'user'        => $username,
        'password'    => $password,
        'mobile'      => $mobile_number,
        'message'     => $message,
        'sender'      => $sender,
        'type'        => '3', // 3 = Transactional
        'template_id' => $template_id
    ]);

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);

    if (curl_errno($ch)) {
        log_message('error', 'SMS API Error: ' . curl_error($ch));
    }

    curl_close($ch);
    return $response;
}

function validate_token($user_id, $user_token)
{
    $ci = & get_instance();
    $ci->db->select('user_id');
    $ci->db->from('tb_user');
    $ci->db->where('login_token', $user_token);
    $ci->db->where('user_id',$user_id);
    $ci->db->where('status', 1);
    $res = $ci->db->get();
    if($res->num_rows() > 0)
    {
        $ret = 1;
    }
    else $ret = 0;
    return $ret;
}
function getTokenUserId($token)
{
    $ci = & get_instance();
    $ci->db->select('user_id');
    $ci->db->from('users');
    $ci->db->where('login_token', $token);
    $ci->db->where('status', 1);
    $res = $ci->db->get();
    if($res->num_rows() > 0)
    {
        $data = $res->row_array();
        $ret = $data['user_id'];
    }
    else $ret = 0;
    return $ret;
}

function getUserName($token)
{
    $ci = & get_instance();
    $ci->db->select('full_name');
    $ci->db->from('tb_user');
    $ci->db->where('user_id', $token);
    $ci->db->where('status', 1);
    $res = $ci->db->get();
    if($res->num_rows() > 0)
    {
        $data = $res->row_array();
        $ret = $data['full_name'];
    }
    else $ret = 0;
    return $ret;
}

function getPostOwnerDetails($post_id,$category_id)
{
    //$category_id == 6 -- Current affairs || $category_id == 8 -- Questionnarie
    $ci = & get_instance();
    $ci->db->select('tb_user.*');
    
    if($category_id == '8') {
        $ci->db->from('tb_questionnaire');
        $ci->db->join('tb_user','tb_user.user_id = tb_questionnaire.user_id');
        $ci->db->where('tb_questionnaire.questionnaire_id', $post_id);
    } else {
        $ci->db->from('tb_current_affairs');
        $ci->db->join('tb_user','tb_user.user_id = tb_current_affairs.user_id');
        $ci->db->where('tb_current_affairs.current_affairs_id', $post_id);
    }
    
    $res = $ci->db->get(); //echo $ci->db->last_query(); die;
    if($res->num_rows() > 0)
    {
        $data = $res->row_array();
    }
    else $data = 0;
    return $data;
}
function time_elapsed_string($datetime, $full = false) {
    $now = new DateTime;
    $ago = new DateTime($datetime); 
    $diff = $now->diff($ago);

    $diff->w = floor($diff->d / 7);
    $diff->d -= $diff->w * 7;

    $string = array(
        'y' => 'year',
        'm' => 'month',
        'w' => 'week',
        'd' => 'day',
        'h' => 'hour',
        'i' => 'minute',
        's' => 'second',
    );
    foreach ($string as $k => &$v) {
        if ($diff->$k) {
            $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
        } else {
            unset($string[$k]);
        }
    }

    if (!$full) $string = array_slice($string, 0, 1);
    return $string ? implode(', ', $string) . ' ago' : 'just now';
}
