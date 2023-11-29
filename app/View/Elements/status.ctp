<?php 
    //debug(count($answers));
    //debug($answerBlank);

    if($approval == 1):
        $text = __('en Revisión');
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