<?php
App::uses('AppController', 'Controller');
App::uses('CakeEmail', 'Network/Email');
/**
 * Approvals Controller
 *
 * @property Approval $Approval
 * @property PaginatorComponent $Paginator
 * @property SessionComponent $Session
 * @property FlashComponent $Flash
 */
class ApprovalsController extends AppController
{

	/**
	 * Components
	 *
	 * @var array
	 */
	public $components = array('Paginator', 'Session', 'Flash');

	/**
	 * index method
	 *
	 * @return void
	 */
	public function index()
	{
		$this->Approval->recursive = 0;
		$this->set('approvals', $this->Paginator->paginate());
	}

	/**
	 * view method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function view($id = null)
	{
		if (!$this->Approval->exists($id)) {
			throw new NotFoundException(__('Invalid approval'));
		}
		$options = array('conditions' => array('Approval.' . $this->Approval->primaryKey => $id));
		$this->set('approval', $this->Approval->find('first', $options));
	}

	/**
	 * add method
	 *
	 * @return void
	 */
	public function add($level = 1, $ministryId = null, $status = 1)
	{ //debug($this->request->data); exit;
		if ($this->request->is('post')) {

			if (!empty($this->request->data['Data'])):
				$level = $this->request->data['Data']['level'];
				$ministryId = $this->request->data['Data']['ministry_id'];
				$status = $this->request->data['Data']['status'];
				$obsertation = $this->request->data['Data']['observation'];

				$this->request->data['observation'] = $obsertation;
			endif;

			$personId = $this->Session->read('Auth.User.Person.id');

			if ($level == 1):
				$ministryId = $this->Session->read('Auth.User.Person.ministry_id');
			endif;

			$this->Approval->updateAll(
				array('active' => 0),
				array('Approval.ministry_id' => $ministryId, 'Approval.approval_type_id' => '66ee3361-1ec0-4532-94a0-5834e043f920')
			);

			$this->request->data['approval_type_id'] = '66ee3361-1ec0-4532-94a0-5834e043f920';
			$this->request->data['ministry_id'] = $ministryId;
			$this->request->data['person_id'] = $personId;
			$this->request->data['level'] = $level;
			$this->request->data['status'] = $status;

			$this->Approval->create();
			if ($this->Approval->save($this->request->data)) {
				//$this->send_email('acortes@mmeg.cl', $level,1);
				$this->Flash->success(__('Acción realizada de manera correcta.'));
			} else {
				$this->Flash->error(__('The approval could not be saved. Please, try again.'));
			}

			if (($level == 1) or ($level == 3) or ($level == 6)):
				return $this->redirect(array('controller' => 'commitments', 'action' => 'index_sectoral'));
			elseif (($level == 2) or ($level == 4) or ($level == 5)):
				return $this->redirect(array('controller' => 'commitments', 'action' => 'index_sectorialist', $ministryId));
			elseif ($level == 7):
				return $this->redirect(array('controller' => 'commitments', 'action' => 'index_minister_sector'));
			endif;
		}
	}

	/**
	 * add_implementation method
	 *
	 * @return void
	 */
	public function add_implementation($level = null, $ministryId = null, $status = null, $period = null, $phase = null)
	{ //debug($ministryId ); //exit;

		$this->loadModel('Period');
		$this->loadModel('Person');

		$periodActived = $this->Period->field('period_var', array('active' => 1)); //debug($periodActived);
		$sectorialistEmail = $this->Person->find('first', array('conditions' => array('Person.parent_id <>' => NULL, 'Person.ministry_id' => $ministryId)));

		if ($this->request->is('post')) {

			//$approvalTypeId = ($phase == 1) ? 'd070732d-cd31-4b0d-a3ca-2a44ec44990e' : '7ce9dc87-bd68-4db7-94d7-9b777ddb19d6';
			//ImplementaciÃ³n 1er Periodo   :   ImplementaciÃ³n 2do Periodo
			if ($phase == 1) {
				$approvalTypeId = 'd070732d-cd31-4b0d-a3ca-2a44ec44990e'; // Implementación 1er Periodo
			} elseif ($phase == 2) {
				$approvalTypeId = '7ce9dc87-bd68-4db7-94d7-9b777ddb19d6'; // Implementación 2do Periodo
			} elseif ($phase == 3) {
				$approvalTypeId = '2d052351-4d63-4bb9-bc5f-354304c9760b'; // Implementación 3er Periodo
			}

			if (!empty($this->request->data['Data'])):
				$level = $this->request->data['Data']['level'];
				$ministryId = $this->request->data['Data']['ministry_id'];
				$status = $this->request->data['Data']['status'];
				$obsertation = $this->request->data['Data']['observation'];

				$this->request->data['observation'] = $obsertation;
			endif;

			$personId = $this->Session->read('Auth.User.Person.id');

			$this->Approval->updateAll(
				array('active' => 0),
				array('Approval.ministry_id' => $ministryId, 'Approval.approval_type_id' => $approvalTypeId)
			);

			$this->request->data['approval_type_id'] = $approvalTypeId;
			$this->request->data['ministry_id'] = $ministryId;
			$this->request->data['person_id'] = $personId;
			$this->request->data['level'] = $level;
			$this->request->data['status'] = $status;
			$this->request->data['reporting_period'] = $periodActived;

			$this->Approval->create();
			if ($this->Approval->save($this->request->data)) {
				if (!empty($sectorialistEmail)):
					$this->send_email_implementation($sectorialistEmail['ParentPerson']['email'], $level, 1);
					$this->Flash->success(__('Acción realizada de manera correcta.'));
				else:
					$this->Flash->error(__('El sector no tiene asignado un/una sectorialista. No se pudo enviar la alerta.'));
				endif;
			} else {
				$this->Flash->error(__('The approval could not be saved. Please, try again.'));
			}

			if ($level == 1):
				return $this->redirect(array('controller' => 'commitments', 'action' => 'index_sectoral_implementation', $period, $phase));
			elseif (($level == 2) or ($level == 3)):
				return $this->redirect(array('controller' => 'commitments', 'action' => 'index_sectorialist_implementation', $period, $phase, $ministryId));
			endif;
		}
	}

	/**
	 * add_evaluation method
	 *
	 * @return void
	 */
	public function add_evaluation($level = null, $ministryId = null, $status = null, $period = null)
	{ //debug($status); exit;
		if ($this->request->is('post')) {

			if (!empty($this->request->data['Data'])):
				$level = $this->request->data['Data']['level'];
				$ministryId = $this->request->data['Data']['ministry_id'];
				$status = $this->request->data['Data']['status'];
				$obsertation = $this->request->data['Data']['observation'];

				$this->request->data['observation'] = $obsertation;
			endif;

			$personId = $this->Session->read('Auth.User.Person.id');

			$this->Approval->updateAll(
				array('active' => 0),
				array('Approval.ministry_id' => $ministryId, 'Approval.approval_type_id' => 'd30326c2-2bb1-4c8b-8bb2-edcc5a0ea4e4')
			);

			$this->request->data['approval_type_id'] = 'd30326c2-2bb1-4c8b-8bb2-edcc5a0ea4e4';
			$this->request->data['ministry_id'] = $ministryId;
			$this->request->data['person_id'] = $personId;
			$this->request->data['level'] = $level;
			$this->request->data['status'] = $status;

			$this->Approval->create();
			if ($this->Approval->save($this->request->data)) {
				//$this->send_email_implementation('acortes@mmeg.cl', $level,1);
				$this->Flash->success(__('Acción realizada de manera correcta.'));
			} else {
				$this->Flash->error(__('The approval could not be saved. Please, try again.'));
			}

			if ($level == 1):
				return $this->redirect(array('controller' => 'commitments', 'action' => 'index_sectoral_evaluation', $period));
			elseif ($level == 2):
				return $this->redirect(array('controller' => 'commitments', 'action' => 'index_minister_sector_evaluation', $period));
			elseif ($level == 3):
				return $this->redirect(array('controller' => 'commitments', 'action' => 'index_sectorialist_evaluation', $period, $ministryId));
			endif;
		}
	}

	/**
	 * edit method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function edit($id = null)
	{
		if (!$this->Approval->exists($id)) {
			throw new NotFoundException(__('Invalid approval'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->Approval->save($this->request->data)) {
				$this->Flash->success(__('Acción realizada de manera correcta.'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Flash->error(__('The approval could not be saved. Please, try again.'));
			}
		} else {
			$options = array('conditions' => array('Approval.' . $this->Approval->primaryKey => $id));
			$this->request->data = $this->Approval->find('first', $options);
		}
		$approvalTypes = $this->Approval->ApprovalType->find('list');
		$people = $this->Approval->Person->find('list');
		$ministries = $this->Approval->Ministry->find('list');
		$this->set(compact('approvalTypes', 'people', 'ministries'));
	}

	/**
	 * delete method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function delete($id = null)
	{
		if (!$this->Approval->exists($id)) {
			throw new NotFoundException(__('Invalid approval'));
		}
		$this->request->allowMethod('post', 'delete');
		if ($this->Approval->delete($id)) {
			$this->Flash->success(__('The approval has been deleted.'));
		} else {
			$this->Flash->error(__('The approval could not be deleted. Please, try again.'));
		}
		return $this->redirect(array('action' => 'index'));
	}

	/**
	 * send_email method
	 *
	 * @throws NotFoundException
	 * @throws MethodNotAllowedException
	 * @param string $id
	 * @return void
	 */
	public function send_email($to = null, $level = null, $status = null)
	{

		if (($status == 1) and ($level == 1)):
			$subject = 'Envío de Compromisos ministeriales de Género para revisión';
			$message = 'Estimada Sectorialista.<br><br>Se hace envío de la formulación de Compromisos Ministeriales de Género del para vuestra revisión y retroalimentación.<br><br>Saludos cordiales<br>Asesora Ministerial';
		elseif (($status == 1) and ($level == 2)):
			$subject = 'Envío de Compromisos ministeriales de Género por retroalimentación';
			$message = 'Estimada Asesora.<br><br>Se hace envío de la retroalimentación de Compromisos Ministeriales de Género del para vuestra revisión.<br><br>Saludos cordiales<br>Sectorialista';
		elseif (($status == 1) and ($level == 3)):
			$subject = 'Envío de Compromisos ministeriales de Género por retroalimentación';
			$message = 'Estimada Sectorialista.<br><br>Se hace envío de la retroalimentación de Compromisos Ministeriales de Género del para vuestra revisión.<br><br>Saludos cordiales<br>Asesora Ministerial';
		elseif (($status == 1) and ($level == 4)):
			$subject = 'Envío de Compromisos ministeriales de Género por retroalimentación';
			$message = 'Estimada Jefa DPI y Ministra.<br><br>Se hace envío de la retroalimentación de Compromisos Ministeriales de Género del para vuestra revisión.<br><br>Saludos cordiales<br>Sectorialista';
		elseif (($status == 1) and ($level == 5)):
			$subject = 'Envío de Compromisos ministeriales de Género por retroalimentación';
			$message = 'Estimada Asesora Ministerial.<br><br>Se hace envío de la retroalimentación de Compromisos Ministeriales de Género del para vuestra revisión.<br><br>Saludos cordiales<br>Sectorialista';
		elseif (($status == 1) and ($level == 7)):
			$subject = 'Compromisos Ministeriales Aprobado Ministra/o Sector';
			$message = 'Estimada(o).<br><br>Se hace envío de la aprobación de los Compromisos Ministeriales de Género.<br><br>Saludos cordiales<br>Ministra/o Sector';
		endif;

		$Email = new CakeEmail();

		$Email->config('smtp')
			->emailFormat('html')
			->template('default')
			->to($to)
			->subject($subject);
		if ($Email->send($message)) {
			// Acción
		} else { //debug('no enviado');
			$this->Session->setFlash(__('Problem during sending email.'), 'flash/error');
		}
	}

	/**
	 * send_email_implementation method
	 *
	 * @throws NotFoundException
	 * @throws MethodNotAllowedException
	 * @param string $id
	 * @return void
	 */
	/*public function send_email_implementation($to = null, $level = null, $status = null)
	   {

		   $this->loadModel('Person');

		   if (($status == 1) and ($level == 1)):

			   $personId = $this->Session->read('Auth.User.Person.id');
			   $ministryName = $this->Person->find('first', array('conditions' => array('Person.id' => $personId)));

			   $subject = $ministryName['Ministry']['name'] . ' - Reporte Compromisos Ministeriales de Género';
			   $message = 'Estimada sectorialista, junto con saludar y en el marco de la implementación los Compromisos Ministerial de Género 2022-2026, como cartera enviamos al Ministerio de la Mujer y la equidad de género el Informe de avance para vuestra retroalimentación.<br><br>Saludos Cordiales<br>Asesora Ministerial de género.';

		   endif;

		   $Email = new CakeEmail();

		   $Email->config('smtp')
			   ->emailFormat('html')
			   ->template('default')
			   ->to($to)
			   ->subject($subject);
		   if ($Email->send($message)) {
			   // Acción
		   } else { //debug('no enviado');
			   $this->Session->setFlash(__('Problem during sending email.'), 'flash/error');
		   }

		   //exit;
	   }*/
	public function send_email_implementation($to = null, $level = null, $status = null)
	{

		if (($status == 1) and ($level == 1)):
			$subject = 'Envío de Compromisos ministeriales de Género para revisión';
			$message = 'Estimada Sectorialista.<br><br>Se hace envío de la formulación de Compromisos Ministeriales de Género del para vuestra revisión y retroalimentación.<br><br>Saludos cordiales<br>Asesora Ministerial';
		elseif (($status == 1) and ($level == 2)):
			$subject = 'Envío de Compromisos ministeriales de Género por retroalimentación';
			$message = 'Estimada Asesora.<br><br>Se hace envío de la retroalimentación de Compromisos Ministeriales de Género del para vuestra revisión.<br><br>Saludos cordiales<br>Sectorialista';
		elseif (($status == 1) and ($level == 3)):
			$subject = 'Envío de Compromisos ministeriales de Género por retroalimentación';
			$message = 'Estimada Sectorialista.<br><br>Se hace envío de la retroalimentación de Compromisos Ministeriales de Género del para vuestra revisión.<br><br>Saludos cordiales<br>Asesora Ministerial';
		elseif (($status == 1) and ($level == 4)):
			$subject = 'Envío de Compromisos ministeriales de Género por retroalimentación';
			$message = 'Estimada Jefa DPI y Ministra.<br><br>Se hace envío de la retroalimentación de Compromisos Ministeriales de Género del para vuestra revisión.<br><br>Saludos cordiales<br>Sectorialista';
		elseif (($status == 1) and ($level == 5)):
			$subject = 'Envío de Compromisos ministeriales de Género por retroalimentación';
			$message = 'Estimada Asesora Ministerial.<br><br>Se hace envío de la retroalimentación de Compromisos Ministeriales de Género del para vuestra revisión.<br><br>Saludos cordiales<br>Sectorialista';
		elseif (($status == 1) and ($level == 7)):
			$subject = 'Compromisos Ministeriales Aprobado Ministra/o Sector';
			$message = 'Estimada(o).<br><br>Se hace envío de la aprobación de los Compromisos Ministeriales de Género.<br><br>Saludos cordiales<br>Ministra/o Sector';
		endif;

		$Email = new CakeEmail();

		$Email->config('smtp')
			->emailFormat('html')
			->template('default')
			->to($to)
			->subject($subject);
		if ($Email->send($message)) {
			// Acción
		} else { //debug('no enviado');
			$this->Session->setFlash(__('Problem during sending email.'), 'flash/error');
		}
	}


	/**
	 * attach method
	 *
	 * @return void
	 */
	public function attach()
	{

		$this->loadModel('Attachment');

		if ($this->request->is('post')) { //debug($this->request->data); exit;

			$this->Attachment->create();

			$this->request->data['Data']['file']['attachment_type_id'] = 'bcce0b85-cebf-4a59-b3fe-8028c2326387'; //Resoluciónd

			if ($this->Attachment->save($this->request->data['Data']['file'])) {
				mkdir('../webroot/files/' . $this->Attachment->getInsertID(), 0777, true);
				if (move_uploaded_file($this->request->data['Data']['file']['tmp_name'], '../webroot/files/' . $this->Attachment->getInsertID() . '/' . $this->request->data['Data']['file']['name'])) {
					//$this->send_email('acortes@mmeg.cl',7,1);
					$this->Flash->success(__('Acción realizada de manera correcta.'));
				} else {
					rmdir($this->Attachment->getInsertID());
					$this->Flash->error(__('The attachment could not be saved. Please, try again.'));
				}
				return $this->redirect(array('controller' => 'commitments', 'action' => 'index_sectoral'));
			}
		}
	}
}
