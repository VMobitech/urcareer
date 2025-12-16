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
	
	$title = 'Admin | Users';
	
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
		<div class="col-md-12">
    <style></style>
    <div class="box">
        <div class="box-header">
            <h3 class="box-title">View All Users</h3>
        </div>
        <div class="box-body">
            <div class="row mb-3">
                <div class="col-md-3">
                    <label for="startDate">Start Date:</label>
                    <input type="date" id="startDate" name="startDate" class="form-control" max="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="col-md-3">
                    <label for="endDate">End Date:</label>
                    <input type="date" id="endDate" name="endDate" class="form-control" max="<?php echo date('Y-m-d'); ?>">
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-md-3 mt-3">
                    <button id="filterButton" class="btn btn-primary">Filter</button>
                    <button id="refreshButton" class="btn btn-danger ms-2">Refresh</button>
                </div>
            </div>
            <br/>
            <div class="table-responsive">
                <table id="example" class="table table-striped table-bordered table-responsive nowrap" style="word-wrap: break-word; word-break: break-all; white-space: normal;">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Date</th>
                            <th>Full Name</th>
                            <th>Phone No</th>
                            <th>Device Type</th>
                            <th>State</th>
                            <th>City</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>

    <!-- Modals and other content remain unchanged -->

			
			<div class="modal fade" id="modal-default1">
			  <div class="modal-dialog modal-lg">
			  <div class="modal-dialog modal-lg">
				<div class="modal-content">
				  <div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					  <span aria-hidden="true">&times;</span></button>
					<h4 class="modal-title" align = "center">User Profile</h4>
				  </div>
				  
					  <div class="modal-body">
						  <div id="printThis">
							<p id = "user">
								
							</p>
						  </div>
					</div>
				  <div class="modal-footer">
				   <button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Close</button>
				  <!--<button id="btnPrint" type="button" class="btn btn-primary">Print</button>-->
				  </div>
				  
				</div>
				<!-- /.modal-content -->
			  </div>
			  <!-- /.modal-dialog -->
			
			</div>
			<!-- /.modal -->
			
			<!-- /View All Designations End-->
			
			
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
            'url' : 'scripts/user_server_processing',
            'type': 'POST',
            'data': function(d) {
                d.startDate = $('#startDate').val();
                d.endDate = $('#endDate').val();
            }
          
        },

        'lengthMenu': [[25, 50, -1], [25, 50, "All"]],
        'dom': 'lBfrtip',
        'buttons': [
            {
                extend: 'pdf',
                exportOptions: { columns: [0, 2, 3, 4, 5, 6, 7] }
            },
            {
                extend: 'print',
                exportOptions: { columns: [0, 2, 3, 4, 5, 6, 7] }
            },
            {
                extend: 'csv',
                exportOptions: { columns: [0, 2, 3, 4, 5, 6, 7] }
            },
        ]
    });

    $('#filterButton').click(function() {
        table.ajax.reload();
    });
    $('#refreshButton').click(function() {
        $('#startDate').val('');
        $('#endDate').val('');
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
     var userId = $(this).data('id');
	 
	 $.ajax({
                url:'getUserDetailsById', 
                type:'POST',
                data:'user_id='+userId,
                success:function(html){
					
                    $('#user').html(html);
                    
                }
            });
	 
	 
     
    
    $('#modal-default1').modal('show');
});
</script>
<script>
document.getElementById("btnPrint").onclick = function () {
    printElement(document.getElementById("printThis"));
}

function printElement(elem) {
    var domClone = elem.cloneNode(true);
    
    var $printSection = document.getElementById("printSection");
    
    if (!$printSection) {
        var $printSection = document.createElement("div");
        $printSection.id = "printSection";
        document.body.appendChild($printSection);
    }
    
    $printSection.innerHTML = "";
    $printSection.appendChild(domClone);
    window.print();
}
</script>




