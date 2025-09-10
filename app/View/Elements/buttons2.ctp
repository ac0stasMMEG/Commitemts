<?php debug($level.' => '.$status);

    if(empty($level)):
        echo $this->Html->link(__('Ver Borrador'),array('controller' => 'answers', 'action' => 'view', $id, $ministryId), array('class' => 'btn btn-info'));
    endif;    

    if($status == 1):
        echo $this->Html->link(__('Ver'),array('controller' => 'answers', 'action' => 'view', $id, $ministryId), array('class' => 'btn btn-info')); 
    endif;
?>