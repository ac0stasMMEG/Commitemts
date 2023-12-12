<?php 
    //debug(count($answers));
    //debug($answerBlank);

    if($approval == 1):
        if(($level == 2) AND ($status == 1)):
            $text = __('Retroalimentado'); 
        elseif(($level == 5) AND ($status == 1)):
            $text = __('Observado');
        else:
            if(($level == 3) AND ($status == 1)):
                $text = __('Borrador Final');
            else:
                $text = __('en Revisión');
            endif;
        endif;
    else:
        if(count($answers) == 0):
            $text = __('Blanco');
        elseif(count($answers) > 0):
            if(!empty($answerBlank)):
                $text = __('Borrador Parcial');
            else:
                $text = __('Borrador Entero');
            endif;
        endif;
    endif;
?>

<span class="badge badge-primary"><?php echo $text; ?></span>