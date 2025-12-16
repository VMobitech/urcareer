<?php
	session_start();
if(isset($_SESSION['message']))
{
	$message = $_SESSION['message'];	
}

?>
<!DOCTYPE html>
<html>
<head>
    
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>AdminPanel | Log in</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.7 -->
  <link rel="stylesheet" href="support/bower_components/bootstrap/dist/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="support/bower_components/font-awesome/css/font-awesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="support/bower_components/Ionicons/css/ionicons.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="support/dist/css/AdminLTE.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="support/plugins/iCheck/square/blue.css">
  <link rel="stylesheet" href="support/dist/css/flash.min.css">

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->

<link rel="icon" type="image/png" href="https://versatilemobitech.mobi/urcareer/admin/support/dist/img/fav-icon.png" />

  <!-- Google Font -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
</head>
<style>
body {
  background-image: url('support/dist/img/urcareerLogo.jpg');
 }
</style>
<body class="hold-transition login-page">
    
<div class="bottom" style="margin-top: 250px; padding-left: 100px;">
<div class="row">
    <div class=col-lg-2>
        
<div class="login-box">
  <div class="login-logo">
    <a href="index.php"><b>Admin</b>Panel</a>
  </div>
  <!-- /.login-logo -->
  <div class="login-box-body">
    <p class="login-box-msg">Sign in to start your session</p>
	<?php


		

	?>
    <form  method="post">
      <div class="form-group has-feedback">
        <input type="email" id="emaEmail" name="emaEmail1" class="form-control" placeholder="Enter Email Id" required autofocus>
        <span class="glyphicon glyphicon-user form-control-feedback"></span>
      </div>
      <div class="form-group has-feedback" >
        <div id="show_hide_password" style="display: flex;">
            <input type="password" id="pasPassword" name="pasPassword1" class="form-control" placeholder="Password"  required>
            
            <a href="javascript:;">
                <div class="form-group-prepend" >
                <div class="form-group-text" style="width: 36px;border: 1px solid;float: inline-end;"><span class="glyphicon glyphicon-eye-close form-control-feedback" style='position:inherit ; right:10px; top:15px'></span>
            </a>
                </div>
            </div>
        </div>
      </div>
      <div class="form-group">
        <div class="checkbox">
          <label>
            <input type="checkbox" id="rememberMe" name="rememberMe"> Remember Me
          </label>
        </div>
      </div>
      <div class="row">
        <div class="col-xs-8">
          <a href="#" data-toggle="modal" data-target="#modal-default">I forgot my password</a><br>
        </div>
        <!-- /.col -->
        <div class="col-xs-4">
          <button type="submit" id="login" class="btn btn-primary btn-block btn-flat">Sign In</button>
        </div>
        <!-- /.col -->
      </div>
    </form>

  </div>
  <!-- /.login-box-body -->
</div>

</div>
</div>
</div>

<!-- /.login-box -->




<!--<button type = "button" class = "btn btn-primary" data-toggle="modal" data-target="#modal-default" >Forgot password</button><br/><br/>-->
			<div class="modal fade" id="modal-default">
			  <div class="modal-dialog">
				<div class="modal-content">
				  <div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					  <span aria-hidden="true">&times;</span></button>
					<h4 class="modal-title">Enter Email Id</h4>
				  </div>
				  <div class="modal-body">
					<p>
						<form method = "post" action = "forgotpassword">
						
							<div class = "form-group">
								<label>Email Id</label>
								<input type = "text" id = "email_id" name = "email_id" class = "form-control" required />
							</div>
							<div class="modal-footer">
								<button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
								<input type="submit" class="btn btn-primary" value = "Submit"/>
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


<!-- jQuery 3 -->
<script src="support/bower_components/jquery/dist/jquery.min.js"></script>
<!-- Bootstrap 3.3.7 -->
<script src="support/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<!-- iCheck -->
<script src="support/plugins/iCheck/icheck.min.js"></script>
<script src = "support/dist/js/flash.min.js"></script>
<script>
 $(document).ready(function () {
     
      // Check if there are stored credentials
    var storedEmail = localStorage.getItem('rememberedEmail');
    var storedPassword = localStorage.getItem('rememberedPassword');
    
    if (storedEmail && storedPassword) {
        $('#emaEmail').val(storedEmail);
        $('#pasPassword').val(storedPassword);
        $('#rememberMe').prop('checked', true);
    }

    $(document).on('click', '#login', function(e){
        e.preventDefault();
        
        var email = $('#emaEmail').val();
        var password = $('#pasPassword').val();
        var remember = $('#rememberMe').is(':checked');

        if(email==""){
            alert('Email feild is required')
            // $('#error').html('<div class="alert alert-danger text-bg-danger border-0 fade show" role="alert"><button type="button" class="btn-close btn-close-white" data-dismiss="alert" aria-label="Close" style="border: none;background: none;color: #fff;font-weight: 800;float: inline-end;font-size: 19px;">×</button><strong>Error - </strong>Email field is required !</div>')
        } else if(password == ""){
            alert('Password feild is required')
            // $('#error').html('<div class="alert alert-danger alert-dismissible text-bg-danger border-0 fade show" role="alert"><button type="button" class="btn-close btn-close-white" data-dismiss="alert" aria-label="Close">×</button><strong>Error - </strong> Password field is required! </div>')
        } else {
            // Store credentials if "Remember Me" is checked
            if (remember) {
                localStorage.setItem('rememberedEmail', email);
                localStorage.setItem('rememberedPassword', password);
            } else {
                localStorage.removeItem('rememberedEmail');
                localStorage.removeItem('rememberedPassword');
            }

            $.ajax({
                type: 'POST',
                url: "validateLogin",
                data: {email:email, password:password, remember:remember},
                dataType:"json",
                success: function(data)
                {
                    if(data.status==200)
                    {
                        location.href="home.php";
                    } else {
                        alert(data.message)
                        // $('#error').html('<div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2"><div class="d-flex align-items-center"><div class="font-35 text-white"><i class="bx bxs-message-square-x"></i></div><div class="ms-3"><h6 class="mb-0 text-white">'+data.message+'</h6></div></div><button type="button" class="btn-close" data-dismiss="alert" aria-label="Close" >×</button></div>')
                    }
                }
            });
        }
    });
     
     
	$("#show_hide_password a").on('click', function (event) {
		event.preventDefault();
		
		if ($('#show_hide_password input').attr("type") == "text") 
		{
			$('#show_hide_password input').attr('type', 'password');
			$('#show_hide_password span').removeClass("glyphicon glyphicon-eye-open");
			$('#show_hide_password span').addClass("glyphicon glyphicon-eye-close");
		} 
		else if ($('#show_hide_password input').attr("type") == "password") 
		{
			$('#show_hide_password input').attr('type', 'text');
			$('#show_hide_password span').removeClass("glyphicon glyphicon-eye-close");
			$('#show_hide_password span').addClass("glyphicon glyphicon-eye-open");
		}
	});
 })



	iziToast.settings({
      timeout: 3000, // default timeout
      resetOnHover: true,
      // icon: '', // icon class
      transitionIn: 'flipInX',
      transitionOut: 'flipOutX',
      position: 'topRight', // bottomRight, bottomLeft, topRight, topLeft, topCenter, bottomCenter, center
      onOpen: function () {
        console.log('callback abriu!');
      },
      onClose: function () {
        console.log("callback fechou!");
      }
    });

	<?php 
		if(isset($_SESSION['message']))
		{
	?>
			iziToast.error({title: 'Error', message: '<?php echo $message;?>'});
	<?php
		unset($_SESSION['message']);
		}
	?>
	
</script>
</body>
</html>
