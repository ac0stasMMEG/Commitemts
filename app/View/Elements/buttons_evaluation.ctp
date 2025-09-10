<?php debug($level.' => '.$status);

    if(empty($level)):
        echo $this->Html->link(__('Reportar'), array('controller' => 'answers', 'action' => 'add_final_report', $id, $year, $ministryId, $type), array('class' => 'btn btn-success'));
    elseif(($level == 2) AND ($status == 0)):
        echo $this->Html->link(__('Editar'), array('controller' => 'answers', 'action' => 'add_final_report', $id, $year, $ministryId, $type), array('class' => 'btn btn-success'));
    elseif($level >= 1):
        echo $this->Html->link(__('Ver'), array('controller' => 'answers', 'action' => 'view_final_report', $id, $year, $ministryId, $type), array('class' => 'btn btn-success'));
    else:
    endif;
?>