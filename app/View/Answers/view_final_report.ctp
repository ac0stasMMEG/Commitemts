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
<table class="table table-bordered" width="100%" cellspacing="0">
	<?php foreach ($questions as $count => $question) : ?>
		<?php
			$value = $this->requestAction('/answers/get_value/' . $question['Question']['id'] . '/'.$commitmentId.'/' . $period . '/'. $ministryId . '/name');
		?>
		<tr>
			<td style="width:30%"><?php echo $question['Question']['name']; ?></td>
			<td colspan="2">
				<?php echo $value; ?>
			</td>
		</tr>
	<?php endforeach; ?>
	<?php if (!empty($attach)) : ?>
		<tr>
			<td><?php echo __('Archivo Adjunto'); ?></td>
			<td>
				<a target="_blank" href="<?php echo $this->Html->url('/files/' . $attach['Attachment']['id'] . '/' . $attach['Attachment']['name']); ?>"><button type="button" class="btn btn-info"><?php echo __('Ver Adjunto'); ?></button></a>
			</td>
			<td><?php echo __('<b>Descripción: </b>') . $attach['Attachment']['description']; ?></td>
		</tr>
	<?php else : ?>
		<tr>
			<td><?php echo __('Archivo Adjunto'); ?></td>
			<td colspan='2'>
				<?php echo __('Sin Información. ..');
				?>
			</td>
		</tr>
	<?php endif; ?>
</table>
<?php debug($this->Session->read('Auth.User.Group.id'));

	if($this->Session->read('Auth.User.Group.id') == 7):
		echo $this->Html->link(__('Volver'), array('controller' => 'commitments', 'action' => 'index_minister_sector_evaluation', $period), array('class' => 'btn btn-warning'));
	elseif($this->Session->read('Auth.User.Group.id') == 4):
			echo $this->Html->link(__('Volver'), array('controller' => 'commitments', 'action' => 'index_sectorialist_evaluation', $period, $ministryId), array('class' => 'btn btn-warning'));
	else:
		echo $this->Html->link(__('Volver'), array('controller' => 'commitments', 'action' => 'index_sectoral_evaluation', $period), array('class' => 'btn btn-warning'));
	endif;

?>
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

