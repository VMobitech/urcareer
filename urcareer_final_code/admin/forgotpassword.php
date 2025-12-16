<?php

	session_start();
	
	//Included Files
	
	include("class/admin.php");	
	include("class/dbConnection.php");


	//Retrieving Session Variable
	
	/*if(isset($_SESSION["adminId"]))
	{
		
		$adminId = $_SESSION["adminId"];
		
		
	}
	else
	{
		$_SESSION['message'] = "Unauthorized access prohibited";
		header('Location:index.php');
	}*/
	
	$email = $_REQUEST["email_id"];
	//print_r($email); die;
	$dbObject = new dbConnection();
	
	$con = $dbObject->getConnection();
	
	if($con)
	{
		$adminObj = new admin();
		
		$emailExistence = $adminObj->checkEmail($email,$con); 	//print_r($emailExistence); die;
			if($emailExistence)
			{ 
			    $getAdminId = $adminObj->getAdminId($email,$con);
			    $adminDetails = $adminObj->getAdminDetails($getAdminId,$con);
        	    while($row = mysqli_fetch_array($adminDetails))
        		{
        			$email = $row["email"];
        			$password = '1234';
        		}
			   
			    $to = $email; 
    			$from = 'akhil.lingala@versatilemobitech.com'; 
    			$fromName = 'UrCareer'; 
    			 
    			$subject = "Forgot password Email"; 
    		
    			$htmlContent = '<html> 
                                <head> 
                                    <title>Urcareer -- New platform</title> 
                                </head> 
                                <body> 
                                   <h1>Hi Admin,</h1>
                                 
                                    <table cellspacing="0" style="border: 2px dashed #FB4314; width: 100%;"> 
                                        <tr> 
                                            <th>Email Id:</th><td> '.$email.' </td> 
                                        </tr> 
                                        <tr style="background-color: #e0e0e0;"> 
                                            <th>Password:</th><td> '.$password.' </td> 
                                        </tr> 
                                       
                                    </table> 
                                </body> 
                                </html>';  
    			   //print_r($htmlContent); die;
        			// Set content-type header for sending HTML email 
        			$headers = "MIME-Version: 1.0" . "\r\n"; 
        			$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n"; 
        			 
        			// Additional headers 
        			$headers .= 'From: '.$fromName.'<'.$from.'>' . "\r\n";
        			  
        		$EmailSent = mail($to, $subject, $htmlContent, $headers); 
        		//print_r($EmailSent); die;
			         $_SESSION['success'] = 'Your Password Detail Sent To Your Email Id Successfully';
			        header('Location:index.php');
			}
	
		else
		{
			$_SESSION['failure'] = 'Oops! Entered Email Id is Not Exist with Us.';
			header('Location:index.php');
		}
		
		
		
	}
	else
	{
		echo mysqli_errno()."<br/>".mysqli_error();
	}
	
?>