	</section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <!-- Main Footer -->

<footer class="main-footer text-center">
    <!-- To the right -->
    
    <!-- Default to the left -->
    <strong>Copyright &copy; <?php echo date('Y');?> <a href="https://www.versatilemobitech.com/" target="_blank">Versatile IT Solutions</a>.</strong> All Rights Reserved.
  </footer>

  
  
</div>
<!-- ./wrapper -->

<!-- REQUIRED JS SCRIPTS -->

<!-- jQuery 3 -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="<?php echo base_url;?>support/plugins/chart.min.js"></script>
<script src="<?php echo base_url;?>support/bower_components/jquery/dist/jquery.min.js"></script>
<!-- Bootstrap 3.3.7 -->
<script src="<?php echo base_url;?>support/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<script src="<?php echo base_url;?>support/bower_components/jquery-slimscroll/jquery.slimscroll.min.js"></script>
<!-- AdminLTE App -->

<script src="<?php echo base_url;?>support/dist/js/adminlte.min.js"></script>

<script src = "<?php echo base_url;?>support/dist/js/flash.min.js"></script>
<script src="<?php echo base_url;?>support/bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url;?>support/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
<script src="<?php echo base_url;?>support/bower_components/datatables.net-buttons/js/dataTables.buttons.min.js"></script>

<!--<script src="<?php //echo base_url;?>support/bower_components/datatables.net-buttons/js/buttons.print.min.js"></script>
<script src="<?php echo base_url;?>support/bower_components/datatables.net-buttons/js/jszip/jszip.min.js"></script>
<script src="<?php echo base_url;?>support/bower_components/datatables.net-buttons/js/pdfmake/pdfmake.min.js"></script>
<script src="<?php echo base_url;?>support/bower_components/datatables.net-buttons/js/pdfmake/vfs_fonts.js"></script>-->
<script src="<?php echo base_url;?>support/bower_components/datatables.net-buttons/js/buttons.html5.min.js"></script>
<script src="<?php echo base_url;?>support/bower_components/datatables.net-buttons/js/buttons.print.min.js"></script>
<script src="<?php echo base_url;?>support/bower_components/datatables.net-buttons/js/buttons.colVis.min.js"></script>

<script src = "https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src = "https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote.min.css" rel="stylesheet"><!-- SweetAlert -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
  
  $('#<?php echo $cur_tab;?>').addClass('active');
</script>
<script>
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
		if(isset($_SESSION['success']))
		{
	?>
			iziToast.success({timeout: 5000, title: 'Success!', message: '<?php echo $success;?>'});
	<?php
		unset($_SESSION['success']);
		}
	?>
	
	<?php 
		if(isset($_SESSION['failure']))
		{
	?>
			iziToast.error({title: 'Error', message: '<?php echo $failure;?>'});
	<?php
		unset($_SESSION['failure']);
		}
	?>
	
	<?php 
		if(isset($_SESSION['message']))
		{
	?>
			iziToast.error({title: 'Error', message: '<?php echo $message;?>'});
	<?php
		unset($_SESSION['failure']);
		}
	?>
	
</script>
</body>
</html>