<h3>
	<?php
	echo __('Reporte Final Compromisos ');
	echo ($type == 1) ? $commitment['Category']['name'].' ' : __('Sectoriales (').$commitment['Category']['name'].') ';
	echo $period;
	?>
</h3><br>
<table class="table table-bordered" width="100%" cellspacing="0">
	<tr>
		<td style="width:30%"><?php echo __('Compromiso'); ?></td>
		<td><?php echo $commitment['Commitment']['name']; ?></td>
	</tr>
	<tr>
		<td colspan="2">
			<?php

			$yearStart = $periods['Period']['start'];
			$yearEnd = $periods['Period']['end'];

			for ($i = $yearStart; $i < $yearEnd; $i++) :
				$id = 'collapseCard_' . $i;
			?>
				<a href="<?php echo '#' . $id; ?>" class="d-block card-header py-3 collapsed" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="collapseCardExample">
					<h6 class="m-0 font-weight-bold text-primary"><?php echo __('Periodo ').$i; ?></h6>
				</a>
				<div class="collapse " id="<?php echo $id; ?>">
					<div class="card-body">
						<table class="table table-bordered" width="100%" cellspacing="0">
							<tr>
								<td><?php echo __('Primer Semestre'); ?></td>
								<td>
								<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="<?php echo '#div1_'.$i; ?>"><?php echo __('Ver Reportes'); ?></button>

									<div class="modal fade" id="<?php echo 'div1_'.$i; ?>" tabindex="-1" aria-hidden="true">
										<div class="modal-dialog modal-xl" role="document">
											<div class="modal-content">
												<div class="modal-header">
													<h5 class="modal-title"><?php echo __('Periodo ') . $i; ?></h5>
													<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
													</button>
												</div>
												<div class="modal-body">
													<?php
														echo $this->requestAction('/answers/report_transversal_view_html/'.$commitmentId.'/'.$i.'/1/'.$ministryId);
													?>
												</div>
												<div class="modal-footer">
												</div>
											</div>
										</div>
									</div>

								</td>
							</tr>
							<tr>
								<td><?php echo __('Segundo Semestre'); ?></td>
								<td>

									<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="<?php echo '#div2_'.$i; ?>"><?php echo __('Ver Reportes'); ?></button>

									<div class="modal fade" id="<?php echo 'div2_'.$i; ?>" tabindex="-1" aria-hidden="true">
										<div class="modal-dialog modal-xl" role="document">
											<div class="modal-content">
												<div class="modal-header">
													<h5 class="modal-title"><?php echo __('Periodo ') . $i; ?></h5>
													<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
													</button>
												</div>
												<div class="modal-body">
													<?php
														echo $this->requestAction('/answers/report_transversal_view_html/'.$commitmentId.'/'.$i.'/2/'.$ministryId);
													?>
												</div>
												<div class="modal-footer">
												</div>
											</div>
										</div>
									</div>
								</td>
							</tr>
						</table>
					</div>
				</div>
			<?php endfor; ?>
		</td>
	</tr>
</table>
<?php echo $this->Form->create('Answer', array('type' => 'file')); ?>
<table class="table table-bordered" width="100%" cellspacing="0">
	<?php foreach ($questions as $count => $question) : ?>
		<?php
		$id = $this->requestAction('/answers/get_value/' . $question['Question']['id'] . '/' . $commitmentId . '/' . $period . '/' . $ministryId . '/id');
		$value = $this->requestAction('/answers/get_value/' . $question['Question']['id'] . '/' . $commitmentId . '/' . $period . '/' . $ministryId . '/name');
		?>
		<tr>
			<td style="width:30%"><?php echo $question['Question']['name']; ?></td>
			<td colspan="2">
				<?php

				echo $this->Form->hidden($count . '.id', array('label' => false, 'class' => 'form-control', 'type' => 'text', 'value' => $id));
				echo $this->Form->hidden($count . '.question_id', array('label' => false, 'value' => $question['Question']['id'], 'class' => 'form-control', 'type' => 'text'));
				echo $this->Form->hidden($count . '.ministry_id', array('label' => false, 'value' => $ministryId, 'class' => 'form-control', 'type' => 'text'));
				echo $this->Form->hidden($count . '.commitment_id', array('label' => false, 'value' => $commitmentId, 'class' => 'form-control', 'type' => 'text'));
				echo $this->Form->hidden($count . '.period', array('label' => false, 'value' => $period, 'class' => 'form-control', 'type' => 'text'));

				if ($question['QuestionType']['name'] == 'option') :
					$values = explode('/', $question['QuestionType']['options']);
					$options = null;
					foreach ($values as $option) :
						$options[$option] = $option;
					endforeach;
					echo $this->Form->input($count . '.name', array('label' => false, 'options' => $options, 'empty' => __('Seleccione una opción ...'), 'class' => 'form-control', 'default' => $value));
				else :
					if($question['QuestionType']['name']== 'int'):
						echo $this->Form->input($count . '.name', array('label' => false, 'type' => 'number', 'class' => 'form-control', 'value' => $value, 'required' => false));
					else:
					$cadena =str_replace(' ', '', $question['Question']['name']);
					echo $this->Form->input($count . '.name', array('label' => false, 'type' => $question['QuestionType']['name'], 'maxlength' => $question['QuestionType']['limit'], 'class' => 'form-control', 'value' => $value, 'required' => false));
				?>   <div class="l<?php echo $cadena.$count ?>">Caracteres restantes: 100</div><?php
			endif;
				endif;
				?>
			</td>
		</tr>
	<?php endforeach; ?>
	</table>
	<?php if (!empty($attach)) : //debug($attach); ?>
	<table class="table table-bordered" width="100%" cellspacing="0">
	<?php foreach($attach as $key => $value):  ?>
		<?php if($value['Attachment']['name'] != ''):?>
		<tr>
			<td><?php echo __('Archivo Adjunto'); ?></td>
			<td>
				<a target="_blank" href="<?php echo $this->Html->url('/files/' . $value['Attachment']['id'] . '/' . $value['Attachment']['name']); ?>"><button type="button" class="btn btn-info"><?php echo __('Ver Adjunto'); ?></button></a>
			</td>
			<td><?php echo __('<b>Descripción: </b>') . $value['Attachment']['description']; ?></td>
			<td class='text-center'>
                        <?php 
                            echo $this->Form->hidden('Delete.'.$key.'.id', array('class' => '', 'label' => false, 'type' => 'text', 'value' => $value['Attachment']['id']));
                            echo $this->Form->hidden('Delete.'.$key.'.view', array('class' => 'view', 'label' => false, 'type' => 'text', 'value' => ''));  
                        ?><span class='btn btn-danger deletetd' value='<?php echo $key; ?>'>X</span></td>
		</tr>
		<?php endif; ?>
	<?php endforeach; ?>
	</table>
	<?php else : ?>
		<table class="table table-bordered" width="100%" cellspacing="0" id="addTable">
		<tr>
			<td><?php echo __('Archivo Adjunto'); ?></td>
			<td>
				<?php
				echo $this->Form->input('Data.file.0', array('label' => false, 'type' => 'file'));
				echo $this->Form->hidden('Data.file.0.attachment_type_id', array('label' => false, 'value' => 'c08fc49e-d050-4c56-b40d-a3d826a89a23', 'type' => 'text'));
				echo $this->Form->hidden('Data.file.0.commitment_id', array('label' => false, 'value' => $commitmentId, 'type' => 'text'));
				echo $this->Form->hidden('Data.file.0.ministry_id', array('label' => false, 'value' => $ministryId, 'type' => 'text'));
				?>
			</td>
			<td><?php echo $this->Form->input('Data.file.0.description', array('label' => false, 'type' => 'textarea', 'cols' => 69, 'placeholder' => __('Ingrese una descripción...'))); ?></td>
			<td>
                <a><button type="button" class="btn btn-success" id="btn-success"><?php echo __('Más'); ?> </button></a>
            </td>
		</tr>
		<?php for($i=1;$i<=2;$i++): ?>
            <tr style="display: none;">
				<td><?php echo __('Archivo Adjunto'); ?></td>
			<td>
				<?php
				echo $this->Form->input('Data.file.'.$i, array('label' => false, 'type' => 'file'));
				echo $this->Form->hidden('Data.file.'.$i.'.attachment_type_id', array('label' => false, 'value' => 'c08fc49e-d050-4c56-b40d-a3d826a89a23', 'type' => 'text'));
				echo $this->Form->hidden('Data.file.'.$i.'.commitment_id', array('label' => false, 'value' => $commitmentId, 'type' => 'text'));
				echo $this->Form->hidden('Data.file.'.$i.'.ministry_id', array('label' => false, 'value' => $ministryId, 'type' => 'text'));
				?>
			</td>
			<td><?php echo $this->Form->input('Data.file.'.$i.'.description', array('label' => false, 'type' => 'textarea', 'cols' => 69, 'placeholder' => __('Ingrese una descripción...'))); ?></td>
			
                <td>
                    <a><button type="button" class="btn btn-danger delete" id="btn-danger"><?php echo __('Quitar'); ?> </button></a>
                </td>
            </tr>
        <?php endfor; ?>
		</table>
	<?php endif; ?>

<?php echo $this->Form->end(__('Guardar')); ?>

<div class="modal fade" id="year" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog modal-xl" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title"><?php echo __('Periodo ') . $period; ?></h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
				</button>
			</div>
			<div class="modal-body">
				<?php
				echo $this->requestAction('/answers/view_period_html/' . $commitmentId . '/' . $ministryId . '/' . $period);
				?>
			</div>
			<div class="modal-footer">
			</div>
		</div>
	</div>
</div>
<?php echo $this->Html->script('bootstrap.js'); ?>
<script>
	 var rowCount = 1;

$(function() {
	$(document).on('click', '#btn-success', function(event) {
		event.preventDefault();
		if (rowCount < 3) {
			rowCount++;
			$("#addTable").find("tr:eq(" + rowCount + ")").show();
		}
	});
});
$(function() {
	$(document).on('click', '#btn-danger', function(event) {
		event.preventDefault();
		$("#addTable").find("tr:eq(" + rowCount + ")").hide();
		$("#addTable").find("tr:eq(" + rowCount + ")").find('input').val('');
		rowCount--;
	});
});
	$(document).ready(function() {
	var maxLength = $('#Answer1Name').attr('maxlength');
			var longitud = $('#Answer1Name').val().length;
			var caracteresRestantes = maxLength - longitud;
			$('.lPrincipalesAvances1').text('Caracteres restantes: ' + caracteresRestantes);
			$('#Answer1Name').on('input', function () {
                var longitud = $(this).val().length;
				var caracteresRestantes = maxLength - longitud;
                $('.lPrincipalesAvances1').text('Caracteres restantes: ' + caracteresRestantes);
            });

			$('.deletetd').click(function() {
            var countRows = $(this).attr('value');
            $('#Delete'+countRows+'View').val('1');
            $(this).closest('tr').hide();
            
        });
        $('.delete').on('click', function() {
            var inputFile= $(this).closest('tr').find('input[type="file"]')[0];   
        });
	});
</script>