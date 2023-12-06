<?php //debug($questions);
    echo $this->Form->input('Question.question_id', array('multiple' => 'multiple', 'style' => 'height:500px', 'class' => 'form-control', 'label' => false, 'type' => 'select', 'options' => $questions));
?>