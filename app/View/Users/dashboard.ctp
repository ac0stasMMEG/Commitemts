<div class="row">
    <section class="content-header">
        <h1>
            <?php echo __('Sistema de Compromisos'); ?> <br>
            <small><?php echo __('Instrumentos de gestión de los compromisos ministeriales'); ?></small>
        </h1>
    </section>
    <div style="text-align: center; margin-top: 15px; margin-bottom: 15px;">
        <div style="display: inline-flex; align-items: center; gap: 10px;">
            <?php
           /* echo $this->Form->create('PeriodoActivo', array(
                'url' => array('controller' => 'users', 'action' => 'set_period'),
                'type' => 'post',
                'style' => 'display: flex; align-items: center; gap: 10px;'
            ));
            echo $this->Form->label('period', 'Selector de periodo:', array('style' => 'margin: 0;'));
            echo $this->Form->select('period', $periods, array(
                'default' => $this->Session->read('Auth.User.period'),
                'style' => 'height: 30px; font-size: 14px;'
            ));
            echo $this->Form->button('Aplicar', array(
                'type' => 'submit',
                'style' => 'height: 30px; font-size: 13px; padding: 2px 10px;'
            ));
            echo $this->Form->end();*/
            ?>
        </div>
    </div>


    <hr class="limit">
    <?php
    $groupId = $this->Session->read('Auth.User.group_id');
    //debug($this->Session->read('Auth.User'));
    ?>
    <div class="col-lg-2 col-md-7">
        <!-- small box -->
        <div class="small-box bg-principal">
            <div class="inner">
                <?php echo $this->Html->image('avatar.png', array('style' => 'width:50%')); ?><br><br>
                <?php echo $this->Session->read('Auth.User.Group.name'); ?><br>
                <h4>
                    <?php echo $this->Session->read('Auth.User.Person.name'); ?>
                    <?php echo $this->Session->read('Auth.User.Person.lastname'); ?>
                </h4>
                <hr>
                <?php echo $this->Html->image('logout.png', array('style' => 'width:20%', 'url' => array('controller' => 'users', 'action' => 'logout'))); ?>
                <?php echo $this->Html->link(__('Cerrar Sesión'), array('controller' => 'users', 'action' => 'logout'), array('class' => 'logout ')); ?>
            </div>
        </div>
    </div>
    <!-- ./col -->

    <?php if ($groupId == '1'): ?>

        <div class="col-lg-3 col-md-6">
            <!-- small box -->
            <div class="small-box bg-blue">
                <div class="inner">
                    <h4><?php echo __('Tipos/Sub-Tipos'); ?></h4>
                    <hr>
                    <?php
                    echo $this->Html->link(__('Nuevo Compromiso'), array('controller' => 'categories', 'action' => 'add'), array('class' => 'btn btn-success'));
                    ?>
                    <?php
                    echo $this->Html->link(__('Lista de Compromisos'), array('controller' => 'categories', 'action' => 'index'), array('class' => 'btn btn-success'));
                    ?>
                </div>
            </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-md-6">
            <!-- small box -->
            <div class="small-box bg-blue">
                <div class="inner">
                    <h4><?php echo __('Tipos/Sub-Tipos'); ?></h4>
                    <hr>
                    <?php echo $this->Html->link(__('Nuevo Compromiso'), array('controller' => 'categories', 'action' => 'add'), array('class' => 'btn btn-success')); ?>
                    <?php echo $this->Html->link(__('Lista de Compromisos'), array('controller' => 'categories', 'action' => 'index'), array('class' => 'btn btn-success')); ?>
                </div>
            </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-md-6">
            <!-- small box -->
            <div class="small-box bg-blue">
                <div class="inner">
                    <h4><?php echo __('Periodos de Gobierno'); ?></h4>
                    <hr>
                    <?php echo $this->Html->link(__('List Periods'), array('controller' => 'periods', 'action' => 'index'), array('class' => 'btn btn-success ')); ?>
                    <?php echo $this->Html->link(__('Nuevo Periodo'), array('controller' => 'periods', 'action' => 'add'), array('class' => 'btn btn-success ')); ?>
                </div>
            </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-md-6">
            <!-- small box -->
            <div class="small-box bg-blue">
                <div class="inner">
                    <h4><?php echo __('Compromisos'); ?></h4>
                    <hr>
                    <?php echo $this->Html->link(__('Lista Compromisos Sin Sub Tipo'), array('controller' => 'commitments', 'action' => 'index'), array('class' => 'btn btn-success')); ?>
                    <?php echo $this->Html->link(__('Nuevo Compromiso Sin Sub Tipo'), array('controller' => 'commitments', 'action' => 'add'), array('class' => 'btn btn-success')); ?>
                </div>
            </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-md-6">
            <!-- small box -->
            <div class="small-box bg-blue">
                <div class="inner">
                    <h4><?php echo __('Dimensiones'); ?></h4>
                    <hr>
                    <?php echo $this->Html->link(__('Nueva asociacion'), array('controller' => 'categoryquestions', 'action' => 'add'), array('class' => 'btn btn-success')); ?>
                    <?php echo $this->Html->link(__('Lista asociaciones'), array('controller' => 'categoryquestions', 'action' => 'index'), array('class' => 'btn btn-success')); ?>
                </div>
            </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-md-6">
            <!-- small box -->
            <div class="small-box bg-blue">
                <div class="inner">
                    <h4><?php echo __('Etapas'); ?></h4>
                    <hr>
                    <?php echo $this->Html->link(__('Etapas/Sub-Etapas'), array('controller' => 'levels', 'action' => 'index'), array('class' => 'btn btn-success')); ?>
                </div>
            </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-md-6">
            <!-- small box -->
            <div class="small-box bg-blue">
                <div class="inner">
                    <h4><?php echo __('Usuarios'); ?></h4>
                    <hr>
                    <?php echo $this->Html->link(__('Listar Usuarias'), array('controller' => 'users', 'action' => 'index'), array('class' => 'btn btn-success ')); ?>
                    <?php echo $this->Html->link(__('Nueva Usuarias'), array('controller' => 'users', 'action' => 'add'), array('class' => 'btn btn-success ')); ?>
                </div>
            </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-md-6">
            <!-- small box -->
            <div class="small-box bg-blue">
                <div class="inner">
                    <h4><?php echo __('Personas'); ?></h4>
                    <hr>
                    <?php echo $this->Html->link(__('Listar personas'), array('controller' => 'people', 'action' => 'index'), array('class' => 'btn btn-success ')); ?>
                    <?php echo $this->Html->link(__('Nueva persona'), array('controller' => 'people', 'action' => 'add'), array('class' => 'btn btn-success ')); ?>
                </div>
            </div>
        </div>
        <!-- ./col -->
    <?php elseif ($groupId == '2'): ?>

        <div class="col-lg-3 col-md-6">
            <!-- small box -->
            <div class="small-box bg-green">
                <div class="inner">
                    <h4><?php echo __('Formulación'); ?></h4>
                    <hr>
                    <?php
                    $dateStart = strtotime($dateFormulation['Level']['start']);
                    $dateEnd = strtotime($dateFormulation['Level']['end']);
                    $dateToday = strtotime(date('Y-m-d'));

                    if (($dateToday >= $dateStart) and ($dateToday <= $dateEnd)):
                        echo $this->Html->link(__('Retroalimentación'), array('controller' => 'commitments', 'action' => 'index_sectoral'), array('class' => 'btn btn-success'));
                    else:
                        echo $this->Form->button(__('Retroalimentación'), array('class' => 'btn btn-success disabled'));
                    endif;

                    echo __('<br>Botón habilitado desde ' . $dateFormulation['Level']['start'] . ' hasta ' . $dateFormulation['Level']['end'] . '<br>');
                    ?>
                </div>
            </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-md-6">
            <!-- small box -->
            <div class="small-box bg-yellow">
                <div class="inner">
                    <h4><?php echo __('Implementación'); ?></h4>
                    <hr>
                    <?php
                    $dateStart = strtotime($dateReportOne['Level']['start']);
                    $dateEnd = strtotime($dateReportOne['Level']['end']);
                    $dateToday = strtotime(date('Y-m-d'));
                    $year = date('Y', $dateStart);

                    if (($dateToday >= $dateStart) and ($dateToday <= $dateEnd)):
                        echo $this->Html->link(__('Primer Reporte'), array('controller' => 'commitments', 'action' => 'index_sectoral_implementation', $firstReportPeriod, 1), array('class' => 'btn btn-warning'));
                    else:
                        echo $this->Form->button(__('Primer Reporte'), array('class' => 'btn btn-warning disabled'));
                    endif;

                    echo __('<br>Botón habilitado desde ' . $dateReportOne['Level']['start'] . ' hasta ' . $dateReportOne['Level']['end'] . '<br>');
                    ?>
                    <hr>
                    <?php
                    $dateStart = strtotime($dateReportSecond['Level']['start']);

                    $dateEnd = strtotime($dateReportSecond['Level']['end']);
                    $dateToday = strtotime(date('Y-m-d'));
                    $year = date('Y', $dateStart);

                    if (($dateToday >= $dateStart) and ($dateToday <= $dateEnd)):
                        echo $this->Html->link(__('Segundo Reporte'), array('controller' => 'commitments', 'action' => 'index_sectoral_implementation', $secondReportPeriod, 2), array('class' => 'btn btn-warning'));
                    else:
                        echo $this->Form->button(__('Segundo Reporte'), array('class' => 'btn btn-warning disabled'));
                    endif;

                    echo __('<br>Botón habilitado desde ' . $dateReportSecond['Level']['start'] . ' hasta ' . $dateReportSecond['Level']['end'] . '<br>');
                    ?>
                    <hr>
                    <?php
                    $dateStart = strtotime($dateReportThird['Level']['start']);
                    //debug($dateReportThird);exit;
                    $dateEnd = strtotime($dateReportThird['Level']['end']);
                    $dateToday = strtotime(date('Y-m-d'));
                    $year = date('Y', $dateStart);

                    /*if (($dateToday >= $dateStart) and ($dateToday <= $dateEnd)) :
                        //echo $this->Html->link(__('Tercer Reporte'), array('controller' => 'commitments', 'action' => 'index_sectoral_implementation', $thirdReportPeriod, 3), array('class' => 'btn btn-warning'));
                    else :
                        //echo $this->Form->button(__('Tercer Reporte'), array('class' => 'btn btn-warning disabled'));
                    endif;*/
                    echo $this->Html->link(__('Tercer Reporte'), array('controller' => 'commitments', 'action' => 'index_sectoral_implementation', $thirdReportPeriod, 3), array('class' => 'btn btn-warning'));
                    echo __('<br>Botón habilitado desde ' . $dateReportThird['Level']['start'] . ' hasta ' . $dateReportThird['Level']['end'] . '<br>');
                    ?>

                </div>
            </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-md-6">
            <!-- small box -->
            <div class="small-box bg-blue">
                <div class="inner">
                    <h4><?php echo __('Reporte Final'); ?></h4>
                    <hr>
                    <?php
                    $dateStart = strtotime($dateFinalReport['Level']['start']);
                    $dateEnd = strtotime($dateFinalReport['Level']['end']);
                    $dateToday = strtotime(date('Y-m-d'));
                    $year = date('Y', $dateStart);

                    if (($dateToday >= $dateStart) and ($dateToday <= $dateEnd)):
                        echo $this->Html->link(__('Reporte Final'), array('controller' => 'commitments', 'action' => 'index_sectoral_evaluation', $dateFinal['Period']['end']), array('class' => 'btn btn-primary'));
                    else:
                        echo $this->Form->button(__('Reporte Final'), array('class' => 'btn btn-primary disabled'));
                    endif;

                    echo __('<br>Botón habilitado desde ' . $dateFinalReport['Level']['start'] . ' hasta ' . $dateFinalReport['Level']['end'] . '<br>');
                    ?>
                </div>
            </div>
        </div>
    <?php elseif ($groupId == '4'): ?>
        <div class="col-lg-3 col-md-6">
            <!-- small box -->
            <div class="small-box bg-green">
                <div class="inner">
                    <h4><?php echo __('Formulación'); ?></h4>
                    <hr>
                    <?php
                    $dateStart = strtotime($dateFormulation['Level']['start']);
                    $dateEnd = strtotime($dateFormulation['Level']['end']);
                    $dateToday = strtotime(date('Y-m-d'));

                    if (($dateToday >= $dateStart) and ($dateToday <= $dateEnd)):
                        echo $this->Html->link(__('Retroalimentación'), array('controller' => 'commitments', 'action' => 'index_sectorialist'), array('class' => 'btn btn-success'));
                    else:
                        echo $this->Form->button(__('Retroalimentación'), array('class' => 'btn btn-success disabled'));
                    endif;

                    echo __('<br>Botón habilitado desde ' . $dateFormulation['Level']['start'] . ' hasta ' . $dateFormulation['Level']['end'] . '<br>');
                    ?>
                </div>
            </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-md-6">
            <!-- small box -->
            <div class="small-box bg-yellow">
                <div class="inner">
                    <h4><?php echo __('Implementación'); ?></h4>
                    <hr>
                    <?php
                    $dateStart = strtotime($dateReportOne['Level']['start']);
                    $dateEnd = strtotime($dateReportOne['Level']['end']);
                    $dateToday = strtotime(date('Y-m-d'));
                    $year = date('Y', $dateStart);

                    if (($dateToday >= $dateStart) and ($dateToday <= $dateEnd)):
                        echo $this->Html->link(__('Primer Reporte'), array('controller' => 'commitments', 'action' => 'index_sectorialist_implementation', $firstReportPeriod, 1), array('class' => 'btn btn-warning'));
                    else:
                        echo $this->Form->button(__('Primer Reporte'), array('class' => 'btn btn-warning disabled'));
                    endif;

                    echo __('<br>Botón habilitado desde ' . $dateReportOne['Level']['start'] . ' hasta ' . $dateReportOne['Level']['end'] . '<br>');
                    ?>
                    <hr>
                    <?php
                    $dateStart = strtotime($dateReportSecond['Level']['start']);
                    $dateEnd = strtotime($dateReportSecond['Level']['end']);
                    $year = date('Y', $dateStart);

                    if (($dateToday >= $dateStart) and ($dateToday <= $dateEnd)):
                        echo $this->Html->link(__('Segundo Reporte'), array('controller' => 'commitments', 'action' => 'index_sectorialist_implementation', $secondReportPeriod, 2), array('class' => 'btn btn-warning'));
                    else:
                        echo $this->Form->button(__('Segundo Reporte'), array('class' => 'btn btn-warning disabled'));
                    endif;

                    echo __('<br>Botón habilitado desde ' . $dateReportSecond['Level']['start'] . ' hasta ' . $dateReportSecond['Level']['end'] . '<br>');
                    ?>
                    <hr>
                    <?php
                    $dateStart = strtotime($dateReportThird['Level']['start']);
                    $dateEnd = strtotime($dateReportThird['Level']['end']);
                    $year = date('Y', $dateStart);

                    /*if (($dateToday >= $dateStart) and ($dateToday <= $dateEnd)) :
                        //echo $this->Html->link(__('Tercer Reporte'), array('controller' => 'commitments', 'action' => 'index_sectoral_implementation', $thirdReportPeriod, 3), array('class' => 'btn btn-warning'));
                    else :
                        //echo $this->Form->button(__('Tercer Reporte'), array('class' => 'btn btn-warning disabled'));
                    endif;*/
                    echo $this->Html->link(__('Tercer Reporte'), array('controller' => 'commitments', 'action' => 'index_sectorialist_implementation', $thirdReportPeriod, 3), array('class' => 'btn btn-warning'));
                    echo __('<br>Botón habilitado desde ' . $dateReportThird['Level']['start'] . ' hasta ' . $dateReportThird['Level']['end'] . '<br>');
                    ?>
                </div>
            </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-md-6">
            <!-- small box -->
            <div class="small-box bg-blue">
                <div class="inner">
                    <h4><?php echo __('Reporte Final'); ?></h4>
                    <hr>
                    <?php
                    $dateStart = strtotime($dateFinalReport['Level']['start']);
                    $dateEnd = strtotime($dateFinalReport['Level']['end']);
                    $dateToday = strtotime(date('Y-m-d'));
                    $year = date('Y', $dateStart);

                    if (($dateToday >= $dateStart) and ($dateToday <= $dateEnd)):
                        echo $this->Html->link(__('Reporte Final'), array('controller' => 'commitments', 'action' => 'index_sectorialist_evaluation', $dateFinal['Period']['end']), array('class' => 'btn btn-primary'));
                    else:
                        echo $this->Form->button(__('Reporte Final'), array('class' => 'btn btn-primary disabled'));
                    endif;

                    echo __('<br>Botón habilitado desde ' . $dateFinalReport['Level']['start'] . ' hasta ' . $dateFinalReport['Level']['end'] . '<br>');
                    ?>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <!-- small box -->
            <div class="small-box bg-blue">
                <div class="inner">
                    <h4><?php echo __('Agenda Regional'); ?></h4>
                    <hr>
                    <?php echo $this->Html->link(__('Agenda Regional 2022-2026'), array('controller' => 'attachments', 'action' => 'repository', 'cd6d5944-485c-405b-8b68-683892f0165f'), array('class' => 'btn btn-success ')); ?>
                    <?php echo $this->Html->link(__('Informe de Implementación 2025'), array('controller' => 'attachments', 'action' => 'repository', '8d76f1b2-7ca7-4a28-86d5-c063c9b81cec'), array('class' => 'btn btn-success ')); ?>
                    <?php echo $this->Html->link(__('Informe Final Anual'), array('controller' => 'attachments', 'action' => 'repository', '5343f37e-11dc-4643-9434-d44908a564f0'), array('class' => 'btn btn-success ')); ?>
                </div>
            </div>
        </div>
    <?php elseif ($groupId == '5'): ?>
        <div class="col-lg-4 col-md-6">
            <!-- small box -->
            <div class="small-box bg-green">
                <div class="inner">
                    <h4><?php echo __('Formulación'); ?></h4>
                    <hr>
                    <?php
                    $dateStart = strtotime($dateFormulation['Level']['start']);
                    $dateEnd = strtotime($dateFormulation['Level']['end']);
                    $dateToday = strtotime(date('Y-m-d'));

                    if (($dateToday >= $dateStart) and ($dateToday <= $dateEnd)):
                        echo $this->Html->link(__('Borrador Compromisos Ministeriales'), array('controller' => 'commitments', 'action' => 'index_dpi'), array('class' => 'btn btn-success'));
                    else:
                        echo $this->Form->button(__('Borrador Compromisos Ministeriales'), array('class' => 'btn btn-success disabled'));
                    endif;

                    echo __('<br>Botón habilitado desde ' . $dateFormulation['Level']['start'] . ' hasta ' . $dateFormulation['Level']['end'] . '<br>');
                    ?>
                </div>
            </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-md-6">
            <!-- small box -->
            <div class="small-box bg-yellow">
                <div class="inner">
                    <h4><?php echo __('Implementación'); ?></h4>
                    <hr>
                    <?php
                    $dateStart = strtotime($dateReportOne['Level']['start']);
                    $dateEnd = strtotime($dateReportOne['Level']['end']);
                    $dateToday = strtotime(date('Y-m-d'));
                    $year = date('Y', $dateStart);

                    if (($dateToday >= $dateStart) and ($dateToday <= $dateEnd)):
                        echo $this->Html->link(__('Primer Reporte'), array('controller' => 'commitments', 'action' => 'index_sectorialist_implementation', $firstReportPeriod, 1), array('class' => 'btn btn-warning'));
                    else:
                        echo $this->Form->button(__('Primer Reporte'), array('class' => 'btn btn-warning disabled'));
                    endif;

                    echo __('<br>Botón habilitado desde ' . $dateReportOne['Level']['start'] . ' hasta ' . $dateReportOne['Level']['end'] . '<br>');
                    ?>
                    <hr>
                    <?php
                    $dateStart = strtotime($dateReportSecond['Level']['start']);
                    $dateEnd = strtotime($dateReportSecond['Level']['end']);
                    $year = date('Y', $dateStart);

                    if (($dateToday >= $dateStart) and ($dateToday <= $dateEnd)):
                        echo $this->Html->link(__('Segundo Reporte'), array('controller' => 'commitments', 'action' => 'index_sectorialist_implementation', $secondReportPeriod, 2), array('class' => 'btn btn-warning'));
                    else:
                        echo $this->Form->button(__('Segundo Reporte'), array('class' => 'btn btn-warning disabled'));
                    endif;

                    echo __('<br>Botón habilitado desde ' . $dateReportSecond['Level']['start'] . ' hasta ' . $dateReportSecond['Level']['end'] . '<br>');
                    ?>
                    <hr>
                    <?php
                    $dateStart = strtotime($dateReportThird['Level']['start']);
                    $dateEnd = strtotime($dateReportThird['Level']['end']);
                    $year = date('Y', $dateStart);

                    /*if (($dateToday >= $dateStart) and ($dateToday <= $dateEnd)) :
                        //echo $this->Html->link(__('Tercer Reporte'), array('controller' => 'commitments', 'action' => 'index_sectoral_implementation', $thirdReportPeriod, 3), array('class' => 'btn btn-warning'));
                    else :
                        //echo $this->Form->button(__('Tercer Reporte'), array('class' => 'btn btn-warning disabled'));
                    endif;*/
                    echo $this->Html->link(__('Tercer Reporte'), array('controller' => 'commitments', 'action' => 'index_sectorialist_implementation', $thirdReportPeriod, 3), array('class' => 'btn btn-warning'));
                    echo __('<br>Botón habilitado desde ' . $dateReportThird['Level']['start'] . ' hasta ' . $dateReportThird['Level']['end'] . '<br>');
                    ?>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <!-- small box -->
            <div class="small-box bg-blue">
                <div class="inner">
                    <h4><?php echo __('Reporte Final'); ?></h4>
                    <hr>
                    <?php
                    $dateStart = strtotime($dateFinalReport['Level']['start']);
                    $dateEnd = strtotime($dateFinalReport['Level']['end']);
                    $dateToday = strtotime(date('Y-m-d'));
                    $year = date('Y', $dateStart);

                    if (($dateToday >= $dateStart) and ($dateToday <= $dateEnd)):
                        echo $this->Html->link(__('Reporte Final'), array('controller' => 'commitments', 'action' => 'index_dpi_evaluation', $dateFinal['Period']['end']), array('class' => 'btn btn-primary'));
                    else:
                        echo $this->Form->button(__('Reporte Final'), array('class' => 'btn btn-primary disabled'));
                    endif;

                    echo __('<br>Botón habilitado desde ' . $dateFinalReport['Level']['start'] . ' hasta ' . $dateFinalReport['Level']['end'] . '<br>');
                    ?>
                </div>
            </div>
        </div>
        <!-- ./col -->
    <?php elseif ($groupId == '6'): ?>
        <div class="col-lg-4 col-md-6">
            <!-- small box -->
            <div class="small-box bg-green">
                <div class="inner">
                    <h4><?php echo __('Formulación'); ?></h4>
                    <hr>
                    <?php
                    $dateStart = strtotime($dateFormulation['Level']['start']);
                    $dateEnd = strtotime($dateFormulation['Level']['end']);
                    $dateToday = strtotime(date('Y-m-d'));

                    if (($dateToday >= $dateStart) and ($dateToday <= $dateEnd)):
                        echo $this->Html->link(__('Borrador Compromisos Ministeriales'), array('controller' => 'commitments', 'action' => 'index_minister'), array('class' => 'btn btn-success'));
                    else:
                        echo $this->Form->button(__('Borrador Compromisos Ministeriales'), array('class' => 'btn btn-success disabled'));
                    endif;

                    echo __('<br>Botón habilitado desde ' . $dateFormulation['Level']['start'] . ' hasta ' . $dateFormulation['Level']['end'] . '<br>');
                    ?>
                </div>
            </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-md-6">
            <!-- small box -->
            <div class="small-box bg-blue">
                <div class="inner">
                    <h4><?php echo __('Reporte Final'); ?></h4>
                    <hr>
                    <?php
                    $dateStart = strtotime($dateFinalReport['Level']['start']);
                    $dateEnd = strtotime($dateFinalReport['Level']['end']);
                    $dateToday = strtotime(date('Y-m-d'));
                    $year = date('Y', $dateStart);

                    if (($dateToday >= $dateStart) and ($dateToday <= $dateEnd)):
                        echo $this->Html->link(__('Reporte Final'), array('controller' => 'commitments', 'action' => 'index_ministry_evaluation', $dateFinal['Period']['end']), array('class' => 'btn btn-primary'));
                    else:
                        echo $this->Form->button(__('Reporte Final'), array('class' => 'btn btn-primary disabled'));
                    endif;

                    echo __('<br>Botón habilitado desde ' . $dateFinalReport['Level']['start'] . ' hasta ' . $dateFinalReport['Level']['end'] . '<br>');
                    ?>
                </div>
            </div>
        </div>
        <!-- ./col -->
    <?php elseif ($groupId == '7'): ?>

        <div class="col-lg-4 col-md-6">
            <!-- small box -->
            <div class="small-box bg-green">
                <div class="inner">
                    <h4><?php echo __('Formulación'); ?></h4>
                    <hr>
                    <?php
                    $dateStart = strtotime($dateFormulation['Level']['start']);
                    $dateEnd = strtotime($dateFormulation['Level']['end']);
                    $dateToday = strtotime(date('Y-m-d'));

                    if (($dateToday >= $dateStart) and ($dateToday <= $dateEnd)):
                        echo $this->Html->link(__('Borrador Compromisos Ministeriales'), array('controller' => 'commitments', 'action' => 'index_minister_sector'), array('class' => 'btn btn-success'));
                    else:
                        echo $this->Form->button(__('Borrador Compromisos Ministeriales'), array('class' => 'btn btn-success disabled'));
                    endif;

                    echo __('<br>Botón habilitado desde ' . $dateFormulation['Level']['start'] . ' hasta ' . $dateFormulation['Level']['end'] . '<br>');
                    ?>
                </div>
            </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-md-6">
            <!-- small box -->
            <div class="small-box bg-blue">
                <div class="inner">
                    <h4><?php echo __('Reporte Final'); ?></h4>
                    <hr>
                    <?php
                    $dateStart = strtotime($dateFinalReport['Level']['start']);
                    $dateEnd = strtotime($dateFinalReport['Level']['end']);
                    $dateToday = strtotime(date('Y-m-d'));
                    $year = date('Y', $dateStart);

                    if (($dateToday >= $dateStart) and ($dateToday <= $dateEnd)):
                        echo $this->Html->link(__('Reporte Final'), array('controller' => 'commitments', 'action' => 'index_minister_sector_evaluation', $dateFinal['Period']['end']), array('class' => 'btn btn-primary'));
                    else:
                        echo $this->Form->button(__('Reporte Final'), array('class' => 'btn btn-primary disabled'));
                    endif;

                    echo __('<br>Botón habilitado desde ' . $dateFinalReport['Level']['start'] . ' hasta ' . $dateFinalReport['Level']['end'] . '<br>');
                    ?>
                </div>
            </div>
        </div>
        <!-- ./col -->
    <?php elseif ($groupId == '8'): ?>
        <div class="col-lg-3 col-md-6">
            <!-- small box -->
            <div class="small-box bg-green">
                <div class="inner">
                    <h4><?php echo __('Formulación'); ?></h4>
                    <hr>
                    <?php
                    $dateStart = strtotime($dateFormulation['Level']['start']);
                    $dateEnd = strtotime($dateFormulation['Level']['end']);
                    $dateToday = strtotime(date('Y-m-d'));

                    if (($dateToday >= $dateStart) and ($dateToday <= $dateEnd)):
                        echo $this->Html->link(__('Retroalimentación'), array('controller' => 'commitments', 'action' => 'index_sectorialist'), array('class' => 'btn btn-success'));
                    else:
                        echo $this->Form->button(__('Retroalimentación'), array('class' => 'btn btn-success disabled'));
                    endif;

                    echo __('<br>Botón habilitado desde ' . $dateFormulation['Level']['start'] . ' hasta ' . $dateFormulation['Level']['end'] . '<br>');
                    ?>
                </div>
            </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-md-6">
            <!-- small box -->
            <div class="small-box bg-yellow">
                <div class="inner">
                    <h4><?php echo __('Implementación'); ?></h4>
                    <hr>
                    <?php
                    $dateStart = strtotime($dateReportOne['Level']['start']);
                    $dateEnd = strtotime($dateReportOne['Level']['end']);
                    $dateToday = strtotime(date('Y-m-d'));
                    $year = date('Y', $dateStart);

                    if (($dateToday >= $dateStart) and ($dateToday <= $dateEnd)):
                        echo $this->Html->link(__('Primer Reporte'), array('controller' => 'commitments', 'action' => 'index_sectorialist_implementation', $firstReportPeriod, 1), array('class' => 'btn btn-warning'));
                    else:
                        echo $this->Form->button(__('Primer Reporte'), array('class' => 'btn btn-warning disabled'));
                    endif;

                    echo __('<br>Botón habilitado desde ' . $dateReportOne['Level']['start'] . ' hasta ' . $dateReportOne['Level']['end'] . '<br>');
                    ?>
                    <hr>
                    <?php
                    $dateStart = strtotime($dateReportSecond['Level']['start']);
                    $dateEnd = strtotime($dateReportSecond['Level']['end']);
                    $year = date('Y', $dateStart);

                    if (($dateToday >= $dateStart) and ($dateToday <= $dateEnd)):
                        echo $this->Html->link(__('Segundo Reporte'), array('controller' => 'commitments', 'action' => 'index_sectorialist_implementation', $secondReportPeriod, 2), array('class' => 'btn btn-warning'));
                    else:
                        echo $this->Form->button(__('Segundo Reporte'), array('class' => 'btn btn-warning disabled'));
                    endif;

                    echo __('<br>Botón habilitado desde ' . $dateReportSecond['Level']['start'] . ' hasta ' . $dateReportSecond['Level']['end'] . '<br>');
                    ?>
                    <hr>
                    <?php
                    $dateStart = strtotime($dateReportThird['Level']['start']);
                    $dateEnd = strtotime($dateReportThird['Level']['end']);
                    $year = date('Y', $dateStart);

                    /*if (($dateToday >= $dateStart) and ($dateToday <= $dateEnd)) :
                        //echo $this->Html->link(__('Tercer Reporte'), array('controller' => 'commitments', 'action' => 'index_sectoral_implementation', $thirdReportPeriod, 3), array('class' => 'btn btn-warning'));
                    else :
                        //echo $this->Form->button(__('Tercer Reporte'), array('class' => 'btn btn-warning disabled'));
                    endif;*/
                    echo $this->Html->link(__('Tercer Reporte'), array('controller' => 'commitments', 'action' => 'index_sectorialist_implementation', $thirdReportPeriod, 3), array('class' => 'btn btn-warning'));
                    echo __('<br>Botón habilitado desde ' . $dateReportThird['Level']['start'] . ' hasta ' . $dateReportThird['Level']['end'] . '<br>');
                    ?>
                </div>
            </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-md-6">
            <!-- small box -->
            <div class="small-box bg-blue">
                <div class="inner">
                    <h4><?php echo __('Reporte Final'); ?></h4>
                    <hr>
                    <?php
                    $dateStart = strtotime($dateFinalReport['Level']['start']);
                    $dateEnd = strtotime($dateFinalReport['Level']['end']);
                    $dateToday = strtotime(date('Y-m-d'));
                    $year = date('Y', $dateStart);

                    if (($dateToday >= $dateStart) and ($dateToday <= $dateEnd)):
                        echo $this->Html->link(__('Reporte Final'), array('controller' => 'commitments', 'action' => 'index_sectorialist_evaluation', $dateFinal['Period']['end']), array('class' => 'btn btn-primary'));
                    else:
                        echo $this->Form->button(__('Reporte Final'), array('class' => 'btn btn-primary disabled'));
                    endif;

                    echo __('<br>Botón habilitado desde ' . $dateFinalReport['Level']['start'] . ' hasta ' . $dateFinalReport['Level']['end'] . '<br>');
                    ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
<!--  Administrador -->
<?php if ($groupId == '8'): ?>
    <div class="row">
        <div class="col-lg-3 col-md-6">
            <!-- small box -->
            <div class="small-box bg-blue">
                <div class="inner">
                    <h4><?php echo __('Compromisos'); ?></h4>
                    <hr>
                    <?php
                    echo $this->Html->link(__('Listar Transversales'), array('controller' => 'commitments', 'action' => 'index_transversal_edit'), array('class' => 'btn btn-success'));

                    echo $this->Html->link(__('Listar Sectoriales'), array('controller' => 'commitments', 'action' => 'index_sectoral_edit'), array('class' => 'btn btn-success'));
                    ?>
                </div>
            </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-md-6">
            <!-- small box -->
            <div class="small-box bg-blue">
                <div class="inner">
                    <h4><?php echo __('Usuarios'); ?></h4>
                    <hr>
                    <?php echo $this->Html->link(__('Listar Usuarias'), array('controller' => 'users', 'action' => 'index'), array('class' => 'btn btn-success ')); ?>
                    <?php echo $this->Html->link(__('Nueva Usuarias'), array('controller' => 'users', 'action' => 'add'), array('class' => 'btn btn-success ')); ?>
                </div>
            </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-md-6">
            <!-- small box -->
            <div class="small-box bg-blue">
                <div class="inner">
                    <h4><?php echo __('Personas'); ?></h4>
                    <hr>
                    <?php echo $this->Html->link(__('Listar personas'), array('controller' => 'people', 'action' => 'index'), array('class' => 'btn btn-success ')); ?>
                    <?php echo $this->Html->link(__('Nueva persona'), array('controller' => 'people', 'action' => 'add'), array('class' => 'btn btn-success ')); ?>
                </div>
            </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-md-6">
            <!-- small box -->
            <div class="small-box bg-blue">
                <div class="inner">
                    <h4><?php echo __('Plazos'); ?></h4>
                    <hr>
                    <?php echo $this->Html->link(__('Editar plazos'), array('controller' => 'levels', 'action' => 'index'), array('class' => 'btn btn-success ')); ?>
                </div>
            </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-md-6">
            <!-- small box -->
            <div class="small-box bg-blue">
                <div class="inner">
                    <h4><?php echo __('Periodos'); ?></h4>
                    <hr>
                    <?php echo $this->Html->link(__('Listar Periodos'), array('controller' => 'periods', 'action' => 'index'), array('class' => 'btn btn-success ')); ?>
                </div>
            </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-md-6">
            <!-- small box -->
            <div class="small-box bg-blue">
                <div class="inner">
                    <h4><?php echo __('Agenda Regional'); ?></h4>
                    <hr>
                    <?php echo $this->Html->link(__('Agenda Regional 2022-2026'), array('controller' => 'attachments', 'action' => 'repository', 'cd6d5944-485c-405b-8b68-683892f0165f'), array('class' => 'btn btn-success ')); ?>
                    <?php echo $this->Html->link(__('Informe de Implementación 2025'), array('controller' => 'attachments', 'action' => 'repository', '8d76f1b2-7ca7-4a28-86d5-c063c9b81cec'), array('class' => 'btn btn-success ')); ?>
                    <?php echo $this->Html->link(__('Informe Final Anual'), array('controller' => 'attachments', 'action' => 'repository', '5343f37e-11dc-4643-9434-d44908a564f0'), array('class' => 'btn btn-success ')); ?>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
<!--  Administrador -->
<?php if ($groupId == '9'): ?>
    <div class="row">
        <!-- ./col -->
        <div class="col-lg-3 col-md-6">
            <!-- small box -->
            <div class="small-box bg-blue">
                <div class="inner">
                    <h4><?php echo __('Agenda Regional'); ?></h4>
                    <hr>
                    <?php echo $this->Html->link(__('Agenda Regional 2022-2026'), array('controller' => 'attachments', 'action' => 'regional_repository', 'cd6d5944-485c-405b-8b68-683892f0165f'), array('class' => 'btn btn-success ')); ?>
                    <?php echo $this->Html->link(__('Informe de Implementación 2025'), array('controller' => 'attachments', 'action' => 'regional_repository', '8d76f1b2-7ca7-4a28-86d5-c063c9b81cec'), array('class' => 'btn btn-success ')); ?>
                    <?php echo $this->Html->link(__('Informe Final Anual'), array('controller' => 'attachments', 'action' => 'regional_repository', '5343f37e-11dc-4643-9434-d44908a564f0'), array('class' => 'btn btn-success ')); ?>
                </div>
            </div>
        </div>
        <!-- ./col -->
    </div>
<?php endif; ?>