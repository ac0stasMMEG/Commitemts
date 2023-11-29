<?php
App::uses('AppController', 'Controller');
/**
 * Answers Controller
 *
 * @property Answer $Answer
 * @property PaginatorComponent $Paginator
 */
class AnswersController extends AppController {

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
		$this->Answer->recursive = 0;
		$this->set('answers', $this->Paginator->paginate());
	}

/**
 * view method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function view($commitmentId = null) {

		$ministryId = $this->Session->read('Auth.User.Person.ministry_id');
		$questions = $this->Answer->find('all', array('conditions' => array('commitment_id' => $commitmentId, 'Answer.ministry_id' => $ministryId), 'order' => array('Answer.period' => 'ASC', 'Question.order' => 'ASC')));
		$results = Hash::combine($questions , '{n}.Question.order', '{n}', '{n}.Answer.period');
		$commitment = $this->Answer->Commitment->find('first', array('conditions' => array('Commitment.id' => $commitmentId))); //debug($commitment); exit;

		$this->set(compact('results', 'commitment'));
	}

/**
 * add method
 *
 * @return void
 */
	public function add() {
		if ($this->request->is('post')) {
			$this->Answer->create();
			if ($this->Answer->save($this->request->data)) {
				$this->Flash->success(__('The answer has been saved.'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Flash->error(__('The answer could not be saved. Please, try again.'));
			}
		}
		$people = $this->Answer->Person->find('list');
		$commitments = $this->Answer->Commitment->find('list');
		$questions = $this->Answer->Question->find('list');
		$this->set(compact('people', 'commitments', 'questions'));
	}

/**
 * add_sectoral method
 *
 * @return void
 */
	public function add_sectoral($commitmentId = null) {
		if ($this->request->is('post')) { //debug($this->request->data); exit;
			
			$this->Answer->Commitment->save($this->request->data['Commitment']);

			if ($this->Answer->saveAll($this->request->data['Answer'])) {
				$this->Flash->success(__('The answer has been saved.'));
				return $this->redirect(array('controller' => 'commitments', 'action' => 'index_sectoral'));
			} else {
				$this->Flash->error(__('The answer could not be saved. Please, try again.'));
			}
		}
		$categoryId = $this->Answer->Commitment->field('category_id', array('id' => $commitmentId));
		$ministryId = $this->Session->read('Auth.User.Person.ministry_id');
		$questions = $this->Answer->Question->CategoryQuestion->find('all', array('recursive' => 2, 'conditions' => array('category_id' => $categoryId), 'order' => array('order' => 'ASC'))); //debug($questions); exit;
		$periodStart = $this->Answer->Commitment->Category->Period->field('start', array('active' => 1));
		$periodEnd = $this->Answer->Commitment->Category->Period->field('end', array('active' => 1));
		$commitment = $this->Answer->Commitment->find('first', array('conditions' => array('Commitment.id' => $commitmentId)));
		$this->set(compact('commitmentId', 'questions', 'periodStart', 'periodEnd', 'commitment', 'ministryId'));
	}

/**
 * add_transversal method
 *
 * @return void
 */
	public function add_transversal($commitmentId = null) {
		if ($this->request->is('post')) {
			if ($this->Answer->saveAll($this->request->data['Answer'])) {
				$this->Flash->success(__('The answer has been saved.'));
				return $this->redirect(array('controller' => 'commitments', 'action' => 'index_sectoral'));
			} else {
				$this->Flash->error(__('The answer could not be saved. Please, try again.'));
			}
		}

		$ministryId = $this->Session->read('Auth.User.Person.ministry_id');
		$questions = $this->Answer->Question->CategoryQuestion->find('all', array('recursive' => 2, 'conditions' => array('category_id' => '3ad3c4b7-57de-4f22-a465-b9718995b55a'), 'order' => array('order' => 'ASC'))); //debug($questions); exit;
		$periodStart = $this->Answer->Commitment->Category->Period->field('start', array('active' => 1));
		$periodEnd = $this->Answer->Commitment->Category->Period->field('end', array('active' => 1));
		$commitment = $this->Answer->Commitment->find('first', array('conditions' => array('Commitment.id' => $commitmentId)));
		$this->set(compact('commitmentId', 'questions', 'periodStart', 'periodEnd', 'commitment', 'ministryId'));
	}

/**
 * edit method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function edit($id = null) {
		if (!$this->Answer->exists($id)) {
			throw new NotFoundException(__('Invalid answer'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->Answer->save($this->request->data)) {
				$this->Flash->success(__('The answer has been saved.'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Flash->error(__('The answer could not be saved. Please, try again.'));
			}
		} else {
			$options = array('conditions' => array('Answer.' . $this->Answer->primaryKey => $id));
			$this->request->data = $this->Answer->find('first', $options);
		}
		$people = $this->Answer->Person->find('list');
		$commitments = $this->Answer->Commitment->find('list');
		$questions = $this->Answer->Question->find('list');
		$this->set(compact('people', 'commitments', 'questions'));
	}

/**
 * delete method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function delete($id = null) {
		if (!$this->Answer->exists($id)) {
			throw new NotFoundException(__('Invalid answer'));
		}
		$this->request->allowMethod('post', 'delete');
		if ($this->Answer->delete($id)) {
			$this->Flash->success(__('The answer has been deleted.'));
		} else {
			$this->Flash->error(__('The answer could not be deleted. Please, try again.'));
		}
		return $this->redirect(array('action' => 'index'));
	}

/**
 * delete method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function delete_commitment($id = null, $type = null) {

		$ministryId = $this->Session->read('Auth.User.Person.ministry_id');
		$delete = $this->Answer->deleteAll(array('Answer.commitment_id' => $id, 'Answer.ministry_id' => $ministryId));

		if($type == 0):
			$this->Answer->Commitment->delete($id);
		endif;

		if ($delete) {
			$this->Flash->success(__('The answer has been deleted.'));
		} else {
			$this->Flash->error(__('The answer could not be deleted. Please, try again.'));
		}

		return $this->redirect(array('controller' => 'commitments', 'action' => 'index_sectoral'));
	}

/**
 * get_value method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function get_value($questionId = null, $commitmentId = null, $period = null, $ministrId = null, $field = null) {
		$value = $this->Answer->field($field, array('question_id' => $questionId, 'period' => $period, 'commitment_id' => $commitmentId, 'ministry_id' => $ministrId));

		return $value;
	}
}
