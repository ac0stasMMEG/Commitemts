<?php //debug($answers);
    if($approval == 1):
        $style = 'label label-warning'; 
        $text = __('in Review');
    else:
        if(count($answers) == 0):
            $style = 'label label-warning'; 
            $text = __('Blank');
        elseif(count($answers) > 0):
            if(!empty($answerBlank)):
                $style = 'label label-warning'; 
                $text = __('Partial Draft');
            else:
                $style = 'label label-warning'; 
                $text = __('Entire Draft');
            endif;
        endif;
    endif;

   /* $style = 'label label-warning'; 
    $text = __('Draft');

    $style = 'label label-danger'; 
    $text = __('Feedback');

    $style = 'label label-primary'; 
    $text = __('Aprobado');

    $style = 'label label-success'; 
    $text = __('Enviado');*/
?>

<span class="<?php echo $style; ?>"><?php echo $text; ?></span>