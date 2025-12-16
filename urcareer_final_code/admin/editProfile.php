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
		header('Location:index.php?message=Unauthorized%20Access%20Prohobited');
	}
	
	$title = 'Admin | Edit Profile';
	
	if(isset($_SESSION['success']))
	{
		$success = $_SESSION['success'];		
	}
	
	if(isset($_SESSION['failure']))
	{
		$failure = $_SESSION['failure'];	
	}
	
	$dbObject = new dbConnection();
	
	$con = $dbObject->getConnection();
	
	if($con)
	{
		$adminObj = new admin();
		
		$recordSet = $adminObj->getAdminDetails($adminId,$con);
		while($row = mysqli_fetch_array($recordSet))
		{
			$name = $row["name"];
			$email = $row["email"];
			$mobile = $row["mobile"];
			$image = $row["image"];
		}
	}
	else
	{
		echo mysqli_errno()."<br/>".mysqli_error();
	}
	
?>
	<?php include("includes/header.php");?>
	<?php include("includes/sidebar.php");?>

  

      <!--------------------------
        | Your Page Content Here |
        -------------------------->
		<div class = "col-md-12">
			<div class="box box-primary">
				
				<div class="box-header with-border">
					<h3 class="box-title" style = "display:block;text-align:center;">Edit Profile</h3>
				</div>
				<form method = "post" action = "updateProfile" class = "form-horizontal" method="post" enctype="multipart/form-data">
					<div class = "box-body">
						<div class = "form-group">
							<label class = "col-md-2">Full Name</label>
							<div class = "col-md-10">
								<input class = "form-control" type = "text" id = "name" name = "name" value = "<?php echo $name;?>" required />
							</div>
						</div>
						<div class = "form-group">
							<label class = "col-md-2">Email</label>
							<div class = "col-md-10">
								<input class = "form-control" type = "text" id = "email" name = "email" value = "<?php echo $email;?>" required />
							</div>
						</div>
						<div class = "form-group">
							<label class = "col-md-2">Mobile</label>
							<div class = "col-md-10">
								<input class = "form-control" type = "text" id = "mobile" name = "mobile" maxlength = "10" value = "<?php echo $mobile;?>" required />
							</div>
						</div>
					<!--	<div class = "form-group">
							<label class = "col-md-2">Image</label>
							<div class = "col-md-10">
								<input class = "form-control" type = "file" id = "filUpload" name = "filUpload"  />
							</div>
						</div>-->
					</div>
					<div class = "box-footer">
						<input type = "submit" value = "UPDATE" class = "btn btn-primary"/>
					</div>
				</form>
				
				
			</div>
		</div>	

   <?php include("includes/footer.php");?>
  