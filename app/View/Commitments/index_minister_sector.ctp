<div class="row">
	<div class="col-xl-2 col-lg-5">
		<div class="actions">
			<h3><?php echo __('Acciones'); ?></h3>
			<?php
			$buttonSend = $this->requestAction('/commitments/get_button_send4/' . $ministryId); //debug($status);

			echo $buttonSend;
			?>
		</div>
	</div>
	<div class="col-xl-10 col-lg-7">
		<fieldset>
			<a href="#collapseCardExample1" class="d-block card-header py-3 collapsed" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="collapseCardExample">
				<h6 class="m-0 font-weight-bold text-primary"><?php echo __('Transversales ') . '(' . count($transversalCommitments) . ')'; ?></h6>
			</a>
			<div class="collapse " id="collapseCardExample1">
				<div class="card-body">
					<?php foreach ($transversalCommitments  as $commitment) : ?>
						<?php
						$form = $this->requestAction('/answers/view_html/' . $commitment['Commitment']['id'] . '/' . $ministryId);

						echo $form;
						?>
					<?php endforeach; ?>
				</div>
			</div>
		</fieldset>
		<hr>
		<fieldset>
			<a href="#collapseCardExample" class="d-block card-header py-3 collapsed" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="collapseCardExample">
				<h6 class="m-0 font-weight-bold text-primary"><?php echo __('Sectoriales ') . '(' . count($sectoralCommitments) . ')'; ?></h6>
			</a>
			<div class="collapse " id="collapseCardExample">
				<div class="card-body">
					<?php foreach ($sectoralCommitments as $num => $commitment) : ?>
						<?php
						$form = $this->requestAction('/answers/view_html/' . $commitment['Commitment']['id'] . '/' . $ministryId);

						echo $form;
						?>
					<?php endforeach; ?>
				</div>
			</div>
		</fieldset>
	</div>
</div>
<div class="modal fade" id="exampleModal" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog modal-xl" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalLabel"><?php echo __('Observaciones reportes finales'); ?></h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
				</button>
			</div>
			<div class="modal-body">
				<?php
					echo $this->Form->create('Data', array('url' => array('controller' => 'approvals', 'action' => 'add'), 'onsubmit' => "return confirm(\"¿Está segura/o de aprobar los compromisos?\");"));

					echo $this->Form->hidden('level', array('value' => 7));
					echo $this->Form->hidden('ministry_id', array('value' => $ministryId)); 
					echo $this->Form->hidden('status', array('value' => 0)); 

					echo $this->Form->input('observation', array('class' => 'form-control', 'label' => false, 'required' => false, 'rows' => 5, 'maxlength' => 1000, 'before' => __('(*) No es necesario incluir una observación para devolder los compromisos.')));
				?>
			</div>
			<div class="modal-footer submit">
				<?php echo $this->Form->end(__('Devolver Compromisos')); ?>
			</div>
		</div>
	</div>
</div>
<?php echo $this->Html->script('bootstrap.js'); ?>
<script>
	$("#DataMinistryId").change(function() {
		this.form.submit();
	});

	$(".contenido").each(function() {
    var texto = $(this).html();
    $(this).data("texto", texto);
    if (texto.length > 75) {
        $(this).html(texto.substr(0, 75) + "...")
            .append($("<label class='mas text-danger'>Ver más</label>"));
    }
});

$(document).on("click", ".mas", function() {
    var padre = $(this).parent();
    var texto = padre.data("texto");
        $(padre).html(texto)
            .append($("<label class='menos text-danger'>Ver menos</label>"));
});

$(document).on("click", ".menos", function() {
    var padre = $(this).parent();
    var texto = padre.data("texto");
    $(padre).html(texto.substr(0, 75) + "...")
        .append($("<label class='mas text-danger'>Ver más</label>"));
});
</script>