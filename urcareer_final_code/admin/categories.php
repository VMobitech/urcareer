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
    
    $title = 'Admin | Category';
    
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
        
        $recordSet = $adminObj->getAllCategories($con);
        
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
        <!--    <button type = "button" class = "btn btn-primary" data-toggle="modal" data-target="#modal-default" >Add Category</button><br/><br/>-->
            <div class="modal fade" id="modal-default">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">Add Category</h4>
                  </div>
                  <div class="modal-body">
                    <p>
                    <form id="categoryadd" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="texCategory">Category</label>
                            <input type="text" class="form-control" id="texCategory" name="texCategory" required>
                        </div>
                        <div class="form-group">
                            <label for="addimage">Image</label>
                            <input type="file" id="addimage" name="addimage" required>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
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
                     <h3 class="box-title">View All Categories</h3>
                </div>
                


                <div class = "box-body">
                <div class="text-right">
                    <button class="btn btn-danger  mr-2">Add New Category</button>
                </div>
                    <table id="example1" class="table table-striped table-bordered table-responsive" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>S.NO</th>
                                
                                <th>Image</th>
                                <th>category_name</th>
                                <th>Actions</th>

                                <!--<th>Actions</th>-->
                            </tr>
                        </thead>
                        
                        <tbody>
                            <?php 
                                $count = 0;
                                while($row = mysqli_fetch_array($recordSet))
                                {
                                    $categoryId = $row["category_id"];
                                    $category_name = $row["category_name"];
                                    $category_image=$row['category_image'];
                                    
                                    
                                    $count = $count+1;
                                    
                                    echo "<tr>";
                                        echo "<td>$count</td>";
                                        
                                        echo "<td><img src='https://urcareer.co.in/admin/uploads/$category_image' alt='Category Image' style='max-width: 100px; max-height: 100px;'></td>";
                                        echo "<td>$category_name</td>";
                                        // echo "<td><button class='btn btn-primary ' data-category-id='$categoryId' data-category_name='$category_name' data-category_image='$category_image'>Edit</button>
                                        // <button class='btn btn-warning' data-category-id='$categoryId' onclick=deletecat()>Delete</button>";
                                      echo "<td><a class = 'open-dialog btn btn-primary btn-xs' href = '#' data-category-id = '$categoryId' data-category_name = '$category_name' data-category_image='$category_image' data-toggle = 'modal' data-target = '#modal-default1'>Edit</a>  ";
                                    echo "</tr>";
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <!--<a class=' btn btn-danger btn-xs' href = 'deleteCategory.php?categoryId=$categoryId' >Delete</a></td>-->
            
            <!-- /View All Designations End-->
            
            <!-- Edit Designations Modal Start-->
            
            <div class="modal fade" id="modal-default1">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">Edit Category</h4>
                  </div>
                  <div class="modal-body">
                    <p>
                        <form method = "post" enctype="multipart/form-data"  >
                        <p>
                            <div class = "form-group">
                                <label for="updatedcategory">Category</label>
                                <input type="text" class="form-control" id="updatedcategory" name = "updatedcategory">
                            </div>
                            <div class="form-group">
                                <label for="updatedimage">Image</label>
                                <input type="file" id="updatedimage" name="updatedimage">
                                <span id="image-name"></span></p>

                            </div>
                            
                            <div class="modal-footer">
                                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
                                <button type="button" id="submitbutton" name="submitbutton" onclick="performupdate()">Update</button>                           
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
    $(document).on('click', '.btn-primary', function() {
    var category_id = $(this).data('category-id');
    var category_name = $(this).data('category_name');
    var category_image = $(this).data('category_image');
    $('#updatedcategory').val(category_name);
    $("#image-name").text(category_image);
    $('#submitbutton').data('category-id', category_id);
    $('#modal-default1').modal('show');
});

    $(document).on('click','.btn-danger',function(){
        $("#modal-default").modal('show');
        

})
function adduser() {
    console.log($('#texCategory').val());
    console.log($('#addimage')[0].files[0]); 
    // document.getElementById('categoryadd')
    var formData = new FormData(document.getElementById('categoryadd'));

    $.ajax({
        url: 'insertCategory',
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
    var updatedCategory = $("#updatedcategory").val();
    var updatedImage = $('#updatedimage')[0].files[0];
    var id = $('#submitbutton').data('category-id');

    console.log(updatedCategory);
    console.log(id);

    var formData = new FormData();
    formData.append('id', id);
    formData.append('updatedCategory', updatedCategory);
    formData.append('updatedImage', updatedImage);

    $.ajax({
        url: 'updateCategory', 
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            console.log(response);
            $("#modal-default1").modal('hide'); 
        },
        error: function(xhr, status, error) {
            console.error(xhr.responseText);
        }
    });
    return false;
}









    

    



</script>