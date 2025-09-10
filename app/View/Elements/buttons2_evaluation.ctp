<?php debug($level.' => '.$status);

    if(($level == 1) AND ($status == 1)):
        echo $this->Html->link(__('Ver'), array('controller' => 'answers', 'action' => 'view_final_report', $id, $year, $ministryId, $type), array('class' => 'btn btn-success'));
    elseif(($level == 2) AND ($status == 1)):
        echo $this->Html->link(__('Ver'), array('controller' => 'answers', 'action' => 'view_final_report', $id, $year, $ministryId, $type), array('class' => 'btn btn-success'));
    else:

    endif;
?>