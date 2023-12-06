<?php debug($level.' => '.$status);

    if($status == 1):
        echo $this->Html->link(__('Ver'),array('controller' => 'answers', 'action' => 'view', $id, $ministryId), array('class' => 'btn btn-info')); 
    endif;
?>