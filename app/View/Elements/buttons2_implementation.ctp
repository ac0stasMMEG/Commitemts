<?php debug($level.' => '.$status);

    $actionView = ($type == 1)? 'report_transversal_view' : 'report_sectoral_view';

    /*if((!$level) AND (!$status)):
        if(empty($answerBlank) AND (count($answers) > 0)):
            $text = __('Retroalimentado');
            $badge="badge-warning";
        else:
            $text = __('para Retroalimentación');
            $badge="badge-primary";
        endif;*/
    //if(($level == 1) AND ($status == 1)):
    if(($level == 1) AND ($status == 1)):
        echo $this->Html->link(__('Ver'), array('controller' => 'answers', 'action' => $actionView, $id, $year, $phase, $ministryId), array('class' => 'btn btn-info'));

        echo $this->Html->link(__('Retroalimentar'), array('controller' => 'answers', 'action' => 'add_feedback', $id, $year, $phase, $ministryId, $type), array('class' => 'btn btn-info'));
        
    elseif(($level >= 2) AND ($status == 1)):
        echo $this->Html->link(__('Ver Retroalimentación'), array('controller' => 'answers', 'action' => 'view_feedback', $id, $year, $phase, $ministryId, $type), array('class' => 'btn btn-info'));
	 echo $this->Html->link(__('Ver informe'), array('controller' => 'answers', 'action' => $actionView, $id, $year, $phase, $ministryId), array('class' => 'btn btn-info'));
    else:
        echo $this->Html->link(__('Ver Borrador'), array('controller' => 'answers', 'action' => $actionView, $id, $year, $phase, $ministryId), array('class' => 'btn btn-info'));
    
    
    endif;
?>