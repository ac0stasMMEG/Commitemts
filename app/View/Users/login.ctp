<?php
	echo $this->Form->create('User', array(
		'url' => array(
			'controller' => 'users',
			'action' => 'login'
		)
	));
	$this->layout = false;
	echo $this->Html->css('sb-admin-2.min');

?>
<div class="container">

<!-- Outer Row -->
<div class="row justify-content-center">

	<div class="col-xl-5 col-lg-12 col-md-9">

		<div class="card o-hidden border-0 shadow-lg my-5">
			<div class="card-body p-0">
				<!-- Nested Row within Card Body -->
						<div class="p-5">
							<div class="text-center">
								<h1 class="h4 text-gray-900 mb-4">Login</h1>
							</div>
							<form class="user">
								<div class="form-group">
									<?php echo $this->Form->input('User.username' ,array('class'=>'form-control form-control-user')); ?>
								</div>
								<div class="form-group">
								<?php echo $this->Form->input('User.password' ,array('class'=>'form-control form-control-user')); ?>
								</div>
								<div class="form-group">
                        			<?php $this->Captcha->render(array('type' => 'image')); ?><br><br>
                   			 	</div>
								<?php echo $this->Form->end('Login'); ?>
							</form>
							
							<hr>
						</div>
			</div>
		</div>

	</div>

</div>

</div>
<?php echo $this->Html->script('jquery.min.js');
				echo $this->Html->script('jquery.js');
				echo $this->Html->script('bootstrap.bundle.min.js'); ?>
<script>
	$(document).ready(function() {
		$('.submit input').addClass('btn btn-primary');
		jQuery('.creload').on('click', function() {
        location.reload();
    });
    });
    
</script>