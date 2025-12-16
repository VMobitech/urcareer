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
	
	$title = 'Admin | Reported Posts';
	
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
    	$recordSet = $adminObj->GovernmentReportedPosts($con);

    $query=mysqli_query($con,$sql);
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
		
			<!-- View All Countries Start-->
			<div class = "box">
				<div class = "box-header" >
					 <h3 class="box-title">View Reported Posts</h3>
				</div>
		
                <ul class="nav nav-tabs">
                    <li class="nav-item">
                      <a data-toggle="tab" class="nav-link active" href="#home"><icon class="fa fa-home"></icon> Govt</a>
                    </li>
                    <li class="nav-item">
                      <a data-toggle="tab" class="nav-link" href="#profile"><i class="fa fa-user"></i> Prvt</a>
                    </li>
                    <li class="nav-item">
                      <a data-toggle="tab" class="nav-link" href="#profile1"><i class="fa fa-user"></i> Institute</a>
                    </li>
                    <li class="nav-item">
                      <a data-toggle="tab" class="nav-link" href="#profile2"><i class="fa fa-user"></i> Books</a>
                    </li>
                    <li class="nav-item">
                      <a data-toggle="tab" class="nav-link" href="#profile3"><i class="fa fa-user"></i> Videos</a>
                    </li> 
                    <li class="nav-item">
                      <a data-toggle="tab" class="nav-link" href="#profile4"><i class="fa fa-user"></i> Current Affairs</a>
                    </li>
                    <li class="nav-item">
                      <a data-toggle="tab" class="nav-link" href="#profile5"><i class="fa fa-user"></i> Results</a>
                    </li> 
                    <li class="nav-item">
                      <a data-toggle="tab" class="nav-link" href="#profile6"><i class="fa fa-user"></i> Questionnaire</a>
                    </li>
                    <li class="nav-item">
                      <a data-toggle="tab" class="nav-link" href="#profile7"><i class="fa fa-user"></i> Instant jobs</a>
                    </li>
                </ul>
    <!-- Tab panes -->
    <div class="tab-content">
        <div class="tab-pane active py-3" id="home">
             <h2>Government Reported posts</h2>
               <div class = "box-body table-responsive">
					<table id = "example" class = "table table-striped table-bordered table-responsive nowrap" style = "word-wrap: break-word; word-break: break-all; white-space: normal;">
						<thead>
							<tr>
								<th>Id</th>
								<th>Title</th>
								<th>Job Description</th>
								<th>Category</th>	
							    <th>Sub Category</th>
							    <th>Current Status</th>
							</tr>
						</thead>
						<tbody>
                            <?php 
								$id = 0;
								while($row = mysqli_fetch_array($recordSet))
								{
								    $id = $id+1; ?>
									
									<tr>
										<td><?=$id?></td>
										<td><?=$row["job_title"] ?></td>
										<td><?=$row["job_description"] ?></td>
										<td><?=$row["category_name"] ?></td>
										<td><?=$row["sub_category_name"]?></td>
										<td><?=$row["job_status"]?></td>
									</tr>
							<?php } ?>
						</tbody>
					</table>
				</div>
        </div>
          <div class="tab-pane active py-3" id="profile">
             <h2>Private Reported posts</h2>
               <div class = "box-body table-responsive">
					<table id = "example" class = "table table-striped table-bordered table-responsive nowrap" style = "word-wrap: break-word; word-break: break-all; white-space: normal;">
						<thead>
							<tr>
								<th>Id</th>
								<th>Title</th>
								<th>Job Description</th>
								<th>Category</th>	
							    <th>Sub Category</th>
							    <th>Current Status</th>
							</tr>
						</thead>
						<tbody>
                            <tr>
                                <td>Tiger Nixon</td>
                                <td>System Architect</td>
                                <td>Edinburgh</td>
                                <td>61</td>
                                <td>2011/04/25</td>
                                <td>$320,800</td>
                            </tr>
                            <tr>
                                <td>Garrett Winters</td>
                                <td>Accountant</td>
                                <td>Tokyo</td>
                                <td>63</td>
                                <td>2011/07/25</td>
                                <td>$170,750</td>
                            </tr>
						</tbody>
					</table>
				</div>
        </div>
         
       
        
        
    </div>





			</div>
			
		</div>	
		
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






