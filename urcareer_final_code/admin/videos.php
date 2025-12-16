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
	
	$title = 'Admin | Videos';
	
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
		
		
		
	}
	else
	{
		echo mysqli_errno()."<br/>".mysqli_error();
	}
	
?>

<style>

/*.video {*/
/*  height: 50px;*/
/*  width: 50px;*/
/*  line-height: 50px;*/
/*  text-align: center;*/
/*  border-radius: 100%;*/
/*  background: transparent;*/
/*  color: #fff;*/
/*  display: inline-block;*/
/*  background: #000000;*/
/*  z-index: 999;*/
/*}*/
/*.chatImgs{*/
/*    width*/
/*}*/
.bgSet{
 padding: 10px;
 border-radius: 60px;
  box-shadow: 1px 2px 7px rgba(50, 50, 93, 0.11) !important;
        
}
.imgSize{
    width:32px;
    height:32px;
}
.chatMain{
    position:relative;
}
.countGet{
    width:15px;
    height:15px;
}
@keyframes waves {
  0% {
    -webkit-transform: scale(0.2, 0.2);
    transform: scale(0.2, 0.2);
    opacity: 0;
    -ms-filter: "progid:DXImageTransform.Microsoft.Alpha(Opacity=0)";
  }
  50% {
    opacity: 0.9;
    -ms-filter: "progid:DXImageTransform.Microsoft.Alpha(Opacity=90)";
  }
  100% {
    -webkit-transform: scale(0.9, 0.9);
    transform: scale(0.9, 0.9);
    opacity: 0;
    -ms-filter: "progid:DXImageTransform.Microsoft.Alpha(Opacity=0)";
  }
}

.fa-play:before {
  content: "\f04b";
}

.waves {
    position: absolute;
    width: 75px;
    height: 61px;
    background: #598b9b;
    opacity: 0;
    -ms-filter: "progid:DXImageTransform.Microsoft.Alpha(Opacity=0)";
    border-radius: 100%;
    right: 6px;
    top: 2px;
    /* bottom: 103px; */
    z-index: -1;
    -webkit-animation: waves 3s ease-in-out infinite;
    animation: waves 3s ease-in-out infinite;
}
        
.wave-1 {
  -webkit-animation-delay: 0s;
  animation-delay: 0s;
}

.wave-2 {
  -webkit-animation-delay: 1s;
  animation-delay: 1s;
}

.wave-3 {
  -webkit-animation-delay: 2s;
  animation-delay: 2s;
}

.dot{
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

video {
    margin: 0;
    padding: 0;
    border: 0;
    font-size: 100%;
    font: inherit;
    vertical-align: baseline;
}


/* HTML5 display-role reset for older browsers */

section {
    display: block;
}

body {
    line-height: 1.5;
}

ol,
ul {
    list-style: none;
}

blockquote,
q {
    quotes: none;
}

blockquote:before,
blockquote:after,
q:before,
q:after {
    content: '';
    content: none;
}

table {
    border-collapse: collapse;
    border-spacing: 0;
}


/********************************
 Typography Style
******************************** */

body {
    margin: 0;
    font-family: 'Open Sans', sans-serif;
    line-height: 1.5;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}

html {
    min-height: 100%;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}

h1 {
    font-size: 36px;
}

h2 {
    font-size: 30px;
}

h3 {
    font-size: 26px;
}

h4 {
    font-size: 22px;
}

h5 {
    font-size: 18px;
}

h6 {
    font-size: 16px;
}

p {
    font-size: 15px;
}

a {
    text-decoration: none;
    font-size: 15px;
}

* {
  margin-bottom: 0;
}


/* *******************************
message-area
******************************** */

/*.message-area {*/
/*    height: 100vh;*/
/*    overflow: hidden;*/
/*    padding: 30px 0;*/
    /*background: #f5f5f5;*/
/*}*/

.chat-area {
    position: relative;
    width: 100%;
    background-color: #fff;
    border-radius: 0.3rem;
    height: 90vh;
    overflow: hidden;
    min-height: calc(100% - 1rem);
}

.chatlist {
    outline: 0;
    height: 100%;
    overflow: hidden;
    width: 300px;
    float: left;
    /*padding-left: 15px;*/
}

.chat-area .modal-contentt {
    border: none;
    border-radius: 0;
    outline: 0;
    height: 100%;
    
}

.chat-area .modal-dialog-scrollable {
    height: 100% !important;
}

.chatbox {
    width: auto;
    overflow: hidden;
    height: 100%;
   
}

.chatbox .modal-dialog,
.chatlist .modal-dialog {
    max-width: 100%;
    margin: 0;
}

.msg-search {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.chat-area .form-control {
    display: block;
    width: 80%;
    padding: 0.375rem 0.75rem;
    font-size: 14px;
    font-weight: 400;
    line-height: 1.5;
    color: #222;
    background-color: #fff;
    background-clip: padding-box;
    border: 1px solid #ccc;
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    border-radius: 0.25rem;
    transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
}

.chat-area .form-control:focus {
    outline: 0;
    box-shadow: inherit;
}

a.add img {
    height: 36px;
}

.chat-area .nav-tabs {
    border-bottom: 1px solid #dee2e6;
    align-items: center;
    justify-content: space-between;
    flex-wrap: inherit;
}

.chat-area .nav-tabs .nav-item {
    width: 100%;
}

.chat-area .nav-tabs .nav-link {
    width: 100%;
    color: #180660;
    font-size: 14px;
    font-weight: 500;
    line-height: 1.5;
    text-transform: capitalize;
    margin-top: 5px;
    margin-bottom: -1px;
    background: 0 0;
    border: 1px solid transparent;
    border-top-left-radius: 0.25rem;
    border-top-right-radius: 0.25rem;
}

.chat-area .nav-tabs .nav-item.show .nav-link,
.chat-area .nav-tabs .nav-link.active {
    color: #222;
    background-color: #fff;
    border-color: transparent transparent #000;
}

.chat-area .nav-tabs .nav-link:focus,
.chat-area .nav-tabs .nav-link:hover {
    border-color: transparent transparent #000;
    isolation: isolate;
}

.chat-list h3 {
    color: #222;
    font-size: 13px;
    font-family: system-ui;
    font-weight: 500;
    line-height: 0.1;
    text-transform: capitalize;
    margin-bottom: 3px;
    margin-top: 11px;
    margin-left: 5px;

}

.chat-list p {
    color: #343434;
    font-size: 12px;
    font-family: system-ui;
    font-weight: 400;
    line-height: 2.9;
    text-transform: capitalize;
    /*margin-bottom: 0;*/
    margin-left: 5px;

}

.chat-list a.d-flex {
    /*margin-bottom: 6px;*/
    position: relative;
    text-decoration: none;
    padding: 5px;
     
}

.chat-list :hover{
    transition: all 1s ease;
     background-color: #eceff1 !important;
    /*box-shadow: 0px 2px 4px gray;*/
   
}

.chat-list .active {
    display: block;
    content: '';
    clear: both;
    position: absolute;
    bottom: 3px;
    left: 34px;
    height: 12px;
    width: 12px;
    background: #00DB75;
    border-radius: 50%;
    border: 2px solid #fff;
}

.msg-head h3 {
    color: #222;
    font-size: 18px;
    font-weight: 600;
    line-height: 1.5;
    margin-bottom: 0;
}

.msg-head p {
    color: #343434;
    font-size: 14px;
    font-weight: 400;
    line-height: 1.5;
    text-transform: capitalize;
    margin-bottom: 0;
}

.msg-head {
    padding: 15px;
    border-bottom: 1px solid #ccc;
    background-color:#eceff1;
}

.moreoption {
    display: flex;
    align-items: center;
    justify-content: end;
}

.moreoption .navbar {
    padding: 0;
}

.moreoption li .nav-link {
    color: #222;
    font-size: 16px;
}

.moreoption .dropdown-toggle::after {
    display: none;
}

.moreoption .dropdown-menu[data-bs-popper] {
    top: 100%;
    left: auto;
    right: 0;
    margin-top: 0.125rem;
}

.msg-body ul {
    overflow: hidden;
}

.msg-body ul li {
    list-style: none;
    margin: 15px 0;
}

.msg-body ul li.sender {
    display: block;
    width: 100%;
    position: relative;
}

.msg-body ul li.sender:before {
    display: none;
    clear: both;
    content: '';
    position: absolute;
    top: -6px;
    left: -7px;
    width: 0;
    height: 0;
    border-style: solid;
    border-width: 0 12px 15px 12px;
    border-color: transparent transparent #f5f5f5 transparent;
    -webkit-transform: rotate(-37deg);
    -ms-transform: rotate(-37deg);
    transform: rotate(-37deg);
}

.msg-body ul li.sender p {
    color: #000;
    font-size: 13px;
    font-family: system-ui;
    line-height: 1.5;
    font-weight: 400;
    padding: 8px;
    background: #f5f5f5;
    display: inline-block;
    border-bottom-left-radius: 10px;
    border-top-right-radius: 10px;
    border-bottom-right-radius: 10px;
    margin-bottom: 0;
     margin-left: 8px;
}

.msg-body ul li.sender p b {
    display: block;
    color: #180660;
    font-size: 14px;
    line-height: 1.5;
    font-weight: 500;
}

.msg-body ul li.repaly {
    display: block;
    width: 100%;
    text-align: right;
    position: relative;
}

.msg-body ul li.attachment {
    display: block;
    width: 100%;
    text-align: right;
    position: relative;
}

.msg-body ul li.repaly:before {
    display: none;
    clear: both;
    content: '';
    position: absolute;
    bottom: 15px;
    right: -7px;
    width: 0;
    height: 0;
    border-style: solid;
    border-width: 0 12px 15px 12px;
    border-color: transparent transparent #4b7bec transparent;
    -webkit-transform: rotate(37deg);
    -ms-transform: rotate(37deg);
    transform: rotate(37deg);
}

.msg-body ul li.repaly p {
    color: #fff;
    font-size: 13px;
    font-family: system-ui;
    line-height: 1.5;
    font-weight: 400;
    padding: 8px;
    background: #4b7bec;
    display: inline-block;
    border-top-left-radius: 10px;
    border-top-right-radius: 10px;
    border-bottom-left-radius: 10px;
    margin-bottom: 0;
    margin-right: 8px;
    text-align: start;
}


.msg-body ul li.attachment p {
    color: #fff;
    font-size: 13px;
    font-family: system-ui;
    line-height: 1.5;
    font-weight: 400;
    padding: 8px;
    display: inline-block;
    border-top-left-radius: 10px;
    border-top-right-radius: 10px;
    border-bottom-left-radius: 10px;
    margin-bottom: 0;
    margin-right: 8px;
    text-align: start;
}
.msg-body ul li.repaly p b {
    display: block;
    color: #061061;
    font-size: 14px;
    line-height: 1.5;
    font-weight: 500;
}

.msg-body ul li.repaly:after {
    display: block;
    content: '';
    clear: both;
}

.time {
    display: block;
    color: #000;
    font-size: 10px;
    font-family: system-ui;
    line-height: 1.5;
    font-weight: 400;
    margin-top: 10px;
}

li.repaly .time {
    margin-right: 20px;
}

.divider {
    position: relative;
    z-index: 1;
    text-align: center;
}

.msg-body h6 {
    text-align: center;
    font-weight: normal;
    font-size: 14px;
    line-height: 1.5;
    color: #222;
    background: #fff;
    display: inline-block;
    padding: 0 5px;
    margin-bottom: 0;
}

.divider:after {
    display: block;
    content: '';
    clear: both;
    position: absolute;
    top: 12px;
    left: 0;
    border-top: 1px solid #EBEBEB;
    width: 100%;
    height: 100%;
    z-index: -1;
}

.send-box {
    padding: 15px;
    border-top: 1px solid #ccc;
}

.send-box form {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 15px;
}

.send-box .form-control {
    display: block;
    width: 85%;
    padding: 0.375rem 0.75rem;
    font-size: 14px;
    font-weight: 400;
    line-height: 1.5;
    color: #222;
    background-color: #fff;
    background-clip: padding-box;
    border: 1px solid #ccc;
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    border-radius: 0.25rem;
    transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
}

.send-box button {
    border: none;
    background: #3867d6;
    padding: 0.375rem 5px;
    color: #fff;
    border-radius: 0.25rem;
    font-size: 14px;
    font-weight: 400;
    width: 24%;
    margin-left: 1%;
}

.send-box button i {
    margin-right: 5px;
}

.send-btns .button-wrapper {
    position: relative;
    width: 125px;
    height: auto;
    text-align: left;
    margin: 0 auto;
    display: block;
    background: #F6F7FA;
    border-radius: 3px;
    padding: 5px 15px;
    float: left;
    margin-right: 5px;
    margin-bottom: 5px;
    overflow: hidden;
}

.send-btns .button-wrapper span.label {
    position: relative;
    z-index: 1;
    display: -webkit-box;
    display: -ms-flexbox;
    display: flex;
    -webkit-box-align: center;
    -ms-flex-align: center;
    align-items: center;
    width: 100%;
    cursor: pointer;
    color: #343945;
    font-weight: 400;
    text-transform: capitalize;
    font-size: 13px;
}

#upload {
    display: inline-block;
    position: absolute;
    z-index: 1;
    width: 100%;
    height: 100%;
    top: 0;
    left: 0;
    opacity: 0;
    cursor: pointer;
}

.send-btns .attach .form-control {
    display: inline-block;
    width: 120px;
    height: auto;
    padding: 5px 8px;
    font-size: 13px;
    font-weight: 400;
    line-height: 1.5;
    color: #343945;
    background-color: #F6F7FA;
    background-clip: padding-box;
    border: 1px solid #F6F7FA;
    border-radius: 3px;
    margin-bottom: 5px;
}

.send-btns .button-wrapper span.label img {
    margin-right: 5px;
}

.button-wrapper {
    position: relative;
    width: 100px;
    height: 100px;
    text-align: center;
    margin: 0 auto;
}

button:focus {
    outline: 0;
}

.add-apoint {
    display: inline-block;
    margin-left: 5px;
}

.add-apoint a {
    text-decoration: none;
    background: #F6F7FA;
    border-radius: 8px;
    padding: 8px 8px;
    font-size: 13px;
    font-weight: 400;
    line-height: 1.2;
    color: #343945;
}

.add-apoint a svg {
    margin-right: 5px;
}

.chat-icon {
    display: none;
}

.closess i {
    display: none;
}



@media (max-width: 767px) {
    .chat-icon {
        display: block;
        margin-right: 5px;
    }
    .chatlist {
        width: 100%;
    }
    .chatbox {
        width: 100%;
        position: absolute;
        left: 1000px;
        right: 0;
        background: #fff;
        transition: all 0.5s ease;
        border-left: none;
    }
    .showbox {
        left: 0 !important;
        transition: all 0.5s ease;
    }
        .showboxs {
        left: 100 !important;
        transition: all 0.5s ease;
    }
    .msg-head h3 {
        font-size: 14px;
    }
    .msg-head p {
        font-size: 12px;
    }
    .msg-head .flex-shrink-0 img {
        height: 30px;
    }
    .send-box button {
        width: 28%;
    }
    .send-box .form-control {
        width: 70%;
    }
    .chat-list h3 {
        font-size: 14px;
    }
    .chat-list p {
        font-size: 12px;
    }
    .msg-body ul li.sender p {
        font-size: 13px;
        padding: 8px;
        border-bottom-left-radius: 6px;
        border-top-right-radius: 6px;
        border-bottom-right-radius: 6px;
    }
    .msg-body ul li.repaly p {
        font-size: 13px;
        padding: 8px;
        border-top-left-radius: 6px;
        border-top-right-radius: 6px;
        border-bottom-left-radius: 6px;
    }
}


/* 8 feb 2024*/
.btnBg{
        background-color: white !important;
     border-color: white !important;
    box-shadow: 0 0px -1px rgba(50, 50, 93, 0.11) !important;
}


.tab-pane{
        opacity: 1 !important;
}
.d-flex{
    display:flex;
    /*border-bottom: 1px solid #00000029;*/
    height: 61px;
}

.m-t-6{
    margin-top: 6px;
}
.dflex{
    display:flex;
    gap:10px;
}
@media (min-width: 1200px){
.modal-lgg, .modal-xl {
    max-width: 1180px;
}
}
@media (max-width: 992px){
.modal-lgg, .modal-xl {
    max-width: 800px;
}
}
.modal-headerr {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 1rem 1rem;
    border-bottom: 1px solid rgba(120, 130, 140, 0.13);
    border-top-left-radius: 4px;
    border-top-right-radius: 4px;
}
.dd-flex{
    display:flex;
}
.modal-dialogg {
    position: relative;
    width: auto;
    margin: 0.5rem;
    pointer-events: none;
    margin: 1.75rem auto;
}

.modal-contentt {
    position: relative;
    display: flex;
    flex-direction: column;
    width: 100%;
    pointer-events: auto;
    background-color: #fff;
    background-clip: padding-box;
    border: 1px solid rgba(0, 0, 0, 0.2);
    border-radius: 4px;
    box-shadow: 0 0.25rem 0.5rem rgba(0, 0, 0, 0.2);
    outline: 0;
}
.flexx{
    display:flex;
}
</style>
	<?php include("includes/header.php");?>
	
	<?php include("includes/sidebar.php");?>

	

      <!--------------------------
        | Your Page Content Here |
        -------------------------->
		<div class = "col-md-12">
			<style>
			@media screen {
  #printSection {
      display: none;
  }
}

@media print {
  body * {
    visibility:hidden;
  }
  #printSection, #printSection * {
    visibility:visible;
  }
  #printSection {
    position:absolute;
    left:0;
    top:0;
  }
}
			</style>
			<!-- View All Countries Start-->
			<div class = "box">
				<div class = "box-header" >
					 <h3 class="box-title">View All Videos</h3>
				</div>
				                <div class="box-body">
            <div class="row mb-3" style="display: flex;place-content: center;gap: 23px; margin-top: 12px;">
                <div class="" style="margin-top: -27px;">
                    <div class="">
                    <label for="sort_by">Sort By:</label>
                    <select name="sort_by" id="sort_by" class="form-control">
                        <option>Select</option>
                        <option value="recent">Recent</option>
                        <option value="old">Old</option>
                    </select>
                    </div>
                </div>
                <div class="mt-3">
                    <button id="filterButton" class="btn btn-primary" style="padding: 4px 10px;">Submit</button>
                    <button id="refreshButton" class="btn btn-danger ms-2" style="padding: 4px 10px;">Refresh</button>
                </div>
            </div>
           
            <br/>
				<div class = "box-body table-responsive">
					<table id = "example" class = "table table-striped table-bordered table-responsive nowrap" style = "word-wrap: break-word; word-break: break-all; white-space: normal;">
						<thead>
							<tr>
								<th>Id</th>
								<th>Date</th>
								<th>Tutorial</th>
								<!--<th>Source</th>-->
								<!--<th>Link</th>-->
								<!--<th>Description</th>-->
								<th>Location</th>
								<th>Sub Category</th>
								<th>Added By</th>
								<th>Chat</th>
								<th>Status</th>
								<th>Change Status To</th>
								<th>Actions</th>
							
								
							</tr>
						</thead>
					
						
					</table>
				</div>
				</div><div class="modal fade" id="modal-default1">
			  <div class="modal-dialog modal-lg">
			  <div class="modal-dialog modal-lg">
				<div class="modal-content">
				  <div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					  <span aria-hidden="true">&times;</span></button>
					<h4 class="modal-title" align = "center">Video Details</h4>
				  </div>
				  
					<div class="modal-body">
						 
							<p id = "post">
								
							</p>
						  
					</div>
					<div class="modal-footer">
						<button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Close</button>
				  
					</div>
				 
				  
				</div>
				<!-- /.modal-content -->
			  </div>
			  <!-- /.modal-dialog -->
			
			</div>
			</div>
			
			<div class="modal fade" id="chat_model">
                    <div class="modal-dialogg modal-xl">
                        <div class="modal-contentt">
                    
                    
                    <div class="modal-headerr">
                      <h4 class="modal-title" ><b id='post_name'></b></h4>
                        <!--<button type="button" class="close" data-dismiss="modal" aria-label="Close">-->
                        <!--  <span aria-hidden="true">×</span>-->
                        <!--</button>-->
                        <div class="row flexx">
                            <div class="col-md-4">
                             <button type="button" class="btn btn-primary refresh-btn" data-postId="" data-categoryid=""><i style="font-size:20px" class="fa">&#xf021;</i></button>
                            </div>
                            <div class="col-md-8">
                               <button type="button" class=" btn btn-danger" data-dismiss="modal" aria-label="Close">Close</button>
                            </div>
                        </div>
                    </div>
                   <div class="modal-body" style="padding: 0px !important;">
                        <div id="chat">
                            <section class="message-area">
                              <div class="container">
                       <div class="row">
                           <section class="message-area">
                              <div class="container">
                                <div class="row">
                                  <div class="col-12">
                                    <div class="chat-area">
                                      <!-- chatlist -->
                                      <div class="chatlist">
                                        <div class="modal-dialog-scrollable">
                                          <div class="modal-contentt">
                                            <div class="chat-header">
                                              
                            
                                              <!--<ul class="nav nav-tabs" id="myTab" role="tablist">-->
                                              <!--  <li class="nav-item" role="presentation">-->
                                              <!--    <button class="nav-link active" id="Open-tab" data-bs-toggle="tab" data-bs-target="#Open" type="button" role="tab" aria-controls="Open" aria-selected="true"></button>-->
                                              <!--  </li>-->
                                              <!--</ul>-->
                                            </div>
                            
                                            <div class="modal-body" style='padding:0px !important'>
                                              <!-- chat-list -->
                                              <div class="chat-lists">
                                                <div class="tab-content" id="myTabContent">
                                                  <div class="tab-pane fade show active" id="Open" role="tabpanel" aria-labelledby="Open-tab">
                                                    <!-- chat-list -->
                                                    <div class="chat-list">
                                                        
                                                    </div>
                                                    <!-- chat-list -->
                                                  </div>
                                                  <div class="tab-pane fade" id="Closed" role="tabpanel" aria-labelledby="Closed-tab">
                            
                                                    <!-- chat-list -->
                                                    <div class="chat-list">
                                                     
                                                     
                                                     
                                                     
                                                     
                            
                                                    </div>
                                                    <!-- chat-list -->
                                                  </div>
                                                </div>
                            
                                              </div>
                                              <!-- chat-list -->
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                      <!-- chatlist -->
                            
                                      <!-- chatbox -->
                                      <div class="chatbox showbox">
                                        <div class="modal-dialog-scrollable">
                                          <div class="modal-contentt" style="border-left: 1px solid #00000021;">
                                            <div class="msg-head">
                                              <div class="row">
                                                <div class="col-8">
                                                  <div class="dd-flex align-items-center">
                                                    <span class="chat-icon"><img class="img-fluid" src="https://mehedihtml.com/chatbox/assets/img/arroleftt.svg" alt="image title"></span>
                                                    <div class="flex-shrink-0" id="user_imagep">

                                                    </div>
                                                    <div class="flex-grow-1 ms-3">
                                                         <h3 id="user_namep" style='font-family: system-ui;'></h3>
                                                         <p id="user_mobip" style='font-family: system-ui;'></p>
                                                      
                                                    </div>
                                                  </div>
                                                </div>
                                              </div>
                                            </div>
                            
                                            <div class="modal-body">
                                              <div class="msg-body">
                                                <ul id="demo">
                                                    <li>
                                                        <!--<p><img class="img-fluid" src="" id="im" alt="" width="400px" height="400px" style="margin-top: 100px;text-align: center;"  ></p>-->
                                                    </li>
                                                </ul>
                                                
                                              </div>
                                            </div>
                            
                            
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                    <!-- chatbox -->
                            
                                  </div>
                                </div>
                              </div>
                              </div>
                            </section>
                       </div>
                    </div>
                   
                </div>
            </div>
        </div>
			
			
		
   <?php include("includes/footer.php");?>
   <script>
$(document).ready(function() {
    var table = $('#example').DataTable({
        'bProcessing': true,
        'paging': true,
        'lengthChange': true,
        'searching': true,
        'ordering': true,
        'info': true,
        'autoWidth': false,
        'ajax': {
            'url': 'scripts/video_server_processing',
            'type': 'POST',
            'data': function(d) {
                d.sort_by = $('#sort_by').val();
                // console.log(d.sort_by);
            }
        },
        'lengthMenu': [ [25, 50, -1], [25, 50, "All"] ],
        'dom': 'lBfrtip',
        'buttons': [
            {
                extend: 'pdf',
                exportOptions: { columns: [0, 1, 2, 3, 4, 5] }
            },
            {
                extend: 'print',
                exportOptions: { columns: [0, 1, 2, 3, 4, 5] }
            },
            {
                extend: 'csv',
                exportOptions: { columns: [0, 1, 2, 3, 4, 5] }
            }
        ]
    });

    $('#filterButton').on('click', function() {
        table.ajax.reload();
    });

    $('#refreshButton').on('click', function() {
        $('#sort_by').val('Select');
        table.ajax.reload();
    });
});
</script>

<style>

 #example td {
      max-width: 100px;
	  overflow: hidden;
      white-space: normal !important; 
		word-wrap: break-word;  
     }
	 
	
/* Important part */
.modal-dialog{
    overflow-y: initial !important
}
.modal-body{
    height: 500px;
    overflow-y: auto;
}




</style>

<script>
	$(document).on("click", ".open-dialog", function () {
     var userId = $(this).data('id');
	 
	 $.ajax({
                url:'getUserDetailsById', 
                type:'POST',
                data:'user_id='+userId,
                success:function(html){
					
                    $('#user').html(html);
                    
                }
            });
	 
	 
     
    
    $('#modal-default1').modal('show');
});
</script>
<script>
document.getElementById("btnPrint").onclick = function () {
    printElement(document.getElementById("printThis"));
}

function printElement(elem) {
    var domClone = elem.cloneNode(true);
    
    var $printSection = document.getElementById("printSection");
    
    if (!$printSection) {
        var $printSection = document.createElement("div");
        $printSection.id = "printSection";
        document.body.appendChild($printSection);
    }
    
    $printSection.innerHTML = "";
    $printSection.appendChild(domClone);
    window.print();
}
</script>
<script>
	$(document).on("click", ".open-dialog", function () {
     var postId = $(this).data('id');
	 $.ajax({
                url:'getVideoDetailsById',
                type:'POST',
                data:'post_id='+postId,
                success:function(html){
					
                    $('#post').html(html);
                    
                }
            });
	 
	 
     
    
    $('#modal-default1').modal('show');
});
 
//event listener for chat 
$(document).on("click", ".chat", function () {

 var postId = $(this).data('post_id');
 var categoryId = $(this).data('category_id');
    //  console.log(postId);
    //  console.log(categoryId);
    fetchChatConversation(postId,categoryId);
    getUnReadCount(postId,categoryId);
})



//function to clear data
 function clearUserData() {
        $('#user_imagep').html('')
        $('#user_namep').text('')
        $('#user_mobip').text('')
        $('#user_name').text('');
        $('#post_name').text('Chat');
        $('#user_mobile').text('');
        $('.chattt').attr("id", "chat_id");
        $('#reply_message').text('');
        $('#receiver_id').val('');
        $('.refresh-btn').attr('data-postId', '');
                $('.refresh-btn').attr('data-categoryid', "");

        $('#demo').html('');
        var image_ur = 'https://urcareer.co.in/api/uploads/Nodata.png';
        var no_img =   'https://urcareer.co.in/api/uploads/Nodata.png';
        var noDataHtml = "<li><p style='background:#fff !important'><img  src='" + image_ur + "' alt='' width='297px' height='297px' style='margin-top:50px; margin-left: 170px'></p></li>";
        $('#user_namep').text('')
        $('#user_mobip').text('')
        $('#demo').html(noDataHtml);
        $('#Open').html('<img src="'+no_img+'" width="100px" height="100px" style="width: 151px;height: 151px;margin-left: 43px;">')
        $('#im').attr('src', image_ur);
    }
//function for formatting the time 
function formatRelativeTime(timestamp, isSender) {
    const now = new Date();
    const messageTime = new Date(timestamp);

    // Calculate time difference in seconds
    const timeDifference = Math.abs(now - messageTime) / 1000;
    const secondsDifference = Math.floor(timeDifference);

    // Calculate day difference
    const dayDifference = Math.floor(secondsDifference / (3600 * 24));

    // Define variable to hold formatted time
    let formattedTime = '';

    if (dayDifference === 0) {
        if (secondsDifference < 60) {
            // Less than a minute
            formattedTime = secondsDifference + ' seconds ago';
        } else if (secondsDifference < 3600) {
            // Less than an hour
            const minutes = Math.floor(secondsDifference / 60);
            formattedTime = minutes + ' minutes ago';}
            else if (secondsDifference < 86400) {
    // Less than a day (24 hours)
            const hours = Math.floor(secondsDifference / 3600);
            formattedTime = hours + ' hours ago';
        } else {
            // Display "Today at HH:MM AM/PM" if the message is from the sender
            if (isSender) {
                formattedTime = 'Today at ' + new Date(timestamp).toLocaleTimeString('en-US', {
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: true
                });
            } else {
                // If the message is from the receiver, simply display the date
                formattedTime = messageTime.toLocaleDateString('en-US');
            }
        }
    } else if (dayDifference === 1) {
        formattedTime = 'Yesterday';
    } else {
        formattedTime = dayDifference + ' days ago';
    }

    return formattedTime;
}

//function for image selection
function getImageUrl(image) {
    return image ? 'https://urcareer.co.in/api/uploads/user_images/' + image : 'https://urcareer.co.in/api/uploads/userIcon.png';
}
function getImageUrlresp(image) {
    return image ? 'https://urcareer.co.in/api/uploads/user_images/' + image : 'https://urcareer.co.in/api/uploads/userIcon.png';
}




function getUnReadCount(post_id,categoryId)
{
    var post_id = post_id;
    var category_id = categoryId;
      if(post_id != ""){
          $.ajax({
              url:'get_unread_count',
              type: 'POST',
              data: { post_id: post_id,category_id:category_id },
              dataType: "json",
              success: function (response) {
                console.log("'response='", response);
                var jsonArray = response.data; // Access the data directly
                unread_msgs=[];
                console.log(jsonArray.length)
                for (var i = 0; i < jsonArray.length; i++) {
                    var unReadCounts = jsonArray[i].un_read_count;
                    console.log(unReadCounts)
                    if(unReadCounts > 0){
                    unread_msgs.push(unReadCounts);
                  let senderId = jsonArray[i].first_sender_id;
                  console.log(senderId)
                //   let receiverId = item.receiver_id;
                  let unreadCount = unReadCounts;
                //   console.log(unreadCount)
                $('#un_readCount_' + senderId).data('senderId', senderId);
                    
                  $('#un_readCount_'+senderId).html("<span class='badge badge-light' style='color: white;position: absolute;right: 18px;top: 11px;background-color: #ff2308 !important;text-align: center;z-index: 9;border-radius: 50%;'>"+unreadCount+"</span>")
                    
                }}
              }
         
      })
}
}


//function for chat list in sidebar
function fetchChatConversation(postId,categoryId) {
    $.ajax({
        url: 'get_chat_conversation',
        type: 'POST',
        data: { post_id: postId,category_id:categoryId },
        dataType: "json", // Specify data type as JSON
        success: function (response) {
             console.log(response);
            if (response.status === 200) {
                // console.log('ifff');
                var jsonArray = response.data; // Access the data directly
                var firstJobTitle = jsonArray[0].job_title;
                
                $('#post_name').text(firstJobTitle);

                 $('#Open').empty();

                if (jsonArray.length > 0) {
                    
                    jsonArray.forEach(function (value) {
                        console.log(value.first_sender_id)
                        // console.log(value);
                        var unreadCountMessage = value.unread_count > 0 ? "(" + value.unread_count + " unread)" : "";
                        $('.refresh-btn').attr('data-postId', value.job_id);
                        $('.refresh-btn').attr('data-categoryId', value.category_id);

                        // Get the relative time message
                        var relativeTimeMessage = formatRelativeTime(value.datetime);
                        // console.log(relativeTimeMessage);
                        
                       var userHtml = "<div class='chat-list' style='border-bottom: 1px solid #ded7d7;'>" +
                                        "<a href='#' class='d-flex align-items-center chattt' id='" + value.chat_id + "'>" +
                                        "<div class='flex-shrink-0' id='user_image'>" +
                                        "<img src='" + getImageUrl(value.first_sender_image) + "' width='50px' height='50px' style='border-radius:50px'>" +
                                        "</div>" +
                                        "<div class='flex-grow-1 ms-3 ml-1'>" +
                                        
                                        "<h3>" + value.first_sender_name + "</h3>" +
                                        "<div style='margin-top:  60 px;'></div>" + // Add some margin between the phone number and the next element

                                        "<div class='d-flex justify-content-between'>" +
                                        "<p>" + value.first_sender_number + "</p>" +
                                        "<div style='margin-left: 40px;'></div>" + // Add some margin between the phone number and the next element
                                        "<p>" + relativeTimeMessage + "</p>" + "<br>" +
                                        "<span id='un_readCount_" + value.first_sender_id + "'></span>" +
                                        "</div>" +
                                        "<input type='hidden' id='receiver_id' value='" + value.receiver_id + "'>" +
                                        "<input type='hidden' id='sender_id' value='" + value.sender_id + "'>" +
                                        "<input type='hidden' id='chat_id' value='" + value.chat_id + "'>" +
                                        "</div>" +
                                        "</a>" +
                                        "</div>";

                          
                        $('#post_name').text(value.job_title);
                        var image_ur = 'https://tradex.market/admin/uploads/images/Nodata.png';
                        var noDataHtml = "<li><p style='background:#fff !important'><img  src='" + image_ur + "' alt='' width='297px' height='297px' style='margin-top:50px; margin-left: 25px'></p></li>";
                        $('#demo').html(noDataHtml);
                        $('#user_imagep').html('');
                        $('#user_namep').text('');
                        $('#user_mobip').text('');
                        $('#Open').append(userHtml);
                    });
                } else {
                                    // console.log('elseeone');

                    var image_url = 'https://tradex.market/admin/uploads/images/tradexlogo.png';
                    var noDataHtml = "<div class='user-details'><img src='" + image_url + "' alt='' width='50px' height='50px' style='border-radius:50px'></div>";
                    $('#Open').html(noDataHtml);
                }
            } else {
                // console.log('elsee');
                clearUserData();
            }
        },
        error: function (xhr, status, error) {
            alert(xhr.responseText);
        }
    });
}

// event listener for refresh
$(document).on("click", ".refresh-btn", function () {
    var postId = $('.refresh-btn').attr('data-postid');
    var categoryId = $('.refresh-btn').attr('data-categoryid');
    console.log(postId);
     console.log(categoryId);

    fetchChatConversation(postId,categoryId);
    getUnReadCount(postId,categoryId)
});

function formatDate(dateTimeString) {
    const date = new Date(dateTimeString);
    
    const day = String(date.getDate()).padStart(2, '0');
    const month = String(date.getMonth() + 1).padStart(2, '0'); // Months are zero-based
    const year = date.getFullYear();
    const hours = String(date.getHours()).padStart(2, '0');
    const minutes = String(date.getMinutes()).padStart(2, '0');
    
    const amOrPm = hours >= 12 ? 'PM' : 'AM';
    const formattedHours = hours % 12 || 12; // Convert 0 to 12
    const formattedTime = `${formattedHours}:${minutes} ${amOrPm}`;
    
    return `${day}/${month}/${year}, ${formattedTime}`;
}

$(document).on("click", ".chat-list a", function () {
    var chat_id = $(this).attr("id");
    // var chat_id = 125;
    // console.log(chat_id)
    

    if (chat_id != "") {
        $.ajax({
            url: 'get_chat_responses',
            type: 'POST',
            data: { chat_id: chat_id },
            dataType: "json",
            success: function (response) {
                console.log(response)
                var data = response.data;
                var html = '';

                if (response.status == 200) {
                    // Call the PHP function to mark messages as read
                   
                    // Display messages in the chat window
                    for (var i = 0; i < data.length; i++) {
                        var currentObject = data[i];
                                          //var receiver_id = $('#receiver_id').val();
                                        

                           var receiver_id = currentObject.first_receiver_id;
                                         console.log(receiver_id)


                        $('#user_namep').text(currentObject.first_sender_name)
                        $('#user_mobip').text(currentObject.first_sender_phone_number)
                        // console.log(currentObject.datetime)
                        // const d = new Date(currentObject.datetime);
                        // console.log(d)
                        // var formattedTime = d.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', hour12: true });
                            const formattedTime = formatDate(currentObject.datetime);
                        if (currentObject.first_sender_image != null) {
                            $('#user_imagep').html('<img src="' + getImageUrlresp(currentObject.first_sender_image) + '" width="50px" height="50px" style="border-radius:50px">')
                        } else {
                            $('#user_imagep').html('<img src="' + getImageUrlresp(currentObject.sender_image) + '" width="50px" height="50px" style="border-radius:50px">')
                        }

                        if (currentObject.first_sender_id != "") {
                            if (receiver_id == currentObject.sender_id) {
                               if(currentObject.sender){
                                  html += "<li class='repaly'>" + "<p>" + currentObject.sender + "</p> <img src='"+getImageUrlresp(currentObject.sender_image)+"' width='50px' height='50px' style='border-radius:50px'>" + "<span class='time'>" + formattedTime + "</span>" + "</li>";
                                }else{
                                     html += "<li class='attachment'>" + "<p><img src='https://urcareer.co.in/api/uploads/chat_images/"+currentObject.attachment+"' width='80px' height='80px' ></p> <img src='"+getImageUrlresp(currentObject.sender_image)+"' width='50px' height='50px' style='border-radius:50px'>" + "<span class='time'>" + formattedTime + "</span>" + "</li>";
                                }
                            } else {
if(currentObject.receiver){
                                  html += "<li class='sender'>" + "<p>" + currentObject.receiver + "</p> <img src='"+getImageUrlresp(currentObject.sender_image)+"' width='50px' height='50px' style='border-radius:50px;float:left'>" + "<span class='time'>" + formattedTime + "</span>" + "</li>";
                                }else{
                                    html += "<li class='attachment'>" + 
                                            "<img src='" + getImageUrlresp(currentObject.first_sender_image) + "' width='50px' height='50px' style='border-radius: 50px; float: left;'>" + 
                                            "<p style='float: left;'><img src='https://urcareer.co.in/api/uploads/chat_images/" + currentObject.attachment + "' width='80px' height='80px'></p>" + 
                                            "<span class='time' style='clear: both; display: block; text-align: left;'>" + formattedTime + "</span>" + 
                                            "</li>";                                }
                                // html += "<li class='sender'>" + "<p>" + currentObject.receiver + "</p> <img src='"+getImageUrlresp(currentObject.sender_image)+"' width='50px' height='50px' style='border-radius:50px;float:left'>" + "<span class='time'>" + formattedTime + "</span>" + "</li>";
                            }                            
                        } else {
                            $('#reply_message').text('');
                        }
                    }
                    $('#demo').html(html);
                } else {
                    var image_ur = 'https://tradex.market/admin/uploads/images/tradexlogo.png';
                    $('#demo').html("<li>" + "<p style='background:#fff !important'>" + '<img  src="' + image_ur + '" alt="" width="276px" height="158px" style="margin-top:100px;margin-left: 25px" >' + "</p>" + "</li>");
                }
            },
            error: function (xhr, status, error) {
                alert('error');
            }
        });
    }
});
$(".chat-icon").click(function () {
    $(".chatbox").removeClass('showbox');
});
</script>




