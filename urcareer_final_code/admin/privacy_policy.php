<?php
session_start(); // Ensure session is started first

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

$title = 'Admin | Privacy Policy';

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
    $result = $adminObj->privacypolicy($con);
} else {
    echo mysqli_errno() . "<br/>" . mysqli_error($con);
    exit();
}
?>

<?php include("includes/header.php"); ?>
<?php include("includes/sidebar.php"); ?>

<div class="container">
    <div class="card">
        <div class="card-header">
            <h3>Privacy Policy</h3>
        </div>
        <div class="card-body">
            <?php foreach ($result as $index => $term): ?>
            
                <form method="POST">
                    <div class="mb-3">
                        <label for="title" class="form-label">Title :</label>
                        <input type="text" name="title" id="title" class="form-control" style="margin-left:5px" required value="<?php echo $term['title'] ?>">
                        <br>
                    </div>
                    <div class="mb-3">
                        <label for="editor" class="form-label">Description :</label>
                        <textarea name="editor" required id="editor" rows="100" class="form-control summernote" style="margin-left:5px"><?php echo $term['description']; ?></textarea>
                    </div>
                    <br>
                    <button class="btn btn-primary update-btn" data-id="<?php echo $term['id']; ?>" id="update" name="update">Update</button>
                </form>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include("includes/footer.php"); ?>

<script type="text/javascript">
$(document).ready(function() {
    $('.summernote').summernote();

    // Handle the update button click
    $(document).on('click', '.update-btn', function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var privacy = $('#editor').val();
        var title = $('#title').val();
        console.log(privacy);

        if (privacy == "") {
            toastr.error('Privacy policy is required');
        } else if (title == "") {
            toastr.error('Title is required');
        } else {
            $.ajax({
                type: 'POST',
                url: 'update_privacy_policy',
                data: {
                    privacy: privacy,
                    privacy_id: id,
                    title: title
                },
                success: function(data, response) {
                    console.log(response);
                    if (response == 'success') {
                        toastr.success("Privacy policy updated successfully");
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
