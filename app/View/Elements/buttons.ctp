<?php //debug($answers);

    $action = ($type == 1)? 'add_transversal' : 'add_sectoral';

    if($approval == 1):
        echo $this->Html->link(__('Ver'),array('controller' => 'answers', 'action' => 'view', $id), array('class' => 'btn btn-info')); 
    else:
        if(count($answers) == 0):
            echo $this->Html->link(__('Agregar'),array('controller' => 'answers', 'action' => $action, $id), array('class' => 'btn btn-success ')); 
        elseif(count($answers) > 0):
            echo $this->Html->link(__('Editar'), array('controller' => 'answers', 'action' => $action, $id), array('class' => 'btn btn-warning')); 

            echo $this->Form->postLink(__('Eliminar'), array('controller' => 'answers', 'action' => 'delete_commitment', $id), array('class' => 'btn btn-danger'), array('confirm' => __('Are you sure you want to delete the commitment ?')));
        endif;
    endif;
?>