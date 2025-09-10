<?php debug($level.' => '.$status);

    if(($level == 4) AND ($status == 1)):
        $text = __('Enviado a Jefa DPI/Ministra');
        $badge="badge-primary";
    elseif(($level == 5) AND ($status == 1)):
        $text = __('Observado');
        $badge="badge-warning";
    else:
        $text = __('en Blanco');
        $badge="";
        
    endif;
?>

<span class="badge  <?php echo $badge; ?>"><?php echo $text; ?></span>