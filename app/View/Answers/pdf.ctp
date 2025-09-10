<h2><?php echo $nameMinistry. __(' periodo 2022-2026') . '(' . count($transversalCommitments) . ')'; ?></h2>
<table class="table table-bordered" cellspacing="0">
<?php foreach($nameMinistry2 as $key => $value ): ?>
	<tr>
						<td style="width:30%"><b><label><?php echo $grupos[$key]['Group']['name']; ?>  </label></b></td>
						<td>
							<?php echo	$value['Person']['name'];  ?>
						</td>
					</tr>

	<?php endforeach; ?>
</table>
<hr>

<?php foreach ($transversalCommitments  as $commitment) : ?>
	<?php
		$form = $this->requestAction('/answers/view_html/'.$commitment['Commitment']['id'].'/'.$ministryId.'/1');

		echo $form;
	?>
<?php endforeach; ?>
<hr>
<h2><?php echo __('Sectoriales ') . '(' . count($sectoralCommitments) . ')'; ?></h2>
<hr>
<?php foreach ($sectoralCommitments as $num => $commitment) : ?>
	<?php
		$form = $this->requestAction('/answers/view_html/'.$commitment['Commitment']['id'].'/'.$ministryId.'/1');

		echo $form;
	?>
<?php endforeach; ?>