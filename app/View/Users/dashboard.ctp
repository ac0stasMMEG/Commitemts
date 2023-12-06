<div class="row ">
    <?php $groupId = $this->Session->read('Auth.User.group_id'); ?>
    <?php if ($groupId == '1') : ?>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card position-relative">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Tipos/Sub-Tipos</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <?php echo $this->Html->link(__('New Category'), array('action' => 'add'), array('class' => 'btn btn-success')); ?>
                        <?php echo $this->Html->link(__('List Categories'), array('controller' => 'categories', 'action' => 'index'), array('class' => 'btn btn-success')); ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card position-relative">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Periodos de Gobierno</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <?php echo $this->Html->link(__('List Periods'), array('controller' => 'periods', 'action' => 'index'), array('class' => 'btn btn-success ')); ?>
                        <?php echo $this->Html->link(__('New Period'), array('controller' => 'periods', 'action' => 'add'), array('class' => 'btn btn-success ')); ?>

                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card position-relative">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Compromisos</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <?php echo $this->Html->link(__('List Commitments'), array('controller' => 'commitments', 'action' => 'index'), array('class' => 'btn btn-success')); ?>
                        <?php echo $this->Html->link(__('New Commitment'), array('controller' => 'commitments', 'action' => 'add'), array('class' => 'btn btn-success')); ?>
                    </div>
                </div>
            </div>
        </div>
        <!--<div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <?php //echo $this->Html->link(__('Preguntas'), array('controller' => 'questions', 'action' => 'index')); ?>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-calendar fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>-->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card position-relative">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Asociar Tipo Compromiso/Pregunta</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <?php echo $this->Html->link(__('Nueva asociacion'), array('controller' => 'categories', 'action' => 'add'), array('class' => 'btn btn-success')); ?>
                    </div>
                </div>
            </div>
        </div>
    <?php elseif ($groupId == '2') : ?>
        <div class=" container-fluid">
            <div class="card position-relative">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Formulación</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <?php echo $this->Html->link(__('Formulación'), array('controller' => 'commitments', 'action' => 'index_sectoral'), array('class' => 'btn btn-success')); ?>
                    </div>
                </div>
            </div>
        </div>
    <?php elseif ($groupId == '4') : ?>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <?php echo $this->Html->link(__('Retroalimentación'), array('controller' => 'commitments', 'action' => 'index_sectorialist')); ?>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php elseif ($groupId == '5') : ?>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <?php echo $this->Html->link(__('Retroalimentación'), array('controller' => 'commitments', 'action' => 'index_dpi')); ?>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php elseif ($groupId == '6') : ?>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <?php echo $this->Html->link(__('Retroalimentación'), array('controller' => 'commitments', 'action' => 'index_minister')); ?>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">

                        <?php echo $this->Html->link(__('Página Web'), array('controller' => 'users', 'action' => 'home')); ?>

                        <div class="col-auto">
                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <?php echo $this->Html->link(__('Cerrar Sesión'), array('controller' => 'users', 'action' => 'logout')); ?>
                        <div class="col-auto">
                            <i class="fas fa-comments fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>