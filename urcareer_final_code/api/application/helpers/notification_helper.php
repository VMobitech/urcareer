<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

function notify_resident($resident_id, $params)
{
    $ci = & get_instance();
    $user_devices = $ci->Common_model->get_data('resident_devices', ['resident_id' => $resident_id, 'status' => 1], ['device_type', 'device_token']);

    if (count($user_devices)>0)
    {
        $device_tokens = []; $device_type = [];
        foreach ($user_devices as $val) 
        {
            if ($val['device_type'] != "") 
            {
                array_push($device_type, $val['device_type']);
            }
                    
            if ($val['device_token'] != "") 
            {
                array_push($device_tokens, $val['device_token']);
            }
        }
    
        if (count($device_tokens) > 0) 
        {
            $notification = sendNotification($device_type, $device_tokens, $params);
        }
    }
}