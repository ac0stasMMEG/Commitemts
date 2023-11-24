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



        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">



                <!-- Begin Page Content -->
                <div class="container-fluid">
                <h1 class="h3 mb-2 text-gray-800"><?php //echo $ministryName; ?></h1>
                    <!-- Page Heading -->
                                         
           <!-- DataTables Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary"><?php echo __('QuestionTypes'); ?></h6>
                        </div>
            <div class="card-body">
            <div class="table-responsive">
<div class="questionTypes view">
<table class="table table-bordered"  width="100%" cellspacing="0">
	<dl>
		<dt><?php echo __('Id'); ?></dt>
		<dd>
			<?php echo h($questionType['QuestionType']['id']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Name'); ?></dt>
		<dd>
			<?php echo h($questionType['QuestionType']['name']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Limit'); ?></dt>
		<dd>
			<?php echo h($questionType['QuestionType']['limit']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Options'); ?></dt>
		<dd>
			<?php echo h($questionType['QuestionType']['options']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Created'); ?></dt>
		<dd>
			<?php echo h($questionType['QuestionType']['created']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Modified'); ?></dt>
		<dd>
			<?php echo h($questionType['QuestionType']['modified']); ?>
			&nbsp;
		</dd>
	</dl>
	</table>
</div>
<div class="actions">
	<h3><?php echo __('Actions'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__('Edit Question Type'), array('action' => 'edit', $questionType['QuestionType']['id'])); ?> </li>
		<li><?php echo $this->Form->postLink(__('Delete Question Type'), array('action' => 'delete', $questionType['QuestionType']['id']), array('confirm' => __('Are you sure you want to delete # %s?', $questionType['QuestionType']['id']))); ?> </li>
		<li><?php echo $this->Html->link(__('List Question Types'), array('action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Question Type'), array('action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link(__('List Questions'), array('controller' => 'questions', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Question'), array('controller' => 'questions', 'action' => 'add')); ?> </li>
	</ul>
</div>
<div class="related">
	<h3><?php echo __('Related Questions'); ?></h3>
	<?php if (!empty($questionType['Question'])): ?>
		<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
		<thead>			
	<tr>
		<td><?php echo __('Id'); ?></td>
		<td><?php echo __('Question Type Id'); ?></td>
		<td><?php echo __('Form Type Id'); ?></td>
		<td><?php echo __('Name'); ?></td>
		<td><?php echo __('Order'); ?></td>
		<td><?php echo __('Created'); ?></td>
		<th><?php echo __('Modified'); ?></td>
		<td class="actions"><?php echo __('Actions'); ?></td>
	</tr>
	</thead>    
	<tfoot>
<tr>
	<td><?php echo __('Id'); ?></td>
		<td><?php echo __('Question Type Id'); ?></td>
		<td><?php echo __('Form Type Id'); ?></td>
		<td><?php echo __('Name'); ?></td>
		<td><?php echo __('Order'); ?></td>
		<td><?php echo __('Created'); ?></td>
		<th><?php echo __('Modified'); ?></td>
		<td class="actions"><?php echo __('Actions'); ?></td>
	</tr>
</tfoot>
	
	<?php foreach ($questionType['Question'] as $question): ?>
		<tr>
			<td><?php echo $question['id']; ?></td>
			<td><?php echo $question['question_type_id']; ?></td>
			<td><?php echo $question['form_type_id']; ?></td>
			<td><?php echo $question['name']; ?></td>
			<td><?php echo $question['order']; ?></td>
			<td><?php echo $question['created']; ?></td>
			<td><?php echo $question['modified']; ?></td>
			<td class="actions">
				<?php echo $this->Html->link(__('View'), array('controller' => 'questions', 'action' => 'view', $question['id'])); ?>
				<?php echo $this->Html->link(__('Edit'), array('controller' => 'questions', 'action' => 'edit', $question['id'])); ?>
				<?php echo $this->Form->postLink(__('Delete'), array('controller' => 'questions', 'action' => 'delete', $question['id']), array('confirm' => __('Are you sure you want to delete # %s?', $question['id']))); ?>
			</td>
		</tr>
	<?php endforeach; ?>
	</table>
<?php endif; ?>

	<div class="actions">
		<ul>
			<li><?php echo $this->Html->link(__('New Question'), array('controller' => 'questions', 'action' => 'add')); ?> </li>
		</ul>
	</div>
</div>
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
 
