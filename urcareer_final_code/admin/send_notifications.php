<?php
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
    exit();
}

$title = 'Admin | Send Notifications';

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
} else {
    echo mysqli_errno()."<br/>".mysqli_error();
} 
?>
<style>
.dot {
    position: absolute;
    top: -10px;
    background-color: #ffffff;
    color: #b63125;
    right: -2px;
    padding: 4px 10px;
    border-radius: 50%;
    border: 2px solid;
    margin-left: 11px;
    font-weight: 800;
}
.ma {
    background-color: #e72f11;
    color: white;
    margin-bottom: 24px;
    padding: 5px;
    overflow: hidden;
    font-size: medium;
}
.marquee {
    animation: marquee 20s linear infinite;
}
@keyframes marquee {
    0% { transform: translateX(100%); }
    100% { transform: translateX(-100%); }
}
.imgSize {
    width: 32px;
    height: 32px;
}
.btnBg {
    background-color: white !important;
    border-color: white !important;
    box-shadow: 0 0px -1px rgba(50, 50, 93, 0.11) !important;
}
.card {
    border: 1px solid #e3e6f0;
    border-radius: 0.35rem;
    background-color: #fff;
    margin: 1rem;
    box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
    padding: 1rem;
}
.card-header {
    padding: 0.75rem 1.25rem;
    border-bottom: 1px solid #e3e6f0;
    background-color: #00AEBB;
    color: white;
    border-top-left-radius: 0.35rem;
    border-top-right-radius: 0.35rem;
}
.card-title {
    margin: 0;
    font-size: 1.25rem;
}
</style>

<?php include("includes/header.php"); ?>
<?php include("includes/sidebar.php"); ?>


<!-- BEGIN PAGE CONTENT INNER -->
<h3>Send Notifications</h3>
<br>

    <div class="card-body">
        <!-- Container fluid -->
        <div class="page-content container-fluid">
            <!-- Start Page Content --><br>
            <div class="ma">
                <div class="marquee">Send Push Notifications</div>
            </div>
            <div class="row">
                <div class="col-2"></div>
                <div class="col-7">
                    
                    <div class="material-card card" style="width:50%; margin:auto; text-align:center;">
                        <div class="card-header">
                            <h3>
                                <span class="card-title"><h4>Send Notifications</h4></span>
                            </h3>
                        </div>
                        <div class="card-body">
                           <form action="notification_processing" method="POST" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <br>
                                    <label for="subject" class="form-label" style="display:block; text-align:left;">Subject<span style="color:red;">*</span></label>
                                    <input type="text" name="subject" placeholder="Enter Subject" class="form-control" id="subject" required>
                                </div>
                                <div class="mb-3">
                                    <br>
                                    <label for="message" class="form-label" style="display:block; text-align:left;">Message<span style="color:red;">*</span></label>
                                    <input type="text" name="message" class="form-control" placeholder="Enter Message" id="message" required><br>
                                </div>
                                <div class="modal-footer">
                                    <input type="submit" class="btn btn-success" value="Send">
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
                <div class="col-2"></div>
            </div>
        </div>
    </div>

<?php include("includes/footer.php"); ?>
