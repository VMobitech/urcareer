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
	
	$title = 'Admin | Notifications';
	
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

			</style>
			<!-- View All Countries Start-->
			<div class = "box">
				<div class = "box-header" >
					 <h3 class="box-title">View All Notifications</h3>
				</div>
				<div class = "box-body table-responsive">
					<table id = "example" class = "table table-striped table-bordered table-responsive nowrap" style = "word-wrap: break-word; word-break: break-all; white-space: normal;">
						<thead>
							<tr>
								<th>Id</th>
								<th>Title</th>
								<th>Body</th>
								<th>Type</th>
								<th>Category</th>
								<th>Sub Category</th>
								
							</tr>
						</thead>
						<tfoot>
							<tr>
								<th>Id</th>
								<th>Title</th>
								<th>Body</th>
								<th>Type</th>
								<th>Category</th>
								<th>Sub Category</th>                
							</tr>
						</tfoot>
						
					</table>
				</div>
			</div>
			
			
		
   <?php include("includes/footer.php");?>
   <script>
	$(document).ready(function() {
    $('#example').DataTable( {
		/*"bProcessing": true,
        autoWidth : false,
        "serverSide": true,
        "ajax": "scripts/notifications_server_processing.php"*/
        
         'bProcessing'      : true,
      'paging'      : true,
      'lengthChange': true,
      'searching'   : true,
      'ordering'    : true,
      'info'        : true,
      'autoWidth'   : false,
      'ajax': 'scripts/notifications_server_processing.php',
       dom: 'lBfrtip',//'Bfrtip',
        "buttons": [
         {
            extend: 'pdf',
            exportOptions: {  columns: [0, 1, 2, 3, 4, 5] }
         },
          {
            extend: 'print',
            exportOptions: {  columns: [ 0, 1, 2, 3, 4, 5] }
         },
     
         {
            extend: 'csv',
            exportOptions: {  columns: [ 0, 1, 2, 3, 4, 5] }
         },
      ]
				
    } );
	
	
} );


  </script>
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







