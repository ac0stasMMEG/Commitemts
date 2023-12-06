<?php debug($level.' => '.$status);

    if(($level == 4) AND ($status == 1)):
        $text = __('Enviado a Jefa DPI/Ministra');
    endif;
?>

<span class="badge badge-primary"><?php echo $text; ?></span>