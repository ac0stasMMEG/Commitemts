<?php debug($level.' => '.$status); 
    $type = ($groupId == 5) ? 1 : 2;
    if(($level == 4) AND ($status == 1)):
        echo $this->Html->link(__('Observar Transversales'), array('controller' => 'answers', 'action' => 'add_observation', $type, $ministryId, $commitmentTransversal['Commitment'][0]['id']), array('class' => 'btn btn-warning')); 

        echo $this->Html->link(__('Observar Sectoriales'), array('controller' => 'answers', 'action' => 'add_observation', $type, $ministryId, $commitmentSectorial['Commitment'][0]['id']), array('class' => 'btn btn-warning')); 
    endif;
?>