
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

    <script serc="https://code.jquery.com/jquery-3.1.0.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script> 

    <!-- Custom styles for this page -->
    <link rel="stylesheet" href="../vendor/datatables/dataTables.bootstrap4.min.css" type="text/css">
    <link rel="stylesheet" href="../vendor/datatables/dataTables.bootstrap4.min.js" type="text/css">
    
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
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">
                <h1 class="h3 mb-2 text-gray-800"><?php //echo $ministryName; ?></h1>
                    <!-- Page Heading -->



                    <?php 
                    if(isset($_GET['i']) and $_GET['i'] == 1 ){ ?>                        
           <!-- DataTables Example -->
           <div class="card shadow mb-4">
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
</div>	

                    <div class="card shadow mb-4">



                    
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary"><?php echo __('Transversals')?></h6>
                        </div>
            <div class="card-body">
            <div class="table-responsive">

            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
			<thead>
				<tr>
					<th><?php echo $this->Paginator->sort('order'); ?></th>
					<th><?php echo $this->Paginator->sort('name'); ?></th>
					<th class="actions"><?php echo __('Actions'); ?></th>
				</tr>
			</thead>

            <tfoot>
                <tr>
					<th><?php echo $this->Paginator->sort('order'); ?></th>
					<th><?php echo $this->Paginator->sort('name'); ?></th>
					<th class="actions"><?php echo __('Actions'); ?></th>
			    </tr>
            </tfoot>

			<tbody>
				<?php foreach ($transversalCommitments  as $commitment): ?>
					<tr>
						<td><?php echo h($commitment['Commitment']['order']); ?>&nbsp;</td>
						<td><?php echo h($commitment['Commitment']['name']); ?>&nbsp;</td>
						<td class="actions">
							<?php echo $this->Html->link(__('Add'), array('controller' => 'answers', 'action' => 'add_transversal', $commitment['Commitment']['id'])); ?>
						</td>
					</tr>
				<?php endforeach; 
				
				?>
			</tbody>
		</table>

                            </div>
                        </div>
                    </div>

                </div>


                    <?php } ?>

                    <!-- Page Heading --> 
                    
                    






                    <div class="card shadow mb-4">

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
                    <a href="/commitments/users/dashboard" class="btn btn-warning btn-icon-split">
                    <span class="icon text-white-50">
                            <i class="fas fa-flag"></i>
                     </span>
                    <span class="text">Logout</span>
                    </a>
</div>
</div>
<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel"><?php echo __('Add Commitments');?></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
    <?php $groupId = $this->Session->read('Auth.User.group_id');
  echo $this->Form->create('Commitment');  ?>
  <fieldset>
		
  <?php
      echo $this->Form->input('category_id');
      echo $this->Form->hidden('ministry_id', array('value' => $ministryId));
      echo $this->Form->input('name');
      echo $this->Form->hidden('order', array('value' => 0));
  ?>
  </fieldset>


      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <?php echo $this->Form->end(__('Submit'), array('type'=>'button','class'=>'btn btn-primary')); ?>
        <!--<button type="button" class="btn btn-primary">Save changes</button>-->
      </div>
    </div>
  </div>
</div>

                    <?php
                    
                    


                    if(isset($_GET['i']) and $_GET['i'] == 2 ){ ?>
           <!-- DataTables Example -->
           <!-- dash -->
           <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary"><?php echo __('Sectorals');?></h6>
                        </div>
            <div class="card-body">
            <div class="table-responsive">

            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
			<thead>
            <tr>
					<th><?php echo __('Order'); ?></th>
					<th><?php echo __('Category'); ?></th>
					<th><?php echo $this->Paginator->sort('name'); ?></th>
					<th class="actions"><?php echo __('Actions'); ?></th>
					<th class="actions" style="text-align:center">
						<?php //echo $this->Html->link(__('Add Commitments'), array('action' => 'add_sectoral')); ?>
                        <!-- Button trigger modal -->
<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
<?php echo __("Add Commitments"); ?>
</button>
					</th>
				</tr>
			</thead>

            <tfoot>
            <tr>
					<th><?php echo __('Order'); ?></th>
					<th><?php echo __('Category'); ?></th>
					<th><?php echo $this->Paginator->sort('name'); ?></th>
					<th class="actions"><?php echo __('Actions'); ?></th>
					<th class="actions" style="text-align:center">
						<?php echo $this->Html->link(__('Add Commitments'), array('action' => 'add_sectoral')); ?>
					</th>
				</tr>
            </tfoot>

			<tbody>
				<?php foreach ($sectoralCommitments as $num => $commitment): ?>
					<tr>
						<td><?php echo ++$num; ?>&nbsp;</td>
						<td><?php echo h($commitment['Category']['name']); ?>&nbsp;</td>
						<td><?php echo h($commitment['Commitment']['name']); ?>&nbsp;</td>
						<td class="actions">
							<?php echo $this->Html->link(__('Add'), array('controller' => 'answers', 'action' => 'add_sectoral', $commitment['Commitment']['id'])); ?>
						</td>
						<td></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>

                            </div>
                        </div>
                    </div>

                </div>

                        <?php } ?>
                    
                        <br>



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
    <script src="../vendor/datatables/jquery.dataTables.min.js"></s
    cript>
    <script src="../vendor/datatables/dataTables.bootstrap4.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="../vendor/bootstrap/js/demo/datatables-demo.js"></script>

</body>

</html>