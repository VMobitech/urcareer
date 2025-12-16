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
	
	$title = 'Admin | Subscription Plans';
	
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
		
		$recordSet = $adminObj->getSubscriptionPlans($con);
		
		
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
			<button type = "button" class = "btn btn-primary" data-toggle="modal" data-target="#modal-default" >Add Plan</button><br/><br/>
			<div class="modal fade" id="modal-default">
			  <div class="modal-dialog">
				<div class="modal-content">
				  <div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					  <span aria-hidden="true">&times;</span></button>
					<h4 class="modal-title">Add Subscription Plan</h4>
				  </div>
				  <div class="modal-body">
					<p>
						<form method = "post" action = "insertSubscriptionPlan">
						
							<div class = "form-group">
								<label>Plan Name</label>
								<input type = "text" id = "texPlanName" name = "texPlanName1" class = "form-control" required />
							</div>
							<div class = "form-group">
								<label>Post Limit</label>
								<input type = "text" id = "texPostLimit" name = "texPostLimit1" class = "form-control" required />
							</div>
							<div class = "form-group">
								<label>Price</label>
								<input type = "text" id = "texPrice" name = "texPrice1" class = "form-control" required />
							</div>
							<div class="modal-footer">
								<button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
								<input type="submit" class="btn btn-primary" value = "Add"/>
							</div>
						</form>
					</p>
				  </div>
				  
				</div>
				<!-- /.modal-content -->
			  </div>
			  <!-- /.modal-dialog -->
			</div>
			<!-- /.modal -->
			
			<!-- View All Countries Start-->
			<div class = "box">
				<div class = "box-header" >
					 <h3 class="box-title">View All Subscription Plans</h3>
				</div>
				<div class = "box-body">
					<table id="example1" class="table table-striped table-bordered table-responsive" cellspacing="0" width="100%">
						<thead>
							<tr>
								<th>Id</th>
								<th>Plan Name</th>
								<th>Max Limit</th>
								<th>Currency</th>
								<th>Price</th>
								<th>Actions</th>
							</tr>
						</thead>
						<tfoot>
							<tr>
								<th>Id</th>
								<th>Plan Name</th>
								<th>Max Limit</th>
								<th>Currency</th>
								<th>Price</th>
								<th>Actions</th>
							</tr>
						</tfoot>
						<tbody>
							<?php 
								$id = 0;
								while($row = mysqli_fetch_array($recordSet))
								{
									$planId = $row["plan_id"];
									$membershipName = $row["membership_name"];
									$maxLimit = $row["max_limit"];
									$currencyCode = $row["currency_code"];
									$price = $row["price"];
									
									
									$id = $id+1;
									
									echo "<tr>";
										echo "<td>$id</td>";
										echo "<td>$membershipName</td>";
										echo "<td>$maxLimit</td>";
										echo "<td>$currencyCode</td>";
										echo "<td>$price</td>";
										
										
										echo "<td><a class = 'open-dialog btn btn-primary btn-xs' href = '#' data-id = '$planId' data-plan = '$membershipName' data-limit = '$maxLimit' data-price = '$price'  data-toggle = 'modal' data-target = '#modal-default1'>Edit</a>  <a class=' btn btn-danger btn-xs' href = 'deleteSubscriptionPlan.php?planId=$planId' >Delete</a></td>";
									echo "</tr>";
								}
							?>
						</tbody>
					</table>
				</div>
			</div>
			
			
			<!-- /View All Designations End-->
			
			<!-- Edit Designations Modal Start-->
			
			<div class="modal fade" id="modal-default1">
			  <div class="modal-dialog">
				<div class="modal-content">
				  <div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					  <span aria-hidden="true">&times;</span></button>
					<h4 class="modal-title">Edit Subscription Plan</h4>
				  </div>
				  <div class="modal-body">
					<p>
						<form method = "post" action = "updateSubscriptionPlan">
							<input type = "hidden" id = "texPlanId11" name = "texPlanId111"/>
							<div class = "form-group">
								<label>Plan Name</label>
								<input type = "text" id = "texPlanName11" name = "texPlanName111" class = "form-control" required />
							</div>
							<div class = "form-group">
								<label>Post Limit</label>
								<input type = "text" id = "texPostLimit11" name = "texPostLimit111" class = "form-control" required />
							</div>
							<div class = "form-group">
								<label>Price</label>
								<input type = "text" id = "texPrice11" name = "texPrice111" class = "form-control" required />
							</div>
							<div class="modal-footer">
								<button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
								<input type="submit" class="btn btn-primary" value = "Update"/>
							</div>
						</form>
					</p>
				  </div>
				  
				</div>
				<!-- /.modal-content -->
			  </div>
			  <!-- /.modal-dialog -->
			</div>
			<!-- /.modal -->
			<!-- Edit Designations Modal End-->
		</div>	
		
   <?php include("includes/footer.php");?>
   <script>
  $(function () {
   
    $('#example1').DataTable({
      'paging'      : true,
      'lengthChange': true,
      'searching'   : true,
      'ordering'    : true,
      'info'        : true,
      'autoWidth'   : false
    })
  })
</script>
 <script>
	$(document).on("click", ".open-dialog", function () {
     var planId = $(this).data('id');
     var plan = $(this).data('plan');
	 var limit = $(this).data('limit');
	 var price = $(this).data('price');
	 
	 
     $(".modal-body #texPlanId11").val( planId );
     $(".modal-body #texPlanName11").val( plan );
     $(".modal-body #texPostLimit11").val( limit );
     $(".modal-body #texPrice11").val( price );
    
    $('#modal-default1').modal('show');
});
</script>