<div class="answers">
	<?php echo $this->Form->create('Answer'); ?>
	<legend><?php echo __('Compromiso Ministerial de Género Transversales.'); ?></legend><br>
	<label><?php echo __('Compromiso:'); ?></label><br>
	<?php echo $commitment['Commitment']['name']; ?><br><br>
	<?php $count = 0; ?>
	<?php for ($year = $periodStart; $year <= $periodEnd; $year++) : ?>
		<?php $id = 'collapseCard'.$year; ?>
		<a href="<?php echo '#'.$id; ?>" class="d-block card-header py-3 collapsed" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="collapseCardExample">
		<h4 class="m-0 font-weight-bold text-primary"><?php echo __('Periodo ').$year; ?></h4></a>
		<div class="collapse " id="<?php echo $id; ?>">
			<?php foreach ($questions as $question) :  $cadena="";?>
				<table class="table table-bordered" cellspacing="0">
					<tr>
						<td style="width:30%"><b><label><?php echo h($question['Question']['name']); ?></label></b></td>
						<td>
							<?php
							$id = $this->requestAction('/answers/get_value/' . $question['Question']['id'] . '/' . $commitmentId . '/' . $year . '/' . $ministryId . '/id');
							$value = $this->requestAction('/answers/get_value/' . $question['Question']['id'] . '/' . $commitmentId . '/' . $year . '/' . $ministryId . '/name');

							echo $this->Form->hidden($count . '.id', array('value' => $id));
							echo $this->Form->hidden($count . '.commitment_id', array('value' => $commitmentId));
							echo $this->Form->hidden($count . '.question_id', array('value' => $question['Question']['id']));
							echo $this->Form->hidden($count . '.ministry_id', array('value' => $ministryId));
							echo $this->Form->hidden($count . '.period', array('value' => $year));


								if ($question['Question']['QuestionType']['name'] == 'option') :
									$data = explode("/", $question['Question']['QuestionType']['options']);

									foreach ($data as $name) :
										$options[$name] = $name;
									endforeach;
									$cadena =str_replace(' ', '', $question['Question']['name']);
									echo $this->Form->input($count . '.name', array('label' => false, 'options' => $options, 'empty' => __('Seleccione una opción ...'), 'default' => $value, 'class' => 'form-control '.$cadena.''));
								else :
									if($question['Question']['QuestionType']['name']=='int'):
										$cadena =str_replace(' ', '', $question['Question']['name']);
										echo $this->Form->input($count . '.name', array('label' => false, 'type' => $question['Question']['QuestionType']['name']  ,'value' => $value, 'class' => 'form-control '.$cadena.'1'));
									else:
									$cadena =str_replace(' ', '', $question['Question']['name']);
									echo $this->Form->input($count . '.name', array('label' => false, 'type' => $question['Question']['QuestionType']['name'],'maxlength'=> $question['Question']['QuestionType']['limit'] ,'value' => $value, 'class' => 'form-control '.$question['Question']['QuestionType']['name'].' '.$cadena.'1'.$count));
									?><div class="l<?php echo $cadena.$count ?>">Caracteres restantes: 100</div>
								<?php endif;endif;


							$count++;
							?>
						</td>
					</tr>
				</table>
			<?php endforeach; ?>
		</div>
	<?php endfor; ?>
	<?php echo $this->Form->end(__('Guardar')); ?>
	<?php 
		if ($this->Session->read('Auth.User.Group.id') == 8) :
			echo $this->Html->link(__('Volver'), array('controller' => 'commitments', 'action' => 'index_transversal_edit', $ministryId), array('class' => 'btn btn-warning'));
		else :
			echo $this->Html->link(__('Volver'), array('controller' => 'commitments', 'action' => 'index_sectoral'), array('class' => 'btn btn-warning'));
		endif;
	?>
</div>
<script>
$(document).ready(function() {
	var maxLength = $('.MetaAnual10').attr('maxlength');
			var longitud = $('.MetaAnual10').val().length;
			var caracteresRestantes = maxLength - longitud;
			$('.lMetaAnual0').text('Caracteres restantes: ' + caracteresRestantes);
			$('.MetaAnual10').on('input', function () {
                var longitud = $(this).val().length;
				var caracteresRestantes = maxLength - longitud;
                $('.lMetaAnual0').text('Caracteres restantes: ' + caracteresRestantes);
            });


			var maxLength2 = $('.DescripciónCualitativa11').attr('maxlength');
			var longitud2 = $('.DescripciónCualitativa11').val().length;
			var caracteresRestantes2 = maxLength2 - longitud2;
			$('.lDescripciónCualitativa1').text('Caracteres restantes: ' + caracteresRestantes2);
			$('.DescripciónCualitativa11').on('input', function () {
                var longitud2 = $(this).val().length;
				var caracteresRestantes2 = maxLength2 - longitud2;
                $('.lDescripciónCualitativa1').text('Caracteres restantes: ' + caracteresRestantes2);
            });


			var maxLength3 = $('.IndicadordeResultado12').attr('maxlength');
			var longitud3 = $('.IndicadordeResultado12').val().length;
			var caracteresRestantes3 = maxLength3 - longitud3;
			$('.lIndicadordeResultado2').text('Caracteres restantes: ' + caracteresRestantes3);
			$('.IndicadordeResultado12').on('input', function () {
                var longitud3 = $(this).val().length;
				var caracteresRestantes3 = maxLength3 - longitud3;
                $('.lIndicadordeResultado2').text('Caracteres restantes: ' + caracteresRestantes3);
            });


			var maxLength4 = $('.Observacionescualitativas110').attr('maxlength');
			var longitud4 = $('.Observacionescualitativas110').val().length;
			var caracteresRestantes4 = maxLength4 - longitud4;
			$('.lObservacionescualitativas10').text('Caracteres restantes: ' + caracteresRestantes4);
			$('.Observacionescualitativas110').on('input', function () {
                var longitud4 = $(this).val().length;
				var caracteresRestantes4 = maxLength4 - longitud4;
                $('.lObservacionescualitativas10').text('Caracteres restantes: ' + caracteresRestantes4);
            });


		var maxLength5 = $('.MetaAnual111').attr('maxlength');
			var longitud5 = $('.MetaAnual111').val().length;
			var caracteresRestantes5 = maxLength5 - longitud5;
			$('.lMetaAnual11').text('Caracteres restantes: ' + caracteresRestantes5);
			$('.MetaAnual111').on('input', function () {
                var longitud5 = $(this).val().length;
				var caracteresRestantes5 = maxLength5 - longitud5;
                $('.lMetaAnual11').text('Caracteres restantes: ' + caracteresRestantes5);
            });


			var maxLength6 = $('.DescripciónCualitativa112').attr('maxlength');
			var longitud6 = $('.DescripciónCualitativa112').val().length;
			var caracteresRestantes6 = maxLength6 - longitud6;
			$('.lDescripciónCualitativa12').text('Caracteres restantes: ' + caracteresRestantes6);
			$('.DescripciónCualitativa112').on('input', function () {
                var longitud6 = $(this).val().length;
				var caracteresRestantes6 = maxLength6 - longitud6;
                $('.lDescripciónCualitativa12').text('Caracteres restantes: ' + caracteresRestantes6);
            });


			var maxLength7 = $('.IndicadordeResultado113').attr('maxlength');
			var longitud7 = $('.IndicadordeResultado113').val().length;
			var caracteresRestantes7 = maxLength7 - longitud7;
			$('.lIndicadordeResultado13').text('Caracteres restantes: ' + caracteresRestantes7);
			$('.IndicadordeResultado113').on('input', function () {
                var longitud7 = $(this).val().length;
				var caracteresRestantes7 = maxLength7 - longitud7;
                $('.lIndicadordeResultado13').text('Caracteres restantes: ' + caracteresRestantes7);
            });


			var maxLength8 = $('.Observacionescualitativas121').attr('maxlength');
			var longitud8= $('.Observacionescualitativas121').val().length;
			var caracteresRestantes8 = maxLength8 - longitud8;
			$('.lObservacionescualitativas21').text('Caracteres restantes: ' + caracteresRestantes8);
			$('.Observacionescualitativas121').on('input', function () {
                var longitud8 = $(this).val().length;
				var caracteresRestantes8 = maxLength8 - longitud8;
                $('.lObservacionescualitativas21').text('Caracteres restantes: ' + caracteresRestantes8);
            });


		var maxLength9 = $('.MetaAnual122').attr('maxlength');
			var longitud9 = $('.MetaAnual122').val().length;
			var caracteresRestantes9 = maxLength9 - longitud9;
			$('.lMetaAnual22').text('Caracteres restantes: ' + caracteresRestantes9);
			$('.MetaAnual122').on('input', function () {
                var longitud9 = $(this).val().length;
				var caracteresRestantes9 = maxLength9 - longitud9;
                $('.lMetaAnual22').text('Caracteres restantes: ' + caracteresRestantes9);
            });


			var maxLength10 = $('.DescripciónCualitativa123').attr('maxlength');
			var longitud10 = $('.DescripciónCualitativa123').val().length;
			var caracteresRestantes10 = maxLength10 - longitud10;
			$('.lDescripciónCualitativa23').text('Caracteres restantes: ' + caracteresRestantes10);
			$('.DescripciónCualitativa123').on('input', function () {
                var longitud10 = $(this).val().length;
				var caracteresRestantes10 = maxLength10 - longitud10;
                $('.lDescripciónCualitativa23').text('Caracteres restantes: ' + caracteresRestantes10);
            });


			var maxLength11 = $('.IndicadordeResultado124').attr('maxlength');
			var longitud11 = $('.IndicadordeResultado124').val().length;
			var caracteresRestantes11 = maxLength11 - longitud11;
			$('.lIndicadordeResultado24').text('Caracteres restantes: ' + caracteresRestantes11);
			$('.IndicadordeResultado124').on('input', function () {
                var longitud11 = $(this).val().length;
				var caracteresRestantes11 = maxLength11 - longitud11;
                $('.lIndicadordeResultado24').text('Caracteres restantes: ' + caracteresRestantes11);
            });


			var maxLength12 = $('.Observacionescualitativas132').attr('maxlength');
			var longitud12 = $('.Observacionescualitativas132').val().length;
			var caracteresRestantes12 = maxLength12 - longitud12;
			$('.lObservacionescualitativas32').text('Caracteres restantes: ' + caracteresRestantes12);
			$('.Observacionescualitativas132').on('input', function () {
                var longitud12 = $(this).val().length;
				var caracteresRestantes12 = maxLength12 - longitud12;
                $('.lObservacionescualitativas32').text('Caracteres restantes: ' + caracteresRestantes12);
            });

		





	$('.NúmerodepersonasimpactadasdirectamentedelaDiversidadyDisidenciassexogenérica1').attr('disabled','disabled');
	$('.NúmerodepersonasimpactadasindirectamentedelaDiversidadyDisidenciassexogenérica1').attr('disabled','disabled');

		$('.submit input').addClass('btn btn-primary');

		$( ".NúmerodepersonasimpactadasdirectamentedelaDiversidadyDisidenciassexogenérica" ).on( "change", function() {
			var valor= $(this).val();
			if(valor== "Aplica"){
				$('.NúmerodepersonasimpactadasdirectamentedelaDiversidadyDisidenciassexogenérica1').removeAttr('disabled','disabled');
			}else{
				$('.NúmerodepersonasimpactadasdirectamentedelaDiversidadyDisidenciassexogenérica1').attr('disabled','disabled');
			}
			} );

			$( ".NúmerodepersonasimpactadasindirectamentedelaDiversidadyDisidenciassexogenérica" ).on( "change", function() {
			var valor= $(this).val();
			if(valor== "Aplica"){
				$('.NúmerodepersonasimpactadasindirectamentedelaDiversidadyDisidenciassexogenérica1').removeAttr('disabled','disabled');
			}else{
				$('.NúmerodepersonasimpactadasindirectamentedelaDiversidadyDisidenciassexogenérica1').attr('disabled','disabled');
			}
			} );

    });
</script>