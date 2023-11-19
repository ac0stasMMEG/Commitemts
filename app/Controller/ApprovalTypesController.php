<?php
App::uses('AppController', 'Controller');
/**
 * ApprovalTypes Controller
 *
 * @property ApprovalType $ApprovalType
 * @property PaginatorComponent $Paginator
 * @property SessionComponent $Session
 * @property FlashComponent $Flash
 */
class ApprovalTypesController extends AppController {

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
		$this->ApprovalType->recursive = 0;
		$this->set('approvalTypes', $this->Paginator->paginate());
	}

/**
 * view method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function view($id = null) {
		if (!$this->ApprovalType->exists($id)) {
			throw new NotFoundException(__('Invalid approval type'));
		}
		$options = array('conditions' => array('ApprovalType.' . $this->ApprovalType->primaryKey => $id));
		$this->set('approvalType', $this->ApprovalType->find('first', $options));
	}

/**
 * add method
 *
 * @return void
 */
	public function add() {
		if ($this->request->is('post')) {
			$this->ApprovalType->create();
			if ($this->ApprovalType->save($this->request->data)) {
				$this->Flash->success(__('The approval type has been saved.'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Flash->error(__('The approval type could not be saved. Please, try again.'));
			}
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
		if (!$this->ApprovalType->exists($id)) {
			throw new NotFoundException(__('Invalid approval type'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->ApprovalType->save($this->request->data)) {
				$this->Flash->success(__('The approval type has been saved.'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Flash->error(__('The approval type could not be saved. Please, try again.'));
			}
		} else {
			$options = array('conditions' => array('ApprovalType.' . $this->ApprovalType->primaryKey => $id));
			$this->request->data = $this->ApprovalType->find('first', $options);
		}
	}

/**
 * delete method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function delete($id = null) {
		if (!$this->ApprovalType->exists($id)) {
			throw new NotFoundException(__('Invalid approval type'));
		}
		$this->request->allowMethod('post', 'delete');
		if ($this->ApprovalType->delete($id)) {
			$this->Flash->success(__('The approval type has been deleted.'));
		} else {
			$this->Flash->error(__('The approval type could not be deleted. Please, try again.'));
		}
		return $this->redirect(array('action' => 'index'));
	}
}
