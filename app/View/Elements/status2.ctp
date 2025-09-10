<?php debug($level.' => '.$status);

    if(($level == 1) AND ($status == 1)):
        $text = __('para Retroalimentación');
        $badge="badge-primary";
    elseif(($level == 2) AND ($status == 1)):
        $text = __('Retroalimentado');
        $badge="badge-warning";
    elseif(($level == 3) AND ($status == 1)):
        $text = __('Borrador Final');
        $badge="badge-danger";
    elseif(($level == 4) AND ($status == 1)):
        $text = __('Enviado a Jefa DPI/Ministra');
        $badge="badge-primary";
    elseif(($level == 5) AND ($status == 1)):
        $text = __('Observado');
    elseif(($level == 7) AND ($status == 1)):
        $text = __('Aprobado Ministra/o Sector');
        $badge="badge-primary";
    else:
        $text = __('en Blanco');
        $badge="";
    endif;
?>

<span class="badge <?php echo $badge; ?>"><?php echo $text; ?></span>