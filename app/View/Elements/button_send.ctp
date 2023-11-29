<?php //debug($countTransversal.'/'.$countSectoral.'/'.count($totalSectoral));
    if(($countTransversal == 0) AND ($countSectoral == 0) AND (count($totalSectoral) == 4) AND ($approval <> 1)):
        echo $this->Form->postLink(__('Enviar a Sectorialista'), array('controller' => 'approvals', 'action' => 'add'), array('confirm' => __('¿Está segura/o de enviar los compromisos?'), 'class' => 'btn btn-success'));
    endif;

    //echo $this->Form->postLink(__('Enviar a Sectorialista'), array('controller' => 'approvals', 'action' => 'add'), array('confirm' => __('¿Está segura/o de enviar los compromisos?'), 'class' => 'btn btn-success'));
?>