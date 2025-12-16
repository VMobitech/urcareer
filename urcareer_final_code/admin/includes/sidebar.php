<?php 
//$cur_tab = $this->uri->segment(2)==''?'dashboard': $this->uri->segment(2);

$uriSegments = explode("/", parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

$cur_tab = $uriSegments[2] == ''?'home.php': $uriSegments[2];
  
?>
<aside class="main-sidebar">

    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">

      <!-- Sidebar Menu -->
      <ul class="sidebar-menu" data-widget="tree">
        <!--<li class="header">HEADER NAVIGATION</li>-->
        <!-- Optionally, you can add icons to the links -->
        <li id = "home"><a href="home.php"><i class="fa fa-home"></i> <span>Dashboard</span></a></li>
      	  <li class="treeview" id = "settings">
          <a href="#"><i class="fa fa-cog"></i> <span>Account Settings</span>
            <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
              </span>
          </a>
          <ul class="treeview-menu">
            <li id = "changePassword"><a href="changePassword.php">Change Password</a></li>
            <li id = "editProfile"><a href="editProfile.php">Edit Profile</a></li>
          </ul>
		  
        </li>
		<li class="treeview">
          <a href="#"><i class="fa fa-globe"></i> <span>Manage Locations</span>
            <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
              </span>
          </a>
          <ul class="treeview-menu">
           <!-- <li><a href="countries.php">Countries</a></li>-->
            <li><a href="states.php">States</a></li>
            <li><a href="cities.php">Cities</a></li>
          </ul>
		  
        </li>
         <li class="treeview">
          <a href="#"><i class="fa fa-file-o"></i> <span>Legal Information</span>
            <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
              </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="about_us.php"><i class="fa fa-info-circle" aria-hidden="true"></i><span>About Us</span></a></li>
         <li><a href="privacy_policy.php"><i class="fa fa-shield" aria-hidden="true"></i> <span>Privacy Policy</span></a></li>
         <li><a href="terms_and_conditions.php"><i class="fa fa-gavel" aria-hidden="true"></i> <span>Terms & Conditons</span></a></li>
          </ul>
        
       	<li><a href="user.php"><i class="fa fa-users"></i> <span>Manage Users</span></a></li>
        <li><a href="banners.php"><i class="fa fa-flag"></i> <span>Banners</span></a></li>
       	<li class="treeview">
          <a href="#"><i class="fa fa-building-o"></i> <span>Manage Categories</span>
            <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
              </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="categories.php"><i class="fa fa-circle-o text-yellow"></i>Categories</a></li>
            <li><a href="sub_categories.php"><i class="fa fa-circle-o text-green"></i>Sub Categories</a></li>
          </ul>
		  
        </li>
        
        <!--<li><a href="courses_offered.php"><i class="fa fa-certificate"></i><span>Manage Courses</span></a></li>-->
        <!--<li><a href="qualifications.php"><i class="fa fa-graduation-cap"></i><span>Manage Qualifications</span></a></li>-->

          <li><a href="approvedGovernmentPosts.php"><i class="fa fa-building" aria-hidden="true"></i> <span>Government Jobs</span></a></li>
          <li><a href="approvedPrivatePosts.php"><i class="fa fa-building-o" aria-hidden="true"></i> <span>Private Jobs</span></a></li>
          <li><a href="approvedinstitutePosts.php"><i class="fa fa-university" aria-hidden="true"></i> <span>Institutions</span></a></li>
        

        
        <li><a href="bookPost.php"><i class="fa fa-book" aria-hidden="true"></i> <span>Books</span></a></li>
                <li><a href="videos.php"><i class="fa fa-video-camera" aria-hidden="true"></i> <span>Videos</span></a></li>
                        <li><a href="current_affairs.php"><i class="fa fa-pencil-square-o" aria-hidden="true"></i> <span>Current Affairs</span></a></li>


        
        
        <li><a href="results.php"><i class="fa fa-pencil-square-o" aria-hidden="true"></i> <span>Results</span></a></li>
        <li class="treeview">
          <a href="#"><i class="fa fa-question" aria-hidden="true"></i> <span>Questionnaire Posts</span>
            <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
              </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="QuestionnairePosts.php"><i class="fa fa-circle-o text-yellow"></i>Questionnaire Posts</a></li>
            
            <li><a href="QuestionnairePostComments.php"><i class="fa fa-comments-o" aria-hidden="true"></i> <span>Questionnaire Answers</span></a></li>
            <!--<li><a href="QuestionnairePostLikes.php"><i class="fa fa-gratipay" aria-hidden="true"></i><span>Questionnaire Likes</span></a></li>-->
          </ul>
		  
        </li>
        <li><a href="insta_posts.php"><i class="fa fa-camera-retro" aria-hidden="true"></i> <span>Insta Jobs/Posts</span></a></li>

        <li><a href="feedback.php"><i class="fa fa-users"></i><i class="fa fa-comments" aria-hidden="true"></i> <span>Users Feedback</span></a></li>
         <li><a href="reported_posts.php"><i class="fa fa-flag" aria-hidden="true"></i> <span>Reported Posts</span></a></li>
         <li><a href="contact_us.php"><i class="fa fa-address-book" aria-hidden="true"></i> <span>Contact Us</span></a></li>
         <li><a href="send_notifications.php"><i class="fa fa-bullhorn" aria-hidden="true"></i> <span>Send Push Notifications </span></a></li>
         
        
		  
        <!--</li>-->
         <!--<li><a href="about_us.php"><i class="fa fa-info-circle" aria-hidden="true"></i> <span>About Us</span></a></li>-->
         <!--<li><a href="privacy_policy.php"><i class="fa fa-shield" aria-hidden="true"></i> <span>Privacy Policy</span></a></li>-->
         <!--<li><a href="terms_and_conditions.php"><i class="fa fa-gavel" aria-hidden="true"></i> <span>Terms & Conditons</span></a></li>-->
  
         <!--<li><a href="notifications.php"><i class="fa fa-bell-slash-o" aria-hidden="true"></i> <span>Announcements</span></a></li>-->
      </ul>
      <!-- /.sidebar-menu -->
    </section>
    <!-- /.sidebar -->
  </aside>
  

  
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    

    <!-- Main content -->
    <section class="content container-fluid">