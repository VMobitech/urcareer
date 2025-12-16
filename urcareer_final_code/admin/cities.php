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
	
	$title = 'Admin | Cities';
	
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
		$recordSet = $adminObj->getAllStates($con);
		
		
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
			<button type = "button" class = "btn btn-primary" data-toggle="modal" data-target="#modal-default" >Add City</button><br/><br/>
			<div class="modal fade" id="modal-default">
			  <div class="modal-dialog">
				<div class="modal-content">
				  <div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					  <span aria-hidden="true">&times;</span></button>
					<h4 class="modal-title">Add City</h4>
				  </div>
				  <div class="modal-body">
					<p>
						<form method = "post" action = "insertCity">
						
							<div class = "form-group">
								<label>State</label>
								<select id = "selState" name = "selState1" class = "form-control" required >
									<option value = "">Select States</option>
									<?php 
										while($row = mysqli_fetch_array($recordSet))
										{
											$state_id = $row["state_id"];
											$state = $row["state"];
											echo "<option value = '$state_id'>$state</option>";
										}
									?>
								</select>
							</div>
							
							<!--<div class = "form-group">
								<label>State</label>
								<select id = "selState" name = "selState1" class = "form-control" required >
									<option value = "">Select State</option>
								</select>
							</div>-->
							<div class = "form-group">
								<label>City</label>
								<input type = "text" id = "texCity" name = "texCity1" class = "form-control" required />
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
					 <h3 class="box-title">View All Cities</h3>
				</div>
				<div class = "box-body">
					<table id = "example" class = "table table-striped table-bordered table-responsive dataTable">
						<thead>
							<tr>
								<th>Id</th>
							    <th>State</th>
								<th>City</th>
								<th>Actions</th>  
								
							</tr>
						</thead>
					
						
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
					<h4 class="modal-title">Edit City</h4>
				  </div>
				  <div class="modal-body">
					<p>
						<form method = "post" action = "updateCity">
							<input type = "hidden" id = "hidCityId11" name = "hidCityId111"/>
						<!--	<div class = "form-group">
								<label for="exampleInputEmail1">Country</label>
								<select id = "selCountry11" name = "selCountry111" class = "form-control" required >
									<option value = "">Select Country</option>
								// 	<?php 
								// 		while($row2 = mysqli_fetch_array($recordSet2))
								// 		{
								// 			$countryId = $row2["country_id"];
								// 			$country = $row2["country_name"];
								// 			echo "<option value = '$countryId'>$country</option>";
								// 		}
								// 	?>
								</select>
							</div>-->
							<div class = "form-group">
								<label>State</label>
								<!--<select id = "selState11" name = "selState111" class = "form-control" required >
									<option value = "">Select State</option>
								</select>-->
								<input type = "text" id = "selState11" name = "selState111" class = "form-control" readonly />
							</div>
							<!--<div class = "form-group">
								<label>State</label>
								<select id = "selState" name = "selState1" class = "form-control" required >
									<option value = "">Select States</option>
									<?php 
										while($row = mysqli_fetch_array($recordSet))
										{
											$state_id = $row["state_id"];
											$state = $row["state"];
											echo "<option value = '$state_id'>$state</option>";
										}
									?>
								</select>
							</div>-->
							
							<div class = "form-group">
								<label>City</label>
								<input type = "text" id = "texCity11" name = "texCity111" class = "form-control" required />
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
	$(document).on("click", ".open-dialog", function () {
     var cityId = $(this).data('id');
     var state_Id = $(this).attr("data-stateId");//$(this).data('stateId');
	 var stateName = $(this).attr("data-stateName");//$(this).data('stateName');
	 var city_Name = $(this).attr("data-cityName");//$(this).data('cityName');
	
	 
	 //alert(cityId); alert(state_Id);  alert(city_Name);
	  
	 
     $(".modal-body #hidCityId11").val( cityId );
     $(".modal-body #selState11").val( stateName );
     $(".modal-body #texCity11").val( city_Name );
    
    $('#modal-default1').modal('show');
});
</script>
   <script>
	$(document).ready(function() {
    $('#example').DataTable( {
       /* "processing": true,
        "serverSide": true,
        "ajax": "cities_server_processing.php"*/
        
          
      'bProcessing' : true,
      'paging'      : true,
      'lengthChange': true,
      'searching'   : true,
      'ordering'    : true,
      'info'        : true,
      'autoWidth'   : false,
      'ajax': 'cities_server_processing.php',
       dom: 'lBfrtip',//'Bfrtip',
        "buttons": [
         {
            extend: 'pdf',
            exportOptions: {  columns: [0, 1, 2] }
         },
          {
            extend: 'print',
            exportOptions: {  columns: [ 0, 1, 2] }
         },
     
         {
            extend: 'csv',
            exportOptions: {  columns: [ 0, 1, 2] }
         },
      ]
      
    } );
} );
  </script>



