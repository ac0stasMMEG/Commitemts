<style>

	#password_rules p {
        /*font-size: 12px;
        font-weight: normal;*/
        color: red;
    }
    #password_rules p.complete {
        color: #5DB406;
    }
    span.togglePassword {
        color: gray;
        font-size: 12px;
        cursor: pointer;
    }

</style>
<div class="row">
	<div class="col-xs-6 col-xs-offset-3">
		<div class="box box-primary">
			<div class="box-header">
				<h3 class="box-title"><?php echo __('Cambiar Clave'); ?></h3>
			</div>
			<div class="box-body table-responsive">

				<?php echo $this->Form->create('User', array('role' => 'form')); ?>

				<fieldset>
					<div class="form-group">
						<?php
							echo $this->Form->input('id', array('class' => 'form-control', 'value' => $userId));
							echo $this->Form->hidden('first', array('class' => 'form-control', 'value' => 0));
							echo $this->Form->input('password', array('class' => 'form-control validate password', 'label' => __('Nueva Contraseña'))); 
						?>
						<span class="togglePassword"><?php echo __('Mostar Contraseña'); ?></span>
					</div><!-- .form-group -->
					<div class="form-group">
						<?php echo $this->Form->input('Data.password', array('class' => 'form-control validate passwordConfirm', 'label' => __('Repetir Contraseña'))); ?>
					</div><!-- .form-group -->

					<div id="password_rules">
						<h4><?php echo __('Las contraseñas deben cumplir estos requisitos: '); ?></h4><br>
						<p class="password_length"><?php echo __('Al menos 8 carácteres.')?></p>
						<p class="password_uppercase"><?php echo __('Al menos 1 letra mayúscula.'); ?></p>
						<p class="password_number"><?php echo __('Al menos un número.'); ?></p>
						<p class="password_match"><?php echo __('La nueva contraseña y repetir contraseña deben coincidir.'); ?></p>
					</div>
					<br>
					<?php echo $this->Form->submit('Actualizar Información', array('class' => 'btn btn-large btn-primary send', 'style' => 'pointer-events: none;')); ?>

				</fieldset>

				<?php echo $this->Form->end(); ?>

			</div><!-- /.form -->

		</div><!-- /#page-content .col-sm-9 -->

	</div><!-- /#page-container .row-fluid -->
</div>

<script>
	$(document).ready(function() {
		var validateInput = $('input.validate');
		
		function validateInputs() {
			var password = $('#UserPassword').val(),
				conf = $('#DataPassword').val(),
				all_pass = true;
				
			var uppercase = password.match(/[A-Z]/),
				number = password.match(/[0-9]/);

			if (password.length < 8) {
				$('.password_length').removeClass('complete');
				all_pass = false;
			} else $('.password_length').addClass('complete');

			if (uppercase) $('.password_uppercase').addClass('complete');
			else {
				$('.password_uppercase').removeClass('complete');
				all_pass = false;
			}
			
			if (number) $('.password_number').addClass('complete');
			else {
				$('.password_number').removeClass('complete');
				all_pass = false
			}


			if (password == conf && password != ''){
				$('.send').css('pointer-events', 'auto');
				$('.password_match').addClass('complete');
			}else {
				$('.password_match').removeClass('complete')
				all_pass = false;
			}
		}
		validateInput.each(validateInputs).on('keyup', validateInputs);
		
		function showPassword() {
			if(validateInput.attr('type') === 'password') {
				validateInput.attr('type', 'text');
			}
			else if(validateInput.attr('type') === 'text') {
				console.log('else');
				validateInput.attr('type', 'password');
			}
		}
		$('.togglePassword').on('click', showPassword);
	});
</script>