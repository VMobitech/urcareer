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
	
	$title = 'Admin | Qualifications';
	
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
		
		$recordSet = $adminObj->getAllQualifications($con);
		$recordSet2 = $adminObj->getGovtPrvtCategories($con);
		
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
			<button type = "button" class = "btn btn-primary" data-toggle="modal" data-target="#modal-default" >Add Qualification</button><br/><br/>
			<div class="modal fade" id="modal-default">
			  <div class="modal-dialog">
				<div class="modal-content">
				  <div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					  <span aria-hidden="true">&times;</span></button>
					<h4 class="modal-title">Add Qualification</h4>
				  </div>
				  <div class="modal-body">
					<p>
						<form method = "post" action = "insertQualification">
						
                            <div class = "form-group">
								<label>category</label>
								<select id = "texcategory_id" name = "texcategory_id1" class = "form-control" required >
									<option value = "">Select category</option>
									<?php 
										while($row2 = mysqli_fetch_array($recordSet2))
										{
											$categoryId = $row2["category_id"];
											$category_name = $row2["category_name"];
											echo "<option value = '$categoryId'>$category_name</option>";
										}
									?>
								</select>
							</div>
						    
						    <div class = "form-group">
								<label>Sub-Category</label>
								<select id = "selSubCategory" name = "selSubCategory1" class = "form-control" required >
									<option value = "">Sub-Category</option>
								</select>
							</div>
							
							<div class = "form-group">
								<label>Qualification</label>
								<input type="text" class="form-control" id="texQualification" name = "texQualification1" required >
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
					 <h3 class="box-title">View All Managed Qualifications</h3>
				</div>
				<div class = "box-body">
					<table id="example1" class="table table-striped table-bordered table-responsive" cellspacing="0" width="100%">
						<thead>
							<tr>
								<th>Id</th>
								<th>Category</th>
								<th>Sub category</th>
								<th>Qualification</th>
								<th>Actions</th>
							</tr>
						</thead>
						
						<tbody>
							<?php 
								$id = 0;
								while($row = mysqli_fetch_array($recordSet))
								{
									$sub_categoryId = $row["sub_category_id"];
									$category_name = $row["category_name"];
									$sub_category_name = $row["sub_category_name"];
									$qualification_id	= $row["qualification_id"];
									$qualification_name	= $row["qualification_name"];
									//$course_id	    = $row["course_id"];
									$course_name	 = $row["course_name"];
									
									
									$id = $id+1;
									
									echo "<tr>";
										echo "<td>$id</td>";
										echo "<td>$category_name</td>";
										echo "<td>$sub_category_name</td>";
										echo "<td>$qualification_name</td>";
										
										
										echo "<td><a class = 'open-dialog btn btn-primary btn-xs' href = '#' data-id = '$qualification_id' data-category ='$category_name' data-subcategory ='$sub_category_name' data-qualification_name = '$qualification_name' data-toggle = 'modal' data-target = '#modal-default1'>Edit</a>  <a class=' btn btn-danger btn-xs' href = 'deleteQualification.php?qualificationId=$qualification_id' >Delete</a></td>";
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
					<h4 class="modal-title">Edit Course</h4>
				  </div>
				  <div class="modal-body">
					<p>
						<form method = "post" action = "updateQualification">
							<input type = "hidden" id = "texQualificationId11" name = "texQualificationId111"/>
							<div class = "form-group">
								<label for="exampleInputEmail1">Category</label>
								<input type="text" class="form-control" id="texcategory_name11" name = "texcategory_name111" value = "" readonly>
							</div>
							<div class = "form-group">
								<label for="exampleInputEmail1">Sub Category</label>
								<input type="text" class="form-control" id="texsub_category_name11" name = "texsub_category_name111" value = "" readonly>
							</div>
							<div class = "form-group">
								<label for="exampleInputEmail1">Qualification</label>
								<input type="text" class="form-control" id="texQualification11" name = "texQualification111" value = "">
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
            exportOptions: {  columns: [0, 1, 2, 3] }
         },
          {
            extend: 'print',
            exportOptions: {  columns: [ 0, 1, 2, 3] }
         },
     
         {
            extend: 'csv',
            exportOptions: {  columns: [ 0, 1, 2, 3] }
         },
      ]
    })
  })
</script>
 <script>
	$(document).on("click", ".open-dialog", function () {
     var qualificationId = $(this).data('id');
	 var qualification = $(this).data('qualification_name');
	 var sub_category_name = $(this).data('subcategory');
	 var category_name = $(this).data('category');
	 
	 
     $(".modal-body #texsub_category_name11").val( sub_category_name );
     $(".modal-body #texcategory_name11").val( category_name );
     $(".modal-body #texQualificationId11").val( qualificationId );
     $(".modal-body #texQualification11").val( qualification );
    
    $('#modal-default1').modal('show');
});
</script>

<script>
$(document).ready(function(){
	$('#texcategory_id').on('change',function(){
		var category_id = $(this).val();
		
		if(category_id){
            $.ajax({
                type:'POST',
                url:'getSubCategoryByCategory',
                data:'category_id='+category_id,
                success:function(html){
					
                    $('#selSubCategory').html(html);
                    
                }
            }); 
        }else{
            $('#selSubCategory').html('<option value="">Select Sub-Category</option>');
            
        }
	});
});
</script>