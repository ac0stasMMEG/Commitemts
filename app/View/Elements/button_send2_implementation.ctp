<?php //debug($level.' => '.$status); 

    if(($level == 1) AND ($status == 1)):

        echo __('(*) Para enviar retroalimentación de Reportes de Compromisos se deben completar los campos de todos los formularios de retroalimentación.');

        echo $this->Html->link(__('Observaciones Generales Transversales'), array('controller' => 'answers', 'action' => 'add_observation_sectorialist', 1, $ministryId, $period, $phase), array('class' => 'btn btn-warning')); 

        echo $this->Html->link(__('Observaciones Generales Sectoriales'), array('controller' => 'answers', 'action' => 'add_observation_sectorialist', 2, $ministryId, $period, $phase), array('class' => 'btn btn-warning')); 
    
        if(($all) AND (empty($answerObs1Blank)) AND (count($answerObs1) > 0) AND (empty($answerObs2Blank))AND (count($answerObs2) > 0) ): 

            echo $this->Form->postLink(__('Enviar Retroalimentación Reportes Compromisos'), array('controller' => 'approvals', 'action' => 'add_implementation', 2, $ministryId, 1, $period, $phase), array('confirm' => __('¿Está segura/o de enviar la retroalimentación reportes compromisos?'), 'class' => 'btn btn-success'));

        endif;

    endif;

    if(($level == 2) AND ($status == 1)):
        echo $this->Html->link(__('Ver Observaciones Generales Transversales'), array('controller' => 'answers', 'action' => 'view_observation_sectorialist', 1, $ministryId, $period, $phase), array('class' => 'btn btn-warning')); 

        echo $this->Html->link(__('Ver Observaciones Generales Sectoriales'), array('controller' => 'answers', 'action' => 'view_observation_sectorialist', 2, $ministryId, $period, $phase), array('class' => 'btn btn-warning')); 

        echo $this->Html->link(__('Elaborar Minuta'), array('controller' => 'answers', 'action' => 'add_blog', $period, $phase, $ministryId), array('class' => 'btn btn-success')); 

        if((count($answerBlog) > 0) AND empty($answerBlankBlog) AND !empty($attach)): 
            echo $this->Form->postLink(__('Finalizar Minuta'), array('controller' => 'approvals', 'action' => 'add_implementation', 3, $ministryId, 1, $period, $phase), array('confirm' => __('¿Está segura/o de finalizar la minuta?'), 'class' => 'btn btn-success'));
        else:
            echo __('<br><h8>Para finalizar la minuta, se deben guardar datos en todos los campos de la minuta.</h8>');
        endif;
    endif;

    if(($level == 3) AND ($status == 1)):
        echo $this->Html->link(__('Ver Observaciones Generales Transversales'), array('controller' => 'answers', 'action' => 'view_observation_sectorialist', 1, $ministryId, $period, $phase), array('class' => 'btn btn-warning')); 

        echo $this->Html->link(__('Ver Observaciones Generales Sectoriales'), array('controller' => 'answers', 'action' => 'view_observation_sectorialist', 2, $ministryId, $period, $phase), array('class' => 'btn btn-warning')); 
        
        echo $this->Html->link(__('Ver Minuta'), array('controller' => 'answers', 'action' => 'view_blog', $period, $phase, $ministryId), array('class' => 'btn btn-warning')); 
    endif;
?>