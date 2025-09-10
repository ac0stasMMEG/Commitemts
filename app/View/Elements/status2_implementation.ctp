<?php //debug($level.' => '.$status);
    debug($level );

    debug($status);
    if(($level == 1) AND ($status == 1)):
        if(empty($answerBlank) AND (count($answers) > 0)):
            $text = __('Retroalimentado');
            $badge="badge-warning";
        else:
            $text = __('para Retroalimentación');
            $badge="badge-primary";
        endif;
    elseif(($level == 2) AND ($status == 1)):
        if($type == 1):
            $text = __('Retroalimentado');
            $badge="badge-warning";
        else:
            $text = __('Retroalimentado');
            $badge="badge-warning";
        endif;
    elseif(($level == 3) AND ($status == 1)):
        if($type == 1):
            $text = __('no Aplica');
            $badge="badge-primary";
        else:
            $text = __('Retroalimentado con Minuta');
            $badge="badge-primary";
        endif;
    elseif((!$level) AND (!$status)):
        if(empty($answerBlank) AND (count($answers) > 0)):
            /*$text = __('Retroalimentado');
            $badge="badge-warning";
        else:
            $text = __('para Retroalimentación');
            $badge="badge-primary";*/
            
            $text = __('para Retroalimentación');
            $badge="badge-primary";
        else:
            $text = __('para Retroalimentación');
            $badge="badge-primary";
        endif;
//REVISAR MINISTERIO DEL TRABAJO** ESTA VACIO PERO ESTÁ ENTRANDO EN ESTE ELSEIF Y MUESTRA ESTADO INCORRECTO

    else:
        $text = __('en Blanco');
        $badge="";
    endif;
    //debug($level);
?>

<span class="badge <?php echo $badge; ?>"><?php echo $text; ?></span>