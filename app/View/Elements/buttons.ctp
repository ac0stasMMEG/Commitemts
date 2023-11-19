<?php //debug($answers);

    $action = ($type == 1)? 'add_transversal' : 'add_sectoral';

    if($approval == 1):
        echo $this->Html->link(__('View'), array('controller' => 'answers', 'action' => 'view', $id)); 
    else:
        if(count($answers) == 0):
            echo $this->Html->link(__('Add'), array('controller' => 'answers', 'action' => $action, $id)); 
        elseif(count($answers) > 0):
            echo $this->Html->link(__('Edit'), array('controller' => 'answers', 'action' => $action, $id)); 

            echo $this->Form->postLink(__('Delete'), array('controller' => 'answers', 'action' => 'delete_commitment', $id), array('confirm' => __('Are you sure you want to delete the commitment ?')));
        endif;
    endif;
?>