<?php debug($level.' => '.$status);

    $action = ($type == 1)? 'report_transversal' : 'report_sectoral';
    $actionView = ($type == 1)? 'report_transversal_view' : 'report_sectoral_view';

    if(count($answers) == 0):
        echo $this->Html->link(__('Reportar'), array('controller' => 'answers', 'action' => $action, $id, $year, $phase), array('class' => 'btn btn-info')); 
    elseif(count($answers) > 0):
        if(!empty($answerBlank)):
            echo $this->Html->link(__('Editar'), array('controller' => 'answers', 'action' => $action, $id, $year, $phase), array('class' => 'btn btn-info'));
        else:
            if(($level == 1) AND ($status == 1)):
                echo $this->Html->link(__('Ver'), array('controller' => 'answers', 'action' => $actionView, $id, $year, $phase), array('class' => 'btn btn-info'));
            elseif(($level == 2) AND ($status == 1)):
                echo $this->Html->link(__('Ver Retroalimentación'), array('controller' => 'answers', 'action' => 'view_feedback', $id, $year, $phase, $ministryId, $type), array('class' => 'btn btn-info'));
            elseif(($level == 3) AND ($status == 1)):
                if($type == 1):
                else:
                    echo $this->Html->link(__('Ver Retroalimentación'), array('controller' => 'answers', 'action' => 'view_feedback', $id, $year, $phase, $ministryId, $type), array('class' => 'btn btn-info'));
                endif;
            else:
                echo $this->Html->link(__('Editar'), array('controller' => 'answers', 'action' => $action, $id, $year, $phase), array('class' => 'btn btn-info'));
            endif;
        endif;
    endif;

?>