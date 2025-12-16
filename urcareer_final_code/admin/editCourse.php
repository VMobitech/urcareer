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
	
	$title = 'Admin | Edit Course';
	
	if(isset($_SESSION['success']))
	{
		$success = $_SESSION['success'];		
	}
	
	if(isset($_SESSION['failure']))
	{
		$failure = $_SESSION['failure'];	
	}
	
?>
	<?php include("includes/header.php");?>
	<?php include("includes/sidebar.php");?>
	<?php 
    	$dbObject = new dbConnection();
    	
    	$con = $dbObject->getConnection();
    	if($con)
    	{
    	    $adminObj = new admin();
    	    $skills = $adminObj->getAllSkills($con);
    	}
    $course_id = $_GET['id'];
    $course_details = $adminObj->getCourseDetails($course_id,$con);
     $course = $course_details->fetch_array();
	?>
  

    <link rel = "stylesheet" href = "../assets/css/tags.css">
    <link rel = "stylesheet" href = "../assets/css/select2.css">
      <!--------------------------
        | Your Page Content Here |
        -------------------------->
        
<?php if($course_id != '') ?>
		<div class = "row">
		    <div class="col-md-12">
    			<div class = "col-md-1"></div>
    			<div class = "col-md-10">
    				<div class="box box-primary">
    					<div class="box-header with-border">
    						<h3 class="box-title" style = "display:block;text-align:center;">Edit Courses</h3>
    					</div>
                          <form action="insertCourse" enctype="multipart/form-data" method="POST">
							<div class = "box-body">
                              <div class="form-group">
                                <label for="title">Course Title</label>
                                <input type="text" class="form-control" id="title" aria-describedby="" placeholder="Enter Title" name="title" value="<?=$course['title']?>" required>
                              </div>
                              <div class="form-group">
                                <label for="exampleFormControlSelect1">Course Type</label>
                                <select class="form-control" id="exampleFormControlSelect1" name="course_type" required>
                                  <option value="">Select Course Type</option>
                                  <option value="E-Learning" <?php if($course['course_type'] == 'E-Learning')echo'selected';?>>E-Learning</option>
                                  <option value="Customized" <?php if($course['course_type'] == 'Customized')echo 'selected';?>>Customized</option>
                                </select>
                              </div>
                              <div class="form-group">
                                <label for="trainer">Trainer</label>
                                <input type="text" class="form-control" id="trainer" aria-describedby="" placeholder="Enter Trainer" value="<?=$course['trainer']?>" name="trainer" required>
                              </div>
                              <div class="form-group">
                                <label for="trainer_bg">Trainer Background</label>
                                <textarea class="form-control" id="trainer_bg" placeholder="Enter Trainer Background" name="trainer_bg" required><?=$course['trainer_background']?></textarea>
                              </div>
                              <div class="form-group">
                                <label for="course_name">Course Name</label>
                                <input type="text" class="form-control" id="course_name" name="course_name" aria-describedby="" placeholder="Enter Course Name" value="<?=$course['course_name']?>" required>
                              </div>
                              <div class="form-group">
                                <label for="post">Post</label>
                                <input type="file" class="form-control-file" id="post" name="post" required>
                                <a href="../<?=$course['post']?>" target="blank">Image</a>
                              </div>
                              <div class="form-group">
                                <label for="outcomes">Outcomes</label>
                                <textarea class="form-control" id="outcomes" name="outcomes" placeholder="Enter Outcomes" required><?=$course['outcomes']?></textarea>
                              </div>
                              <div class="form-group">
                                <label for="price">Price</label>
                                <input type="number" class="form-control" id="price"  name="price" aria-describedby=""  value="<?=$course['price']?>" placeholder="Enter Course Price" required>
                              </div>
                              
                              <div class="form-group">
                                  <label for="form-tags-1">Tags</label>
            		              <input id="form-tags-1" name="tags-1" type="text" value="<?=$course['tags']?>" required>
                              </div>
                              <?php $retrieved_majors = explode(",", $course['course_skills']); ?>
                              
                              <div class="form-group">
                                <label for="exampleFormControlSelect1">Skills</label>
                                <select style="width:300px" id="states" multiple="true" name="course_skills" id="course_skills" required>
                                  <option value="">Select Course Skills</option>
                                  <?php while($skill = mysqli_fetch_array($skills)){  ?>
                                  
                                  <option value="<?=$skill['skill_name'];?>"<?php if (in_array($skill['skill_name'], $retrieved_majors)!= false){ echo 'selected';}else{echo '';}?> ><?=$skill['skill_name']?></option>
                                  <?php }?>
                                </select>
                              </div>
                              <div class="form-group">
                                <label for="short_description">Short Description</label>
                                <textarea class="form-control" id="short_description" placeholder="Enter Short Description" name="short_description" required><?=$course['short_description'];?></textarea>
                              </div>
                              <input type="hidden" name="course_id" value="<?=$course['plan_id'];?>">
                              <div class="form-group">
                                <label for="long_description">Long Description</label>
                                <textarea class="form-control" id="long_description" placeholder="Enter Long Description" name="long_description" ><?=$course['long_description'];?></textarea>
                              </div>
                             <div class="form-group">
                                <div class="file-loading">
                                    <label for="course_files">Course Files</label>
                                    <input type="file" class="form-control-file" multiple="multiple" id="course_files" name="course_files[]" >
                                    <?php
							        $recordSet1 = $adminObj->getCourseFiles($course_id,$con);
                            		while($courseFiles = mysqli_fetch_array($recordSet1)) {
                            		
							         $file = explode(",", $courseFiles['files']);
							         for($k=0;$k<count($file);$k++)
							         {?>
							           <a href="../courses/course_files/<?=$file[$k]?>" target="blank">file <?=$k+1?></a><span>   </span>
							        <?php }
                            		}
							        ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="customize_message">Customized message</label>
                                <textarea class="form-control" id="customize_message" placeholder="Customized message" name="customize_message" ><?=$course['customized_message'];?></textarea>
                              </div>
                              <input type="submit" class="btn btn-primary" value="SUBMIT">
                            </form>
						</div>
    				</div>
            </div>
    			<div class = "col-md-1"></div>
    		</div>
		</div>	

   <?php include("includes/footer.php");?>
   <script src="https://code.jquery.com/jquery-3.5.1.js" integrity="sha256-QWo7LDvxbWT2tbbQ97B53yJnYU3WhH/C8ycbRAkjPDc=" ></script>
  <script src="../assets/js/tags.js"></script>
  <script>
      
function format(state) {
            
            return state.text;
        }
       

  $("#course_skills").select2({
    placeholder: "Select a Skill",
    allowClear: true,
    formatResult: format,
    formatSelection: format
  });
  

 

  </script>