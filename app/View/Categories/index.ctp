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
    <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="../css/sb-admin-2.min.css" rel="stylesheet">
    <?php $groupId = $this->Session->read('Auth.User.group_id');?>
    <!-- Custom styles for this page -->
    <link rel="stylesheet" href="../vendor/datatables/dataTables.bootstrap4.min.css" type="text/css">
    <link rel="stylesheet" href="../vendor/datatables/dataTables.bootstrap4.min.js" type="text/css">
    


</head>

<body id="page-top">


    <!-- Page Wrapper -->
    <div id="wrapper">

        

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <form class="form-inline">
                        <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                            <i class="fa fa-bars"></i>
                        </button>
                    </form>



                    

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">
                <h1 class="h3 mb-2 text-gray-800"><?php //echo $ministryName; ?></h1>
                    <!-- Page Heading -->
                                         
           <!-- DataTables Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary"><?php echo __('Categories'); ?></h6>
                        </div>
            <div class="card-body">
            <div class="table-responsive">
            <div class="card-body" align="center">
                    <a href="/commitments/users/dashboard" class="btn btn-success btn-icon-split">
                    <span class="icon text-white-50">
                            <i class="fas fa-flag"></i>
                     </span>
                    <span class="text">Dashboard</span>
                    </a> 
                    <a href="/commitments/users/home" class="btn btn-primary btn-icon-split">
                    <span class="icon text-white-50">
                            <i class="fas fa-flag"></i>
                     </span>
                    <span class="text">Landing Page</span>
                    </a> 
                    <a href="/commitments/users/logout" class="btn btn-warning btn-icon-split">
                    <span class="icon text-white-50">
                            <i class="fas fa-flag"></i>
                     </span>
                    <span class="text">Logout</span>
                    </a> 
</div>			
    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">			
	
	<div class="categories index">
	<thead>
	<tr>
			<th><?php echo $this->Paginator->sort('id'); ?></th>
			<th><?php echo $this->Paginator->sort('parent_id'); ?></th>
			<th><?php echo $this->Paginator->sort('period_id'); ?></th>
			<th><?php echo $this->Paginator->sort('name'); ?></th>
			<th><?php echo $this->Paginator->sort('all'); ?></th>
			<th><?php echo $this->Paginator->sort('created'); ?></th>
			<th><?php echo $this->Paginator->sort('modified'); ?></th>
			<th class="actions"><?php echo __('Actions'); ?></th>
	</tr>
	</thead>
	<tbody>
	<?php foreach ($categories as $category): 
           $categoryid = $category['Category']['id'];

        ?>
        <tr>
		<td><?php echo h($category['Category']['id']); ?>&nbsp;</td>
		<td>
			<?php echo $this->Html->link($category['ParentCategory']['name'], array('controller' => 'categories', 'action' => 'view', $category['ParentCategory']['id'])); ?>
		</td>
		<td>
			<?php echo $this->Html->link($category['Period']['name'], array('controller' => 'periods', 'action' => 'view', $category['Period']['id'])); ?>
		</td>
		<td><?php echo h($category['Category']['name']); ?>&nbsp;</td>
		<td><?php if($category['Category']['all'] == '0'){ ?><font color="red"><?php echo __("No");?></font> <?php } else{?><font color="blue"><?php echo __("Yes");?></font> <?php }?>  </td>
		<td><?php echo h($category['Category']['created']); ?>&nbsp;</td>
		<td><?php echo h($category['Category']['modified']); ?>&nbsp;</td>
		<td class="actions">

     
            <a href="/commitments/categories/view/<?php echo $categoryid;?>" class="btn btn-success btn-icon-split">
            <span class="icon text-white-50">View
            <i class="fas fa-flag"></i>
            </span>

            <a href="/commitments/categories/edit/<?php echo $categoryid;?>" class="btn btn-warning btn-icon-split">
            <span class="icon text-white-50">Edit
            <i class="fas fa-flag"></i>
            </span>


            
<!--
            <a href="/commitments/categories/view/<?php echo $categoryid;?>" class="btn btn-danger btn-icon-split">
            <span class="icon text-white-50">Delete
            <i class="fas fa-flag"></i>
            </span>
    -->
			<?php 
            //echo $this->Html->link(__('View'), array('action' => 'view', $category['Category']['id'])); ?>
			<?php //echo $this->Html->link(__('Edit'), array('action' => 'edit', $category['Category']['id'])); ?>
			<?php echo $this->Form->postLink(__('Delete'), array('action' => 'delete', $category['Category']['id']), array('confirm' => __('Are you sure you want to delete # %s?', $category['Category']['id']))); ?>
		</td>
	</tr>
		<?php endforeach; ?>
		</tbody>
		</table>
		<p>
		<?php
		/* echo $this->Paginator->counter(array(
			'format' => __('Page {:page} of {:pages}, showing {:current} records out of {:count} total, starting on record {:start}, ending on {:end}')
		));
		*/?>	</p>
		<div class="paging">
		<?php
		/*
			echo $this->Paginator->prev('< ' . __('previous'), array(), null, array('class' => 'prev disabled'));
			echo $this->Paginator->numbers(array('separator' => ''));
			echo $this->Paginator->next(__('next') . ' >', array(), null, array('class' => 'next disabled'));
		*/
			?>
		</div>
	</div>
	<!--
		<div class="actions">
			<h3><?php //echo __('Actions'); ?></h3>
			<ul>
				<li><?php //echo $this->Html->link(__('New Category'), array('action' => 'add')); ?></li>
				<li><?php //echo $this->Html->link(__('List Categories'), array('controller' => 'categories', 'action' => 'index')); ?> </li>
				<li><?php //echo $this->Html->link(__('New Parent Category'), array('controller' => 'categories', 'action' => 'add')); ?> </li>
				<li><?php //echo $this->Html->link(__('List Periods'), array('controller' => 'periods', 'action' => 'index')); ?> </li>
				<li><?php //echo $this->Html->link(__('New Period'), array('controller' => 'periods', 'action' => 'add')); ?> </li>
				<li><?php //echo $this->Html->link(__('List Commitments'), array('controller' => 'commitments', 'action' => 'index')); ?> </li>
				<li><?php //echo $this->Html->link(__('New Commitment'), array('controller' => 'commitments', 'action' => 'add')); ?> </li>
			</ul>
		</div>
	-->


		</table>
        <div class="card shadow mb-4">


</div>


                            </div>
                        </div>
                    </div>

                </div>

				</div>
     
				</div>
                  
                    



                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->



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
    <script src="../vendor/jquery/jquery.min.js"></script>
    <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="../vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="../js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="../vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="../vendor/datatables/dataTables.bootstrap4.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="../js/demo/chart-area-demo.js"></script>
    <script src="../js/demo/chart-pie-demo.js"></script>

    <!-- Page level custom scripts -->
    <script src="../vendor/bootstrap/js/demo/datatables-demo.js"></script>

</body>

</html>








