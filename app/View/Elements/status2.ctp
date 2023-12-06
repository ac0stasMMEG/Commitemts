<?php debug($level.' => '.$status);

    if(($level == 1) AND ($status == 1)):
        $text = __('para Retroalimentación');
    elseif(($level == 2) AND ($status == 1)):
        $text = __('Retroalimentado');
    elseif(($level == 3) AND ($status == 1)):
        $text = __('Borrador Final');
    elseif(($level == 4) AND ($status == 1)):
        $text = __('Enviado a Jefa DPI/Ministra');
    elseif(($level == 5) AND ($status == 1)):
        $text = __('Observado');
    else:
        $text = __('en Blanco');
    endif;
?>

<span class="badge badge-primary"><?php echo $text; ?></span>