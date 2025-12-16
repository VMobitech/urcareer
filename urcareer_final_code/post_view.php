<style>
table, td, th {
  border: 1px solid;
}

table {
  width: 100%;
  border-collapse: collapse;
}
</style>



<?php
// Database connection setup
$server = "localhost";
$userName = "urcareerco_urcareer";
$password = "YeTKyZhI_pTF";
$database = "urcareerco_urcareer";
$conn = new mysqli($server, $userName, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to get job details and related information
function getJobDetails($conn, $category_id, $job_id, $userId, $sub_category_id = null) {
    // Determine table, columns, and image URL based on category_id
    switch ($category_id) {
        case 1:
            $category_table = 'tb_government_jobs';
            $job_id_column = 'govt_job_id';
            $img_url = "https://urcareer.co.in/api/uploads/government_jobs/";
            $columns = ' job_title,sub_category_id, job_description';
            break;
        case 2:
            $category_table = 'tb_private_jobs';
            $job_id_column = 'private_job_id';
            $img_url = "https://urcareer.co.in/api/uploads/private_jobs/";
            $columns = 'job_title,sub_category_id, job_description';
            break;
        case 3:
            $category_table = 'tb_institute';
            $job_id_column = 'institute_id';
            $img_url = "https://urcareer.co.in/api/uploads/institutions/";
            $columns = 'sub_category_id, institute_name,courses_offered,about_institute,institute_location';
            break;
        case 4:
            $category_table = 'tb_books_post';
            $job_id_column = 'book_id';
            $img_url = "https://urcareer.co.in/api/uploads/book_images/";
            $columns = 'book_price,book_title description';
            break;
        case 5:
            $category_table = 'tb_videos';
            $job_id_column = 'video_id';
            $img_url = "https://urcareer.co.in/api/uploads/videos/";
            $columns = 'sub_category_id,tutorial_name, description';
            break;
        case 6:
            $category_table = 'tb_current_affairs';
            $job_id_column = 'current_affairs_id';
            $img_url = "https://urcareer.co.in/api/uploads/current_affairs/";
            $columns = ' title,sub_category_id, description';
            break;
        case 7:
            $category_table = 'tb_results';
            $job_id_column = 'results_id';
            $img_url = "https://urcareer.co.in/api/uploads/results/";
            $columns = 'description';
            break;
        case 8:
            $category_table = 'tb_questionnaire';
            $job_id_column = 'questionnaire_id';
            $img_url = "https://urcareer.co.in/api/uploads/questionnaire/";
            $columns = 'sub_category_id,title, description';
            break;
        case 9:
            $category_table = 'tb_instant_jobs';
            $job_id_column = 'instant_job_id';
            $img_url = "https://urcareer.co.in/api/uploads/instant_jobs/";
            $columns = 'job_title,sub_category_id,title,description';
            break;
        default:
            die('Invalid category_id');
    }

// print_r($columns);die;
    // Construct the query to get job details with selected columns
    if ($category_table === 'tb_private_jobs') {
        $query = "
            SELECT  tb_private_jobs.job_title, tb_private_jobs.sub_category_id, tb_private_jobs.job_description, tb_qualifications.qualification_name AS qualification_name, 
                   DATE_FORMAT(tb_private_jobs.created_datetime, '%d %b %Y') as Posted_on
            FROM tb_private_jobs
            LEFT JOIN tb_qualifications 
            ON FIND_IN_SET(tb_qualifications.qualification_id, tb_private_jobs.qualification_ids)
            WHERE tb_private_jobs.private_job_id = $job_id
        ";
    } else {
        $query = "
            SELECT $columns, DATE_FORMAT(created_datetime, '%d %b %Y') as Posted_on
            FROM $category_table
            WHERE $job_id_column = $job_id
        ";
    }

    // Execute the job details query
    $result = $conn->query($query)->fetch_assoc();
    if (!$result) {
        die("Error fetching job details: " . $conn->error);
    }

    // Check if sub_category_id exists
    $sub_category_id = $result['sub_category_id'] ?? null;

    // Query to check wishlist status
    $wishlist_query = "
        SELECT status 
        FROM tb_whishlist 
        WHERE user_id = $userId AND category_id = $category_id AND job_id = $job_id
    ";
    $iswishlisted_result = $conn->query($wishlist_query)->fetch_assoc();

    // $iswishlisted = $iswishlisted_result['status'] ?? '0'; // Default to '0' if no result
    // $result['is_wishlisted'] = $iswishlisted;

    // Construct the query to get job images based on subcategory existence
    if ($sub_category_id !== null) {
        // If sub_category_id exists
        $images_query = "
            SELECT image_id, CONCAT('$img_url', image_name) AS image_url 
            FROM tb_job_images 
            WHERE job_id = $job_id AND category_id = $category_id AND sub_category_id = $sub_category_id AND user_id = $userId AND status = 1
        ";
    } else {
        // No sub_category_id, only filter by category_id and job_id
        $images_query = "
            SELECT image_id, CONCAT('$img_url', image_name) AS image_url 
            FROM tb_job_images 
            WHERE job_id = $job_id AND category_id = $category_id AND user_id = $userId AND status = 1
        ";
    }

    // Execute the images query
    $images_result = $conn->query($images_query)->fetch_all(MYSQLI_ASSOC);

    $result['post_images'] = $images_result;

    return $result;
}

// Example usage
$category_id = $_GET['c']; // Assume category_id comes from GET request
$job_id = $_GET['j']; // Assume job_id comes from GET request

$userId = $_GET['user_id']; // Assume user_id comes from GET request
$sub_category_id = isset($_GET['sub_category_id']) ? $_GET['sub_category_id'] : ''; 

$data = getJobDetails($conn, $category_id, $job_id, $userId, $sub_category_id);


// Close connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1.0, user-scalable=no"/>
  <meta name="theme-color" content="#00adbb">

  <title>Ur Career</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />    <link
  href="images/apple-touch-icon-114x114.png"
  rel="apple-touch-icon"
  sizes="114x114"
/>
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <link href="assets/css/materialize.css" type="text/css" rel="stylesheet" media="screen,projection"/>
  <link href="assets/css/style.css" type="text/css" rel="stylesheet" media="screen,projection"/>
  <link rel="stylesheet" href="assets/dist/assets/owl.carousel.min.css">
  <link rel="stylesheet" href="assets/dist/assets/owl.theme.default.min.css">
  <link rel="icon" type="image/png" href="assets/images/favicon.webp"/>
  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> 
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
  <style type="text/css">
    #footer-company:hover {
  text-decoration: underline;
}
.swal-button {
  background-color:#00adbb !important;
  }

.swal-button:hover {
  background-color:#00adbb !important;
  }


  </style>
</head>
<body>
<div id="main-page">
  <div class="navbar-fixed">
  <nav class="whiteBG navbar-fixed" role="navigation">
    <div class="nav-wrapper container"><a id="logo-container" href="index.html" class="brand-logo"><img class="responsive-img" src="assets/images/Logo1.png" id="top-logo"></a>
      <ul id="menu-center" class="right hide-on-med-and-down">
        <!--<li><a class="active" href="#index-banner">Home</a></li>-->
    
        
        <!--<li><a  href="#about">About</a></li>-->
        <li><a  href="index.html#why-ur-career">Why Ur Career?</a></li>
        <li><a  href="index.html#categories">Categories</a></li>
        
        <li><a  href="index.html#contact-us">Contact Us</a></li>
       
      </ul>

      <ul id="nav-mobile" class="sidenav">
     <li><a class="active" href="#index-banner">Home</a></li>
    
        
        <li><a  href="#about">About</a></li>
        <li><a  href="#why-ur-career">Why Ur Career?</a></li>
        <li><a  href="#categories">Categories</a></li>
        
        <li><a  href="#contact-us">Contact Us</a></li>
      </ul>
      <a style="color: #007582;" href="#" data-target="nav-mobile" class="sidenav-trigger"><i class="material-icons">menu</i></a>
    </div>
  </nav>
</div>
  
</div>

<!-- HTML Template -->
<div class="container mt-5">
   
    <?php if (isset($data) && is_array($data) && !empty($data)): ?>
        <div class="shadow-sm border-light rounded">
            <!-- Card Header with Image -->
            <?php if (isset($data['post_images'][0]['image_url'])): ?>
                <div class="card-header bg-light border-0 rounded-top">
                    <img class="img-fluid rounded" src="<?php echo htmlspecialchars($data['post_images'][0]['image_url']); ?>" alt="Card image" style="width:100%; object-fit: cover;">
                </div>
            <?php endif; ?>

            <!-- Card Body with Post Details -->
            <div class="card-body">
                    <?php foreach ($data as $key => $value): ?>
                         <?php if ($key === 'post_images' || $key === 'sub_category_id') continue;?>
                         <table>
                             
                             <tr>
                                <td style="width:35%;font-weight: 700;"> <?php echo ucwords(str_replace('_', ' ', $key)); ?></td> 
                                <td style="width:5%; font-weight: 700;">:</td> 
                                <td style="width:60%"><?php echo $value; ?></td>
                            </tr>
                        </table>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    <?php else: ?>
        <p class="text-center mt-4">No job details available.</p>
    <?php endif; ?>
</div>




  <!-- =====================fotttt============== -->
  <div class="container-fluid" style="background-color: #61b5be">        
    <div class="gridd">
        <div class="footerDiv" >
          <img src="./assets/img-ur/logo.png"  class="imgff"/>
            <!-- <h3 >Yegna Developers</h3> -->
           <!-- <p align="justify" class="white">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum bled it to make a type specimen book.</p> -->
        </div>
        <div class="footerDiv centerDiv " >
            <h3 style="text-align: center;color: #000;  font-family: 'Poppins', sans-serif;font-size: 20px;font-weight: 500;margin-left: -23px;
            ">Download The App</h3>
            <div class="ulna" style="text-align: -webkit-center;">
                <a href="https://play.google.com/store/apps/details?id=com.versatilemobitech.urcareer&hl=en" target="_blank">
           <img src="assets/images/2.png" class="responsive-img" style="max-width:150px"></a>
           <a href="https://apps.apple.com/in/app/urcareer/id1592517816" target="_blank">
           <img src="assets/images/1.png" class="responsive-img" style="max-width:150px"></a>
          </div>
        </div>
        <div class="footerDiv" >
            <h3 style="color: #000;  font-family: 'Poppins', sans-serif;font-size: 20px;font-weight: 500;margin-left: -14px;
            ">Address</h3>
            <ul>
                <li><i class="fa-solid fa-location-dot" style="margin-left: -15px;color: #fff;"></i>   <span style="font-size: 15px;color: #fff;">#209 2nd Floor, Hive Space,

                  <br>  Whitefield Road, Kondapur, <br>Hyderabad,Telangana -500084.
                </span></li><br>
                <li><i class="fa-solid fa-phone" style="margin-left: -15px;color: #fff;"></i>  <span style="font-size: 15px;" ><a href="https://wa.me/+919701930011" target="_blank" style="color: #fff;">+91 970 193 0011</a></span></li><br>
                <li><i class="fa-solid fa-envelope" style="margin-left: -15px;color: #fff;"></i> <span style="font-size: 15px;color: #fff;">support@urcareer.co.in </span></li>
            </ul>
        </div>

        <div class="footerDiv" >
          <!-- col col-sm-4 col-xs-6 -->
            <h3 style="color: #000;  font-family: 'Poppins', sans-serif;font-size: 20px;font-weight: 500;
            ">Follow us</h3>
            <!-- <ul>
                <li><i class="fi flaticon-pin"></i> <div> Nieuwe Leliestraat 27-HS <br>101J Amsterdam</div></li>
                <li><i class="fi flaticon-telephone-1"></i><div> +91 998776533 <br> +91 34563455</div></li>
                <li><i class="fi flaticon-envelope-of-white-paper"></i> <div style="word-break:break-all;">support@YegnaDevelopers.com </div></li>
            </ul> -->
            <div class="links1234" style="display: flex;gap: 15px;">
            <a href="https://www.instagram.com/its_urcareer/" class="fa-brands fa-instagram" target="_blank"></a><br>
            <a href="https://www.facebook.com/ItsUrcareer/" class="fa-brands fa-facebook" target="_blank"></a><br>
            <a href="https://twitter.com/ItsUrcareer" class="fa-brands fa-x-twitter" target="_blank"></a><br>
            <a href="https://in.pinterest.com/ItsUrcareer/" class="fa-brands fa-pinterest" target="_blank"></a><br>
            <a href="https://www.linkedin.com/company/ur-career/" class="fa-brands fa-linkedin" target="_blank"></a>
            <a href="https://www.youtube.com/@UrCareer-ut8vv" class="fa-brands fa-youtube" target="_blank"></a>
          </div>
        </div>
    </div> 

<div class="line-f"></div>
<!-- <div class="container">
  <div class="row">
    <div class="col-lg-6 col-md-6 col-sm-12">
      <div class="fot1" >
        <h5>All Copyrights &copy; Reserved By <span><a href="#" style="color: #fff;">urcareer.co.in</a></span></h5>
      </div>
    </div>
    <div class="col-lg-6 col-md-6 col-sm-12">
      <div class="fot2">
        <h5>Powered By <i class="fa fa-heart" aria-hidden="true" style="color: #5f356c"></i> <span ><a href="https://www.versatilemobitech.com/"style="color: #fff !important;" target="_blank">Versatile Mobitech Pvt Ltd</a></span></h5>
      </div>
    </div>
  </div>
</div> -->
<div class="ff">
  <div class="fot1" >
    <h5>All Copyrights &copy; Reserved by <span><a href="#" style="color: #fff;">urcareer.co.in</a></span></h5>
    <h5>Powered by 
        <i class="fa fa-heart" aria-hidden="true" style="color: #5f356c"></i> 
        <span><a href="https://www.versatileitsol.com/" style="color: #fff !important;" target="_blank">Versatile IT Solutions.</a></span>
    </h5>
  </div>
</div>
</div>





     <!--  Scripts-->
  <script src="https://code.jquery.com/jquery-2.1.1.min.js"></script>
  <script src="assets/js/materialize.js"></script>
  <script src="assets/js/init.js"></script>
  <script src="assets/dist/owl.carousel.min.js"></script>
  <script type="text/javascript">
    $(document).ready(function(){
    $('.modal').modal();
  });

    $(document).ready(function(){
    $('.sidenav').sidenav(
      {
        
      });
  });
       
       $(document).ready(function(){
    $('.collapsible').collapsible();
  });
       
      $(document).ready(function(){
  $(".owl-one").owlCarousel(
    {
    loop:true,
    nav:false,

    margin:10,
    autoplay:true,
    autoplayTimeout:4000,


    autoplayHoverPause:true,
    responsive:{
        0:{
            items:1,
             nav:false,
            loop:true
        },
        600:{
            items:1,
            // nav:true,
            loop:true
        },
        1000:{
            items:1,
            // nav:true,
            loop:true
        }
    }
    });

  $(".owl-two").owlCarousel(
    {
    loop:true,
    nav:false,
    center: true,

    margin:10,
    autoplay:true,
    autoplayTimeout:4000,


    autoplayHoverPause:true,
    
    responsive:{
        0:{
            items:4,
            nav:false,
            loop:true
        },
        600:{
            items:2,
            nav:false,
            loop:true
        },
        1000:{
            items:4,
            nav:false,
            loop:true
        }
    }
    });

});

  </script>



  <script>
    $(document).ready(function() {
        $('.myform').on('submit',function(){

           // Add text 'loading...' right after clicking on the submit button. 
           $('.output_message').text('Loading...'); 

              var form = $(this);
            $.ajax({
                url: "email.php",
                method: form.attr('method'),
                data: form.serialize(),
                dataType:'json',
                success: function(result){

                    if (result.status == 200){
                      $('#modal1').modal('close');
                        // $('.output_message').text('Message Sent!'); 
                         swal("Thank you!", result.message, "success").then(function(){
                            location.reload();
                        });
                    } else {
                        $('.output_message').text('Error Sending email!');
                        //swal("Thank you!", "We will contact your shortly.", "success");
                    }
                }
            });

    // Prevents default submission of the form after clicking on the submit button. 
    return false;   
  });
  });

</script>
   <script type="text/javascript">
  //   $(".scrollTo").on('click', function(e) {
  //    e.preventDefault();
  //    var target = $(this).attr('href');
  //    $('html, body').animate({
  //      scrollTop: ($(target).offset().top -60)
  //    }, 300);
  // });
  $(document).ready(function () {
    $(document).on("scroll", onScroll);
    
    //smoothscroll
    $('a[href^="#"]').on('click', function (e) {
        e.preventDefault();
        $(document).off("scroll");
        
        $('a').each(function () {
            $(this).removeClass('active');
        })
        $(this).addClass('active');
      
        var target = this.hash,
            menu = target;
        $target = $(target);
        $('html, body').stop().animate({
            scrollTop: ($(target).offset().top -60)
        }, 300);
    });
});

function onScroll(event){
    var scrollPos = $(document).scrollTop();
    $('#menu-center a').each(function () {
        var currLink = $(this);
        var refElement = $(currLink.attr("href"));
        if (refElement.position().top-90 <= scrollPos && refElement.position().top + refElement.height() > scrollPos) {
            $('#menu-center li a').removeClass("active");
            currLink.addClass("active");
        }
        else{
            currLink.removeClass("active");
        }
    });
}
  </script>
  <script>
  $(function() {
    $("input[name='phone']").on('input', function(e) {
      $(this).val($(this).val().replace(/[^0-9]/g, ''));
    });
  });
</script>

 
  </body>
</html>

