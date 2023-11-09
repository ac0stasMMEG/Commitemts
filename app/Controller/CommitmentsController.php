<?php
App::uses('AppController', 'Controller');
/**
 * Commitments Controller
 *
 * @property Commitment $Commitment
 * @property PaginatorComponent $Paginator
 * @property SessionComponent $Session
 * @property FlashComponent $Flash
 */
class CommitmentsController extends AppController {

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
		$this->Commitment->recursive = 0;
		$this->set('commitments', $this->Paginator->paginate());
	}

/**
 * index method
 *
 * @return void
 */
	public function index_sectoral() {
		
		$transversalCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 1), 'order' => array('order' => 'ASC')));
		$sectoralCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 0, 'Commitment.ministry_id' => $this->Session->read('Auth.User.Person.ministry_id')), 'order' => array('order' => 'ASC'))); //debug($this->Session->read('Auth.User')); exit;
		$ministryName = $this->Commitment->Ministry->field('name', array('id' => $this->Session->read('Auth.User.Person.ministry_id')));

		$this->set(compact('transversalCommitments', 'ministryName', 'sectoralCommitments'));
	}

/**
 * view method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function view($id = null) {
		if (!$this->Commitment->exists($id)) {
			throw new NotFoundException(__('Invalid commitment'));
		}
		$options = array('conditions' => array('Commitment.' . $this->Commitment->primaryKey => $id));
		$this->set('commitment', $this->Commitment->find('first', $options));
	}

/**
 * add method
 *
 * @return void
 */
	public function add() {
		if ($this->request->is('post')) {
			$this->Commitment->create();
			if ($this->Commitment->save($this->request->data)) {
				$this->Flash->success(__('The commitment has been saved.'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Flash->error(__('The commitment could not be saved. Please, try again.'));
			}
		}
		$categories = $this->Commitment->Category->find('list', array('conditions' => array('all' => 1)));
		$this->set(compact('categories'));
	}

/**
 * add method
 *
 * @return void
 */
	public function add_sectoral() {
		if ($this->request->is('post')) {
			$this->Commitment->create();
			if ($this->Commitment->save($this->request->data)) {
				$this->Flash->success(__('The commitment has been saved.'));
				return $this->redirect(array('action' => 'index_sectoral'));
			} else {
				$this->Flash->error(__('The commitment could not be saved. Please, try again.'));
			}
		}
		$categories = $this->Commitment->Category->find('list', array('conditions' => array('parent_id <>' => NULL, 'all' => 0)));
		$ministries = $this->Commitment->Ministry->find('list');
		$ministryId = $this->Session->read('Auth.User.Person.ministry_id');
		$this->set(compact('categories', 'ministries', 'ministryId'));
	}

/**
 * edit method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function edit($id = null) {
		if (!$this->Commitment->exists($id)) {
			throw new NotFoundException(__('Invalid commitment'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->Commitment->save($this->request->data)) {
				$this->Flash->success(__('The commitment has been saved.'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Flash->error(__('The commitment could not be saved. Please, try again.'));
			}
		} else {
			$options = array('conditions' => array('Commitment.' . $this->Commitment->primaryKey => $id));
			$this->request->data = $this->Commitment->find('first', $options);
		}
		$categories = $this->Commitment->Category->find('list');
		$ministries = $this->Commitment->Ministry->find('list');
		$this->set(compact('categories', 'ministries'));
	}

/**
 * delete method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function delete($id = null) {
		if (!$this->Commitment->exists($id)) {
			throw new NotFoundException(__('Invalid commitment'));
		}
		$this->request->allowMethod('post', 'delete');
		if ($this->Commitment->delete($id)) {
			$this->Flash->success(__('The commitment has been deleted.'));
		} else {
			$this->Flash->error(__('The commitment could not be deleted. Please, try again.'));
		}
		return $this->redirect(array('action' => 'index'));
	}
}
