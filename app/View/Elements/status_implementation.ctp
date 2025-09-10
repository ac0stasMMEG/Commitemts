<?php debug($level.' => '.$status);

    if(count($answers) == 0):
        $text = __('para Reportar');
        $badge="badge-primary";
    elseif(count($answers) > 0):
        if(!empty($answerBlank)):
            $text = __('Borrador Parcial');
            $badge="badge-danger";
        else:
            if(($level == 1) AND ($status == 1)):
                $text = __('Reportado');
                $badge="badge-primary";
            elseif(($level >= 2) AND ($status == 1)):
                $text = __('Retroalimentado');
                $badge="badge-warning";
            else:
                $text = __('Borrador');
                $badge="badge-success";
            endif;
        endif;
    endif;
        
?>

<span class="badge <?php echo $badge; ?>"><?php echo $text; ?></span>