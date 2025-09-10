<?php debug($level.' => '.$status); 

    if(($level == 6) AND ($status == 1)):
        echo $this->Html->link(__('Devolver Compromisos'), array(), array('class' => 'btn btn-success Devolver', 'data-bs-toggle' => 'modal',  'data-bs-target' => '#exampleModal'));

        echo $this->Form->postLink(__('Aprobar Compromisos'), array('controller' => 'approvals', 'action' => 'add', 7, $ministryId, 1), array('confirm' => __('¿Está segura/o de aprobar los compromisos?'), 'class' => 'btn btn-success')); 
    endif;

    if(($level == 7) AND ($status == 1)):
        echo $this->Html->link(__('Descargar Compromisos'), array('controller' => 'answers', 'action' => 'pdf', $ministryId), array('class' => 'btn btn-success', 'target' => '_blank'));
    endif;
?>