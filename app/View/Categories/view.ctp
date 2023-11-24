<!DOCTYPE html>
<html lang="en">
 
<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>SB Admin 2 - Cards</title>

    <!-- Custom fonts for this template-->
    <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <?php $groupId = $this->Session->read('Auth.User.group_id');?>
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
                            <h6 class="m-0 font-weight-bold text-primary"><?php echo __('Category'); ?></h6>
                        </div>
            <div class="card-body">
            <div class="table-responsive">

<div class="categories view">            

<table class="table table-bordered"  width="100%" cellspacing="0">


				<tr>
					<th><?php echo __('Id'); ?></th>
					<th><?php echo h($category['Category']['id']); ?></th>
				</tr>
                <tr>
					<th><?php echo __('Parent Category'); ?></th>
					<th><?php echo $this->Html->link($category['ParentCategory']['name'], array('controller' => 'categories', 'action' => 'view', $category['ParentCategory']['id'])); ?></th>
			    </tr>
				<tr>
					<th><?php echo __('Period'); ?></th>
					<th><?php echo $this->Html->link($category['Period']['id'], array('controller' => 'periods', 'action' => 'view', $category['Period']['id'])); ?></th>
				</tr>
                <tr>
					<th><?php echo __('Name'); ?></th>
					<th><?php echo h($category['Category']['name']); ?></th>
			    </tr>  
				<tr>
					<th><?php echo __('All'); ?></th>
					<th><?php 
					 if($category['Category']['all'] == '0'){ ?><font color="red"><?php echo __("No");?></font> <?php } else{?><font color="blue"><?php echo __("Yes");?></font> <?php }?>  
					
					</th>
				</tr>
                <tr>
					<th><?php echo __('Created'); ?></th>
					<th><?php echo h($category['Category']['created']); ?></th>
			    </tr>   
                <tr>
					<th><?php echo __('Modified'); ?></th>
					<th><?php echo h($category['Category']['modified']); ?></th>
				</tr>
                <tr>
					<th><?php  ?></th>
					<th><?php  ?></th>
			    </tr>                                     

	
</table>
	


</div>
<div class="actions">
	<h3><?php echo __('Actions'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__('Edit Category'), array('action' => 'edit', $category['Category']['id'])); ?> </li>
		<li><?php echo $this->Form->postLink(__('Delete Category'), array('action' => 'delete', $category['Category']['id']), array('confirm' => __('Are you sure you want to delete # %s?', $category['Category']['id']))); ?> </li>
		<li><?php echo $this->Html->link(__('List Categories'), array('action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Category'), array('action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Categories'), array('controller' => 'categories', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Parent Category'), array('controller' => 'categories', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Periods'), array('controller' => 'periods', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Period'), array('controller' => 'periods', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Commitments'), array('controller' => 'commitments', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Commitment'), array('controller' => 'commitments', 'action' => 'add')); ?> </li>
	</ul>
</div>
<div class="related">
	<h3><?php echo __('Related Categories'); ?></h3>
	<?php if (!empty($category['ChildCategory'])): ?>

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
<?php foreach ($category['ChildCategory'] as $childCategory): ?>
		<tr>
			<td><?php echo $childCategory['id']; ?></td>
			<td><?php echo $childCategory['parent_id']; ?></td>
			<td><?php echo $childCategory['period_id']; ?></td>
			<td><?php echo $childCategory['name']; ?></td>
			<td><?php echo $childCategory['all']; ?></td>
			<td><?php echo $childCategory['created']; ?></td>
			<td><?php echo $childCategory['modified']; ?></td>
			<td class="actions">
				<?php echo $this->Html->link(__('View'), array('controller' => 'categories', 'action' => 'view', $childCategory['id'])); ?>
				<?php echo $this->Html->link(__('Edit'), array('controller' => 'categories', 'action' => 'edit', $childCategory['id'])); ?>
				<?php echo $this->Form->postLink(__('Delete'), array('controller' => 'categories', 'action' => 'delete', $childCategory['id']), array('confirm' => __('Are you sure you want to delete # %s?', $childCategory['id']))); ?>
			</td>
		</tr>
	<?php endforeach; ?>
    </tbody>    
	</table>
<?php endif; ?>

	<div class="actions">
		<ul>
			<li><?php echo $this->Html->link(__('New Child Category'), array('controller' => 'categories', 'action' => 'add')); ?> </li>
		</ul>
	</div>

</div>
<div class="related">
<h3><?php echo __('Related Commitments'); ?></h3>

<?php if (!empty($category['Commitment'])): ?>

<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
	<thead>
        <tr>
		<th><?php echo __('Id'); ?></th>
		<th><?php echo __('Category Id'); ?></th>
		<th><?php echo __('Ministry Id'); ?></th>
		<th><?php echo __('Name'); ?></th>
		<th><?php echo __('Order'); ?></th>
		<th><?php echo __('Year'); ?></th>
		<th><?php echo __('Created'); ?></th>
		<th><?php echo __('Modified'); ?></th>
		<th class="actions"><?php echo __('Actions'); ?></th>
	</tr>
	</thead>

    <tfoot>
            <tr>
		<th><?php echo __('Id'); ?></th>
		<th><?php echo __('Category Id'); ?></th>
		<th><?php echo __('Ministry Id'); ?></th>
		<th><?php echo __('Name'); ?></th>
		<th><?php echo __('Order'); ?></th>
		<th><?php echo __('Year'); ?></th>
		<th><?php echo __('Created'); ?></th>
		<th><?php echo __('Modified'); ?></th>
		<th class="actions"><?php echo __('Actions'); ?></th>
	</tr>
 </tfoot>

			<tbody>
            <?php foreach ($category['Commitment'] as $commitment): ?>
		<tr>
        <td><?php echo $commitment['id']; ?></td>
			<td><?php echo $commitment['category_id']; ?></td>
			<td><?php echo $commitment['ministry_id']; ?></td>
			<td><?php echo $commitment['name']; ?></td>
			<td><?php echo $commitment['order']; ?></td>
			<td><?php echo $commitment['year']; ?></td>
			<td><?php echo $commitment['created']; ?></td>
			<td><?php echo $commitment['modified']; ?></td>
			<td class="actions">
            <?php echo $this->Html->link(__('View'), array('controller' => 'commitments', 'action' => 'view', $commitment['id'])); ?>
            <?php echo $this->Html->link(__('Edit'), array('controller' => 'commitments', 'action' => 'edit', $commitment['id'])); ?>
				<?php echo $this->Form->postLink(__('Delete'), array('controller' => 'categories', 'action' => 'delete', $childCategory['id']), array('confirm' => __('Are you sure you want to delete # %s?', $childCategory['id']))); ?>
			</td>
		</tr>
	<?php endforeach; ?>
	</tbody>			
	<?php endif; ?>		
			
		</table>




<!--
	<div class="actions">
		<ul>
			<li><?php //echo $this->Html->link(__('New Commitment'), array('controller' => 'commitments', 'action' => 'add')); ?> </li>
		</ul>
	</div>
	-->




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

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->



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




