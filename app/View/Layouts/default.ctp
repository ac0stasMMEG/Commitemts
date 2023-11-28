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

$cakeDescription = __d('cake_dev', 'CakePHP: the rapid development php framework');
$cakeVersion = __d('cake_dev', 'CakePHP %s', Configure::version())
?>
<!DOCTYPE html>
<html>

<head>
	<?php echo $this->Html->charset(); ?>
	<title>
		<?php echo $cakeDescription ?>:
		<?php echo $this->fetch('title'); ?>
	</title>
	<?php
	echo $this->Html->meta('icon');
	echo $this->Html->css('sb-admin-2');
	echo $this->Html->css('sb-admin-2.min');
	echo $this->Html->css('dataTables.bootstrap4.css');
	echo $this->Html->css('dataTables.bootstrap4.min.css');
	echo $this->Html->script('jquery.min.js');
	echo $this->Html->script('jquery.js');
	echo $this->Html->script('bootstrap.bundle.min.js');
	echo $this->Html->script('jquery.easing.min.js');
	echo $this->Html->script('sb-admin-2.js');
	echo $this->Html->script('jquery.dataTables.min.js');
	echo $this->Html->script('dataTables.bootstrap4.min.js');
	echo $this->Html->script('datatables-demo.js');
	echo $this->Html->script('dataTables.bootstrap4.js');
	echo $this->Html->script('jquery.dataTables.js');


	echo $this->fetch('meta');
	echo $this->fetch('css');
	echo $this->fetch('script');
	?>
</head>

<body>
	<div id="container">
		<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
			<div>Compromisos ministeriales 2023-2025</div>
		</nav>

		<div id="content">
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
	<?php echo $this->element('sql_dump'); ?>
</body>

</html>