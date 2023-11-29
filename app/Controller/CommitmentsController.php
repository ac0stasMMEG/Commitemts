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

	public $paginate = array('Commitment'=>array(
        'ministry_id' => '',
    )); 

/**
 * index method
 *
 * @return void
 */
	public function index() {
		$this->Commitment->recursive = 0;
		$options = array('conditions' => array('ministry_id' => NULL), 'order' => array('Commitment.order' => 'ASC'));
		$this->Paginator->settings = $options;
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
		$this->set(compact('transversalCommitments', 'ministryName', 'sectoralCommitments','categories', 'ministries', 'ministryId'));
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

/**
 * get_status method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function get_status($id = null) {

		$this->loadModel('Approval');

		$ministryId = $this->Session->read('Auth.User.Person.ministry_id');
		$answers = $this->Commitment->Answer->find('all', array('conditions' => array('Answer.commitment_id' => $id, 'Answer.ministry_id' => $ministryId))); //debug(count($answers));

		$answerBlank = $this->Commitment->Answer->find('first', array('conditions' => array('Answer.commitment_id' => $id, 'Answer.ministry_id' => $ministryId, 'Answer.name' => ''))); //debug($answerBlank);

		$approval = $this->Approval->field('status', array('approval_type_id' => '66ee3361-1ec0-4532-94a0-5834e043f920', 'ministry_id' => $ministryId));

		$this->set(compact('answers', 'answerBlank', 'approval'));
		
		$this->render('/Elements/status', 'ajax');

	}

/**
 * get_buttons method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function get_buttons($id = null, $type = null) {

		$this->loadModel('Approval');

		$category = $this->Commitment->find('first', array('conditions' => array('Commitment.id' => $id))); //debug($category);
		$ministryId = $this->Session->read('Auth.User.Person.ministry_id');
		$answers = $this->Commitment->Answer->find('all', array('conditions' => array('Answer.commitment_id' => $id, 'Answer.ministry_id' => $ministryId))); //debug(count($answers));

		$approval = $this->Approval->field('status', array('approval_type_id' => '66ee3361-1ec0-4532-94a0-5834e043f920', 'ministry_id' => $ministryId));

		$this->set(compact('answers', 'id', 'type', 'approval', 'category'));
		
		$this->render('/Elements/buttons', 'ajax');

	}

/**
 * get_buttons method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function get_button_send() {

		$this->loadModel('Approval');

		$ministryId = $this->Session->read('Auth.User.Person.ministry_id');
		$transversalCommitments = $this->Commitment->find('list', array('fields' => array('id', 'id'), 'conditions' => array('ministry_id' => NULL))); //debug($transversalCommitments); //exit;

		$countTransversal = count($transversalCommitments); //debug($countTransversal);

		foreach($transversalCommitments as $transversalId):

			$answers = $this->Commitment->Answer->field('id', array('Answer.name' => '', 'commitment_id' => $transversalId, 'Answer.ministry_id' => $ministryId));

			$answersExist = $this->Commitment->Answer->field('id', array('commitment_id' => $transversalId, 'Answer.ministry_id' => $ministryId));

			if(empty($answers) AND !empty($answersExist)):
				$countTransversal--;
			endif;

		endforeach; //debug($countTransversal);

		$sectoralCommitments = $this->Commitment->find('list', array('fields' => array('id', 'id'),'conditions' => array('Commitment.ministry_id' => $ministryId), 'order' => array('order' => 'ASC'))); //debug($this->Session->read('Auth.User')); exit;
		$totalSectoral = $this->Commitment->find('all', array('conditions' => array('Commitment.ministry_id' => $ministryId), 'group' => array('category_id')));

		$countSectoral = count($sectoralCommitments); //debug($countSectoral);

		foreach($sectoralCommitments as $sectoralId):

			$answers = $this->Commitment->Answer->field('id', array('Answer.name' => '', 'commitment_id' => $sectoralId, 'Answer.ministry_id' => $ministryId));

			$answersExist = $this->Commitment->Answer->field('id', array('commitment_id' => $sectoralId, 'Answer.ministry_id' => $ministryId));

			if(empty($answers) AND !empty($answersExist)):
				$countSectoral--;
			endif;

		endforeach; //debug($countSectoral);

		$approval = $this->Approval->field('status', array('approval_type_id' => '66ee3361-1ec0-4532-94a0-5834e043f920', 'ministry_id' => $ministryId));

		$this->set(compact('countTransversal', 'countSectoral', 'totalSectoral', 'approval'));
		
		$this->render('/Elements/button_send', 'ajax');

	}
}
