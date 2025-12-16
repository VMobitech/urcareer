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
	
	$title = 'Admin | Pending Private Posts';
	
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
		
			<!-- View All Countries Start-->
			<div class = "box">
				<div class = "box-header" >
					 <h3 class="box-title">View Pending Private Posts</h3>
				</div>
				<div class = "box-body table-responsive">
					<table id = "example" class = "table table-striped table-bordered table-responsive nowrap" style = "word-wrap: break-word; word-break: break-all; white-space: normal;">
						<thead>
							<tr>
							     <th>Id</th>
							     <th>Date</th>
								<th>Title</th>
								<th>Job Type</th>
								<th>Description</th>
								<th>Qualification</th>
								<th>Location</th>
								<th>Image</th>
							    <th>Sub Category</th>
							    <th>Current Status</th>
								<th>Change Status To</th>
								<th>Actions</th>
								
							</tr>
						</thead>
						
						
					</table>
				</div>
			</div>
			
			<div class="modal fade" id="modal-default1">
			  <div class="modal-dialog modal-lg" style="width:750px; height: 70%;">
				<div class="modal-content">
				  <div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					  <span aria-hidden="true">&times;</span></button>
					<h4 class="modal-title" align = "center">Private Post Details</h4>
				  </div>
				  
					<div class="modal-body">
						 
							<p id = "post">
								
							</p>
						  
					</div>
					<div class="modal-footer">
						<button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Close</button>
				  
					</div>
				 
				  
				</div>	<!-- /.modal-content -->
			  </div> <!-- /.modal-dialog -->
			
			</div>
			<!-- /.modal -->
			
			<!-- /View All Designations End-->
			
			
		
		
   <?php include("includes/footer.php");?>
   <script>
	$(document).ready(function() {
    $('#example').DataTable( {
		/*"bProcessing": true,
        autoWidth : false,
        "serverSide": true,
        "ajax": "scripts/pendingPrivatePosts_server_processing.php"*/
        
         'bProcessing'      : true,
      'paging'      : true,
      'lengthChange': true,
      'searching'   : true,
      'ordering'    : true,
      'info'        : true,
      'autoWidth'   : false,
      'ajax': 'scripts/pendingPrivatePosts_server_processing.php',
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

<script>
	$(document).on("click", ".open-dialog", function () {
     var postId = $(this).data('id');
	 $.ajax({
                url:'getPrivatePostDetailsById',
               // url:'getPendingGigDetailsById',
                type:'POST',
                data:'post_id='+postId,
                success:function(html){
					
                    $('#post').html(html);
                    
                }
            });
	 
	 
     
    
    $('#modal-default1').modal('show');
});
</script>




