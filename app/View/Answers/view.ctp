<div class="answers">
	<?php $type = ($commitment['Category']['all']) ? $commitment['Category']['name'] : __('Sectoriales('.$commitment['Category']['name'].')')?>
	<legend><?php echo __('Compromiso Ministerial de Género ').$type; ?>.</legend><br>
	<label><?php echo __('Compromiso:'); ?></label><br>
	<?php echo $commitment['Commitment']['name']; ?><br><br>
	<?php foreach($results as $period => $questions) : ?>
		<?php $id = 'collapseCard'.$period; ?>
		<a href="<?php echo '#'.$id; ?>" style="text-decoration: underline;"class="d-block card-header py-3 collapsed" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="collapseCardExample">
		<h4 class="m-0 font-weight-bold text-primary"><?php echo __('Periodo ').$period; ?></h4></a>
		<div class="collapse " id="<?php echo $id; ?>">
			<?php foreach ($questions as $question) : ?>
				<table class="table table-bordered" cellspacing="0">
					<tr>
						<td style="width:30%"><b><label><?php echo h($question['Question']['name']); ?></label></b></td>
						<td>
							<?php echo $question['Answer']['name']; ?>
						</td>
					</tr>
				</table>
			<?php endforeach; ?>
		</div>
	<?php endforeach; ?><br>
	<?php echo $this->Html->link(__('Volver'), array('controller' => 'commitments', 'action' => 'index_sectoral'), array('class' => 'btn btn-warning')); ?>
</div>