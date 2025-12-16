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
	
	$title = 'Admin | States';
	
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
		
	//	$recordSet = $adminObj->getAllCountries($con);
	//	$recordSet2 = $adminObj->getAllCountries($con);
		$recordSet1 = $adminObj->getAllStates($con);
		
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
			<button type = "button" class = "btn btn-primary" data-toggle="modal" data-target="#modal-default" >Add State</button><br/><br/>
			<div class="modal fade" id="modal-default">
			  <div class="modal-dialog">
				<div class="modal-content">
				  <div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					  <span aria-hidden="true">&times;</span></button>
					<h4 class="modal-title">Add State</h4>
				  </div>
				  <div class="modal-body">
					<p>
						<form method = "post" action = "insertState">
						
						<!--	<div class = "form-group">
								<label>Country</label>
								<select id = "selCountry" name = "selCountry1" class = "form-control" required >
									<option value = "">Select Country</option>
									<?php 
									/*	while($row = mysqli_fetch_array($recordSet))
										{
											$countryId = $row["country_id"];
											$country = $row["country_name"];
											echo "<option value = '$countryId'>$country</option>";
										}*/
									?>
								</select>
							</div>-->
							<div class = "form-group">
								<label>State</label>
								<input type = "text" id = "texState" name = "texState1" class = "form-control" required />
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
					 <h3 class="box-title">View All States</h3>
				</div>
				<div class = "box-body">
					<table id="example1" class="table table-striped table-bordered table-responsive" cellspacing="0" width="100%">
						<thead>
							<tr>
								<th>Id</th>
							<!--	<th>Country</th>-->
								<th>State</th>
								<th>Actions</th>
							</tr>
						</thead>
						
						<tbody>
							<?php 
								$id = 0;
								while($row1 = mysqli_fetch_array($recordSet1))
								{
									$stateId = $row1["state_id"];
								//	$countryId = $row1["country_id"];
								//	$country = $row1["country_name"];
									$state = $row1["state"];
									
									
									$id = $id+1;
									
									echo "<tr>";
										echo "<td>$id</td>";
										//echo "<td>$country</td>";
										echo "<td>$state</td>";
										
										
										echo "<td><a class = 'open-dialog btn btn-primary btn-xs' href = '#' data-id = '$stateId' data-country = '' data-state = '$state' data-toggle = 'modal' data-target = '#modal-default1'>Edit</a>  
										          <a onClick=\"javascript: return confirm('Are you sure you want to Delete?');\" class=' btn btn-danger btn-xs' href = 'deleteState.php?stateId=$stateId' >Delete</a></td>";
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
					<h4 class="modal-title">Edit State</h4>
				  </div>
				  <div class="modal-body">
					<p>
						<form method = "post" action = "updateState">
							<input type = "hidden" id = "texStateId11" name = "texStateId111"/>
						<!--	<div class = "form-group">
								<label for="exampleInputEmail1">Country</label>
								<select id = "selCountry11" name = "selCountry111" class = "form-control" required >
									<option value = "">Select Country</option>
									<?php 
										/*while($row2 = mysqli_fetch_array($recordSet2))
										{
											$countryId = $row2["country_id"];
											$country = $row2["country_name"];
											echo "<option value = '$countryId'>$country</option>";
										}*/
									?>
								</select>
							</div>-->
							<div class = "form-group">
								<label>State</label>
								<input type = "text" id = "texState11" name = "texState111" class = "form-control" required />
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
      'autoWidth'   : false,
       dom: 'lBfrtip',//'Bfrtip',
        "buttons": [
         {
            extend: 'pdf',
            exportOptions: {  columns: [0, 1] }
         },
          {
            extend: 'print',
            exportOptions: {  columns: [ 0, 1] }
         },
     
         {
            extend: 'csv',
            exportOptions: {  columns: [ 0, 1] }
         },
      ]
    })
  })
</script>
 <script>
	$(document).on("click", ".open-dialog", function () {
     var stateId = $(this).data('id');
   //  var countryId = $(this).data('country');
	 var state = $(this).data('state');
	 
	 
     $(".modal-body #texStateId11").val( stateId );
     //$(".modal-body #selCountry11").val( countryId );
     $(".modal-body #texState11").val( state );
    
    $('#modal-default1').modal('show');
});
</script>