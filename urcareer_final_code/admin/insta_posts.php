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
					 <h3 class="box-title">View All Insta Jobs/Posts</h3>
				</div>
				                <div class="box-body">
            <div class="row mb-3" style="display: flex;place-content: center;gap: 23px; margin-top: 12px;">
                <div class="" style="margin-top: -27px;">
                    <div class="">
                    <label for="sort_by">Sort By:</label>
                    <select name="sort_by" id="sort_by" class="form-control">
                        <option>Select</option>
                        <option value="recent">Recent</option>
                        <option value="old">Old</option>
                    </select>
                    </div>
                </div>
                <div class="mt-3">
                    <button id="filterButton" class="btn btn-primary" style="padding: 4px 10px;">Submit</button>
                    <button id="refreshButton" class="btn btn-danger ms-2" style="padding: 4px 10px;">Refresh</button>
                </div>
            </div>
           
            <br/>
				<div class = "box-body table-responsive">
					<table id = "example" class = "table table-striped table-bordered table-responsive nowrap" style = "word-wrap: break-word; word-break: break-all; white-space: normal;">
						<thead>
							<tr>
								<th>Id</th>
								<th>Date</th>
								<th>Display Image</th>
								<th>Category</th>
								<th>Sub Category</th>
								<th>Added By</th>
								<th>Status</th>
								<th>Change Status To</th>
								<th>Actions</th>
							</tr>
						</thead>
					
						
					</table>
				</div>
			</div>
				</div><div class="modal fade" id="modal-default1">
			  <div class="modal-dialog modal-lg">
			  <div class="modal-dialog modal-lg">
				<div class="modal-content">
				  <div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					  <span aria-hidden="true">&times;</span></button>
					<h4 class="modal-title" align = "center">Insta Job/Post Details</h4>
				  </div>
				  
					<div class="modal-body">
						 
							<p id = "post">
								
							</p>
						  
					</div>
					<div class="modal-footer">
						<button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Close</button>
				  
					</div>
				 
				  
				</div>
				<!-- /.modal-content -->
			  </div>
			  <!-- /.modal-dialog -->
			
			</div>
			
	
			
		
   <?php include("includes/footer.php");?>
<script>
$(document).ready(function() {
    var table = $('#example').DataTable({
        'bProcessing': true,
        'paging': true,
        'lengthChange': true,
        'searching': true,
        'ordering': true,
        'info': true,
        'autoWidth': false,
        'ajax': {
            'url': 'scripts/insta_server_processing',
            'type': 'POST',
            'data': function(d) {
                d.sort_by = $('#sort_by').val();
                // console.log(d.sort_by);
            }
        },
        'lengthMenu': [ [25, 50, -1], [25, 50, "All"] ],
        'dom': 'lBfrtip',
        'buttons': [
            {
                extend: 'pdf',
                exportOptions: { columns: [0, 1, 2, 3, 4, 5] }
            },
            {
                extend: 'print',
                exportOptions: { columns: [0, 1, 2, 3, 4, 5] }
            },
            {
                extend: 'csv',
                exportOptions: { columns: [0, 1, 2, 3, 4, 5] }
            }
        ]
    });

    $('#filterButton').on('click', function() {
        table.ajax.reload();
    });

    $('#refreshButton').on('click', function() {
        $('#sort_by').val('Select');
        table.ajax.reload();
    });
});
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
                url:'getInstaJobsDetailsById',
                type:'POST',
                data:'post_id='+postId,
                success:function(html){
					
                    $('#post').html(html);
                    
                }
            });
	 
	 
     
    
    $('#modal-default1').modal('show');
});
</script>













