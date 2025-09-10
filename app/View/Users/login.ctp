<style>
	.slice-container {
		overflow: hidden;
		position: relative;
		/* Altura del "slice" */
	}

	.slice {
		color: white;
		/* Color del "slice" */
		width: 100%;
		/* Ancho del "slice" */
		height: 100%;
		float: left;
		/* Inclinación del "slice" */
		transform-origin: 0;
		margin-right: 5px;
		/* Espacio entre "slices" */
		display: none;
		/* Inicialmente oculto */
	}

	.slice.active {
		display: block;
		/* Mostrar el "slice" activo */
	}

	.pagination-container {
		text-align: center;
	}

	.pagination-dot {
		display: inline-block;
		width: 10px;
		height: 10px;
		background-color: #ccc;
		border-radius: 50%;
		margin: 0 5px;
		cursor: pointer;
	}

	.pagination-dot.active {
		background-color: #214468;
	}

	.chart {
		justify-content: space-between;
	}

	.inline { 
		float:left;
	}

	.left{
		margin-left: 10px;
	}
</style>
<div class="bg-login"><br><br></div>
<div class="row bg-login">
	<div class="col-lg-3 col-xs-offset-1">
		<!-- small box -->
		<div class="small-box-login">
			<div class="inner">
				<?php echo $this->Html->image('login.png', array('style' => 'width:100%')); ?><br><br>
				<?php echo $this->Form->create('User', array('url' => array('controller' => 'users', 'action' => 'login'))); ?>
				<!-- Outer Row -->
				<div class="form-group">
					<?php echo $this->Form->input('User.username', array('class' => 'form-control form-control-user', 'placeholder' => 'Nombre Usuaria(o)', 'label' => false)); ?>
				</div>
				<div class="form-group">
					<?php echo $this->Form->input('User.password', array('class' => 'form-control form-control-user', 'placeholder' => 'Clave', 'label' => false)); ?>
				</div>
				<div class="form-group">
					<div class="inline">
						<?php
							echo $this->Captcha->render(array('type' => 'image'));
						?>
					</div>
					<div class="inline left">
						<?php 
							echo $this->Html->link('&#x21bb', 'javascript:window.location.reload(true)', array('class' => 'btn btn-success creload', 'escape' => false));
						?>
					</div><br>
				</div>
				<?php echo $this->Form->end('INGRESAR'); ?>
			</div>
			<hr>
		</div>
	</div>
	<div class="col-lg-1 col-xs-offset-0">
		<div class="inner">
			<div class="vl"></div>
		</div>
	</div>
	<div class="col-lg-6 col-xs-offset-0">
		<!-- small box -->
		<div class="small-box-chart">
				<div class="pagination-container">
					<span class="pagination-dot" data-slice="1"></span>
					<span class="pagination-dot" data-slice="2"></span>
					<span class="pagination-dot" data-slice="3"></span>
					<span class="pagination-dot" data-slice="4"></span>
				</div>
				<div class="slice-container">
					<div class="slice" id="slice1"><br>
						<h4>Total Compromisos (494)</h4><br>
						<canvas id="myChart"></canvas>
					</div>
					<div class="slice" id="slice2"><br>
						<h4>Total Metas (1554)</h4><br>
						<canvas id="myChart2"></canvas>
					</div>
					<div class="slice" id="slice3"><br>
						<h4>Total Compromisos</h4><br>
						<canvas id="myChart3"></canvas>
					</div>
					<div class="slice" id="slice4"><br>
						<h4>Total Metas</h4><br>
						<canvas id="myChart4"></canvas>
					</div>
			</div>
		</div>
	</div>
</div>
<div class="bg-login"><br><br></div>
<?php
echo $this->Html->script('jquery.min.js');
echo $this->Html->script('jquery.js');
echo $this->Html->script('bootstrap.bundle.min.js');
echo $this->Html->script('Chart.min.js');
?>
<script>
	$(document).ready(function() {

		var currentSlice = 1;
		var intervalId;

		// Mostrar la primera slice al cargar la página
		showSlice(currentSlice);

		// Iniciar el temporizador para cambiar las slices cada 3 segundos (3000 milisegundos)
		intervalId = startInterval();

		// Manejar clic en los puntos de paginación
		$(".pagination-dot").on("click", function() {
			clearInterval(intervalId); // Detener el temporizador al hacer clic
			currentSlice = $(this).data("slice");
			showSlice(currentSlice);
		});

		// Función para mostrar la slice especificada
		function showSlice(sliceNumber) {
			$(".slice").removeClass("active"); // Ocultar todas las slices
			$("#slice" + sliceNumber).addClass("active"); // Mostrar la slice activa

			$(".pagination-dot").removeClass("active");
			$(".pagination-dot[data-slice='" + sliceNumber + "']").addClass("active");
		}

		// Función para iniciar el temporizador
		function startInterval() {
			return setInterval(function() {
				currentSlice++;
				if (currentSlice > 4) {
					currentSlice = 1; // Volver a la primera slice si llegamos al final
				}
				showSlice(currentSlice);
			}, 5000);
		}

		///// GRAFICOS ///////////////////

		var ctx = $('#myChart');
		var myChart = new Chart(ctx, {
			type: 'pie', // Tipo de gráfico: torta
			data: {
				labels: ['Transversales', 'Sectoriales'],
				datasets: [{
					label: '# of Votes',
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
					titleFontColor: 'blue', // Cambia el color del título en los tooltips

				}
			}
		});

		var ctx = $('#myChart2');
		var myChart = new Chart(ctx, {
			type: 'pie', // Tipo de gráfico: torta
			data: {
				labels: ['Transversales', 'Sectoriales'],
				datasets: [{
					label: '# of Votes',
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
					titleFontColor: 'blue', // Cambia el color del título en los tooltips

				}
			}
		});

		var ctx = $('#myChart3');
		var myChart = new Chart(ctx, {
			type: 'pie', // Tipo de gráfico: torta
			data: {
				labels: ['Sectoriales', 'Intersectoriales', 'Interseccionales', 'Territoriales', 'Generales'],
				datasets: [{
					label: '# of Votes',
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
					titleFontColor: 'blue', // Cambia el color del título en los tooltips

				}
			}
		});


		var ctx = $('#myChart4');
		var myChart = new Chart(ctx, {
			type: 'pie', // Tipo de gráfico: torta
			data: {
				labels: ['Sectoriales', 'Intersectoriales', 'Interseccionales', 'Territoriales', 'Generales'],
				datasets: [{
					label: '# of Votes',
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
					titleFontColor: 'blue', // Cambia el color del título en los tooltips

				}
			}
		});


	});
</script>