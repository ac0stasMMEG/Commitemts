
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>SB Admin 2 - Tables</title>

    <!-- Custom fonts for this template -->
    <link href="../../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="../../css/sb-admin-2.min.css" rel="stylesheet">
    <?php $groupId = $this->Session->read('Auth.User.group_id');?>
    <!-- Custom styles for this page -->
    <link rel="stylesheet" href="../../vendor/datatables/dataTables.bootstrap4.min.css" type="text/css">
    <link rel="stylesheet" href="../../vendor/datatables/dataTables.bootstrap4.min.js" type="text/css">
    


</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">









            
            


           

           

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>



                    

                </nav>

                <!-- Begin Page Content -->
                <div class="container-fluid">
                <h1 class="h3 mb-2 text-gray-800"><?php //echo $ministryName; ?></h1>
                    <!-- Page Heading -->
                                         
           <!-- DataTables Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary"><?php echo __('Period'); ?></h6>
                        </div>
            <div class="card-body">
            <div class="table-responsive">

<div class="categories view">            

<table class="table table-bordered"  width="100%" cellspacing="0">


				<tr>
					<th><?php echo __('Id'); ?></th>
					<th><?php echo h($period['Period']['id']); ?></th>
				</tr>
                <tr>
					<th><?php echo __('Start'); ?></th>
					<th><?php echo h($period['Period']['start']); ?></th>
			    </tr>
				<tr>
					<th><?php echo __('End'); ?></th>
					<th><?php echo h($period['Period']['end']); ?></th>
				</tr>
                <tr>
					<th><?php echo __('Active'); ?></th>
					<th><?php echo h($period['Period']['active']); ?></th>
			    </tr>  
				<tr>
					<th><?php echo __('Created'); ?></th>
					<th><?php echo h($period['Period']['created']); ?></th>
				</tr>
                <tr>
					<th><?php echo __('Created'); ?></th>
					<th><?php echo h($category['Category']['created']); ?></th>
			    </tr>   
                <tr>
					<th><?php echo __('Modified'); ?></th>
					<th><?php echo h($period['Period']['modified']); ?></th>
				</tr>
                <tr>
					<th><?php  ?></th>
					<th><?php  ?></th>
			    </tr>                                     

	
</table>
	


</div><!--
<div class="actions">
	<h3><?php //echo __('Actions'); ?></h3>
	<ul>
		<li><?php //echo $this->Html->link(__('Edit Period'), array('action' => 'edit', $period['Period']['id'])); ?> </li>
		<li><?php //echo $this->Form->postLink(__('Delete Period'), array('action' => 'delete', $period['Period']['id']), array('confirm' => __('Are you sure you want to delete # %s?', $period['Period']['id']))); ?> </li>
		<li><?php //echo $this->Html->link(__('List Periods'), array('action' => 'index')); ?> </li>
		<li><?php //echo $this->Html->link(__('New Period'), array('action' => 'add')); ?> </li>
		<li><?php //echo $this->Html->link(__('List Categories'), array('controller' => 'categories', 'action' => 'index')); ?> </li>
		<li><?php //echo $this->Html->link(__('New Category'), array('controller' => 'categories', 'action' => 'add')); ?> </li>
	</ul>
</div>
-->
<div class="related">
	<h3><?php //echo __('Related Categories'); ?></h3>
	<?php if (!empty($period['Category'])): ?>

<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">

<thead>

	<tr>
	<th><?php echo __('Id'); ?></th>
		<th><?php echo __('Parent Id'); ?></th>
		<th><?php echo __('Period Id'); ?></th>
		<th><?php echo __('Name'); ?></th>
		<th><?php echo __('All'); ?></th>
		<th><?php echo __('Created'); ?></th>
		<th><?php echo __('Modified'); ?></th>
		<th class="actions"><?php echo __('Actions'); ?></th>
	</tr>
</thead>    

<tfoot>
<tr>
<th><?php echo __('Id'); ?></th>
		<th><?php echo __('Parent Id'); ?></th>
		<th><?php echo __('Period Id'); ?></th>
		<th><?php echo __('Name'); ?></th>
		<th><?php echo __('All'); ?></th>
		<th><?php echo __('Created'); ?></th>
		<th><?php echo __('Modified'); ?></th>
		<th class="actions"><?php echo __('Actions'); ?></th>
	</tr>
</tfoot>
<tbody>
<?php foreach ($period['Category'] as $category): ?>
		<tr>
		<td><?php echo $category['id']; ?></td>
			<td><?php echo $category['parent_id']; ?></td>
			<td><?php echo $category['period_id']; ?></td>
			<td><?php echo $category['name']; ?></td>
			<td><?php echo $category['all']; ?></td>
			<td><?php echo $category['created']; ?></td>
			<td><?php echo $category['modified']; ?></td>
			<td class="actions">
				<?php echo $this->Html->link(__('View'), array('controller' => 'categories', 'action' => 'view', $category['id'])); ?>
				<?php echo $this->Html->link(__('Edit'), array('controller' => 'categories', 'action' => 'edit', $category['id'])); ?>
				<?php echo $this->Form->postLink(__('Delete'), array('controller' => 'categories', 'action' => 'delete', $category['id']), array('confirm' => __('Are you sure you want to delete # %s?', $category['id']))); ?>
			</td>
		</tr>
	<?php endforeach; ?>
    </tbody>    
	</table>
<?php endif; ?>
<!--
	<div class="actions">
		<ul>
			<li><?php //echo $this->Html->link(__('New Child Category'), array('controller' => 'categories', 'action' => 'add')); ?> </li>
		</ul>
	</div>
	-->
</div>
<div class="related">
<h3><?php //echo __('Related Commitments'); ?></h3>





<!--
	<div class="actions">
		<ul>
			<li><?php //echo $this->Html->link(__('New Commitment'), array('controller' => 'commitments', 'action' => 'add')); ?> </li>
		</ul>
	</div>
	-->
</div>



		</table>

                            </div>
                        </div>
                    </div>

                </div>

				</div>
     
				</div>
                  
                    



                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Your Website 2020</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="login.html">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="../../vendor/jquery/jquery.min.js"></script>
    <script src="../../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="../../vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="../../js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="../../vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="../../vendor/datatables/dataTables.bootstrap4.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="../../js/demo/chart-area-demo.js"></script>
    <script src="../../js/demo/chart-pie-demo.js"></script>

    <!-- Page level custom scripts -->
    <script src="../../vendor/bootstrap/js/demo/datatables-demo.js"></script>

</body>

</html>





