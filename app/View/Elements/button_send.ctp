<?php //debug($countTransversal.'/'.$countSectoral.'/'.count($totalSectoral));
    debug($level.' => '.$status); 

    if(($countTransversal == 0) AND ($countSectoral == 0) AND (count($totalSectoral) == 4) AND ($approval <> 1)):
        echo $this->Form->postLink(__('Enviar a Sectorialista'), array('controller' => 'approvals', 'action' => 'add'), array('confirm' => __('¿Está segura/o de enviar los compromisos?'), 'class' => 'btn btn-success'));
    endif;

    if(($level == 2) AND ($status == 1)):
        echo __('<label>(*) Para poder enviar retroalimentacion a la sectoriales, es necesario que visualice las dos retroalimentacion (Tranversal y Sectorial).</label>');
        echo $this->Html->link(__('Retroalimentar Transversales'), array('controller' => 'answers', 'action' => 'view_form', 1, $ministryId), array('class' => 'btn btn-warning')); 

        echo $this->Html->link(__('Retroalimentar Sectoriales'), array('controller' => 'answers', 'action' => 'view_form', 2, $ministryId), array('class' => 'btn btn-warning')); 

        if(($viewFormTransversal == 1) AND ($viewFormSectorial == 1)):
            echo $this->Form->postLink(__('Enviar a Sectorialista'), array('controller' => 'approvals', 'action' => 'add', 3, $ministryId), array('confirm' => __('¿Está segura/o de enviar los compromisos?'), 'class' => 'btn btn-success'));
        endif;
    endif;
?>