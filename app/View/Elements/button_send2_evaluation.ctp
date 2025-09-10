<?php debug($level.' => '.$status); 

    if(($level == 1) AND ($status == 1)):
        //echo $this->Form->postLink(__('Devolver Reportes'), array('controller' => 'approvals', 'action' => 'add_evaluation', 1, $ministryId, 0, $period), array('confirm' => __('¿Está segura/o de enviar el reporte final?'), 'class' => 'btn btn-success'));

        echo $this->Html->link(__('Devolver Reportes'), array(), array('class' => 'btn btn-warning', 'data-bs-toggle' => 'modal',  'data-bs-target' => '#observation'));

        echo $this->Form->postLink(__('Enviar Reportes a MMyEG'), array('controller' => 'approvals', 'action' => 'add_evaluation', 2, $ministryId, 1, $period), array('confirm' => __('¿Está segura/o de enviar el reporte final?'), 'class' => 'btn btn-success'));
    elseif(($level == 2) AND ($status == 0)):
        echo $this->Html->link(__('Ver Observación'), array(), array('class' => 'btn btn-warning', 'data-bs-toggle' => 'modal',  'data-bs-target' => '#observation_minister'));
    endif;    
?>