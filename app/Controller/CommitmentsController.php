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
		
		$ministryId = $this->Session->read('Auth.User.Person.ministry_id');
		$transversalCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 1), 'order' => array('order' => 'ASC')));
		$sectoralCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 0, 'Commitment.ministry_id' => $ministryId), 'order' => array('order' => 'ASC'))); //debug($this->Session->read('Auth.User')); exit;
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
		$approval = $this->Commitment->Ministry->Approval->find('first', array('conditions' => array('level' => 1, 'approval_type_id' => '66ee3361-1ec0-4532-94a0-5834e043f920', 'Approval.ministry_id' => $ministryId, 'status' => 1)));

		$this->set(compact('transversalCommitments', 'ministryName', 'sectoralCommitments','categories', 'ministries', 'ministryId', 'approval'));
	}

/**
 * index_sectorialist method
 *
 * @return void
 */
	public function index_sectorialist($ministryId = null) {

		$this->loadModel('Person');

		$transversalCommitments = NULL;
		$sectoralCommitments =  NULL;

		$personId = $this->Session->read('Auth.User.Person.id');
		$people = $this->Person->find('all', array('conditions' => array('Person.parent_id' => $personId)));
		$ministries = Hash::combine($people, '{n}.Ministry.id', '{n}.Ministry.name');

		if ($this->request->is('post')) { //debug($this->request->data); exit;

			$ministryId = $this->request->data['Data']['ministry_id'];
			$transversalCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 1), 'order' => array('order' => 'ASC')));
			
		}

		if(!is_null($ministryId)){
			$transversalCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 1), 'order' => array('order' => 'ASC')));
		}

		$sectoralCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 0, 'Commitment.ministry_id' => $ministryId), 'order' => array('order' => 'ASC')));
		$categories = $this->Commitment->Category->find('list', array('conditions' => array('parent_id <>' => NULL, 'all' => 0)));
		
		$this->set(compact('transversalCommitments', 'sectoralCommitments','categories', 'ministries', 'ministryId'));
	}

/**
 * dpi method
 *
 * @return void
 */
	public function index_dpi($ministryId = null) {

		$this->loadModel('Person');

		$transversalCommitments = NULL;
		$sectoralCommitments =  NULL;

		$personId = $this->Session->read('Auth.User.Person.id');
		$ministries = $this->Person->Ministry->find('list');

		if ($this->request->is('post')) { //debug($this->request->data); exit;

			$ministryId = $this->request->data['Data']['ministry_id'];
			$transversalCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 1), 'order' => array('order' => 'ASC')));
			
		}

		if(!is_null($ministryId)){
			$transversalCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 1), 'order' => array('order' => 'ASC')));
		}

		$sectoralCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 0, 'Commitment.ministry_id' => $ministryId), 'order' => array('order' => 'ASC')));
		$categories = $this->Commitment->Category->find('list', array('conditions' => array('parent_id <>' => NULL, 'all' => 0)));
		
		$this->set(compact('transversalCommitments', 'sectoralCommitments','categories', 'ministries', 'ministryId'));
	}

/**
 * dpi method
 *
 * @return void
 */
	public function index_minister($ministryId = null) {

		$this->loadModel('Person');

		$transversalCommitments = NULL;
		$sectoralCommitments =  NULL;

		$personId = $this->Session->read('Auth.User.Person.id');
		$ministries = $this->Person->Ministry->find('list');

		if ($this->request->is('post')) { //debug($this->request->data); exit;

			$ministryId = $this->request->data['Data']['ministry_id'];
			$transversalCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 1), 'order' => array('order' => 'ASC')));
			
		}

		if(!is_null($ministryId)){
			$transversalCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 1), 'order' => array('order' => 'ASC')));
		}

		$sectoralCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 0, 'Commitment.ministry_id' => $ministryId), 'order' => array('order' => 'ASC')));
		$categories = $this->Commitment->Category->find('list', array('conditions' => array('parent_id <>' => NULL, 'all' => 0)));
		
		$this->set(compact('transversalCommitments', 'sectoralCommitments','categories', 'ministries', 'ministryId'));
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
		$status = $this->Approval->field('status', array('approval_type_id' => '66ee3361-1ec0-4532-94a0-5834e043f920', 'ministry_id' => $ministryId, 'active' => 1));
		$level = $this->Approval->field('level', array('approval_type_id' => '66ee3361-1ec0-4532-94a0-5834e043f920', 'ministry_id' => $ministryId, 'active' => 1));

		$this->set(compact('answers', 'answerBlank', 'approval', 'status', 'level'));
		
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
		$status = $this->Approval->field('status', array('approval_type_id' => '66ee3361-1ec0-4532-94a0-5834e043f920', 'ministry_id' => $ministryId, 'active' => 1));
		$level = $this->Approval->field('level', array('approval_type_id' => '66ee3361-1ec0-4532-94a0-5834e043f920', 'ministry_id' => $ministryId, 'active' => 1));

		$this->set(compact('answers', 'id', 'type', 'approval', 'category', 'ministryId', 'status', 'level'));
		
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
		$status = $this->Approval->field('status', array('approval_type_id' => '66ee3361-1ec0-4532-94a0-5834e043f920', 'ministry_id' => $ministryId, 'active' => 1));
		$level = $this->Approval->field('level', array('approval_type_id' => '66ee3361-1ec0-4532-94a0-5834e043f920', 'ministry_id' => $ministryId, 'active' => 1));

		$viewFormTransversal = $this->Session->read('Auth.User.Form.transversal');
		$viewFormSectorial = $this->Session->read('Auth.User.Form.sectorial');

		$this->set(compact('countTransversal', 'countSectoral', 'totalSectoral', 'approval', 'status', 'level', 'ministryId', 'viewFormTransversal', 'viewFormSectorial'));
		
		$this->render('/Elements/button_send', 'ajax');

	}

/**
 * get_status2 method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function get_status2($id = null, $ministryId = null) {

		$this->loadModel('Approval');

		$status = $this->Approval->field('status', array('approval_type_id' => '66ee3361-1ec0-4532-94a0-5834e043f920', 'ministry_id' => $ministryId, 'active' => 1));
		$level = $this->Approval->field('level', array('approval_type_id' => '66ee3361-1ec0-4532-94a0-5834e043f920', 'ministry_id' => $ministryId, 'active' => 1));

		$this->set(compact('status', 'level'));
		
		$this->render('/Elements/status2', 'ajax');

	}

/**
* get_buttons2 method
*
* @throws NotFoundException
* @param string $id
* @return void
*/
	public function get_buttons2($id = null, $ministryId = null) {

		$this->loadModel('Approval');

		$status = $this->Approval->field('status', array('approval_type_id' => '66ee3361-1ec0-4532-94a0-5834e043f920', 'ministry_id' => $ministryId, 'active' => 1));
		$level = $this->Approval->field('level', array('approval_type_id' => '66ee3361-1ec0-4532-94a0-5834e043f920', 'ministry_id' => $ministryId, 'active' => 1));

		$this->set(compact('status', 'level', 'ministryId', 'id'));
		
		$this->render('/Elements/buttons2', 'ajax');

	}

/**
* get_button_send2 method
*
* @throws NotFoundException
* @param string $id
* @return void
*/
	public function get_button_send2($ministryId = null) { //debug($ministryId);

		$this->loadModel('Approval');
		$this->loadModel('Level');

		$status = $this->Approval->field('status', array('approval_type_id' => '66ee3361-1ec0-4532-94a0-5834e043f920', 'ministry_id' => $ministryId, 'active' => 1));
		$level = $this->Approval->field('level', array('approval_type_id' => '66ee3361-1ec0-4532-94a0-5834e043f920', 'ministry_id' => $ministryId, 'active' => 1));

		$commitmentTransversal = $this->Commitment->Category->find('first', array('conditions' => array('Period.active' => 1, 'Category.all' => 1)));
		$commitmentSectorial = $this->Commitment->Category->find('first', array('conditions' => array('Period.active' => 1, 'Category.all' => 0)));

		$sectorialBlank = $this->Commitment->Answer->find('first', array('conditions' => array('Answer.commitment_id' => $commitmentSectorial['Commitment'][0]['id'], 'Answer.ministry_id' => $ministryId, 'Answer.name' => ''))); //debug($sectorialBlank);
		$transversalBlank = $this->Commitment->Answer->find('first', array('conditions' => array('Answer.commitment_id' => $commitmentTransversal['Commitment'][0]['id'], 'Answer.ministry_id' => $ministryId, 'Answer.name' => ''))); //debug($transversalBlank); //exit;
		$countSectorialBlank = $this->Commitment->Answer->find('count', array('conditions' => array('Answer.commitment_id' => $commitmentSectorial['Commitment'][0]['id'], 'Answer.ministry_id' => $ministryId, 'period' => NULL))); //debug($countBlank); exit;
		$countTransversalBlank = $this->Commitment->Answer->find('count', array('conditions' => array('Answer.commitment_id' => $commitmentTransversal['Commitment'][0]['id'], 'Answer.ministry_id' => $ministryId, 'period' => NULL))); //debug($countBlank); exit;

		$obsTranversalBlank = $this->Commitment->Answer->find('first', array('conditions' => array('Answer.commitment_id' => $commitmentTransversal['Commitment'][0]['id'], 'Answer.ministry_id' => $ministryId, 'Answer.name' => '', 'Answer.question_id' => '5435146a-f347-4a47-9f09-4d491910862d'))); //debug($obsTranversalBlank); //exit;
		$obsSectorialBlank = $this->Commitment->Answer->find('first', array('conditions' => array('Answer.commitment_id' => $commitmentSectorial['Commitment'][0]['id'], 'Answer.ministry_id' => $ministryId, 'Answer.name' => '', 'Answer.question_id' => '5435146a-f347-4a47-9f09-4d491910862d'))); //debug($obsSectorialBlank); exit;
		$countObsTranversalBlank = $this->Commitment->Answer->find('count', array('conditions' => array('Answer.commitment_id' => $commitmentTransversal['Commitment'][0]['id'], 'Answer.ministry_id' => $ministryId, 'period' => NULL, 'Answer.question_id' => '5435146a-f347-4a47-9f09-4d491910862d'))); //debug($obsTranversalBlank); //exit;
		$countObsSectorialBlank = $this->Commitment->Answer->find('count', array('conditions' => array('Answer.commitment_id' => $commitmentSectorial['Commitment'][0]['id'], 'Answer.ministry_id' => $ministryId, 'period' => NULL, 'Answer.question_id' => '5435146a-f347-4a47-9f09-4d491910862d'))); //debug($obsSectorialBlank); exit;

		$datesAuthorities = $this->Level->find('first', array('conditions' => array('Level.id' => '46e3e3bf-4916-4488-90f4-06c4aec48f65'))); //debug($datesAuthorities ); exit;

		$this->set(compact('status', 'level', 'ministryId', 'sectorialBlank', 'transversalBlank', 'countSectorialBlank', 'countTransversalBlank', 'commitmentTransversal', 'commitmentSectorial', 'obsTranversalBlank', 'obsSectorialBlank', 'countObsTranversalBlank', 'countObsSectorialBlank', 'datesAuthorities'));
		
		$this->render('/Elements/button_send2', 'ajax');

	}

/**
 * get_status3 method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function get_status3($id = null, $ministryId = null) {

		$this->loadModel('Approval');

		$status = $this->Approval->field('status', array('approval_type_id' => '66ee3361-1ec0-4532-94a0-5834e043f920', 'ministry_id' => $ministryId, 'active' => 1));
		$level = $this->Approval->field('level', array('approval_type_id' => '66ee3361-1ec0-4532-94a0-5834e043f920', 'ministry_id' => $ministryId, 'active' => 1));

		$this->set(compact('status', 'level'));
		
		$this->render('/Elements/status3', 'ajax');

	}

/**
* get_buttons3 method
*
* @throws NotFoundException
* @param string $id
* @return void
*/
	public function get_buttons3($id = null, $ministryId = null) {

		$this->loadModel('Approval');

		$status = $this->Approval->field('status', array('approval_type_id' => '66ee3361-1ec0-4532-94a0-5834e043f920', 'ministry_id' => $ministryId, 'active' => 1));
		$level = $this->Approval->field('level', array('approval_type_id' => '66ee3361-1ec0-4532-94a0-5834e043f920', 'ministry_id' => $ministryId, 'active' => 1));

		$this->set(compact('status', 'level', 'ministryId', 'id'));
		
		$this->render('/Elements/buttons3', 'ajax');

	}

/**
* get_button_send3 method
*
* @throws NotFoundException
* @param string $id
* @return void
*/
	public function get_button_send3($ministryId = null) { //debug($ministryId);

		$this->loadModel('Approval');
		$this->loadModel('Level');

		$status = $this->Approval->field('status', array('approval_type_id' => '66ee3361-1ec0-4532-94a0-5834e043f920', 'ministry_id' => $ministryId, 'active' => 1));
		$level = $this->Approval->field('level', array('approval_type_id' => '66ee3361-1ec0-4532-94a0-5834e043f920', 'ministry_id' => $ministryId, 'active' => 1));
		$groupId = $this->Session->read('Auth.User.Group.id');
		
		$commitmentTransversal = $this->Commitment->Category->find('first', array('conditions' => array('Period.active' => 1, 'Category.all' => 1)));
		$commitmentSectorial = $this->Commitment->Category->find('first', array('conditions' => array('Period.active' => 1, 'Category.all' => 0)));

		$datesAuthorities = $this->Level->find('first', array('conditions' => array('Level.id' => '46e3e3bf-4916-4488-90f4-06c4aec48f65'))); //debug($datesAuthorities ); exit;

		$this->set(compact('status', 'level', 'ministryId', 'commitmentSectorial', 'commitmentTransversal', 'groupId', 'datesAuthorities'));
		
		$this->render('/Elements/button_send3', 'ajax');

	}
}
