<?php debug($level.' => '.$status.' => '.$approval);
    //debug(count($answers));
    //debug($answerBlank);
$badge="";
$text="";
    if($approval == 1):
        if($status == 1):
            if(($level == 2) AND ($status == 1)):
                $text = __('Retroalimentado'); 
                $badge="badge-warning";
            elseif(($level == 5) AND ($status == 1)):
                $text = __('Observado');
                $badge="badge-warning";
            elseif(($level > 5) AND ($status == 1)): 
                if($level == 7):
                    $text = __('Aprobado Ministra/o Sector');
                    $badge="badge-primary";
                else:
                    $text = __('Enviado a Ministra/o Sector');
                    $badge="badge-primary";
                endif;
            else:
                if(($level == 3) AND ($status == 1)):
                    $text = __('Borrador Final');
                    $badge="badge-danger";
                else:
                    $text = __('en Revisión');
                    $badge="badge-primary";
                endif;
            endif;
        elseif($status == 0):
            if($level == 7):
                $text = __('Observado Ministra/o');
                $badge="badge-warning";
            endif;
        endif;
    else:
        if(count($answers) == 0):
            $text = __('Blanco');
            $badge="";
        elseif(count($answers) > 0):
            if(!empty($answerBlank)):
                $text = __('Borrador Parcial');
                $badge="badge-danger";
            else:
                $text = __('Borrador');
                $badge="badge-success";
            endif;
        endif;
    endif;
?>
<span class="badge <?php echo $badge; ?>"><?php echo $text; ?></span>