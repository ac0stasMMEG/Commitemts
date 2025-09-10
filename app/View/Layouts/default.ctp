<?php

/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @package       app.View.Layouts
 * @since         CakePHP(tm) v 0.10.0.1076
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 */

$cakeDescription = __d('cake_dev', 'Compromisos Ministeriales de Género');
$cakeVersion = __d('cake_dev', 'CakePHP %s', Configure::version())
?>
<!DOCTYPE html>
<html>
<style>
	input[type=submit],
	.btn-close {
		padding: 5px 15px;
		background: #ccc;
		border: 0 none;
		cursor: pointer;
		-webkit-border-radius: 5px;
		border-radius: 5px;
	}

	.btn-close::before {
		content: "Cerrar";
	}

	.actions a {
		color: #fff;
		background-color: #36b9cc;
		border-color: #36b9cc;
		display: inline-block;
		text-align: center;
		padding: 0.375rem 0.75rem;
		border-radius: 0.35rem;
	}

	ul {
		text-align: center;
		list-style-type: none;
	}

	li {
		display: inline;
	}

	div .submit {
		margin-top: 20px;
		margin-bottom: 20px;
	}

	.actions h3 {
		text-align: center;
	}

	.header {
		background-color: #214468;
		height: 100px;
	}

	.col-xs-offset-1 {
		margin-left: 8.33333333%;
	}

	.col-xs-offset-5 {
		margin-left: 41.66666667%;
	}

	.col-lgt-3 , .col-lgt-2 {
		position: relative !important;
		min-height: 1px !important;
		padding-right: 40px !important;
		padding-left: 40px !important;
	}

	.footer_1 {
		background-color: #214468;
		height: 150px;
		padding-top: 20px;
	}

	.footer_2 {
		background-color: #0A2C46;
		text-align: center;
		color: #fff;
		padding-top: 5px;
		padding-bottom: 5px;
	}

	.white {
		color: #fff;
	}

	.text-center {
		text-align: center;
	}

	p {
		margin: 10px 10px 10px;
		font-size: 14px;
	}

	.rrss {
		margin-right: 10px;
	}

	@media (min-width: 1200px) {
		.col-lgt-2 {
			width: 16.66666667%;
			float: left;
		}

		.col-lgt-3 {
			width: 25%;
			float: left;
		}

	}
</style>

<head>
	<?php echo $this->Html->charset(); ?>
	<title>
		<?php echo $cakeDescription ?>:
		<?php echo $this->fetch('title'); ?>
	</title>
	<?php
	echo $this->Html->meta('icon');
	echo $this->Html->css('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css');
	echo $this->Html->css('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/brands.min.css');
	echo $this->Html->css('sb-admin-2');
	echo $this->Html->css('sb-admin-2.min');
	echo $this->Html->css('dataTables.bootstrap4.css');
	echo $this->Html->css('dataTables.bootstrap4.min.css');
	echo $this->Html->script('jquery.min.js');
	echo $this->Html->script('jquery.js');
	echo $this->Html->script('dataTables.bootstrap4.min.js');
	echo $this->Html->script('datatables-demo.js');
	echo $this->Html->script('dataTables.bootstrap4.js');
	echo $this->Html->script('jquery.dataTables.js');


	echo $this->fetch('meta');
	echo $this->fetch('css');
	echo $this->fetch('script');
	?>

	<div class="header">
		<div class="col-lgt-2 col-xs-offset-1">
			<?php echo $this->Html->image('header_mmeg.png', array('style' => 'width:100px')); ?>
		</div>
	</div>
</head>

<body>
	<div id="container">
		<div id="wrapper">
			<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion toggled" id="accordionSidebar">
				<li class="nav-item">
					<a class="nav-link " data-toggle="tooltip" data-placement="top" title="Cerrar sesion" href="<?php echo $this->Html->url(['controller' => 'users', 'action' => 'dashboard']) ?>">
						<i class=" fa-solid fa-right-from-bracket fa-list"></i>
						<span><?php echo __('Dashboard'); ?></span>
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link " data-toggle="tooltip" data-placement="top" title="Landing page" href="<?php echo Router::url('/', true); ?>">
						<i class="fa-solid fa-earth-americas"></i>
						<span><?php echo __('Página Web'); ?></span>
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link " data-toggle="tooltip" data-placement="top" title="Cerrar sesion" href="<?php echo $this->Html->url(['controller' => 'users', 'action' => 'logout']) ?>">
						<i class=" fa-solid fa-right-from-bracket fa-lg"></i>
						<span><?php echo __('Cerrar Sesión'); ?></span>
					</a>
				</li>
			</ul>
			<div id="content" class="container-fluid">
				<div id="content-wrapper" class="d-flex flex-column">
					<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
						<h3><?php echo __('Compromisos Ministeriales 2023-2026'); ?></h3>
					</nav>
				</div>

				<div class="container-fluid">
					<?php echo $this->Flash->render(); ?>
					<?php echo $this->fetch('content'); ?>
				</div>

				<div id="footer">
					<?php echo $this->Html->script('jquery.min.js');
					echo $this->Html->script('jquery.js');
					echo $this->Html->script('bootstrap.bundle.min.js');
					echo $this->Html->script('jquery.easing.min.js');
					echo $this->Html->script('sb-admin-2.js');
					echo $this->Html->script('jquery.dataTables.min.js');
					echo $this->Html->script('dataTables.bootstrap4.min.js');
					echo $this->Html->script('datatables-demo.js');
					echo $this->fetch('script');

					?>
				</div>
			</div>
		</div>

</body>
<footer>
	<div class="footer_1">
		<div class="col-lgt-2 col-xs-offset-1">
			<?php echo $this->Html->image('footer.png', array('style' => 'width:300px')); ?>
		</div><br>
		<div class="col-lgt-3 col-xs-offset-5 text-center">
			<?php
			echo $this->Html->image('facebook.png', array('style' => 'width:30px', 'class' => 'rrss', 'url' => 'https://www.facebook.com/MinMujeryEG'));
			echo $this->Html->image('instagram.png', array('style' => 'width:30px', 'class' => 'rrss', 'url' => 'https://www.instagram.com/MinMujeryEG'));
			echo $this->Html->image('twitter.png', array('style' => 'width:30px', 'class' => 'rrss', 'url' => 'https://twitter.com/MinMujeryEG'));
			echo $this->Html->image('youtube.png', array('style' => 'width:30px', 'class' => 'rrss', 'url' => 'https://www.youtube.com/@MinMujeryEG'));
			echo $this->Html->image('linkedin.png', array('style' => 'width:30px', 'class' => 'rrss', 'url' => 'https://www.linkedin.com/company/ministerio-de-la-mujer-y-la-equidad-de-g%C3%A9nero/'));
			echo $this->Html->image('tiktok.png', array('style' => 'width:30px', 'class' => 'rrss', 'url' => 'https://www.tiktok.com/@minmujeryeg'));
			?><br>
			<p class="white"><?php echo __('Revisa nuestras redes para estar informada'); ?></p>
		</div>
	</div>
	<div class="footer_2">
		<p class="white"><?php echo __('Catedral 1401 Piso 3, Santiago de Chile. Teléfono: +56 225 196 400'); ?></p>
	</div>
	<?php echo $this->element('sql_dump'); ?>
</footer>

</html>