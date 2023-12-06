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
class ApprovalsController extends AppController {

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
	public function index() {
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
	public function view($id = null) {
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
	public function add($level = 1, $ministryId = null) {
		if ($this->request->is('post')){
			
			$personId = $this->Session->read('Auth.User.Person.id');

			if($level == 1):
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
			$this->request->data['status'] = 1;

			$this->Approval->create();
			if ($this->Approval->save($this->request->data)) {
				//$this->send_email('acortes@mmeg.cl', $level,1);
				$this->Flash->success(__('The approval has been saved.'));
			}else{
				$this->Flash->error(__('The approval could not be saved. Please, try again.'));
			}

			if(($level == 1) OR ($level == 3)):
				return $this->redirect(array('controller' => 'commitments', 'action' => 'index_sectoral'));
			elseif(($level == 2) OR ($level == 4) OR ($level == 5)):
				return $this->redirect(array('controller' => 'commitments', 'action' => 'index_sectorialist', $ministryId));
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
	public function edit($id = null) {
		if (!$this->Approval->exists($id)) {
			throw new NotFoundException(__('Invalid approval'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->Approval->save($this->request->data)) {
				$this->Flash->success(__('The approval has been saved.'));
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
	public function delete($id = null) {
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
	public function send_email($to = null, $level = null, $status = null) {

		if(($status == 1) AND ($level == 1)):
			$subject = 'Envío de Compromisos ministeriales de Género para revisión';
			$message = 'Estimada Sectorialista.<br><br>Se hace envío de la formulación de Compromisos Ministeriales de Género del para vuestra revisión y retroalimentación.<br><br>Saludos cordiales<br>Asesora Ministerial';
		elseif(($status == 1) AND ($level == 2)):
			$subject = 'Envío de Compromisos ministeriales de Género por retroalimentación';
			$message = 'Estimada Asesora.<br><br>Se hace envío de la retroalimentación de Compromisos Ministeriales de Género del para vuestra revisión.<br><br>Saludos cordiales<br>Sectorialista';
		elseif(($status == 1) AND ($level == 3)):
			$subject = 'Envío de Compromisos ministeriales de Género por retroalimentación';
			$message = 'Estimada Sectorialista.<br><br>Se hace envío de la retroalimentación de Compromisos Ministeriales de Género del para vuestra revisión.<br><br>Saludos cordiales<br>Asesora Ministerial';
		elseif(($status == 1) AND ($level == 4)):
			$subject = 'Envío de Compromisos ministeriales de Género por retroalimentación';
			$message = 'Estimada Jefa DPI y Ministra.<br><br>Se hace envío de la retroalimentación de Compromisos Ministeriales de Género del para vuestra revisión.<br><br>Saludos cordiales<br>Sectorialista';
		elseif(($status == 1) AND ($level == 5)):
			$subject = 'Envío de Compromisos ministeriales de Género por retroalimentación';
			$message = 'Estimada Asesora Ministerial.<br><br>Se hace envío de la retroalimentación de Compromisos Ministeriales de Género del para vuestra revisión.<br><br>Saludos cordiales<br>Sectorialista';
		endif;

		$Email = new CakeEmail();

		$Email->config('smtp')
			->emailFormat('html')
			->template('default')
			->to($to)
			->subject($subject); 
		if($Email->send($message)){
			// Acción
		} else  { //debug('no enviado');
			$this->Session->setFlash(__('Problem during sending email.'), 'flash/error');
		} 
	}
}
