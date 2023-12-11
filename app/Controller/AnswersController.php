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
	public function view($commitmentId = null, $ministryId = null) {

		$questions = $this->Answer->find('all', array('conditions' => array('commitment_id' => $commitmentId, 'Answer.ministry_id' => $ministryId), 'order' => array('Answer.period' => 'ASC', 'Question.order' => 'ASC')));
		$results = Hash::combine($questions , '{n}.Question.order', '{n}', '{n}.Answer.period');
		$commitment = $this->Answer->Commitment->find('first', array('conditions' => array('Commitment.id' => $commitmentId))); //debug($commitment); exit;

		$this->set(compact('results', 'commitment'));
	}

/**
 * view_form method
 *
 * @return void
 */
	public function view_form($type = null, $ministryId = null) {

		if ($this->request->is('post')) { //debug($this->request->data); exit;
			if ($this->Answer->saveAll($this->request->data['Answer'])) {
				$this->Flash->success(__('The answer has been saved.'));
				return $this->redirect(array('controller' => 'commitments', 'action' => 'index_sectorialist', $ministryId));
			} else {
				$this->Flash->error(__('The answer could not be saved. Please, try again.'));
			}
		}

		if($this->Session->read('Auth.User.Group.id') == 2):
			if($type == 1):
				$this->Session->write('Auth.User.Form.transversal', 1);
			elseif($type == 2):
				$this->Session->write('Auth.User.Form.sectorial', 1);
			endif;
		endif;

		if($type == 1):
			$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => '51acadaa-e7fb-412b-9fec-285c7ae45cd8'), 'order' => array('order' => 'ASC'))); //debug($questions); exit;
			$countRow = $this->Answer->Commitment->find('count', array('conditions' => array('ministry_id' => NULL)));
			$commitment = $this->Answer->Commitment->Category->find('first', array('conditions' => array('Period.active' => 1, 'Category.all' => 1)));
		elseif($type == 2):
			$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => '1c42bc8d-771e-4850-8381-7bb60183db57'), 'order' => array('order' => 'ASC'))); //debug($questions); exit;
			$countRow = $this->Answer->Commitment->find('count', array('conditions' => array('Category.all' => 0, 'Commitment.ministry_id' => $ministryId), 'order' => array('order' => 'ASC')));
			$commitment = $this->Answer->Commitment->Category->find('first', array('conditions' => array('Period.active' => 1, 'Category.all' => 0)));
		endif;

		$this->set(compact('questions', 'countRow', 'commitment', 'ministryId'));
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
 * add_form method
 *
 * @return void
 */
	public function add_form($type = null, $ministryId = null) {

		if ($this->request->is('post')) { //debug($this->request->data); exit;
			if ($this->Answer->saveAll($this->request->data['Answer'])) {
				$this->Flash->success(__('The answer has been saved.'));
				return $this->redirect(array('controller' => 'commitments', 'action' => 'index_sectorialist', $ministryId));
			} else {
				$this->Flash->error(__('The answer could not be saved. Please, try again.'));
			}
		}

		if($type == 1):
			$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => '51acadaa-e7fb-412b-9fec-285c7ae45cd8'), 'order' => array('order' => 'ASC'))); //debug($questions); exit;
			$countRow = $this->Answer->Commitment->find('count', array('conditions' => array('ministry_id' => NULL)));
			$commitment = $this->Answer->Commitment->Category->find('first', array('conditions' => array('Period.active' => 1, 'Category.all' => 1)));
		elseif($type == 2):
			$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => '1c42bc8d-771e-4850-8381-7bb60183db57'), 'order' => array('order' => 'ASC'))); //debug($questions); exit;
			$countRow = $this->Answer->Commitment->find('count', array('conditions' => array('Category.all' => 0, 'Commitment.ministry_id' => $ministryId), 'order' => array('order' => 'ASC')));
			$commitment = $this->Answer->Commitment->Category->find('first', array('conditions' => array('Period.active' => 1, 'Category.all' => 0)));
		endif;

		$this->set(compact('questions', 'countRow', 'commitment', 'ministryId'));
	}

/**observation method
 *
 * @return void
 */
	public function add_observation($type = null, $ministryId = null, $commitmentId = null) {

		$this->loadModel('User');

		$groupId = $this->Session->read('Auth.User.Group.id');
		$name = $this->Session->read('Auth.User.Person.name').' '.$this->Session->read('Auth.User.Person.lastname');

		if ($this->request->is('post')) { //debug($this->request->data); exit;
			if ($this->Answer->saveAll($this->request->data['Answer'])) {
				$this->Flash->success(__('The answer has been saved.'));

				if($groupId == 5):
					return $this->redirect(array('controller' => 'commitments', 'action' => 'index_dpi', $ministryId));
				elseif($groupId == 6):
					return $this->redirect(array('controller' => 'commitments', 'action' => 'index_minister', $ministryId));
				elseif($groupId == 4):
					return $this->redirect(array('controller' => 'commitments', 'action' => 'index_sectorialist', $ministryId));
				endif;
			} else {
				$this->Flash->error(__('The answer could not be saved. Please, try again.'));
			}
		}

		$commitment = $this->Answer->Commitment->find('first', array('conditions' => array('Commitment.id' => $commitmentId)));
		
		if($type == 1):
			$questions = $this->Answer->Question->find('all', array('conditions' => array('Question.id' => '564ce829-8232-455b-987b-94a7d84120f1'), 'order' => array('order' => 'ASC'))); //debug($questions); exit;
		elseif($type == 2):
			$questions = $this->Answer->Question->find('all', array('conditions' => array('Question.id' => '7d4cd2c1-42b8-472c-aabb-a6bbc3400c8f'), 'order' => array('order' => 'ASC'))); //debug($questions); exit;
		elseif($type == 3):
			$commitmentTransversal = $this->Answer->Commitment->Category->find('first', array('conditions' => array('Period.active' => 1, 'Category.all' => 1)));

			$obsDPI = $this->Answer->field('name', array('Answer.question_id' => '564ce829-8232-455b-987b-94a7d84120f1', 'Answer.commitment_id' => $commitmentTransversal['Commitment'][0]['id'], 'Answer.ministry_id' => $ministryId));
			$obsMinister = $this->Answer->field('name', array('Answer.question_id' => '7d4cd2c1-42b8-472c-aabb-a6bbc3400c8f', 'Answer.commitment_id' => $commitmentTransversal['Commitment'][0]['id'], 'Answer.ministry_id' => $ministryId));

			$questions = $this->Answer->Question->find('all', array('conditions' => array('Question.id' => '5435146a-f347-4a47-9f09-4d491910862d'), 'order' => array('order' => 'ASC'))); //debug($questions); exit;
		elseif($type == 4):
			
			$commitmentSectorial = $this->Answer->Commitment->Category->find('first', array('conditions' => array('Period.active' => 1, 'Category.all' => 0)));

			$obsDPI = $this->Answer->field('name', array('Answer.question_id' => '564ce829-8232-455b-987b-94a7d84120f1', 'Answer.commitment_id' => $commitmentSectorial['Commitment'][0]['id'], 'Answer.ministry_id' => $ministryId));
			$obsMinister = $this->Answer->field('name', array('Answer.question_id' => '7d4cd2c1-42b8-472c-aabb-a6bbc3400c8f', 'Answer.commitment_id' => $commitmentSectorial['Commitment'][0]['id'], 'Answer.ministry_id' => $ministryId));

			$questions = $this->Answer->Question->find('all', array('conditions' => array('Question.id' => '5435146a-f347-4a47-9f09-4d491910862d'), 'order' => array('order' => 'ASC'))); //debug($questions); exit;
		endif;

		$nameDPI = $this->User->find('first', array('conditions' => array('group_id' => 5)));
		$nameMinister = $this->User->find('first', array('conditions' => array('group_id' => 6)));

		$this->set(compact('questions', 'countRow', 'commitmentId', 'ministryId', 'commitment', 'groupId', 'obsDPI', 'obsMinister', 'nameDPI', 'nameMinister', 'name'));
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
	public function get_value($questionId = null, $commitmentId = null, $period = null, $ministrId = null, $field = null) { //debug($period);
		$period = ($period == 'NULL') ? NULL : $period;
		$value = $this->Answer->field($field, array('question_id' => $questionId, 'period' => $period, 'commitment_id' => $commitmentId, 'ministry_id' => $ministrId));

		return $value;
	}
}
