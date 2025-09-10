<?php debug($level.' => '.$status); 

    if(empty($level)):
        echo __('(*) Para enviar los Reportes Finales, todos los Reportes deben estar en estado "Borrador".');
    endif;

    if(($level == 2) AND ($status == 0)):
        echo $this->Html->link(__('Ver Observaciones Ministra/o'), array(), array('class' => 'btn btn-warning', 'data-bs-toggle' => 'modal',  'data-bs-target' => '#observation'));
        echo $this->Form->postLink(__('Enviar Reportes Finales'), array('controller' => 'approvals', 'action' => 'add_evaluation', 1, $ministryId, 1, $period), array('confirm' => __('¿Está segura/o de enviar el reporte final?'), 'class' => 'btn btn-success'));
    elseif(($countTransversal == 0) AND ($countSectoral == 0) AND ($level <> 1)):
        if(($level == 2) AND ($status == 1)):
        else:
            echo $this->Form->postLink(__('Enviar Reportes Finales'), array('controller' => 'approvals', 'action' => 'add_evaluation', 1, $ministryId, 1, $period), array('confirm' => __('¿Está segura/o de enviar el reporte final?'), 'class' => 'btn btn-success'));
        endif;
    endif;    
?>