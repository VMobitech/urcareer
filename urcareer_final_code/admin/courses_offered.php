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
	
	$title = 'Admin | Courses';
	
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
		
		$recordSet = $adminObj->getAllCoursesOffered($con);
		$recordSet2 = $adminObj->getAllInstitute_categories($con);
		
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
			<button type = "button" class = "btn btn-primary" data-toggle="modal" data-target="#modal-default" >Add Courses</button><br/><br/>
			<div class="modal fade" id="modal-default">
			  <div class="modal-dialog">
				<div class="modal-content">
				  <div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					  <span aria-hidden="true">&times;</span></button>
					<h4 class="modal-title">Add Courses</h4>
				  </div>
				  <div class="modal-body">
					<p>
						<form method = "post" action = "insertInstituteCoursesOffered">
						
                            <div class = "form-group">
								<label>sub-category</label>
								<select id = "texsub_category_id" name = "texsub_category_id1" class = "form-control" required >
									<option value = "">Select sub-category</option>
									<?php 
										while($row2 = mysqli_fetch_array($recordSet2))
										{
											$sub_categoryId = $row2["sub_category_id"];
											$sub_category_name = $row2["sub_category_name"];
											echo "<option value = '$sub_categoryId'>$sub_category_name</option>";
										}
									?>
								</select>
							</div>
						    
							<div class = "form-group">
								<label>course</label>
								<input type="text" class="form-control" id="texCourse" name = "texCourse1" required >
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
					 <h3 class="box-title">View All Courses</h3>
				</div>
				<div class = "box-body">
					<table id="example1" class="table table-striped table-bordered table-responsive" cellspacing="0" width="100%">
						<thead>
							<tr>
								<th>Id</th>
								<th>Sub category name</th>
								<th>Course name</th>
								<th>Actions</th>
							</tr>
						</thead>
						
						<tbody>
							<?php 
								$id = 0;
								while($row = mysqli_fetch_array($recordSet))
								{
									$sub_categoryId = $row["sub_category_id"];
									$sub_category_name = $row["sub_category_name"];
									$course_id	    = $row["course_id"];
									$course_name	 = $row["course_name"];
									
									
									$id = $id+1;
									
									echo "<tr>";
										echo "<td>$id</td>";
										echo "<td>$sub_category_name</td>";
										echo "<td>$course_name</td>";
										
										
										echo "<td><a class = 'open-dialog btn btn-primary btn-xs' href = '#' data-id = '$course_id' data-subcategory ='$sub_category_name' data-course = '$course_name' data-toggle = 'modal' data-target = '#modal-default1'>Edit</a>  <a class=' btn btn-danger btn-xs' href = 'deleteCourse.php?courseId=$course_id' >Delete</a></td>";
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
						<form method = "post" action = "updateInstituteCoursesOffered">
							<input type = "hidden" id = "texCourseId11" name = "texCourseId111"/>
							<div class = "form-group">
								<label for="exampleInputEmail1">Sub Category</label>
								<input type="text" class="form-control" id="texsub_category_name11" name = "texsub_category_name111" value = "" readonly>
							</div>
							<div class = "form-group">
								<label for="exampleInputEmail1">Course</label>
								<input type="text" class="form-control" id="texCourse11" name = "texCourse111" value = "">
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
    })
  })
</script>
 <script>
	$(document).on("click", ".open-dialog", function () {
     var courseId = $(this).data('id');
	 var course = $(this).data('course');
	 var sub_category_name = $(this).data('subcategory');
	 
	 
     $(".modal-body #texsub_category_name11").val( sub_category_name );
     $(".modal-body #texCourseId11").val( courseId );
     $(".modal-body #texCourse11").val( course );
    
    $('#modal-default1').modal('show');
});
</script>