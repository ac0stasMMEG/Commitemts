<?php debug($level.' => '.$status);
    
    if(($level == 1) AND ($status == 1)):
        $text = __('Reportado');
    elseif(($level == 2) AND ($status == 0)):
        $text = __('Observado Ministra/o');
    elseif(($level == 2) AND ($status == 1)):
        $text = __('Enviado a MMyEG');
    elseif(($level == 3) AND ($status == 1)):
        $text = __('Reporte con Minuta');
    else:
        $text = __('sin Información');
    endif;
        
?>

<span class="badge badge-primary"><?php echo $text; ?></span>