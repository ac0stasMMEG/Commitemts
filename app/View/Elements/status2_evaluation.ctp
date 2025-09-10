<?php debug($level.' => '.$status);
    
    if(($level == 1) AND ($status == 1)):
        $text = __('Reportado');
    elseif(($level == 2) AND ($status == 0)):
        $text = __('Observado Ministra/o');
    elseif(($level == 2) AND ($status == 1)):
        $text = __('Enviado a MMyEG');
    else:
        $text = __('sin Información');
    endif;
        
?>

<span class="badge badge-primary"><?php echo $text; ?></span>