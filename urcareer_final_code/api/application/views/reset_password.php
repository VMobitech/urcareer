<link href="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
<script src="https://code.jquery.com/jquery-3.5.1.min.js" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
<script src="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/js/bootstrap.min.js"></script>
<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
<!------ Include the above in your HEAD tag ---------->

<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
<style>
    .form-gap {
        padding-top: 70px;
    }
    .btn{
        background-color:#fb4248;
        border-color:#fb4248;
        color:#fff;
    }
    .btn:hover, .btn:focus, .btn.focus {
        color: #fff;
        text-decoration: none;
    }

    .info-msg,
    .success-msg,
    .warning-msg,
    .error-msg {
      margin: 10px 0;
      padding: 10px;
      border-radius: 3px 3px 3px 3px;
    }
    .info-msg {
      color: #059;
      background-color: #BEF;
    }
    .success-msg {
      color: #270;
      background-color: #DFF2BF;
    }
    .warning-msg {
      color: #9F6000;
      background-color: #FEEFB3;
    }
    .error-msg {
      color: #D8000C;
      background-color: #FFBABA;
    }
</style>
<div class="form-gap"></div>
<div class="container">
	<div class="row">
		<div class="col-md-5 col-md-offset-3">
            <div class="panel panel-default">
              <div class="panel-body">
                <?php 
                if($status == 1)
                {?>
                <div class="text-center">
                  <h3><i class="fa fa-lock fa-4x"></i></h3>
                  <h2 class="text-center">Reset Password</h2>
                  <div class="panel-body">
                    <form id="register-form" role="form" autocomplete="off" class="form" method="post" action="<?php echo SITE_URL;?>post_reset_password">
                        <input type="hidden" class="hide" name="resident_id" value="<?php echo @$this->uri->segment(2); ?>"> 
                        <div class="form-group">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-lock color-blue"></i></span>
                                <!--<input id="txtPassword" name="password" placeholder="Enter New Password" class="form-control" type="password" required>-->
                                <input id="password" name="password" placeholder="Enter New Password" class="form-control" title="Password must contain at least 8 characters, including UPPER/lowercase, numbers and Special Charater" type="password" required pattern="^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{8,}$">
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="input-group">
                                <span class="input-group-addon"><i class="fa fa-lock color-blue"></i></span>
                                <!--<input id="txtConfirmPassword" name="cnf_password" placeholder="Re-Enter New Password" class="form-control" type="password" required>-->
                                <input id="confirm_password" name="cnf_password" placeholder="Re-Enter New Password" class="form-control" type="password" required pattern="^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{8,}$">
                            </div>
                        </div>
                        <div class="form-group">
                            <input name="recover-submit" onclick="return Validate()" class="btn btn-lg btn-block" value="Submit" type="submit">
                        </div>
                    </form>
                  </div>
                </div>
                <?php 
                }
                else
                {?>
                    <div class="warning-msg">
                      <i class="fa fa-warning"></i>
                      Reset password link has been expired. Please try again.
                    </div>
                <?php
                }
                ?>
              </div>
            </div>
        </div>
	</div>
</div>
<script>
   function Validate()
   {
       if($('#password').val()!=$('#confirm_password').val())
       {
           alert('Password and Confirm passwords are not matched');
           return false;
       }
   }
</script>