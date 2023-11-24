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
                <!-- End of Topbar -->

<!-- botones -->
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
<!-- botones -->


                <!-- Begin Page Content -->
                <div class="container-fluid">
                <h1 class="h3 mb-2 text-gray-800"><?php echo __('Ministerial Sectorals Gender Commitments '); ?></h1>
                    <!--<p class="mb-4">Titulo</p>-->
                            
                     <!-- Page Heading -->
                    


                        


        <div class="answers">

           <!-- DataTables Example -->
           <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">
                            
                                <?php //echo "aaaa".$this->Form->create('Answer'); 
                                 echo $commitment['Commitment']['name']; 
                                ?>
                            </h6>
                        </div>



	<?php //echo $this->Form->create('Answer'); ?>
	<fieldset>
		<legend><?php //echo __('Ministerial Transversal Gender Commitments '); ?></legend>
		<h3><?php //echo $commitment['Commitment']['name']; ?></h3>


 

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button> 

                </nav>
                <!-- End of Topbar -->

        <!-- Begin Page Content -->
        <div class="container-fluid">

            <!-- Page Heading -->
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <div class="commitments">                       
     
    <div class="answers">
	<?php echo $this->Form->create('Answer'); ?>
	<fieldset>
	
		<table class="table table-bordered" width="100%" cellspacing="0">
			<?php $count = 0; ?>

            <div class="card shadow mb-4 border-bottom-warning">

<!-- ********************************************************************************************** -->
    <!-- Card Header - Accordion Collapse acordeon ejemplo-->
    <a href="#collapseCardExample5" class="d-block card-header py-3" data-toggle="collapse"
        role="button" aria-expanded="true" aria-controls="collapseCardExample5">
        <h6 class="m-0 font-weight-bold text-primary"><?php echo __("Formulación");?></h6>
    </a>
    <!-- Card Content - -->
    <div class="collapse show" id="collapseCardExample5">
        <div class="card-body">
        <a class="collapse-item" href="../commitments/index_sectoral?i=1">Transversal</a><br><br>
        <a class="collapse-item" href="../commitments/index_sectoral?i=2">Sectoral</a>
        </div>
    </div>
</div>
<!-- ********************************************************************************************** -->
            <?php  for($year=$periodStart;$year<=$periodEnd;$year++):?>                            
                
                <?php for($year=$periodStart;$year<=$periodEnd;$year++):?>

                   
			<tr><td colspan="2">  

            <a href="#collapseCardExample6" class="d-block card-header py-3" data-toggle="collapse"
                    role="button" aria-expanded="true" aria-controls="collapseCardExample6">
                    <h6 class="m-0 font-weight-bold text-primary"><?php echo __('Period ').$year; ?></h6>
            </a>    

            </td></tr>

			<?php foreach($questions as $question): ?>

<div class="collapse show" id="collapseCardExample6">
<div class="card-body">                   
					
</div>        
</div>

				<?php endforeach; ?>
			<?php endfor; ?>

			<?php endfor; ?>
        



		</table>	
	</fieldset>
	<?php echo $this->Form->end(__('Submit')); ?>
</div>







                        
                    </div>

                </div>

                    <!-- Page Heading -->  

                    



                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->



        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

<!-- botones -->
<div class="card shadow mb-4">


</div>
<!-- botones -->

    <!-- Bootstrap core JavaScript-->
    <script src="../../vendor/jquery/jquery.min.js"></script>
    <script src="../../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="../../vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="../../js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="../../vendor/datatables/jquery.dataTables.min.js"></s
    cript>
    <script src="../../vendor/datatables/dataTables.bootstrap4.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="../../vendor/bootstrap/js/demo/datatables-demo.js"></script>

</body>

</html>