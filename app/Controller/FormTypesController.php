<?php
App::uses('AppController', 'Controller');
/**
 * FormTypes Controller
 *
 * @property FormType $FormType
 * @property PaginatorComponent $Paginator
 */
class FormTypesController extends AppController {

/**
 * Components
 *
 * @var array
 */
	public $components = array('Paginator');

/**
 * index method
 *
 * @return void
 */
	public function index() {
		$this->FormType->recursive = 0;
		$this->set('formTypes', $this->Paginator->paginate());
	}

/**
 * view method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function view($id = null) {
		if (!$this->FormType->exists($id)) {
			throw new NotFoundException(__('Invalid form type'));
		}
		$options = array('conditions' => array('FormType.' . $this->FormType->primaryKey => $id));
		$this->set('formType', $this->FormType->find('first', $options));
	}

/**
 * add method
 *
 * @return void
 */
	public function add() {
		if ($this->request->is('post')) {
			$this->FormType->create();
			if ($this->FormType->save($this->request->data)) {
				$this->Flash->success(__('The form type has been saved.'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Flash->error(__('The form type could not be saved. Please, try again.'));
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
		if (!$this->FormType->exists($id)) {
			throw new NotFoundException(__('Invalid form type'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->FormType->save($this->request->data)) {
				$this->Flash->success(__('The form type has been saved.'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Flash->error(__('The form type could not be saved. Please, try again.'));
			}
		} else {
			$options = array('conditions' => array('FormType.' . $this->FormType->primaryKey => $id));
			$this->request->data = $this->FormType->find('first', $options);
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
		if (!$this->FormType->exists($id)) {
			throw new NotFoundException(__('Invalid form type'));
		}
		$this->request->allowMethod('post', 'delete');
		if ($this->FormType->delete($id)) {
			$this->Flash->success(__('The form type has been deleted.'));
		} else {
			$this->Flash->error(__('The form type could not be deleted. Please, try again.'));
		}
		return $this->redirect(array('action' => 'index'));
	}
}
