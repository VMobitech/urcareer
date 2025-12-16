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
	
	$title = 'Admin | Subscriptions';
	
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
			<!-- View All Countries Start-->
			<div class = "box">
				<div class = "box-header" >
					 <h3 class="box-title">View Transactions</h3>
				</div>
				<div class = "box-body table-responsive">
					<table id = "example" class = "table table-striped table-bordered table-responsive nowrap" style = "word-wrap: break-word; word-break: break-all; white-space: normal;">
						<thead>
							<tr>
								<th>Id</th>
								<th>Transaction Id</th>
								<th>Company</th>
								<th>Plan</th>
								<th>Max Limit</th>
								<th>Subscription Date</th>
								<th>Price</th>
								<th>Available Credits</th>	
								<th>Status</th>
								
								
							</tr>
						</thead>
						<tfoot>
							<tr>
								<th>Id</th>
								<th>Transaction Id</th>
								<th>Company</th>
								<th>Plan</th>
								<th>Max Limit</th>
								<th>Subscription Date</th>
								<th>Price</th>
								<th>Available Credits</th>	
								<th>Status</th>                                   
							</tr>
						</tfoot>
						
					</table>
				</div>
			</div>
			
			
			
		</div>	
		
   <?php include("includes/footer.php");?>
   <script>
	$(document).ready(function() {
    $('#example').DataTable( {
		"bProcessing": true,
        autoWidth : false,
        "serverSide": true,
        "ajax": "scripts/subscriptions_server_processing.php",
		dom: 'Blfrtip',
           buttons: [
             'csv', 'excel', 'pdf'
        ]
				
    } );
	
	
} );


  </script>
<style>

 #example td {
      max-width: 120px;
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

<script src = "https://cdn.datatables.net/buttons/1.6.1/js/dataTables.buttons.min.js"></script>
<script src = "https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src = "https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src = "https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src = "https://cdn.datatables.net/buttons/1.6.1/js/buttons.html5.min.js"></script>


