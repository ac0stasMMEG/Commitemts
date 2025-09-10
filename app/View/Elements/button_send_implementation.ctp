<?php debug($level.' => '.$status);
    /*if(empty($level) AND empty($status)):
        echo __('(*) Se deben completar todos los Reportes de Compromisos Transversales y Sectoriales para envío a Sectorialista. <br>');
        //echo __('(*) Se deben completar todos los Reportes de Compromisos Sectoriales para envío a Sectorialista. <br>');
    endif;

    if(($countTransversal == 0) AND ($countSectoral == 0) AND ($level <> 1)):
    //if(($countSectoral == 0) AND ($level <> 1)):

        if($level == 2):
            echo $this->Html->link(__('Ver Observaciones Generales Transversales'), array('controller' => 'answers', 'action' => 'view_observation_sectorialist', 1, $ministryId, $period, $phase), array('class' => 'btn btn-warning')); 

            echo $this->Html->link(__('Ver Observaciones Generales Sectoriales'), array('controller' => 'answers', 'action' => 'view_observation_sectorialist', 2, $ministryId, $period, $phase), array('class' => 'btn btn-warning')); 
        else:
            if($level == 3):
                echo $this->Html->link(__('Ver Observaciones Generales Transversales'), array('controller' => 'answers', 'action' => 'view_observation_sectorialist', 1, $ministryId, $period, $phase), array('class' => 'btn btn-warning')); 

                echo $this->Html->link(__('Ver Observaciones Generales Sectoriales'), array('controller' => 'answers', 'action' => 'view_observation_sectorialist', 2, $ministryId, $period, $phase), array('class' => 'btn btn-warning')); 
            else:
                $level = $status = 1;

                echo $this->Form->postLink(__('Enviar Reporte'), array('controller' => 'approvals', 'action' => 'add_implementation', $level, $ministryId, $status, $period, $phase), array('confirm' => __('¿Está segura/o de enviar el reporte?'), 'class' => 'btn btn-success'));
            endif;
        endif;
    endif;*/
    /**
 * Reglas:
 * - level == 2 o 3  -> mostrar "Ver Observaciones ..."
 * - level == 1      -> ya enviado (no mostrar "Enviar Reporte")
 * - cualquier otro  -> mostrar "Enviar Reporte"
 */


// debug($level.' => '.$status);

// AVISO OPCIONAL (no bloquea)
if (($countTransversal > 0) || ($countSectoral > 0)) {
    echo '<div class="alert alert-info" style="margin-bottom:8px">';
    echo sprintf(
        __('Nota: aún hay reportes pendientes (%d transversales, %d sectoriales), pero puedes enviar de todas maneras.'),
        $countTransversal,
        $countSectoral
    );
    echo '</div>';
}

// ----- desde aquí tu lógica por $level -----
if ($level == 2 || $level == 3) {
    echo $this->Html->link(
        __('Ver Observaciones Generales Transversales'),
        array('controller' => 'answers', 'action' => 'view_observation_sectorialist', 1, $ministryId, $period, $phase),
        array('class' => 'btn btn-warning')
    );
    echo ' ';
    echo $this->Html->link(
        __('Ver Observaciones Generales Sectoriales'),
        array('controller' => 'answers', 'action' => 'view_observation_sectorialist', 2, $ministryId, $period, $phase),
        array('class' => 'btn btn-warning')
    );

} elseif ($level != 1) {
    $sendLevel  = 1;
    $sendStatus = 1;

    // Confirm dinámico si hay pendientes (opcional)
    $confirmMsg = (($countTransversal > 0) || ($countSectoral > 0))
        ? sprintf(__('Aún hay reportes pendientes (%d transversales, %d sectoriales). ¿Enviar de todas maneras?'), $countTransversal, $countSectoral)
        : __('¿Está segura/o de enviar el reporte?');

    echo $this->Form->postLink(
        __('Enviar Reporte'),
        array('controller' => 'approvals', 'action' => 'add_implementation', $sendLevel, $ministryId, $sendStatus, $period, $phase),
        array('confirm' => $confirmMsg, 'class' => 'btn btn-success')
    );
} else {
    // echo '<span class="text-muted">'.__('Reporte ya enviado.').'</span>';
}
?>

