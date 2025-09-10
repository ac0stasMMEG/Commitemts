<b><?php echo $commitment['Commitment']['name'];  ?></b><br><br>
<?php foreach ($questions as $i => $question) : ?>
	<table class="table table-bordered" cellspacing="0">
		<tr>
			<td style="width:30%">
				<b>
					<label>
						<?php 
							echo $question['Question']['name'];
							echo ($i == 0) ? ' ('.$question['Answer']['period'].')' : null; 
						?>
					</label>
				</b>
			</td>
			<td>
				<?php echo $question['Answer']['name']; ?>
			</td>
		</tr>
	</table>
<?php endforeach; ?>