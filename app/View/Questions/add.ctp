<div class="row">
	<div class="col-xl-2 col-lg-5">
		<div class="actions">
			<h3><?php echo __('Actions'); ?></h3>
			<?php echo $this->Html->link(__('List Questions'), array('action' => 'index'), array('class' => 'btn btn-success btn-block')); ?>
			<?php echo $this->Html->link(__('List Question Types'), array('controller' => 'question_types', 'action' => 'index'), array('class' => 'btn btn-success btn-block')); ?>
			<?php echo $this->Html->link(__('New Question Type'), array('controller' => 'question_types', 'action' => 'add'), array('class' => 'btn btn-success btn-block')); ?>
			<?php echo $this->Html->link(__('List Form Types'), array('controller' => 'form_types', 'action' => 'index'), array('class' => 'btn btn-success btn-block')); ?>
			<?php echo $this->Html->link(__('New Form Type'), array('controller' => 'form_types', 'action' => 'add'), array('class' => 'btn btn-success btn-block')); ?>
			<?php echo $this->Html->link(__('List Answers'), array('controller' => 'answers', 'action' => 'index'), array('class' => 'btn btn-success btn-block')); ?>
			<?php echo $this->Html->link(__('New Answer'), array('controller' => 'answers', 'action' => 'add'), array('class' => 'btn btn-success btn-block')); ?>
		</div>
	</div>
	<div class="col-xl-10 col-lg-7">
		<?php echo $this->Form->create('Question'); ?>
		<fieldset>
			<legend><?php echo __('Asociar Pregunta'); ?></legend>
			<?php
			echo $this->Form->input('question_type_id', array('class' => 'form-control', 'label' => __('Tipo Pregunta')));
			echo $this->Form->input('form_type_id', array('class' => 'form-control', 'label' => __('Tipo Formulario')));
			echo $this->Form->input('name', array('class' => 'form-control'));
			echo $this->Form->input('order', array('class' => 'form-control'));
			?>
		</fieldset>
		<?php echo $this->Form->end(__('Submit')); ?>
	</div>
</div>