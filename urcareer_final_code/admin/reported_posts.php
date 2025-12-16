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
	
	$title = 'Admin | Results';
	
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
		$govt_reported_list = $adminObj->GovernmentReportedPosts($con);
		$private_reported_list = $adminObj->PrivateReportedPosts($con);
		$instution_reported_list = $adminObj->InstutionReportedPosts($con);
		$books_reported_list = $adminObj->BooksReportedPosts($con);
		$results_reported_list = $adminObj->ResultsReportedPosts($con);
		$video_reported_list = $adminObj->VideoReportedPosts($con);
		$current_affairs_reported_list = $adminObj->CurrentAffairsReportedPosts($con);
		$questionnaire_reported_list = $adminObj->QuestionnaireReportedPosts($con);
		$insta_reported_list = $adminObj->instaReportedPosts($con);
		
// 		print_r($video_reported_list);die;

        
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
			<style>
			@media screen {
  #printSection {
      display: none;
  }
}

@media print {
  body * {
    visibility:hidden;
  }
  #printSection, #printSection * {
    visibility:visible;
  }
  #printSection {
    position:absolute;
    left:0;
    top:0;
  }
}

			</style>
			
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>View All Reported Posts</h1>
          </div>
          
        </div>
      </div>

			<!-- View All Government Start-->
			<div class = "box">
				<div class = "box-header" >
					 <h3 class="box-title">Government Reported Posts</h3>
					 
					
				<div class = "box-body table-responsive">
					<table  class = "example table table-striped table-bordered table-responsive nowrap" style = "word-wrap: break-word; word-break: break-all; white-space: normal;">
						<thead>
							<tr>
								<th>Id</th>
								<th>Title</th>
								<th>Job Description</th>
								<th>Keyword</th>
								<th>Comment</th>
								<th>Category</th>	
							    <th>Sub Category</th>
							</tr>
						</thead>
					    <tbody>
                            <?php 
								$id = 0;
								while($row = mysqli_fetch_array($govt_reported_list))
								{
								    $id = $id+1; ?>
									
									<tr>
										<td><?=$id?></td>
										<td><?=$row["job_title"] ?></td>
										<td><?=$row["job_description"] ?></td>
										<td><?=$row["keyword"] ?></td>
										<td><?=$row["comment"] ?></td>
										<td><?=$row["category_name"] ?></td>
										<td><?=$row["sub_category_name"]?></td>
									</tr>
							<?php } ?>
						</tbody>
						
					</table>
				</div>
			    </div>
			</div>
			<!-- View All Government End-->
			
	<!-- View All Private Start-->
			<div class = "box">
				<div class = "box-header" >
					 <h3 class="box-title">Private Reported Posts</h3>
					 
					
				<div class = "box-body table-responsive">
					<table  class = "example table table-striped table-bordered table-responsive nowrap" style = "word-wrap: break-word; word-break: break-all; white-space: normal;">
						<thead>
							<tr>
								<th>Id</th>
								<th>Title</th>
								<th>Job Description</th>
								<th>Keyword</th>
								<th>Comment</th>
								<th>Category</th>	
							    <th>Sub Category</th>
							</tr>
						</thead>
					    <tbody>
                            <?php 
								$id = 0;
								while($row = mysqli_fetch_array($private_reported_list))
								{
								    $id = $id+1; ?>
									
									<tr>
										<td><?=$id?></td>
										<td><?=$row["job_title"] ?></td>
										<td><?=$row["job_description"] ?></td>
										<td><?=$row["keyword"] ?></td>
										<td><?=$row["comment"] ?></td>
										<td><?=$row["category_name"] ?></td>
										<td><?=$row["sub_category_name"]?></td>
									</tr>
							<?php } ?>
						</tbody>
						
					</table>
				</div>
			    </div>
			</div>
			<!-- View All Private End-->
			
		<!-- View All Institute Start-->
			<div class = "box">
				<div class = "box-header" >
					 <h3 class="box-title">Institution Reported Posts</h3>
					 
					
				<div class = "box-body table-responsive">
					<table class = "example table table-striped table-bordered table-responsive nowrap" style = "word-wrap: break-word; word-break: break-all; white-space: normal;">
						<thead>
							<tr>
								<th>Id</th>
								<th>Institute Name</th>
								<th>About Institute</th>
								
								<th>Location</th>
								<th>Keyword</th>
								<th>Comment</th>
								<th>Category</th>	
							    <th>Sub Category</th>
							</tr>
						</thead>
					    <tbody>
                            <?php 
								$id = 0;
								while($row = mysqli_fetch_array($instution_reported_list))
								{
								    $id = $id+1; ?>
									
									<tr>
										<td><?=$id?></td>
										<td><?=$row["institute_name"] ?></td>
										<td><?=$row["about_institute"] ?></td>
										
										<td><?=$row["institute_location"] ?></td>
										<td><?=$row["keyword"] ?></td>
										<td><?=$row["comment"] ?></td>
										<td><?=$row["category_name"] ?></td>
										<td><?=$row["sub_category_name"]?></td>
									</tr>
							<?php } ?>
						</tbody>
						
					</table>
				</div>
			    </div>
			</div>
	<!-- View All Institute End-->	
			
			
		<!-- View All Books Start-->
			<div class = "box">
				<div class = "box-header" >
					 <h3 class="box-title">Books Reported Posts</h3>
					 
					
				<div class = "box-body table-responsive">
					<table  class = "example table table-striped table-bordered table-responsive nowrap" style = "word-wrap: break-word; word-break: break-all; white-space: normal;">
						<thead>
							<tr>
								<th>Id</th>
								<th>Book Title</th>
								<th>Book Price</th>
								<th>Description</th>
								<!--<th>Language</th>-->
								<!--<th>Publisher</th>-->
								<!--<th>Edition</th>-->
								<th>Keyword</th>
								<th>Comment</th>
								
							</tr>
						</thead>
					    <tbody>
                            <?php 
								$id = 0;
								while($row = mysqli_fetch_array($books_reported_list))
								{
								    $id = $id+1; ?>
									
									<tr>
										<td><?=$id?></td>
										<td><?=$row["book_title"] ?></td>
										<td><?=$row["book_price"] ?></td>
										<td><?=$row["description"] ?></td>
										<!--<td><?=$row["language"] ?></td>-->
										<!--<td><?=$row["publisher"] ?></td>-->
										<!--<td><?=$row["edition"] ?></td>-->
										<td><?=$row["keyword"] ?></td>
										<td><?=$row["comment"] ?></td>
										
									</tr>
							<?php } ?>
						</tbody>
						
					</table>
				</div>
			    </div>
			</div>
	<!-- View All Books End-->	
	<!-- View All Videos Start-->

	<div class = "box">
				<div class = "box-header" >
					 <h3 class="box-title">Video Reported Posts</h3>
					 
					
				<div class = "box-body table-responsive">
					<table  class = "example table table-striped table-bordered table-responsive nowrap" style = "word-wrap: break-word; word-break: break-all; white-space: normal;">
						<thead>
							<tr>
								<th>Id</th>
								<th>Tutorial</th>
								<!--<th>source</th>-->
								<th>URL</th>
								<th>Category</th>
								<th>Sub Category</th>
							    <th>Keyword</th>
								<th>Comment</th>
								
							</tr>
						</thead>
					    <tbody>
                            <?php 
								$id = 0;
								while($row = mysqli_fetch_array($video_reported_list))
								
								{
								    $id = $id+1; ?>
									
									<tr>
										<td><?=$id?></td>
										<td><?=$row["tutorial_name"] ?></td>
										<!--<td><?=$row["source"] ?></td>-->
										<td><?=$row["youtube_url"] ?></td>
										<td><?=$row["category_name"] ?></td>
										<td><?=$row["sub_category_name"] ?></td>
										<td><?=$row["keyword"] ?></td>
										<td><?=$row["comment"] ?></td>
										
									</tr>
							<?php } ?>
						</tbody>
						
					</table>
				</div>
			    </div>
			</div>
				<!-- View All Videos End-->	
					<!-- View All Current Affairs Start-->	
	

			
			<div class = "box">
				<div class = "box-header" >
					 <h3 class="box-title">Current Affairs Reported Posts</h3>
					 
					
				<div class = "box-body table-responsive">
					<table  class = "example table table-striped table-bordered table-responsive nowrap" style = "word-wrap: break-word; word-break: break-all; white-space: normal;">
						<thead>
							<tr>
								<th>Id</th>
								<th>Title</th>
								<th>Description</th>
								<th>URL</th>
								<th>Category</th>
								<th>Sub Category</th>
							    <th>Keyword</th>
								<th>Comment</th>
								
							</tr>
						</thead>
					    <tbody>
                            <?php 
								$id = 0;
								while($row = mysqli_fetch_array($current_affairs_reported_list))
								
								{
								    $id = $id+1; ?>
									
									<tr>
										<td><?=$id?></td>
										<td><?=$row["title"] ?></td>
										<td><?=$row["description"] ?></td>
										<td><?=$row["url"] ?></td>
										<td><?=$row["category_name"] ?></td>
										<td><?=$row["sub_category_name"] ?></td>
										<td><?=$row["keyword"] ?></td>
										<td><?=$row["comment"] ?></td>
										
									</tr>
							<?php } ?>
						</tbody>
						
					</table>
				</div>
			    </div>
			</div>
				<!-- View All Current Affairs End-->

			
			<!-- View All Results Start-->
			<div class = "box">
				<div class = "box-header" >
					 <h3 class="box-title">Results Reported Posts</h3>
					 
					
				<div class = "box-body table-responsive">
					<table  class = "example table table-striped table-bordered table-responsive nowrap" style = "word-wrap: break-word; word-break: break-all; white-space: normal;">
						<thead>
							<tr>
								<th>Id</th>
								<th>Exam Name</th>
								<th>Results URL</th>
							    <th>Keyword</th>
								<th>Comment</th>
								
							</tr>
						</thead>
					    <tbody>
                            <?php 
								$id = 0;
								while($row = mysqli_fetch_array($results_reported_list))
								{
								    $id = $id+1; ?>
									
									<tr>
										<td><?=$id?></td>
										<td><?=$row["exam_name"] ?></td>
										<td><?=$row["results_url"] ?></td>
										<td><?=$row["keyword"] ?></td>
										<td><?=$row["comment"] ?></td>
										
									</tr>
							<?php } ?>
						</tbody>
						
					</table>
				</div>
			    </div>
			</div>
	<!-- View All Results End-->	
	
	<!-- View All Questionnaire start-->	
	

			<div class = "box">
				<div class = "box-header" >
					 <h3 class="box-title">Questionnaire Reported Posts</h3>
					 
					
				<div class = "box-body table-responsive">
					<table  class = "example table table-striped table-bordered table-responsive nowrap" style = "word-wrap: break-word; word-break: break-all; white-space: normal;">
						<thead>
							<tr>
								<th>Id</th>
								<th>Title</th>
								<th>Description</th>
								<th>URL</th>
								<th>Category</th>
								<th>Sub Category</th>
							    <th>Keyword</th>
								<th>Comment</th>
								
							</tr>
						</thead>
					    <tbody>
                            <?php 
								$id = 0;
								while($row = mysqli_fetch_array($questionnaire_reported_list))
								
								
								{
								    $id = $id+1; ?>
									
									<tr>
										<td><?=$id?></td>
										<td><?=$row["title"] ?></td>
										<td><?=$row["description"] ?></td>
										<td><?=$row["url"] ?></td>
										<td><?=$row["category_name"] ?></td>
										<td><?=$row["sub_category_name"] ?></td>
										<td><?=$row["keyword"] ?></td>
										<td><?=$row["comment"] ?></td>
										
									</tr>
							<?php } ?>
						</tbody>
						
					</table>
				</div>
			    </div>
			</div>
	<!-- View All insta start-->	
	

		
			
		

   <?php include("includes/footer.php");?>

<style>

 #example td {
      max-width: 100px;
	  overflow: hidden;
      white-space: normal !important; 
		word-wrap: break-word;  
     }
	 
	
/* Important part */
.modal-dialog{
    overflow-y: initial !important
}
.modal-body{
    height: 500px;
    overflow-y: auto;
}




</style>

<script>
    
    $(document).ready(function() {
 //$('#example').DataTable();
  $('.example').DataTable({
           
            
        });
 
 
});
</script>





