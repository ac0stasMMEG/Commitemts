<?php //debug($answers);
    debug($level.' => '.$status); 

    $action = ($type == 1)? 'add_transversal' : 'add_sectoral';
    $alert = ($category['Category']['all'] == 0) ? __('Esta acción eliminara el compromiso y todos los datos asociados. ¿Desea continuar?') : __('¿Está segura/o de querer eliminar los datos asociados al compromiso?');

    if($approval == 1): 
        if($status == 1):
            if($level == 2):
                echo $this->Html->link(__('Editar'), array('controller' => 'answers', 'action' => $action, $id), array('class' => 'btn btn-info')); 
            elseif($level == 5):
                echo $this->Html->link(__('Editar'), array('controller' => 'answers', 'action' => $action, $id), array('class' => 'btn btn-info')); 
            else:
                echo $this->Html->link(__('Ver'),array('controller' => 'answers', 'action' => 'view', $id, $ministryId), array('class' => 'btn btn-info')); 
            endif;
        elseif($status == 0):
            echo $this->Html->link(__('Editar'), array('controller' => 'answers', 'action' => $action, $id), array('class' => 'btn btn-info')); 
        endif;
    else:
        if(count($answers) == 0):
            echo $this->Html->link(__('Agregar'),array('controller' => 'answers', 'action' => $action, $id), array('class' => 'btn btn-success ')); 
        elseif(count($answers) > 0):
            echo $this->Html->link(__('Editar'), array('controller' => 'answers', 'action' => $action, $id), array('class' => 'btn btn-warning')); 

            echo $this->Form->postLink(__('Eliminar'), array('controller' => 'answers', 'action' => 'delete_commitment', $id, $category['Category']['all']), array('class' => 'btn btn-danger', 'confirm' => $alert));
        endif;
    endif;
?>