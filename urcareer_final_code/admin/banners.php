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

$title = 'Admin | Banners';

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
        
        $recordSet = $adminObj->getAllBanners($con);
        
    }
    else
    {
        echo mysqli_errno()."<br/>".mysqli_error();
    }

?>
<?php include("includes/header.php");?>
    
    <?php include("includes/sidebar.php");?>
    <div class = "col-md-12">
        <!--    <button type = "button" class = "btn btn-primary" data-toggle="modal" data-target="#modal-default" >Add banner</button><br/><br/>-->
            <div class="modal fade" id="modal-default">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true" style="color:red">&times;</span></button>
                    <h4 class="modal-title">Add banner</h4>
                  </div>
                  <div class="modal-body">
                    <p>
                    <form id="banneradd" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="texbanner">banner</label>
                            <input type="text" class="form-control" id="texbanner" name="texbanner" required>
                        </div>
                        <div class="form-group">
                            <label for="addimage">Image</label>
                            <input type="file" id="addimage" name="addimage" required>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default pull-left" data-dismiss="modal" style="background-color:#00AEBB;color:#fff">Close</button>
                            <button type="button" class="btn btn-dark" onclick="adduser()" style="background-color:#00AEBB;color:#fff;">Submit</button>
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
                     <h3 class="box-title">View All Banners</h3>
                </div>
                


                <div class = "box-body">
                <div class="text-right">
                    <button class="btn btn-danger mr-2">Add New banner</button>
                </div>
                    <table id="example1" class="table table-striped table-bordered table-responsive" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>S.NO</th>
                                
                                <th>Image</th>
                                <th>Banner Name</th>
                                <th>Actions</th>

                                <!--<th>Actions</th>-->
                            </tr>
                        </thead>
                        
                        <tbody>
                            <?php 
                                $count = 0;
                                while($row = mysqli_fetch_array($recordSet))
                                {
                                    $bannerId = $row["banner_id"];
                                    $banner_name = $row["banner_name"];
                                    $banner_image=$row['banner_image'];
                                    
                                    
                                    $count = $count+1;
                                    
                                    echo "<tr>";
                                        echo "<td>$count</td>";
                                        
                                        echo "<td><img src='https://urcareer.co.in/admin/uploads/$banner_image' alt='banner Image' style='max-width: 100px; max-height: 100px;'></td>";
                                        echo "<td>$banner_name</td>";
                                        echo "<td><button class='btn btn-primary ' data-banner-id='$bannerId' data-banner_name='$banner_name' data-banner_image='$banner_image'>Edit</button></td>";
                                    //  echo "<td><a class = 'open-dialog btn btn-primary btn-xs' href = '#' data-id = '$bannerId' data-banner = '$banner_name' data-toggle = 'modal' data-target = '#modal-default1'>Edit</a>  <a class=' btn btn-danger btn-xs' href = 'deletebanner.php?bannerId=$bannerId' >Delete</a></td>";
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
                      <span aria-hidden="true" style="color:red">&times;</span></button>
                    <h4 class="modal-title">Edit Banner</h4>
                  </div>
                  <div class="modal-body">
                    <p>
                        <form method = "post" enctype="multipart/form-data"  >
                        <p>
                            <div class = "form-group">
                                <label for="updatedbanner">Banner</label>
                                <input type="text" class="form-control" id="updatedbanner" name = "updatedbanner">
                            </div>
                            <div class="form-group">
                                <label for="updatedimage">Image</label>
                                <input type="file" id="updatedimage" name="updatedimage">
                                <span id="image-name"></span></p>

                            </div>
                            
                            <div class="modal-footer">
                                <button type="button" class="btn btn-default pull-left" data-dismiss="modal" style="background-color:#00AEBB;color:#fff">Close</button>
                                <button type="button" id="submitbutton"  class="btn btn-dark"  name="submitbutton" onclick="performupdate()" style="background-color:#00AEBB;color:#fff;">Update</button>                           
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
    var banner_id = $(this).data('banner-id');
    var banner_name = $(this).data('banner_name');
    var banner_image = $(this).data('banner_image');
    $('#updatedbanner').val(banner_name);
    $("#image-name").text(banner_image);
    $('#submitbutton').data('banner-id', banner_id);
    $('#modal-default1').modal('show');
});

    $(document).on('click','.btn-danger',function(){
        $("#modal-default").modal('show');
        

})
function adduser() {
    console.log($('#texbanner').val());
    console.log($('#addimage')[0].files[0]); 
    var formData = new FormData( document.getElementById('banneradd'));
console.log('FormData:', formData);
    $.ajax({
        url: 'insertbanner',
        type: 'post',
        data: formData,
        processData: false,
        contentType: false,
        success: function (data, status) {
            console.log(status);
          
            
            $('#modal-default').modal('hide');
            $('#banneradd')[0].reset();
        },
        error: function(xhr, status, error) {
            console.log('error api');
            console.error(xhr.responseText);
        }
    });

    
    return false;
}

function performupdate() {
    var updatedbanner = $("#updatedbanner").val();
    var updatedImage = $('#updatedimage')[0].files[0];
    var id = $('#submitbutton').data('banner-id');

    console.log(updatedbanner);
    console.log(id);

    var formData = new FormData();
    formData.append('id', id);
    formData.append('updatedbanner', updatedbanner);
    formData.append('updatedImage', updatedImage);

    $.ajax({
        url: 'updatebanner', 
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            //console.log(response);
            $("#modal-default1").modal('hide'); 
        },
        error: function(xhr, status, error) {
            console.error(xhr.responseText);
        }
    });
    return false;
}









    

    



</script>