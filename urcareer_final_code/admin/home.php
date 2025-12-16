<?php


	session_start();
	
	//Included Files
	
	include("class/admin.php");	
	include("class/dbConnection.php");


	//Retrieving Session Variable
	
	if(isset($_SESSION["adminId"]))
	{
		
		$adminId = $_SESSION["adminId"];
		
		//echo $adminId;
	}
	else
	{
		$_SESSION['message'] = "Unauthorized access prohibited";
		header('Location:index.php');
	}
	
	$dbObject = new dbConnection();
	
	$con = $dbObject->getConnection();
	
	if($con)
	{
		$adminObj = new admin();
		$CategoriesCount = $adminObj->getCategoriesCount($con);
		$SubCategoriesCount = $adminObj->getSubCategoriesCount($con);
		$ActiveUsersCount = $adminObj->getActiveUsersCount($con);
		$DeActiveUsersCount = $adminObj->getDeActiveUsersCount($con);
		$CoursesOfferedCount = $adminObj->getCoursesOfferedCount($con);
		$qualificationsCount = $adminObj->getQualificationsCount($con);
		
		$GovernmentPostsCount = $adminObj->getGovernmentPostsCount($con);
		$PrivatePostsCount = $adminObj->getPrivatePostsCount($con);
		$InstitutePostsCount = $adminObj->getInstitutesCount($con);
		$BooksCount = $adminObj->getBooksCount($con);
		$ResultsPostCount = $adminObj->getResultsPostCount($con);
		$VideoPostCount = $adminObj->getVideoPostCount($con);
		$CurrentAffairsCount = $adminObj->getCurrentAffairsCount($con);
		$QuestionnairesCount = $adminObj->getQuestionnairesCount($con);
		$InstantCount = $adminObj->getInstantCount($con);
	
		$latest_users = $adminObj->latest_users($con);
		$latest_posts = $adminObj->latest_posts($con);
		$age_wise_users = $adminObj->age_wise_users($con);


// 		$getCategoryWiseCount = $adminObj->getCategoryWiseCount($con);
// 		print_r($getCategoryWiseCount);die;
// 		$age_gender_distribution = $adminObj->age_gender_distribution($con);
  	//	print_r($age_gender_distribution);die;
// 		print_r($latest_posts);
// print_r($age_wise_users['Malecount']);

		
	}
	else
	{
		echo mysqli_errno()."<br/>".mysqli_error();
	}
	
	
	$title = 'Admin | Dashboard';
?>

	<?php include("includes/header.php");?>
	<?php include("includes/sidebar.php");?>

  
<!--<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">-->
      <!--------------------------
        | Your Page Content Here |
        -------------------------->
		<div class = "col-md-12">
				<a href = "categories"
				>
				    
					<div class="col-md-3 col-sm-6 col-xs-12">
					  <div class="info-box">
						<span class="info-box-icon bg-yellow"><i class="fa fa-building-o"></i></span>

						<div class="info-box-content">
						  <span class="info-box-text">Categories</span>
						  <span class="info-box-number"><?php echo $CategoriesCount; ?></span>
						</div>
						<!-- /.info-box-content -->
					  </div>
					  <!-- /.info-box -->
					</div>
					<!-- /.col -->
				</a>
				
				<a href = "sub_categories" >
					<div class="col-md-3 col-sm-6 col-xs-12">
					  <div class="info-box">
						<span class="info-box-icon bg-green"><i class="ion ion-ios-people-outline"></i></span>

						<div class="info-box-content">
						  <span class="info-box-text">Sub Categories</span>
						  <span class="info-box-number"><?php echo $SubCategoriesCount; ?></span>
						</div>
						<!-- /.info-box-content -->
					  </div>
					  <!-- /.info-box -->
					</div>
					<!-- /.col -->
				</a>
				
				<a href = "user" >
					<div class="col-md-3 col-sm-6 col-xs-12">
					  <div class="info-box">
					<!--	<span class="info-box-icon bg-red"><i class="fa fa-handshake-o"></i></span>-->
						<span class="info-box-icon bg-red"><i class="ion ion-ios-people-outline"></i></span>

						<div class="info-box-content">
						  <span class="info-box-text">Users</span>
						  <span class="info-box-number"><?php echo $ActiveUsersCount; ?></span>
						</div>
						<!-- /.info-box-content -->
					  </div>
					  <!-- /.info-box -->
					</div>
					<!-- /.col -->
				</a>
				
				<!--<a href = "inactive_users" >-->
				<!--	<div class="col-md-3 col-sm-6 col-xs-12">-->
				<!--	  <div class="info-box">-->
				<!--		<span class="info-box-icon bg-aqua"><i class="fa fa-user-times"></i></span>-->

				<!--		<div class="info-box-content">-->
				<!--		  <span class="info-box-text">In Active Users</span>-->
				<!--		  <span class="info-box-number"><?php echo $DeActiveUsersCount; ?></span>-->
				<!--		</div>-->
						<!-- /.info-box-content -->
				<!--	  </div>-->
					  <!-- /.info-box -->
				<!--	</div>-->
					<!-- /.col -->
				<!--</a>-->
				
				<!--<a href = "courses_offered" >-->
				<!--	<div class="col-md-3 col-sm-6 col-xs-12">-->
				<!--	  <div class="info-box">-->
				<!--		<span class="info-box-icon bg-lime"><i class="fa fa-certificate"></i></span>-->

				<!--		<div class="info-box-content">-->
				<!--		  <span class="info-box-text">Courses</span>-->
				<!--		  <span class="info-box-number"><?php echo $CoursesOfferedCount; ?></span>-->
				<!--		</div>-->
						<!-- /.info-box-content -->
				<!--	  </div>-->
					  <!-- /.info-box -->
				<!--	</div>-->
					<!-- /.col -->
				<!--</a>-->
				<!--<a href = "qualifications" >-->
				<!--	<div class="col-md-3 col-sm-6 col-xs-12">-->
				<!--	  <div class="info-box">-->
				<!--		<span class="info-box-icon bg-fuchsia"><i class="fa fa-graduation-cap"></i></span>-->

				<!--		<div class="info-box-content">-->
				<!--		  <span class="info-box-text">Qualifications</span>-->
				<!--		  <span class="info-box-number"><?php echo $qualificationsCount ?></span>-->
				<!--		</div>-->
						<!-- /.info-box-content -->
				<!--	  </div>-->
					  <!-- /.info-box -->
				<!--	</div>-->
					<!-- /.col -->
				<!--</a>-->
				
				<a href = "approvedGovernmentPosts" >
					<div class="col-md-3 col-sm-6 col-xs-12">
					  <div class="info-box">
						<span class="info-box-icon bg-navy"><i class="fa fa-building"></i></span>

						<div class="info-box-content">
						  <span class="info-box-text">Government</span>
						  <span class="info-box-text">Jobs</span>
						  <span class="info-box-number"><?php echo $GovernmentPostsCount ?></span>
						</div>
						<!-- /.info-box-content -->
					  </div>
					  <!-- /.info-box -->
					</div>
					<!-- /.col -->
				</a>
				
				<a href = "approvedPrivatePosts" >
					<div class="col-md-3 col-sm-6 col-xs-12">
					  <div class="info-box">
						<span class="info-box-icon bg-teal"><i class="fa fa-building-o"></i></span>

						<div class="info-box-content">
						  <span class="info-box-text">Private Jobs</span>
						  <span class="info-box-number"><?php echo $PrivatePostsCount ?></span>
						</div>
						<!-- /.info-box-content -->
					  </div>
					  <!-- /.info-box -->
					</div>
					<!-- /.col -->
				</a>		
				<a href = "approvedinstitutePosts" >
					<div class="col-md-3 col-sm-6 col-xs-12">
					  <div class="info-box">
						<span class="info-box-icon bg-black"><i class="fa fa-university"></i></span>

						<div class="info-box-content">
						  <span class="info-box-text">Institutions</span>
						  <span class="info-box-number"><?php echo $InstitutePostsCount ?></span>
						</div>
						<!-- /.info-box-content -->
					  </div>
					  <!-- /.info-box -->
					</div>
					<!-- /.col -->
				</a>
				<a href = "bookPost">
					<div class="col-md-3 col-sm-6 col-xs-12">
					  <div class="info-box">
						<span class="info-box-icon bg-maroon"><i class="fa fa-book"></i></span>

						<div class="info-box-content">
						  <span class="info-box-text">Books</span>
						  <span class="info-box-number"><?php echo $BooksCount ?></span>
						</div>
						<!-- /.info-box-content -->
					  </div>
					  <!-- /.info-box -->
					</div>
					<!-- /.col -->
				</a>
				<a href = "results" >
					<div class="col-md-3 col-sm-6 col-xs-12">
					  <div class="info-box">
						<span class="info-box-icon bg-green"><i class="fa fa-pencil-square-o"></i></span>

						<div class="info-box-content">
						  <span class="info-box-text">Results</span>
						  <span class="info-box-number"><?php echo $ResultsPostCount ?></span>
						</div>
						<!-- /.info-box-content -->
					  </div>
					  <!-- /.info-box -->
					</div>
					<!-- /.col -->
				</a>
				
				<a href = "videos" >
					<div class="col-md-3 col-sm-6 col-xs-12">
					  <div class="info-box">
						<span class="info-box-icon bg-olive"><i class="fa fa-video-camera"></i></span>

						<div class="info-box-content">
						  <span class="info-box-text">Videos</span>
						  <span class="info-box-number"><?php echo $VideoPostCount ?></span>
						</div>
						<!-- /.info-box-content -->
					  </div>
					  <!-- /.info-box -->
					</div>
					<!-- /.col -->
				</a>
				
				<a href = "current_affairs" ><!-- subscriptions -->
					<div class="col-md-3 col-sm-6 col-xs-12">
					  <div class="info-box">
						<span class="info-box-icon bg-orange"><i class="fa fa-thumb-tack"></i></span>

						<div class="info-box-content">
						  <span class="info-box-text">Current</span>
						  <span class="info-box-text">Affairs</span>
						  <span class="info-box-number"><?php echo $CurrentAffairsCount ?></span>
						</div>
						<!-- /.info-box-content -->
					  </div>
					  <!-- /.info-box -->
					</div>
					<!-- /.col -->
				</a> 
				<a href = "QuestionnairePosts" >
					<div class="col-md-3 col-sm-6 col-xs-12">
					  <div class="info-box">
						<span class="info-box-icon bg-purple"><i class="fa fa-question"></i></span>

						<div class="info-box-content">
						  <span class="info-box-text">Questionnarie</span>
						  <span class="info-box-number"><?php echo $QuestionnairesCount ?></span>
						</div>
						<!-- /.info-box-content -->
					  </div>
					  <!-- /.info-box -->
					</div>
					<!-- /.col -->
				</a>
				<a href = "insta_posts" >
					<div class="col-md-3 col-sm-6 col-xs-12">
					  <div class="info-box">
						<span class="info-box-icon bg-red"><i class="fa fa-camera-retro"></i></span>

						<div class="info-box-content">
						  <span class="info-box-text">Insta </span>
						  <span class="info-box-text">Jobs/Posts</span>
						  <span class="info-box-number"><?php echo $InstantCount ?></span>
						</div>
						<!-- /.info-box-content -->
					  </div>
					  <!-- /.info-box -->
					</div>
					<!-- /.col -->
				</a>
		</div>

		    <div class="col-md-12">
	           <div class="card shadow">
                    <div class="box-header" style="background-color:#00AEBB">
	                    <span style="color:black"  ><b>Recently Registered Users: </b></span>
	                </div>
	                <div class="card-body">
	                           
                        <div class="table">
                            <table class="table table-hover" id="userTable4">
                              <thead >
                               <th>S.NO</th>
                               <th>Date</th>
                                <th>Name</th>
                                <th>Mobile</th>
                                <th>Device Type</th>
                                <th>State</th>
                              </thead>
                              <tbody id='reg_users'>
                                   <?php 
                                   $latest_users_json = json_decode($latest_users,true);
                                   $count=1;
                                   foreach($latest_users_json as $row){
                                       echo "<tr>";
                                       echo "<td>".$count."</td>";
                                       echo "<td>".$row['created_datetime']."</td>";
                                       echo "<td>".$row['full_name']."</td>";
                                       echo "<td>".$row['phone_number']."</td>";
                                       echo "<td>".$row['device_type']."</td>";
                                       echo "<td>".$row['state']."</td>";
                                       

                                       echo "</tr>";
                                       $count++;
                                   }
                                   
                                    ?>
                              </tbody>
                            </table>
	                    </div>
	                </div>
	            </div>
	        </div>
		    <div class="col-md-12">
                <div class="card shadow">
                    <div class="box-header" style="background-color:#00AEBB">
	                                <span style="color:black"  ><b>Recently Added Posts: </b></span>
                    </div>
                    <div class="card-body">
	                           
                        <div class="table">
                            <table class="table table-hover" id="userTable4">
                              <thead >
                               <th>S.NO</th>
                               <th>Date</th>
                                <th>Category</th>
                                <th>Added By</th>
                                <th>Title</th>
                              </thead>
                              <tbody id='reg_users'>
                                   <?php 
                                   $latest_posts_json = json_decode($latest_posts,true);
                                   $count=1;
                                   foreach($latest_posts_json as $row){
                                    //   print_r($row);die;
                                       echo "<tr>";
                                       echo "<td>".$count."</td>";
                                       
                                       echo "<td>".$row['created_datetime']."</td>";
                                       echo "<td>".$row['category_name']."</td>";
                                       echo "<td>".$row['full_name']."</td>";
                                       echo "<td>".$row['title']."</td>";
                                       

                                       echo "</tr>";
                                       $count++;
                                   }
                                   
                                   ?>
                              </tbody>
                            </table>
                        </div>
	                </div>
	            </div>
	        </div>
    		<div class="col-md-12">
    		   <div class="box">
                    <div class="box-header" style="background-color:#00AEBB">
                        <!--<button id="downloadButton" style="color:white;float:right;background-color: #ffffff;color: black;">Download Chart</button>-->
                       <b > Bar Graph Representing State-wise Users Count: </b>
                    </div>
                    
                    <div class="box-body">
                        <p style='text-align: center;' id='totalCount'></p>
                        <div style="text-align: center;">

                          <label for="start_date" style="font-weight: bold;">Start Date:</label>
                          <input type="date" id="start_date" name="start_date" style="padding: 8px; border-radius: 5px; border: 1px solid #ccc; margin-right: 10px; color: #333;" max="<?php echo date('Y-m-d'); ?>">
        
        
                          <label for="end_date" style="font-weight: bold;">End Date:</label>
                          <input type="date" id="end_date" name="end_date" style="padding: 8px; border-radius: 5px; border: 1px solid #ccc; margin-right: 10px; color: #333;" max="<?php echo date('Y-m-d'); ?>">
        
                            <button onclick="fetchData()" style="background-color: #008CBA; border: none; color: white; padding: 6px 12px; text-align: center; text-decoration: none; display: inline-block; font-size: 16px; margin: 4px 2px; border-radius: 5px; cursor: pointer;">Apply</button>
                            <button onclick="resetFilterusers()" style="background-color: #f44336; border: none; color: white; padding: 6px 12px; text-align: center; text-decoration: none; display: inline-block; font-size: 16px; margin: 4px 2px; border-radius: 5px; cursor: pointer;">Refresh</button>

                        <canvas id="userCountChart" width="400" height="200"></canvas>
                    </div>
                </div>
    		</div>
<div class="box" style="margin-bottom: 20px;">
    <div class="box-header" style="background-color:#00AEBB">
        <!--<button id="downloadButton" style="color:white;float:right;background-color: #ffffff;color: black;">Download Chart</button>-->
        <b>Graph Representing Category-wise Active Posts Count:</b>
    </div>
    
    <div class="box-body">
        <p style='text-align: center;' id='totalPostsCount'></p>
        <div style="text-align: center;">
            <label for="post_start_date" style="font-weight: bold;">Start Date:</label>
            <input type="date" id="post_start_date" name="post_start_date" placeholder="DD-MM-YYYY" style="padding: 8px; border-radius: 5px; border: 1px solid #ccc; margin-right: 10px; color:#333;" max="<?php echo date('Y-m-d'); ?>">
            <label for="post_end_date" style="font-weight: bold;">End Date:</label>
            <input type="date" id="post_end_date" name="post_end_date" style="padding: 8px; border-radius: 5px; border: 1px solid #ccc; margin-right: 10px; color: #333;" max="<?php echo date('Y-m-d'); ?>">
            <button onclick="fetchPost()" style="background-color: #008CBA; border: none; color: white; padding: 6px 12px; text-align: center; text-decoration: none; display: inline-block; font-size: 16px; margin: 4px 2px; border-radius: 5px; cursor: pointer;">Apply</button>
            <button onclick="resetFilterPosts()" style="background-color: #f44336; border: none; color: white; padding: 6px 12px; text-align: center; text-decoration: none; display: inline-block; font-size: 16px; margin: 4px 2px; border-radius: 5px; cursor: pointer;">Refresh</button>
            <canvas id="postCountChart" width="400" height="200"></canvas>
        </div>
    </div>
</div>

<!-- Adding margin between the graphs -->
<div style="margin-bottom: 20px;"></div>

<div class="box">
    <div class="box-header" style="background-color:#00AEBB">
        <!--<button id="downloadButton" style="color:white;float:right;background-color: #ffffff;color: black;">Download Chart</button>-->
        <b>Graph Representing Age Wise Users Count:</b>
    </div>
    
    <div class="box-body">
        <div style="text-align: center;">
            <span id="totalMaleUsers" style="font-weight: bold;"><b></b></span>
            <span id="totalFemaleUsers" style="font-weight: bold;margin-left: 10px;"><b></b></span>
            <span id="totalOtherUsers" style="font-weight: bold;margin-left: 10px;"><b></b></span><br>
        </div>
        <div style="text-align:center; margin-top:10px">
            <label for="age_start_date" style="font-weight: bold;">Start Date:</label>
            <input type="date" id="age_start_date" name="age_start_date" placeholder="DD-MM-YYYY" style="padding: 8px; border-radius: 5px; border: 1px solid #ccc; margin-right: 10px; color:#333;" max="<?php echo date('Y-m-d'); ?>">
            <label for="age_end_date" style="font-weight: bold;">End Date:</label>
            <input type="date" id="age_end_date" name="age_end_date" style="padding: 8px; border-radius: 5px; border: 1px solid #ccc; margin-right: 10px; color:#333;" max="<?php echo date('Y-m-d'); ?>">
            <button onclick="fetchAge()" style="background-color: #008CBA; border: none; color: white; padding: 6px 12px; text-align: center; text-decoration: none; display: inline-block; font-size: 16px; margin: 4px 2px; border-radius: 5px; cursor: pointer;">Apply</button>
            <button onclick="resetFilterAge()" style="background-color: #f44336; border: none; color: white; padding: 6px 12px; text-align: center; text-decoration: none; display: inline-block; font-size: 16px; margin: 4px 2px; border-radius: 5px; cursor: pointer;">Refresh</button>
            <canvas id="genderCountChart" width="400" height="200"></canvas>
        </div>
    </div>
</div>

    		

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


<script>
function fetchData() {
    var startdate = document.getElementById('start_date').value;
    var enddate = document.getElementById('end_date').value;
 

    // Make an AJAX request to fetch_data.php
    var xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function() {
        if (xhr.readyState === XMLHttpRequest.DONE) {
            if (xhr.status === 200) {
                var jsonData = JSON.parse(xhr.responseText);
                processData(jsonData);
            } else {
                console.error('Error: ' + xhr.status);
            }
        }
    };
    xhr.open('GET', 'fetch_data.php?startdate=' + startdate + '&enddate=' + enddate, true);
    xhr.send();
}

var chart1; // Define chart instance globally

function processData(jsonData) {
    // console.log(jsonData);
    var states = [];
    var userCounts = [];
    var count = 0;

    jsonData.forEach(function(item) {
        states.push(item.state);
        userCounts.push(item.user_count);
    });

    userCounts.forEach(function(item) {
        count += parseInt(item);
    });

    document.getElementById('totalCount').innerHTML = "<b>Total Users Count: </b>" + count;

    // Destroy previous chart instance if exists
    if (chart1) {
        chart1.destroy();
    }

    var ctx1 = document.getElementById('userCountChart').getContext('2d');
    chart1 = new Chart(ctx1, {
        type: 'bar',
        data: {
            labels: states,
            datasets: [{
                label: 'User Count',
                data: userCounts,
                backgroundColor: '#00AEBB'
            }]
        },
        options: {
            scales: {
                yAxes: [{
                    ticks: {
                        beginAtZero: true
                    }
                }]
            }
        }
    });
}

 function resetFilterusers() {
        document.getElementById('start_date').value = '';
        document.getElementById('end_date').value = '';
        fetchData();
    }

// Call fetchData() to initiate the data fetching process
fetchData();
</script>



<!--//chart2-->

<script>
function fetchPost() {
    var poststartdate = document.getElementById('post_start_date').value;
    var postenddate = document.getElementById('post_end_date').value;
 

    // Make an AJAX request to fetch_data.php
    var xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function() {
    if (xhr.readyState === XMLHttpRequest.DONE) {
        if (xhr.status === 200) {
            try {
                var jsonData = JSON.parse(xhr.responseText);
                processPostData(jsonData);
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        } else {
            console.error('Error: ' + xhr.status);
        }
    }
};

    xhr.open('GET', 'fetch_post.php?startdate=' + poststartdate + '&enddate=' + postenddate, true);
    xhr.send();
}var chart2; // Define chart instance globally

function processPostData(jsonData) {
     console.log(jsonData);

    var categories = [];
    var counts = [];
    var count = 0;

    // Iterate over the jsonData array
    jsonData.forEach(function(item) {
        categories.push(item.category_name); // Push category_name to categories array
        counts.push(parseInt(item.count));   // Parse count to integer and push to counts array
    });
    //  console.log(categories);

    counts.forEach(function(item) {
        count += parseInt(item);
    });

    // Display total count
    document.getElementById('totalPostsCount').innerHTML = "<b>Total Active Posts Count: </b>" + count;

    // Destroy previous chart instance if exists
    if (chart2) {
        chart2.destroy();
    }

    // Chart configuration
// Chart configuration
var ctx2 = document.getElementById('postCountChart').getContext('2d');
chart2 = new Chart(ctx2, {
    type: 'bar',
    data: {
        labels: categories,         // Use categories for x-axis labels
        datasets: [{
            label: 'Posts Count',
            data: counts,            // Use counts for data points
            backgroundColor: '#00AEBB'
        }]
    },
    options: {
        scales: {
            yAxes: [{
                ticks: {
                    beginAtZero: true
                }
            }],
            xAxes: [{
                ticks: {
                    autoSkip: false,
                    maxRotation: 90,
                    minRotation: 0,
                    callback: function(value, index, values) {
                        // Ensure all labels are displayed
                        return value;
                    }
                }
            }]
        }
    }
});

}

 function resetFilterPosts() {
        document.getElementById('post_start_date').value = '';
        document.getElementById('post_end_date').value = '';
        fetchPost();
    }


    fetchPost();
    </script>
    
                                                 <!--chart 3 -->
    
    
   <script>
    var chart3; // Declare chart3 in the global scope

    function fetchAge() {
        var agestartdate = document.getElementById('age_start_date').value;
        var ageenddate = document.getElementById('age_end_date').value;

        // Make an AJAX request to fetch_data.php
        var xhr = new XMLHttpRequest();
        xhr.onreadystatechange = function() {
            if (xhr.readyState === XMLHttpRequest.DONE) {
                if (xhr.status === 200) {
                    var jsonData = JSON.parse(xhr.responseText);
                    processAgeData(jsonData);
                } else {
                    console.error('Error: ' + xhr.status);
                }
            }
        };
        xhr.open('GET', 'fetch_age.php?startdate=' + agestartdate + '&enddate=' + ageenddate, true);
        xhr.send();
    }

    function processAgeData(jsonData) {
        // console.log(jsonData);
        const chartData = jsonData;
        const labels = chartData.labels;
        const datasets = chartData.datasets;
// console.log(datasets);
   const maleCounts = new Array(labels.length).fill(0);
    const femaleCounts = new Array(labels.length).fill(0);
    const otherCounts = new Array(labels.length).fill(0);

    // Loop through each dataset
    datasets.forEach(dataset => {
        const data = dataset.data;
        const label = dataset.label;
        // Loop through each data item in the dataset
        data.forEach((count, index) => {
            // Add the count to the corresponding array based on the label
            if (label === 'Male') {
                maleCounts[index] += parseInt(count); // Convert count to integer before adding
            } else if (label === 'Female') {
                femaleCounts[index] += parseInt(count);
            } else if (label === 'Other') {
                otherCounts[index] += parseInt(count);
            }
        });
    });

    // Calculate total counts for male, female, and other
    let maleTotal = 0;
    let femaleTotal = 0;
    let otherTotal = 0;

    maleCounts.forEach(count => {
        maleTotal += count;
    });

    femaleCounts.forEach(count => {
        femaleTotal += count;
    });

    otherCounts.forEach(count => {
        otherTotal += count;
    });

    // console.log('Male Total:', maleTotal);
    // console.log('Female Total:', femaleTotal);
    // console.log('Other Total:', otherTotal);
        document.getElementById('totalMaleUsers').innerHTML = "<b>Male Users: </b>" + maleTotal;
        document.getElementById('totalFemaleUsers').innerHTML = "<b>Female Users: </b>" + femaleTotal;
        document.getElementById('totalOtherUsers').innerHTML = "<b>Other Users: </b>" + otherTotal;

    
        const data = {
            labels: labels,
            datasets: datasets.map(dataset => ({
                label: dataset.label,
                backgroundColor: dataset.backgroundColor,
                data: dataset.data
            }))
        };

        const options = {
            scales: {
                yAxes: [{
                    ticks: {
                        beginAtZero: true
                    }
                }]
            }
        };

        const ctx3 = document.getElementById('genderCountChart').getContext('2d');
        if (chart3) {
            chart3.destroy();
        }
        chart3 = new Chart(ctx3, { // Remove 'const' here
            type: 'bar',
            data: data,
            options: options
        });
    }

    function resetFilterAge() {
        document.getElementById('age_start_date').value = '';
        document.getElementById('age_end_date').value = '';
        fetchAge();
    }

    fetchAge();
</script>



   <?php include("includes/footer.php");?>
  
<script src="<?php echo base_url;?>support/dist/js/canvasjs.min.js"></script>

  