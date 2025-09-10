<?php debug($level.' => '.$status); 

    if(($level == 2) AND ($status == 1)):
        echo $this->Html->link(__('Elaborar Minuta'), array('controller' => 'answers', 'action' => 'add_memorandum', $period, $ministryId), array('class' => 'btn btn-warning'));

        if((count($answerMemo) > 0) AND empty($answerBlankMemo)): 
            echo $this->Form->postLink(__('Finalizar Minuta'), array('controller' => 'approvals', 'action' => 'add_evaluation', 3, $ministryId, 1, $period), array('confirm' => __('¿Está segura/o de finalizar la minuta?'), 'class' => 'btn btn-success'));
        else:
            echo '<br>(*) Para finalizar minuta debe guardar información en todos los campos';
        endif;
    elseif(($level == 3) AND ($status == 1)):
        echo $this->Html->link(__('Ver Minuta'), array('controller' => 'answers', 'action' => 'view_memorandum', $period, $ministryId), array('class' => 'btn btn-warning'));
        echo $this->Html->link(__('Descargar Minuta'), array('controller' => 'answers', 'action' => 'pdf_memorandum', $period, $ministryId, 'ext' => 'pdf'), array('class' => 'btn btn-warning' , 'target' => '_blank'));
    endif;    
?>