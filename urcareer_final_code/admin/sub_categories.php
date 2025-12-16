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
    
    $title = 'Admin | Sub Categories';
    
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
        
    //  $recordSet = $adminObj->getAllCountries($con);
        $recordSet2 = $adminObj->getAllCategories($con);
        $recordSet3 = $adminObj->getAllCategories($con);
    
        $recordSet1 = $adminObj->getAllSubCategories($con);
        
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
            <!--<button type = "button" class = "btn btn-primary" data-toggle="modal" data-target="#modal-default" >Add Sub category</button><br/><br/>-->
            <div class="modal fade" id="modal-default">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true" style="color:red">&times;</span></button>
                    <h4 class="modal-title">Add Sub Category</h4>
                  </div>
                  <div class="modal-body">
                    <p>
                        <form method = "post" id="categoryadd"  enctype="multipart/form-data">
                        
                        <div class = "form-group">
                                <label>Category</label>
                                <select id = "selCategory" name = "selCategory1" class = "form-control" required >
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
                                <label>Sub category</label>
                                <input type = "text" id = "texSub_category" name = "texSubCategory1" class = "form-control" required />
                            </div>
                            <div class="form-group">
                            <label for="addimage">Image</label>
                            <input type="file" id="addimage" name="addimage" class = "form-control"  required>
                        </div>

                            <!-- <div class="form-group">
                                <label for="addimage">Image</label>
                                <input type="file" id="addimage" name="addimage" required>
                            </div> -->
                            
                            <div class="modal-footer">
                                <button type="button" class="btn btn-default pull-left" style="background-color:#00AEBB;color:#fff"  data-dismiss="modal">Close</button>
                                <!--<input type="submit" class="btn btn-primary" style="background-color:#00AEBB;color:#fff" value = "Add"/>-->
                                 <button type="button" class="btn btn-dark" onclick="adduser()">Submit</button> 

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
                     <h3 class="box-title">View All Sub Category</h3>
                </div>
                <div class = "box-body">
                    <div class="text-right">
            <button type = "button" class = "btn btn-primary" data-toggle="modal" data-target="#modal-default" >Add Sub category</button><br/><br/>
                </div>
                    <table id="example1" class="table table-striped table-bordered table-responsive" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Category</th>
                                <th>Sub category</th>
                                <th>Description</th>
                                <th>Image</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        
                        <tbody>
                            <?php 
                                $count = 0;
                                while($row1 = mysqli_fetch_array($recordSet1))
                                { //print_r($row1); die;
                                    $sub_category_id = $row1["sub_category_id"];
                                    $category_id = $row1["category_id"];
                                    $category_name = $row1["category_name"];
                                    $sub_category_name = $row1["sub_category_name"];
                                    $sub_category_description = $row1["sub_category_description"];
                                    $sub_category_image=$row1['sub_category_image'];

                                   $count = $count+1;
                                    
                                    echo "<tr>";
                                        echo "<td>$count</td>";
                                        echo "<td>$category_name</td>";
                                        echo "<td>$sub_category_name</td>";
                                        echo "<td>$sub_category_description</td>";
                                        echo "<td><img src='https://urcareer.co.in/admin/uploads/$sub_category_image' alt='Sub_Category Image' style='max-width: 100px; max-height: 36px;'></td>";

                                        echo "<td><a class = 'open-dialog btn btn-primary btn-xs' href = '#' data-id = '$sub_category_id' data-categoryId = '$category_id' data-sub_category_name = '$sub_category_name' data-description = '$sub_category_description' data-category_name = '$category_name' data-sub_category_image='$sub_category_image' data-toggle = 'modal' data-target = '#modal-default1'>Edit</a>  
                                        </td>";
                                    echo "</tr>";
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!--<a onClick=\"javascript: return confirm('Are you sure you want to Delete?');\" class=' btn btn-danger btn-xs' href = 'deleteSubCategory.php?CategoryId=$category_id&subCategoryId=$sub_category_id' >Delete</a>-->
            <!-- /View All Designations End-->
            
            <!-- Edit Designations Modal Start-->
            
            <div class="modal fade" id="modal-default1">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true" style="color:red">&times;</span></button>
                    <h4 class="modal-title">Edit sub category</h4>
                  </div>
                  <div class="modal-body">
                    <p>
                        <form method = "post" action = "updateSub_category" enctype="multipart/form-data">
                            <input type = "hidden" id = "selCategory11" name = "selCategory11"/>
                            <input type = "hidden" id = "texSubCategoryId11" name = "texSubCategoryId111"/>
                            <input type = "hidden" id = "old_image" name = "image"/>
                            
                            <!--<div class = "form-group">
                                <label for="exampleInputEmail1">Category</label>
                                <select id ="selCategory11" name = "selCategory111" class = "form-control" required >
                                    <option value = "">Select Category</option>
                                    <?php 
                                        while($row3 = mysqli_fetch_array($recordSet3))
                                        {
                                            $categoryId = $row3["category_id"];
                                            $category_name = $row3["category_name"];
                                            echo "<option value = '$categoryId'>$category_name</option>";
                                        }
                                    ?>
                                </select>
                            </div>-->
                            <div class = "form-group">
                                <label>Category</label>
                                <input type = "text" id = "texCategoryname" name = "texCategoryname" class = "form-control" readonly />
                            </div>
                            <div class = "form-group">
                                <label>Sub Category</label>
                                <input type = "text" id = "texSubCategory111" name = "texSubCategory111" class = "form-control" required />
                            </div>
                             <div class = "form-group">
                                <label>Description</label>
                                <input type = "text" id = "description" name = "description" class = "form-control" required />
                            </div>
                            <div class="form-group">
                            <label for="updateimage">Image</label>
                            <input type="file" id="updateimage" name="updateimage" class = "form-control" >
                            <span id="image-name"></span></p>
                        </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-default pull-left" style="background-color:#00AEBB;color:#fff" data-dismiss="modal">Close</button>
                                 <button type="button" id="submitbutton" name="submitbutton" onclick="performupdate()">Update</button> 
                                <!--<input type="submit"  class="btn btn-primary"  style="background-color:#00AEBB;color:#fff"  value = "Update"/>-->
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
     var SubCategoryId = $(this).data('id');
     var CategoryId = $(this).data('categoryId');
     var subCategory = $(this).data('subCategory');
     var sub_category_name = $(this).data('sub_category_name');//sub_category_name
     var CategoryName = $(this).data('category_name');
     var sub_cat_image =$(this).data('sub_category_image');
     var description =$(this).data('description');
     
     
     $(".modal-body #texSubCategoryId11").val(SubCategoryId );
     $(".modal-body #selCategory11").val(CategoryId );
     $(".modal-body #texSubCategory11").val(subCategory);
     $(".modal-body #texCategoryname").val(CategoryName);
     $(".modal-body #texSubCategory111").val(sub_category_name );
     $(".modal-body #description").val( description );
     $(".modal-body #old_image").val( sub_cat_image );
     $("#image-name").text(sub_cat_image);

    
    $('#modal-default1').modal('show');
});

function adduser() {
 
    // document.getElementById('categoryadd')
    var formData = new FormData(document.getElementById('categoryadd'));

    $.ajax({
        url: 'insertSubCategory',
        type: 'post',
        data: formData,
        processData: false,
        contentType: false,
        success: function (data, status) {
           
            $('#modal-default').modal('hide');
            $('#categoryadd')[0].reset();
        },
        error: function(xhr, status, error) {
            console.log('error api');
            console.error(xhr.responseText);
        }
    });

    return false;
}

function performupdate() {
    var SubCategoryId = $(".modal-body #texSubCategoryId11").val();
    var CategoryId = $(".modal-body #selCategory11").val();
    var subCategory =  $(".modal-body #texSubCategory11").val();
    var CategoryName = $(".modal-body #texCategoryname").val();
    var sub_category_name = $(".modal-body #texSubCategory111").val();
    var sub_cat_image =  $(".modal-body #updateimage")[0].files[0];;
    var description = $(".modal-body #description").val();
    var old_image = $(".modal-body #old_image").val();

    var formData = new FormData();
    formData.append('id', SubCategoryId);
    formData.append('selCategory111', CategoryId);
    formData.append('texSubCategory111', sub_category_name);
    formData.append('description', description);
    formData.append('updatedImage', sub_cat_image);
    formData.append('old_image', old_image);

    $.ajax({
        url: 'updateSub_category', 
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            $("#modal-default1").modal('hide'); 
            //  location.reload();
        },
        error: function(xhr, status, error) {
            console.error(xhr.responseText);
        }
    });
    return false;
}



</script>