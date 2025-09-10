<?php if (!empty($pdf)) : ?>
	<br><b><?php echo $commitment['Commitment']['name'];  ?></b>
	<?php foreach ($results as $period => $questions) : ?>
		<?php if ($period > 0) : ?>
			<table border="1" style="width:100%">
				<tr>
					<th colspan=2><?php echo __('Periodo ') . $period; ?></th>
				</tr>
				<?php foreach ($questions as $question) : ?>
					<tr>
						<td style="width:30%"><b><label><?php echo h($question['Question']['name']); ?></label></b></td>
						<td>
							<?php echo $question['Answer']['name']; ?>
						</td>
					</tr><br>
				<?php endforeach; ?>
			</table>
		<?php endif; ?>
	<?php endforeach; ?>
<?php else : ?>
	<b><?php echo $commitment['Commitment']['name'];  ?></b><br><br>
	<?php foreach ($results as $period => $questions) : ?>
		<?php if ($period > 0) : ?>
			<h6 class="m-0 font-weight-bold text-primary"><?php echo __('Periodo ') . $period; ?></h6><br>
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
		<?php endif; ?>
	<?php endforeach; ?>
<?php endif; ?>