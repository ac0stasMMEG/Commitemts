<?php debug($level.' => '.$status);
    
    if(count($answers) == 0):
        $text = __('para Reportar');
    elseif(count($answers) > 0):
        if(!empty($answerBlank)):
            $text = __('Borrador Parcial');
        elseif(($level == 1) AND ($status == 1)):
            $text = __('Reportado');
        elseif(($level == 2) AND ($status == 0)):
            $text = __('Observado Ministra/o');
        elseif(($level > 1) AND ($status == 1)):
            $text = __('Reportado');
        else:
            $text = __('Borrador');
        endif;
    endif;
        
?>

<span class="badge badge-primary"><?php echo $text; ?></span>