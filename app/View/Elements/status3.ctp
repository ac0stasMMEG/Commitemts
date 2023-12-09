<?php debug($level.' => '.$status);

    if(($level == 4) AND ($status == 1)):
        $text = __('Enviado a Jefa DPI/Ministra');
    elseif(($level == 5) AND ($status == 1)):
        $text = __('Observado');
    else:
        $text = __('en Blanco');
    endif;
?>

<span class="badge badge-primary"><?php echo $text; ?></span>