<?php debug($level.' => '.$status); 

    if(($level == 1) AND ($status == 1)):?>
        <label><?php echo __('(*) Se deben completar todos los campos de los formularios Retroalimentacion Transverslaes y Sectoriales para el envío de retroalimentación al sector'); ?></label>
        <?php echo $this->Html->link(__('Retroalimentar Transversales'), array('controller' => 'answers', 'action' => 'add_form', 1, $ministryId), array('class' => 'btn btn-warning')); 

        echo $this->Html->link(__('Retroalimentar Sectoriales'), array('controller' => 'answers', 'action' => 'add_form', 2, $ministryId), array('class' => 'btn btn-warning')); 

        if(empty($transversalBlank) AND empty($sectorialBlank) AND ($countTransversalBlank > 0) AND ($countSectorialBlank > 0)):
            echo $this->Form->postLink(__('Enviar Retroalimentación'), array('controller' => 'approvals', 'action' => 'add', 2, $ministryId), array('confirm' => __('¿Está segura/o de enviar la retroalimentación?'), 'class' => 'btn btn-success'));
        endif;
    elseif(($level == 3) AND ($status == 1)):
        echo $this->Form->postLink(__('Enviar a Jefa DPI/Ministra'), array('controller' => 'approvals', 'action' => 'add', 4, $ministryId), array('confirm' => __('¿Está segura/o de enviar la retroalimentación?'), 'class' => 'btn btn-success'));
    elseif(($level == 4) AND ($status == 1)):
        
        $dateToday = strtotime(date('Y-m-d'));
        $dateEnd = strtotime($datesAuthorities['Level']['end']); 

        if($dateToday > $dateEnd):
            ?>
            <label><?php echo __('(*) se debe ver ambas observaciones para enviar análisis'); ?></label>
            <?php echo $this->Html->link(__('Ver Observaciones Transversales'), array('controller' => 'answers', 'action' => 'add_observation', 3, $ministryId, $commitmentTransversal['Commitment'][0]['id']), array('class' => 'btn btn-warning')); 
            echo $this->Html->link(__('Ver Observaciones Sectoriales'), array('controller' => 'answers', 'action' => 'add_observation', 4, $ministryId, $commitmentSectorial['Commitment'][0]['id']), array('class' => 'btn btn-warning')); 

            if(empty($obsTranversalBlank) AND empty($obsSectorialBlank) AND ($countObsSectorialBlank > 0) AND ($countObsTranversalBlank > 0)):
                echo $this->Form->postLink(__('Enviar Análisis'), array('controller' => 'approvals', 'action' => 'add', 5, $ministryId), array('confirm' => __('¿Está segura/o de enviar el análisis?'), 'class' => 'btn btn-success'));
            endif;
        else:
            echo $this->Html->link(__('Ver Retroalimentación Transversales'), array('controller' => 'answers', 'action' => 'view_form', 1, $ministryId), array('class' => 'btn btn-warning')); 

            echo $this->Html->link(__('Ver Retroalimentación Sectoriales'), array('controller' => 'answers', 'action' => 'view_form', 2, $ministryId), array('class' => 'btn btn-warning')); 
        endif;
    elseif(($level == 7) AND ($status == 1)):
        echo $this->Html->link(__('Descargar Compromisos'), array('controller' => 'answers', 'action' => 'pdf', $ministryId), array('class' => 'btn btn-success', 'target' => '_blank'));
    else:
        //if($ministryId!='' &&  ):
        //echo $this->Html->link(__('Ver Retroalimentación Transversales'), array('controller' => 'answers', 'action' => 'view_form', 1, $ministryId), array('class' => 'btn btn-warning')); 

        //echo $this->Html->link(__('Ver Retroalimentación Sectoriales'), array('controller' => 'answers', 'action' => 'view_form', 2, $ministryId), array('class' => 'btn btn-warning')); 
    //endif;
endif;
?>