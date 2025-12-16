<?php


	session_start();
	
	//Included Files
	
	include("class/admin.php");	
	include("class/dbConnection.php");


	//Retrieving Session Variable
	
	if(isset($_SESSION["adminId"]))
	{
		
		$adminId = $_SESSION["adminId"];
		
		
	}
	else
	{
		$_SESSION['message'] = "Unauthorized access prohibited";
		header('Location:index.php');
	}
	
	$title = 'Admin | Change Password';
	
	if(isset($_SESSION['success']))
	{
		$success = $_SESSION['success'];		
	}
	
	if(isset($_SESSION['failure']))
	{
		$failure = $_SESSION['failure'];	
	}
	
?>
	<?php include("includes/header.php");?>
	<?php include("includes/sidebar.php");?>

  

      <!--------------------------
        | Your Page Content Here |
        -------------------------->
		<div class = "col-md-12">
			<div class = "col-md-2"></div>
			<div class = "col-md-8">
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title" style = "display:block;text-align:center;">Change Password</h3>
					</div>
					<form method = "post" action = "updatePassword">
						<div class = "box-body">
							
							<div class = "form-group">
								<label>Current Password</label>
								<input type = "password" id = "pasCurrentPassword" name = "pasCurrentPassword1" class = "form-control" required />
							</div>
							
							<div class = "form-group">
								<label>New Password</label>
								<input type = "password" id = "pasNewPassword" name = "pasNewPassword1" class = "form-control" required />
							</div>
							
							<div class = "form-group">
								<label>Confirm Password</label>
								<input type = "password" id = "pasConfirmPassword" name = "pasConfirmPassword1" class = "form-control" required />
							</div>
							
						</div>
						<div class = "box-footer">
							<input type = "submit" value = "submit" class = "btn btn-primary"/>
						</div>
					</form>
				</div>
			</div>
			<div class = "col-md-2"></div>
		</div>	

   <?php include("includes/footer.php");?>
  