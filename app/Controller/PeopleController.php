<?php
App::uses('AppController', 'Controller');
/**
 * People Controller
 *
 * @property Person $Person
 * @property PaginatorComponent $Paginator
 */
class PeopleController extends AppController {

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
		$this->Person->recursive = 0;
		$this->set('people', $this->Paginator->paginate());
	}

/**
 * view method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function view($id = null) {
		if (!$this->Person->exists($id)) {
			throw new NotFoundException(__('Invalid person'));
		}
		$options = array('conditions' => array('Person.' . $this->Person->primaryKey => $id));
		$this->set('person', $this->Person->find('first', $options));
	}

/**
 * add method
 *
 * @return void
 */
	public function add() {
		if ($this->request->is('post')) { //debug($this->request->data); exit;

			$this->request->data['Person']['parent_id'] = ($this->request->data['Person']['parent_id'] == '') ? NULL : $this->request->data['Person']['parent_id'];

			$this->Person->create();
			if ($this->Person->save($this->request->data)) {
				$this->Flash->success(__('The person has been saved.'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Flash->error(__('The person could not be saved. Please, try again.'));
			}
		}
		$people = $this->Person->find('all', array('conditions' => array('Person.ministry_id' => '63f2a1db-6c91-43bb-8cce-0a3c3fd738ab'), 'order' => array('Person.name' => 'ASC')));
		$parents = Hash::combine($people, '{n}.Person.id', array('%s %s','{n}.Person.name', '{n}.Person.lastname')); //debug($parents);
		$ministries = $this->Person->Ministry->find('list');
		$this->set(compact('parents', 'ministries'));
	}

/**
 * edit method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function edit($id = null) {
		if (!$this->Person->exists($id)) {
			throw new NotFoundException(__('Invalid person'));
		}
		if ($this->request->is(array('post', 'put'))) {

			$this->request->data['Person']['parent_id'] = ($this->request->data['Person']['parent_id'] == '') ? NULL : $this->request->data['Person']['parent_id'];
			
			if ($this->Person->save($this->request->data)) {
				$this->Flash->success(__('The person has been saved.'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Flash->error(__('The person could not be saved. Please, try again.'));
			}
		} else {
			$options = array('conditions' => array('Person.' . $this->Person->primaryKey => $id));
			$this->request->data = $this->Person->find('first', $options);
		}
		$people = $this->Person->find('all', array('conditions' => array('Person.ministry_id' => '63f2a1db-6c91-43bb-8cce-0a3c3fd738ab'), 'order' => array('Person.name' => 'ASC')));
		$parents = Hash::combine($people, '{n}.Person.id', array('%s %s','{n}.Person.name', '{n}.Person.lastname')); //debug($parents);
		$ministries = $this->Person->Ministry->find('list');
		$this->set(compact('parents', 'ministries'));
	}

/**
 * delete method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function delete($id = null) {
		if (!$this->Person->exists($id)) {
			throw new NotFoundException(__('Invalid person'));
		}
		$this->request->allowMethod('post', 'delete');
		if ($this->Person->delete($id)) {
			$this->Flash->success(__('The person has been deleted.'));
		} else {
			$this->Flash->error(__('The person could not be deleted. Please, try again.'));
		}
		return $this->redirect(array('action' => 'index'));
	}
}
