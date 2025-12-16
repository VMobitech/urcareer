<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require './PHPMailer-master/src/Exception.php';
require './PHPMailer-master/src/PHPMailer.php';
require './PHPMailer-master/src/SMTP.php';

// validation
$name_err = $phone_err = $email_err = $message_err = '';
$name = $phone = $email = $message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    date_default_timezone_set('Asia/Kolkata');
     
    $name = str_replace(array("\r","\n"),array(" "," ") , strip_tags(trim($_POST["name"])));
    $to = "support@urcareer.co.in";
    //$to="chandrashekar.p@versatilemobitech.com";
    $subject = "Urcareer Request From " .$name;

    $phone = filter_var(trim($_POST["phone"]), FILTER_SANITIZE_EMAIL);
    $email = trim($_POST["email"]);
    $message = trim($_POST["message"]);
    $main_sub = trim($_POST["subject"]);
    $date= date('d M Y, h:i A');
    
     // ✅ VALIDATION START
    $valid = true;

    // --- Name Validation ---
    if (
        !preg_match("/^([A-Z]{2,50}|[a-z]{2,50}|[A-Z][a-z]{1,49})( [A-Z]{2,50}| [a-z]{2,50}| [A-Z][a-z]{1,49})*$/u", $name) ||
        preg_match('/\b(test|demo|abc|xyz|123|admin|null|root|hack|script|virus|trojan|fake|spam)\b/i', $name) ||
        preg_match('/\b[a-z0-9\-]+\.(com|net|org|info|xyz|in|co\.in)\b/i', $name)
    ) {
        $valid = false;
    }
    
    // --- Phone Validation ---
    if (
        !preg_match("/^[6-9][0-9]{9}$/", $phone) || 
        preg_match('/^(?:1111111111|2222222222|3333333333|4444444444|5555555555|6666666666|7777777777|8888888888|9999999999|1234567890|0123456789|9876543210)$/', $phone) ||
        preg_match('/(\d)\1{4,}/', $phone) || 
        preg_match('/(\d{5})\1/', $phone) || 
        preg_match('/(01234|12345|23456|34567|45678|56789|67890|98765|87654|76543|65432|54321|43210)/', $phone)
    ) {
        $valid = false;
    }

    // --- Email Validation ---
    if (
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        preg_match('/[0-9]{4,}/', explode('@', $email)[0]) || 
        preg_match('/\b(test|abc|xyz|demo|spam|fake|root|hack|script|virus|trojan)\b/i', $email)
    ) {
        $valid = false;
    }

    
    
    // --- Subject Validation ---
    if (
        empty($main_sub) ||
        strlen($main_sub) < 5 ||
        preg_match('/<[^>]*>/', $main_sub) || 
        preg_match('/(http|www\.)/i', $main_sub) || 
        preg_match('/\b(test|spam|fake|hack|virus|trojan|script)\b/i', $main_sub)
    ) {
        $valid = false;
    }
    
    // --- Message Validation ---
    if (
        empty($message) ||
        strlen($message) < 5 ||
        preg_match('/<[^>]*>/', $message) || 
        preg_match('/(http|www\.)/i', $message) || 
        preg_match('/\b(test|spam|fake|hack|virus|trojan|script)\b/i', $message)
    ) {
        $valid = false;
    }

    // ✅ Stop execution if validation fails
    if (!$valid) {
        echo json_encode(['status' => 400, 'message' => 'Invalid input. Please check your details and try again.']);
        exit;
    }
    // ✅ VALIDATION END
    
    $msg = '
<div class="" style="background-color:#ebebeb; font-family:\'Helvetica Neue\', Helvetica, Arial, sans-serif; -webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; height:100% !important; margin:0; padding:0; width:100% !important" leftmargin="0" marginwidth="0" topmargin="0" marginheight="0" offset="0" bgcolor="#ebebeb" height="100%" width="100%">

       
        <table align="center" bgcolor="#ebebeb" border="0" cellpadding="0" cellspacing="0" height="100%" width="100%" id="backgroundTable" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; border-collapse:collapse !important; background-color:#ebebeb; font-family:\'Helvetica Neue\', Helvetica, Arial, sans-serif; height:100% !important; margin:0; padding:0; width:100% !important">
            <tbody><tr>
                <td align="center" valign="top" id="bodyCell" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; height:100% !important; margin:0; padding:0; width:100% !important" height="100%" width="100%"> 
                  
                    <table border="0" cellpadding="0" cellspacing="0" id="templateTable" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; border-collapse:collapse !important; width:600px; background-color:#ffffff; -webkit-font-smoothing:antialiased" bgcolor="#ffffff">
                        <tbody><tr>
                            <td align="center" valign="top" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; width:100% !important">
                             
                                <div class="header-container-wrapper">
</div><table border="0" cellpadding="0" cellspacing="0" width="100%" id="headerTable" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; background-color:#ebebeb; color:#000000; font-family:\'Helvetica Neue\', Helvetica, Arial, sans-serif; font-size:10px; line-height:120%; text-align:right; border-collapse:separate !important; padding-right:30px" bgcolor="#ebebeb" align="right">
                                    <tbody><tr>
<td align="left" valign="top" class="bodyContent" width="100%" colspan="12" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; color:#000000; font-family:\'Helvetica Neue\', Helvetica, Arial, sans-serif; font-size:16px; line-height:150%; text-align:left">
<table cellpadding="0" cellspacing="0" border="0" width="100%" class="templateColumnWrapper" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; border-collapse:collapse !important">
            <tbody><tr>
<td valign="top" colspan="12" width="100.0%" class=" column" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; width:100.0%; text-align:left; padding:0; font-family:\'Helvetica Neue\', Helvetica, Arial, sans-serif; font-size:16px; line-height:1.5em; color:#000000" align="left">

</div>
   </td>
           </tr>
    </tbody></table>
   </td>
</tr>

                                </tbody></table>
                               
                            </td>
                        </tr>
                        <tr>
                            <td align="center" valign="top" id="contentCell" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; padding:10px 20px; background-color:#ebebeb" bgcolor="#ebebeb">
                              
                                <table border="0" cellpadding="0" cellspacing="0" width="100%" id="contentTableOuter" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; border-collapse:separate !important; background-color:#ffffff;" bgcolor="#ffffff">
                                    <tbody><tr>
                                        <td align="center" valign="top" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt">
                                            <div class="body-container-wrapper">
</div><table border="0" cellpadding="0" cellspacing="0" id="contentTableInner" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; border-collapse:collapse !important; width:600px" width="600">
                                                <tbody><tr>
<td align="left" valign="top" class="bodyContent" width="100%" colspan="12" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; color:#000000; font-family:\'Helvetica Neue\', Helvetica, Arial, sans-serif; font-size:16px; line-height:150%; text-align:left">
<table cellpadding="0" cellspacing="0" border="0" width="100%" class="templateColumnWrapper" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; border-collapse:collapse !important">
            <tbody><tr>
<td valign="top" colspan="12" width="100.0%" class=" column" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; width:100.0%; text-align:left; padding:0; font-family:\'Helvetica Neue\', Helvetica, Arial, sans-serif; font-size:16px; line-height:1.5em; color:#000000" align="left">

<div class="widget-span widget-type-custom_widget " style="" data-widget-type="custom_widget">
<div class="layout-widget-wrapper">
<div id="hs_cos_wrapper_module_150964864725218" class="hs_cos_wrapper hs_cos_wrapper_widget hs_cos_wrapper_type_custom_widget" style="color: inherit; font-size: inherit; line-height: inherit;" data-hs-cos-general-type="widget" data-hs-cos-type="custom_widget"><table style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; border-collapse:collapse !important; background-color:#fff; width:100%;border-bottom: 2px solid #00adbb;" bgcolor="#771023">
    <tbody>
        <tr class="cpi-template-header" style="min-height: 70px;">
         <td class="cpi-template-logo" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; width:70px; height:70px; min-height:70px; padding:10px 0 10px 15px; " width="70" height="70"><div id="hs_cos_wrapper_module_150964864725218_logo_image" class="hs_cos_wrapper hs_cos_wrapper_widget hs_cos_wrapper_type_logo" style="color: inherit; font-size: inherit; line-height: inherit;" data-hs-cos-general-type="widget" data-hs-cos-type="logo"><a href="http://www.cpisecurity.com/?utm_source=hs_email&amp;utm_medium=email&amp;_hsenc=p2ANqtz---jjhvdVMBSeVN_OE_6qybBesNHDJQiWlJY41EAmVv_68P3eiiRAHI6dCngdsBGXfUwD3ZRNTPr051x3BfEnzYk0BI1w" id="hs-link-module_150964864725218_logo_image" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; border-width:0px; border:0px" data-hs-link-id="0" target="_blank"><img src="https://urcareer.co.in/assets/images/Logo1.png" class="hs-image-widget " style="vertical-align:bottom; -ms-interpolation-mode:bicubic; max-height:70px; border-width:0px; border:0px; width:100px; max-width:100px" width="70" alt="Urcareer" title="Urcareer"></a></div></td>
        <td class="cpi-template-title" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; padding:10px 20px 10px 0; color:#fff; text-align:right" align="right">
            <div id="hs_cos_wrapper_module_150964864725218_simple_text_field" class="hs_cos_wrapper hs_cos_wrapper_widget hs_cos_wrapper_type_text" style="color: #000; font-size: inherit; line-height: inherit;font-weight: 600;" data-hs-cos-general-type="widget" data-hs-cos-type="text">'.$date.'</div></td>
    </tr>
</tbody>
</table>
</div>
</div>
</div>
   </td>
           </tr>
    </tbody></table>
   </td>
</tr>
<tr>
    
<td align="left" valign="top" class="bodyContent" width="100%" colspan="12" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; color:#000000; font-family:\'Helvetica Neue\', Helvetica, Arial, sans-serif; font-size:16px; line-height:150%; text-align:left">
<table cellpadding="0" cellspacing="0" border="0" width="100%" class="templateColumnWrapper" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; border-collapse:collapse !important">
            <tbody><tr>
<td valign="top" colspan="12" width="100.0%" class=" column" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; width:100.0%; text-align:left; padding:0; font-family:\'Helvetica Neue\', Helvetica, Arial, sans-serif; font-size:16px; line-height:1.5em; color:#000000" align="left">

<table cellpadding="0" cellspacing="0" border="0" width="100%" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; border-collapse:collapse !important">
    <tbody><tr>
<td align="left" valign="top" class="bodyContent" width="100%" colspan="12" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; color:#000000; font-family:\'Helvetica Neue\', Helvetica, Arial, sans-serif; font-size:16px; line-height:150%; text-align:left">
<table cellpadding="0" cellspacing="0" border="0" width="100%" class="templateColumnWrapper" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; border-collapse:collapse !important">
                <tbody><tr>
<td valign="top" colspan="12" width="100.0%" class=" column" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; width:100.0%; text-align:left; padding:0; font-family:\'Helvetica Neue\', Helvetica, Arial, sans-serif; font-size:16px; line-height:1.5em; color:#000000" align="left">

<div class="widget-span widget-type-raw_jinja " style="" data-widget-type="raw_jinja">
<div id="hs_cos_wrapper_right_column" class="hs_cos_wrapper hs_cos_wrapper_widget hs_cos_wrapper_type_rich_text" style="color: inherit; font-size: inherit; line-height: inherit;" data-hs-cos-general-type="widget" data-hs-cos-type="rich_text"><div class="cpi-content-inner">
    <h3 style="display:block; font-weight:bold; margin-top:10; margin-right:0; margin-bottom:10px; margin-left:0; font-size:16px;text-align: center;">"A Customer has just reached out! Check out the enquiry details here"</h3>
<table style="border-collapse: collapse;border-spacing: 0;font: normal 14px Roboto, sans-serif;"  width="100%">
  <tbody>
    <tr>
       <th style="border: solid 1px #DDEEEE;color: #333;padding: 10px;text-shadow: 1px 1px 1px #fff;">Name</th>
      <td style="border: solid 1px #DDEEEE;color: #333;padding: 10px;text-shadow: 1px 1px 1px #fff;">'.$name.'</td>
      
    </tr>
    <tr>
     <th style="border: solid 1px #DDEEEE;color: #333;padding: 10px;text-shadow: 1px 1px 1px #fff;">Email</th>
      <td style="border: solid 1px #DDEEEE;color: #333;padding: 10px;text-shadow: 1px 1px 1px #fff;">'.$email.'</td>
      
    </tr>
    <tr>
      <th style="border: solid 1px #DDEEEE;color: #333;padding: 10px;text-shadow: 1px 1px 1px #fff;">Phone</th>
      <td style="border: solid 1px #DDEEEE;color: #333;padding: 10px;text-shadow: 1px 1px 1px #fff;">'.$phone.'</td>
     
    </tr>
    <tr>
     <th style="border: solid 1px #DDEEEE;color: #333;padding: 10px;text-shadow: 1px 1px 1px #fff;">Subject</th>
      <td style="border: solid 1px #DDEEEE;color: #333;padding: 10px;text-shadow: 1px 1px 1px #fff;">'.$main_sub.'</td>
     
    </tr>
     <tr>
     <th style="border: solid 1px #DDEEEE;color: #333;padding: 10px;text-shadow: 1px 1px 1px #fff;">Message</th>
      <td style="border: solid 1px #DDEEEE;color: #333;padding: 10px;text-shadow: 1px 1px 1px #fff;">'.$message.'</td>
     
    </tr>
  </tbody>
</table>

<table style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; border-collapse:collapse !important">
<tbody><tr>
<td style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; width:12px; height:25px" width="12" height="25">&nbsp;</td>
<td style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; width:12px; height:25px" width="12" height="25">&nbsp;</td>
</tr>
</tbody></table>
</div></div></div>

       </td>
               </tr>
        </tbody></table>
       </td>
   </tr>
</tbody></table>
</td>
           </tr>
    </tbody></table>
   </td>
</tr>
<tr>
<td align="left" valign="top" class="bodyContent" width="100%" colspan="12" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; color:#000000; font-family:\'Helvetica Neue\', Helvetica, Arial, sans-serif; font-size:16px; line-height:150%; text-align:left">
<table cellpadding="0" cellspacing="0" border="0" width="100%" class="templateColumnWrapper" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; border-collapse:collapse !important">
            <tbody><tr>
<td valign="top" colspan="6" width="50.0%" class=" column" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; width:50.0%; text-align:left; padding:0; font-family:\'Helvetica Neue\', Helvetica, Arial, sans-serif; font-size:16px; line-height:1.5em; color:#000000" align="left">

<div class="widget-span widget-type-raw_jinja " style="" data-widget-type="raw_jinja">
<table style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; border-collapse:collapse !important; width:100%; background-color:#771023" class="setFullWidth" cellpadding="0" cellspacing="0" width="300" bgcolor="#771023">
    <tbody><tr class="cpi-template-footer" style="background-color: #00adbb;">
        <td class="cpi-template-footer-callout-right" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; padding:10px 0">
            <div id="hs_cos_wrapper_left_column_phone" class="hs_cos_wrapper hs_cos_wrapper_widget hs_cos_wrapper_type_rich_text" style="color: inherit; font-size: inherit; line-height: inherit;" data-hs-cos-general-type="widget" data-hs-cos-type="rich_text"><div style="text-align: center;"><span style="color: #ffffff;"><strong>Copyright © 2021-2024 <a href="https://urcareer.co.in/" style="color:#fff">Urcareer.</a></strong></span></div></div>
            </td>
    </tr>
</tbody></table></div>

   </td>

           </tr>
    </tbody></table>
   </td>
</tr>

 </tbody></table>
     </td>
        </tr>
</tbody></table>
                                
                            </td>
                        </tr>
                      
                    </tbody></table>
                   
                </td>
            </tr>
        </tbody></table>';

    // Create a new PHPMailer instance
    $mail = new PHPMailer(true);

    try {
        //Server settings
        $mail->SMTPDebug = 0;  // Set to 2 for more detailed debugging
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';  // Specify your SMTP server
        $mail->SMTPAuth = true;
        $mail->Username = 'support@urcareer.co.in';  // SMTP username
        $mail->Password = 'kwnp sxwn whrb tuom';  // SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;  // Enable TLS encryption; 'ssl' also accepted
        $mail->Port = 465;  // TCP port to connect to

        //Recipients
        $mail->setFrom('support@urcareer.co.in', 'Urcareer Request From User');
        $mail->addAddress($to);

        //Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $msg;

        // Send the email
        $mail->send();

        echo json_encode(array('status' => 200, 'message' => 'Request Sent successfully'));
    } catch (Exception $e) 
    {
        echo json_encode(array('status' => 400, 'message' => 'Request failed. Error: ' . $mail->ErrorInfo));
    }
}
    
    //  if (isset($_POST)) {//
    //     $name = $_POST['name'];
    //     $email = $_POST['email'];
    //     $phone = $_POST['phone'];
    //     $subject1 = $_POST['subject'];
    //     $message = $_POST['message'];
    //  $body = "Name: $name\nEmail: $email\nSubject: $subject1\nMessage: $message\nPhone: $phone";

    //     //$from = $_POST['email'];
    //     $from = "support@urcareer.co.in";

    //   // Set your email address where you want to receive emails. 
    //   //$to = 'versatilemobitech@gmail.com';
    //   $to = 'luckynaroju@gmail.com';
    //   $subject = 'Request From Urcareer';
       
    //   $headers = 'From: ' .$email . "\r\n". 
    //           'Reply-To: ' . $email. "\r\n" . 
    //           'X-Mailer: PHP/' . phpversion();
    //   $send_email = mail($to,$subject,$body,$headers);

    //   echo ($send_email) ? 'success' : 'error';

//   }
  ?>