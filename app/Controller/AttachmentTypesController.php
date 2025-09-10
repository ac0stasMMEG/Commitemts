<?php
App::uses('AppController', 'Controller');
/**
 * AttachmentTypes Controller
 *
 * @property AttachmentType $AttachmentType
 * @property PaginatorComponent $Paginator
 * @property SessionComponent $Session
 * @property FlashComponent $Flash
 */
class AttachmentTypesController extends AppController {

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
		$this->AttachmentType->recursive = 0;
		$this->set('attachmentTypes', $this->Paginator->paginate());
	}

/**
 * view method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function view($id = null) {
		if (!$this->AttachmentType->exists($id)) {
			throw new NotFoundException(__('Invalid attachment type'));
		}
		$options = array('conditions' => array('AttachmentType.' . $this->AttachmentType->primaryKey => $id));
		$this->set('attachmentType', $this->AttachmentType->find('first', $options));
	}

/**
 * add method
 *
 * @return void
 */
	public function add() {
		if ($this->request->is('post')) {
			$this->AttachmentType->create();
			if ($this->AttachmentType->save($this->request->data)) {
				$this->Flash->success(__('The attachment type has been saved.'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Flash->error(__('The attachment type could not be saved. Please, try again.'));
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
		if (!$this->AttachmentType->exists($id)) {
			throw new NotFoundException(__('Invalid attachment type'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->AttachmentType->save($this->request->data)) {
				$this->Flash->success(__('The attachment type has been saved.'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Flash->error(__('The attachment type could not be saved. Please, try again.'));
			}
		} else {
			$options = array('conditions' => array('AttachmentType.' . $this->AttachmentType->primaryKey => $id));
			$this->request->data = $this->AttachmentType->find('first', $options);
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
		if (!$this->AttachmentType->exists($id)) {
			throw new NotFoundException(__('Invalid attachment type'));
		}
		$this->request->allowMethod('post', 'delete');
		if ($this->AttachmentType->delete($id)) {
			$this->Flash->success(__('The attachment type has been deleted.'));
		} else {
			$this->Flash->error(__('The attachment type could not be deleted. Please, try again.'));
		}
		return $this->redirect(array('action' => 'index'));
	}
}
