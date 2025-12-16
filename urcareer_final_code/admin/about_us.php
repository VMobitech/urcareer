<?php
// Start the session before any output
session_start();

// Included Files
include("class/admin.php");
include("class/dbConnection.php");

// Retrieving Session Variable
if (isset($_SESSION["adminId"])) {
    $adminId = $_SESSION["adminId"];
} else {
    $_SESSION['message'] = "Unauthorized access prohibited";
    header('Location:index.php');
    exit(); // Stop execution after redirecting
}

$title = 'Admin | About Us';

if (isset($_SESSION['success'])) {
    $success = $_SESSION['success'];
}

if (isset($_SESSION['failure'])) {
    $failure = $_SESSION['failure'];
}

$dbObject = new dbConnection();
$con = $dbObject->getConnection();

if ($con) {
    $adminObj = new admin();
    $result = $adminObj->about($con);
} else {
    echo mysqli_errno()."<br/>".mysqli_error();
} 
?>

<?php include("includes/header.php");?>
<?php include("includes/sidebar.php");?>

<div class="container">
    <div class="card">
        <div class="card-header">
            <h3>About Us</h3>
        </div>
        <div class="card-body">
            <?php foreach ($result as $index => $term):?>
            
                <form method="POST" >
                    <div class="mb-3">
                        <label for="title" class="form-label">Title :</label>
                        <input type="text" name="title" id="title" class="form-control" style="margin-left:5px" required value="<?php echo $term['title']?>">
                        <br>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description :</label>
                        <textarea name="description" required id="editor" rows="10" class="form-control summernote" style="margin-left:5px"><?php echo $term['description'];?></textarea>
                    </div>
                    <br>
                    <button class="btn btn-primary update-btn" data-id="<?php echo $term['id']; ?>" id="update" name="update">Update</button>
                </form>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include("includes/footer.php");?>

<script type="text/javascript">
$(document).ready(function() {
    $('.summernote').summernote();

    // Handle the update button click
    $(document).on('click', '.update-btn', function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var about = $('#editor').val();
        var title = $('#title').val();
        console.log(about);

        if (about == "") {
            toastr.error('About Us is required');
        } else if (title == "") {
            toastr.error('Title is required');
        } else {
            $.ajax({
                type: 'POST',
                url: 'update_about_us',
                data: {
                    about: about,
                    about_id: id,
                    title: title
                },
                success: function(data, response) {
                    console.log(data);
                    if (response == 'success') {
                        toastr.success("About Us updated successfully");
                        setTimeout(() => {
                            location.reload();
                        }, 700);
                    } else {
                        toastr.error('Oops! something went wrong');
                    }
                }
            });
        }
    });
});
</script>
