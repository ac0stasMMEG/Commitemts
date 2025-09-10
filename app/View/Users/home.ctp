<div class="row">
    <div class="col-lg-13 col-xs-0">
        <?php echo $this->Html->image('imagen_full.png', array('style' => 'width:100%', 'class' => 'img_normal')); ?>
        <?php echo $this->Html->image('imagen_responsive.png', array('style' => 'width:100%', 'class' => 'img_res')); ?>
        <div class="text-header">
            <?php echo $this->Html->image('header.png', array('style' => 'width:300px')); ?>
        </div>
    </div>
    <div class="col-lg-6 col-xs-offset-3 marge">
        <h2><?php echo __('Compromisos Ministeriales de Género'); ?></h2>
        <p class="marge subtitle justify">
            <?php echo __('El año 2000 se crea el instrumento de Transversalización de la perspectiva de género para el periodo de Gobierno, el cual tiene como objetivo proyectar énfasis en política pública basadas en el programa de gobierno y centras en acciones dirigidas a mujeres y diversidades. Todos los ministerios comprometen metas e indicadores anuales de compromisos transversales y sectoriales'); ?>
        </p>
    </div>
    <div class="col-lg-6 col-xs-offset-3 marge">
        <div class="nav-tabs-custom">
            <!-- Tabs within a box -->
            <ul class="nav nav-tabs pull-left">
                <li class="active"><a href="#info_1" data-toggle="tab">
                        <h3><?php echo __('INFO 1'); ?></h3>
                    </a></li>
                <li><a href="#info_2" data-toggle="tab">
                        <h3><?php echo __('INFO 2'); ?></h3>
                    </a></li>
                <li><a href="#info_3" data-toggle="tab">
                        <h3><?php echo __('INFO 3'); ?></h3>
                    </a></li>
            </ul>
            <div class="tab-content no-padding">
                <!-- Morris chart - Sales -->
                <div class="chart tab-pane active justify" id="info_1">
                    <?php echo __('Los Compromisos Ministeriales de Género 2023-2026 son un Instrumento de Transversalización de la perspectiva de género y tienen como objetivo proyectar políticas públicas basadas en el programa de gobierno y con énfasis en acciones dirigidas a las mujeres en toda su diversidad.'); ?>
                </div>
                <div class="chart tab-pane justify" id="info_2">
                    <?php echo __('Se trata de compromisos transversales y sectoriales que transversalizan la perspectiva de género sectorialmente a través de acciones y metas; esto es, áreas temáticas a comprometer por todos los sectores de forma transversal y compromisos sectoriales que son propios del quehacer ministerial particular.'); ?>
                </div>
                <div class="chart tab-pane justify" id="info_3">
                    <?php echo __('Se diseñaron incorporando los lineamientos del Gobierno feminista; articulando los compromisos en función del mejoramiento de la vida de las mujeres. Consideran alguno(s) de los siguientes aspectos:'); ?><br><br>
                    <ul>
                        <li><?php echo __('Autonomía económica'); ?></li>
                        <li><?php echo __('Violencia contra las Mujeres.'); ?></li>
                        <li><?php echo __('Paridad'); ?></li>
                        <li><?php echo __('LGTBIQA+'); ?></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6 col-xs-offset-3 marge" style="text-align: center;">
        <div class="col-lg-4 col-xs-offset-0 border-right">
            <div class="value" akhi="494">0</div>
            <p class="users-list-name"><?php echo __('Total Compromisos'); ?></p>
        </div>
        <div class="col-lg-4 col-xs-offset-0 border-right">
            <div class="value" akhi="339">0</div>
            <p class="users-list-name"><?php echo __('Compromisos Transversales'); ?></p>
        </div>
        <div class="col-lg-4 col-xs-offset-0">
            <div class="value" akhi="155">0</div>
            <p class="users-list-name"><?php echo __('Compromisos Sectoriales'); ?></p>
        </div>
    </div>
    <div class="col-lg-6 col-xs-offset-3 marge">
        <div class="box box-mmeg">
            <div class="box-header with-border">
                <h3 class="box-title"><?php echo __('Compromiso Transversal de Género'); ?></h3>

                <div class="box-tools pull-right">
                    <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-chevron-up"></i>
                    </button>
                </div>
            </div>
            <!-- /.box-header -->
            <div class="box-body justify">
                <ul>
                    <li class="separate"><?php echo __('Todos los compromisos ministeriales, tienen metas e indicadores de resultados.'); ?>​</li>

                    <li class="separate"><?php echo __('El alcance de las metas asociadas a los compromisos ministeriales transversales son a nivel Nacional, por ejemplo las Salas de Lactancia debieran estar proyectadas con cobertura a todos los Servicios dependientes.'); ?>​</li>

                    <li class="separate"><?php echo __('Visualizar estrategia centralizada y ampliada con proyección ministerial.'); ?></li>

                    <li class="separate"><?php echo __('Son adaptables y flexibles , en relación a la Misión del Ministerio.'); ?></li>
                </ul>
            </div>
            <!-- /.box-body -->
        </div>
        <div class="box box-mmeg collapsed-box">
            <div class="box-header with-border-bottom">
                <h3 class="box-title"><?php echo __('Compromiso Sectorial de Género'); ?></h3>

                <div class="box-tools pull-right">
                    <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-chevron-down"></i>
                    </button>
                </div>
            </div>
            <!-- /.box-header -->
            <div class="box-body justify">
                <ul>
                    <li class="separate"><?php echo __('Los compromisos sectoriales tienen su expresión a través de metas anuales e indicadores de resultados, para la Igualdad de género.​'); ?>​</li>

                    <li class="separate"><?php echo __('Su implementación compromete esfuerzos en una lógica sectorial no atomizada.​'); ?>​</li>

                    <li class="separate"><?php echo __('Se relaciona concretamente con una medida del Programa de Gobierno.​'); ?></li>

                    <li class="separate"><?php echo __('Los compromisos deben ser complementarios y coherentes con los diversos instrumentos de Transversalización de la Perspectiva de género; contemplando las metas del Plan de Igualdad, Indicador de género y Programa de trabajo de género, entre otros.'); ?></li>
                </ul>
            </div>
            <!-- /.box-body -->
        </div>
    </div>
    <div class="col-lg-6 col-xs-offset-3 marge">
        <div class="nav-tabs-custom">
            <!-- Tabs within a box -->
            <ul class="nav nav-tabs pull-left">
                <li class="active"><a href="#chart_1" data-toggle="tab">
                        <h3><?php echo __('GRÁFICA 1'); ?></h3>
                    </a>
                </li>
                <li><a href="#chart_3" data-toggle="tab">
                        <h3><?php echo __('GRÁFICA 2'); ?></h3>
                    </a>
                </li>
                <li><a href="#chart_2" data-toggle="tab">
                        <h3><?php echo __('GRÁFICA 3'); ?></h3>
                    </a>
                </li>
                <li><a href="#chart_4" data-toggle="tab">
                        <h3><?php echo __('GRÁFICA 4'); ?></h3>
                    </a>
                </li>
            </ul>
            <div class="tab-content no-padding">
                <!-- Morris chart - Sales -->
                <div class="chart tab-pane active" id="chart_1">
                    <canvas id="myChart"></canvas>
                </div>
                <div class="chart tab-pane" id="chart_3">
                    <canvas id="myChart3"></canvas>
                </div>
                <div class="chart tab-pane" id="chart_2">
                    <canvas id="myChart2"></canvas>
                </div>
                <div class="chart tab-pane" id="chart_4">
                    <canvas id="myChart4"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6 col-xs-offset-3 marge"></div>
</div>
<?php echo $this->Html->script('Chart.min.js'); ?>
<script>
    $(document).ready(function() {

        $('.fa').click(function() {
            $(this).toggleClass('fa-chevron-up fa-chevron-down');
        });

        const counters = document.querySelectorAll('.value');
        const speed = 3000;

        counters.forEach(counter => {
            const animate = () => {
                const value = +counter.getAttribute('akhi');
                const data = +counter.innerText;

                const time = value / speed;
                if (data < value) {
                    counter.innerText = Math.ceil(data + time);
                    setTimeout(animate, 2);
                } else {
                    counter.innerText = value;
                }

            }

            animate();
        });

        ///// GRAFICOS ///////////////////

        var ctx = $('#myChart');
        var myChart = new Chart(ctx, {
            type: 'bar', // Tipo de gráfico: torta
            data: {
                labels: ['Transversales', 'Sectoriales'],
                datasets: [{
                    label: 'Total Compromisos (494)',
                    data: [339, 155],
                    backgroundColor: [
                        'rgba(234, 134, 136, 0.5)',
                        'rgba(108, 99, 229, 0.5)'
                    ],
                    borderColor: [
                        'rgba(2234, 134, 136, 1)',
                        'rgba(108, 99, 229, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                legend: {
                    labels: {
                        fontColor: 'white', // Cambia el color del texto de la leyenda
                        fontSize: 12,
                        boxWidth: 6,
                        usePointStyle: true,
                    }
                },
                tooltips: {
                    titleFontColor: 'white', // Cambia el color del título en los tooltips

                },
                scales: {
                    yAxes: [{
                        ticks: {
                            fontColor: "white"
                        }
                    }],
                    xAxes: [{
                        ticks: {
                            fontColor: "white"
                        }
                    }]
                }
            }
        });

        var ctx = $('#myChart2');
        var myChart = new Chart(ctx, {
            type: 'bar', // Tipo de gráfico: torta
            data: {
                labels: ['Transversales', 'Sectoriales'],
                datasets: [{
                    label: 'Total Compromisos',
                    data: [1028, 526],
                    backgroundColor: [
                        'rgba(234, 134, 136, 0.5)',
                        'rgba(108, 99, 229, 0.5)'
                    ],
                    borderColor: [
                        'rgba(2234, 134, 136, 1)',
                        'rgba(108, 99, 229, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                legend: {
                    labels: {
                        fontColor: 'white', // Cambia el color del texto de la leyenda
                        fontSize: 12,
                        boxWidth: 6,
                        usePointStyle: true,
                    }
                },
                tooltips: {
                    titleFontColor: 'white', // Cambia el color del título en los tooltips

                },
                scales: {
                    yAxes: [{
                        ticks: {
                            fontColor: "white"
                        }
                    }],
                    xAxes: [{
                        ticks: {
                            fontColor: "white"
                        }
                    }]
                }
            }
        });

        var ctx = $('#myChart3');
        var myChart = new Chart(ctx, {
            type: 'bar', // Tipo de gráfico: torta
            data: {
                labels: ['Sectoriales', 'Intersectoriales', 'Interseccionales', 'Territoriales', 'Generales'],
                datasets: [{
                    label: 'Total Metas (1554)',
                    data: [155, 42, 49, 35, 29],
                    backgroundColor: [
                        'rgb(173, 216, 230, 0.3)', // Azul Claro
                        'rgb(135, 206, 235, 0.3)', // Azul Cielo
                        'rgb(70, 130, 180, 0.3)', // Azul Acero
                        'rgb(64, 224, 208, 0.3)', // Azul Turquesa
                        'rgb(0, 0, 128, 0.3)' // Azul Marino
                    ],
                    borderColor: [
                        'rgb(173, 216, 230, 0.3)', // Azul Claro
                        'rgb(135, 206, 235, 0.3)', // Azul Cielo
                        'rgb(70, 130, 180, 0.3)', // Azul Acero
                        'rgb(64, 224, 208, 0.3)', // Azul Turquesa
                        'rgb(0, 0, 128, 0.3)' // Azul Marino
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                legend: {
                    labels: {
                        fontColor: 'white', // Cambia el color del texto de la leyenda
                        fontSize: 12,
                        boxWidth: 6,
                        usePointStyle: true,
                    }
                },
                tooltips: {
                    titleFontColor: 'white', // Cambia el color del título en los tooltips

                },
                scales: {
                    yAxes: [{
                        ticks: {
                            fontColor: "white"
                        }
                    }],
                    xAxes: [{
                        ticks: {
                            fontColor: "white"
                        }
                    }]
                }
            }
        });


        var ctx = $('#myChart4');
        var myChart = new Chart(ctx, {
            type: 'bar', // Tipo de gráfico: torta
            data: {
                labels: ['Sectoriales', 'Intersectoriales', 'Interseccionales', 'Territoriales', 'Generales'],
                datasets: [{
                    label: 'Total Metas',
                    data: [526, 150, 172, 106, 98],
                    backgroundColor: [
                        'rgb(173, 216, 230, 0.3)', // Azul Claro
                        'rgb(135, 206, 235, 0.3)', // Azul Cielo
                        'rgb(70, 130, 180, 0.3)', // Azul Acero
                        'rgb(64, 224, 208, 0.3)', // Azul Turquesa
                        'rgb(0, 0, 128, 0.3)' // Azul Marino
                    ],
                    borderColor: [
                        'rgb(173, 216, 230, 0.3)', // Azul Claro
                        'rgb(135, 206, 235, 0.3)', // Azul Cielo
                        'rgb(70, 130, 180, 0.3)', // Azul Acero
                        'rgb(64, 224, 208, 0.3)', // Azul Turquesa
                        'rgb(0, 0, 128, 0.3)' // Azul Marino
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                legend: {
                    labels: {
                        fontColor: 'white', // Cambia el color del texto de la leyenda
                        fontSize: 12,
                        boxWidth: 6,
                        usePointStyle: true,
                    }
                },
                tooltips: {
                    titleFontColor: 'white', // Cambia el color del título en los tooltips

                },
                scales: {
                    yAxes: [{
                        ticks: {
                            fontColor: "white"
                        }
                    }],
                    xAxes: [{
                        ticks: {
                            fontColor: "white"
                        }
                    }]
                }
            }
        });
    });
</script>