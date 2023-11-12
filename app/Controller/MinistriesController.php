<?php
App::uses('AppController', 'Controller');
/**
 * Ministries Controller
 *
 * @property Ministry $Ministry
 * @property PaginatorComponent $Paginator
 */
class MinistriesController extends AppController {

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
		$this->Ministry->recursive = 0;
		$this->set('ministries', $this->Paginator->paginate());
	}

/**
 * view method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function view($id = null) {
		if (!$this->Ministry->exists($id)) {
			throw new NotFoundException(__('Invalid ministry'));
		}
		$options = array('conditions' => array('Ministry.' . $this->Ministry->primaryKey => $id));
		$this->set('ministry', $this->Ministry->find('first', $options));
	}

/**
 * add method
 *
 * @return void
 */
	public function add() {
		if ($this->request->is('post')) {
			$this->Ministry->create();
			if ($this->Ministry->save($this->request->data)) {
				$this->Flash->success(__('The ministry has been saved.'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Flash->error(__('The ministry could not be saved. Please, try again.'));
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
		if (!$this->Ministry->exists($id)) {
			throw new NotFoundException(__('Invalid ministry'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->Ministry->save($this->request->data)) {
				$this->Flash->success(__('The ministry has been saved.'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Flash->error(__('The ministry could not be saved. Please, try again.'));
			}
		} else {
			$options = array('conditions' => array('Ministry.' . $this->Ministry->primaryKey => $id));
			$this->request->data = $this->Ministry->find('first', $options);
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
		if (!$this->Ministry->exists($id)) {
			throw new NotFoundException(__('Invalid ministry'));
		}
		$this->request->allowMethod('post', 'delete');
		if ($this->Ministry->delete($id)) {
			$this->Flash->success(__('The ministry has been deleted.'));
		} else {
			$this->Flash->error(__('The ministry could not be deleted. Please, try again.'));
		}
		return $this->redirect(array('action' => 'index'));
	}
}
