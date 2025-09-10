<style>
    .btn-orange {
    background-color: orange;
}
</style>
<?php //debug($countTransversal.'/'.$countSectoral.'/'.count($totalSectoral));
    debug($level.' => '.$status); 

    if(($countTransversal == 0) AND ($countSectoral == 0) AND (count($totalSectoral) == 4) AND ($approval <> 1)):
        echo $this->Form->postLink(__('Enviar a Sectorialista'), array('controller' => 'approvals', 'action' => 'add'), array('confirm' => __('¿Está segura/o de enviar los compromisos?'), 'class' => 'btn btn-success'));
    endif;

    if(($level == 2) AND ($status == 1)):
        echo __('<label>(*) Para poder enviar los compromisos a sectorialista, es necesario que visualice las dos retroalimentaciones (Tranversal y Sectorial).</label>');

        echo $this->Html->link(__('Ver Retroalimentación Transversales'), array('controller' => 'answers', 'action' => 'view_form', 1, $ministryId), array('class' => 'btn btn-warning')); 

        echo $this->Html->link(__('Ver Retroalimentación Sectoriales'), array('controller' => 'answers', 'action' => 'view_form', 2, $ministryId), array('class' => 'btn btn-warning')); 

        if(($viewFormTransversal == 1) AND ($viewFormSectorial == 1)):
            echo $this->Form->postLink(__('Enviar a Sectorialista'), array('controller' => 'approvals', 'action' => 'add', 3, $ministryId), array('confirm' => __('¿Está segura/o de enviar los compromisos?'), 'class' => 'btn btn-success'));
        endif;
    endif;

    if(($level == 5) AND ($status == 1)):
        echo __('<label>(*) Se deben ver ambos análisis para habilitar envío de Compromisos a Ministra/o del sector.</label>');
        
        echo $this->Html->link(__('Ver Análisis Transversales'), array('controller' => 'answers', 'action' => 'view_observation', 1, $ministryId, $commitmentTransversal['Commitment'][0]['id']), array('class' => 'btn btn-warning')); 
        
        echo $this->Html->link(__('Ver Análisis Sectoriales'), array('controller' => 'answers', 'action' => 'view_observation', 2, $ministryId, $commitmentSectorial['Commitment'][0]['id']), array('class' => 'btn btn-warning'));

        if(($viewFormTransversal == 1) AND ($viewFormSectorial == 1)):
            echo $this->Form->postLink(__('Enviar a Ministra/o'), array('controller' => 'approvals', 'action' => 'add', 6, $ministryId), array('confirm' => __('¿Está segura/o de enviar los compromisos a Ministra/o?'), 'class' => 'btn btn-success'));
        endif;
    endif;

    if(($level == 7) AND ($status == 0)):
        echo $this->Html->link(__('Ver observaciones Ministra/o'), array(), array('class' => 'btn btn-success btn-orange', 'data-bs-toggle' => 'modal',  'data-bs-target' => '#observation'));

        echo $this->Form->postLink(__('Enviar a Ministra/o'), array('controller' => 'approvals', 'action' => 'add', 6, $ministryId), array('confirm' => __('¿Está segura/o de enviar los compromisos a Ministra/o?'), 'class' => 'btn btn-success send', 'style' => 'display:none'));
    endif;

    if(($level == 7) AND ($status == 1)): //debug($resolutionFile);

        if(empty($resolutionFile)):
            echo $this->Html->link(__('Adjuntar Resolución'), array(), array('class' => 'btn btn-success', 'data-bs-toggle' => 'modal',  'data-bs-target' => '#resolution'));
        else:
    ?>
            <a target="_blank" href="<?php echo $this->Html->url('/files/'.$resolutionFile['Attachment']['id'].'/'.$resolutionFile['Attachment']['name']); ?>"><button type="button" class="btn btn-info" ><?php echo __('Ver Resolución'); ?></button></a>
    <?php endif;
        
        echo $this->Html->link(__('Descargar Compromisos'), array('controller' => 'answers', 'action' => 'pdf', $ministryId), array('class' => 'btn btn-success', 'target' => '_blank'));
    endif;
?>