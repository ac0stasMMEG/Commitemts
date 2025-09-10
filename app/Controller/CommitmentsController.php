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
class CommitmentsController extends AppController
{

	/**
	 * Components
	 *
	 * @var array
	 */
	public $components = array('Paginator', 'Session', 'Flash');
	public $uses = array('Commitment', 'Level', 'Person');

	public $paginate = array(
		'Commitment' => array(
			'ministry_id' => '',
		)
	);

	/**
	 * index method
	 *
	 * @return void
	 */
	public function index()
	{
		$this->Commitment->recursive = 0;
		$options = array('conditions' => array('ministry_id IS NULL'), 'order' => array('Commitment.order' => 'ASC'));
		$this->Paginator->settings = $options;
		$this->set('commitments', $this->Paginator->paginate());
	}

	/**
	 * index_sectoral_edit method
	 *
	 * @return void
	 */
	public function index_sectoral_edit($ministryId = null)
	{

		$this->loadModel('Level');

		if ($this->request->is('post')) { //debug($this->request->data); exit;
			$ministryId = $this->request->data['Data']['ministry_id'];
		}

		$commitments = $this->Commitment->find('all', array('conditions' => array('Category.parent_id' => 'd78b94ff-4c85-41b0-8422-ad3d964fbfd4', 'Commitment.ministry_id' => $ministryId))); //debug($commitments); exit;
		$ministries = $this->Commitment->Ministry->find('list', array('order' => array('name' => 'ASC')));
		$firstReportPeriod = $this->Level->field('reporting_period', array('id' => '7556e1bd-6b4f-44d9-8550-cce84504906b')); //debug($reportPeriod);
		$secondReportPeriod = $this->Level->field('reporting_period', array('id' => '492ec805-2249-4e1e-9550-f41f43210aab')); //debug($reportPeriod);
		$thirdReportPeriod = $this->Level->field('reporting_period', array('id' => 'fbaf211e-60f3-4fef-b46d-d63fa8ac871a')); //debug($reportPeriod);

		$this->set(compact('commitments', 'ministries', 'ministryId', 'firstReportPeriod', 'secondReportPeriod', 'thirdReportPeriod'));
	}

	/**
	 * index_transversal_edit method
	 *
	 * @return void
	 */
	public function index_transversal_edit($ministryId = null)
	{

		if ($this->request->is('post')) { //debug($this->request->data); exit;
			$ministryId = $this->request->data['Data']['ministry_id'];
		}

		$commitments = $this->Commitment->find('all', array('conditions' => array('Category.id' => '3ad3c4b7-57de-4f22-a465-b9718995b55a'), 'order' => array('order' => 'ASC'))); //debug($commitments); exit;
		$ministries = $this->Commitment->Ministry->find('list', array('order' => array('name' => 'ASC')));

		$this->set(compact('commitments', 'ministries', 'ministryId'));
	}

	/**
	 * index method
	 *
	 * @return void
	 */
	public function index_sectoral()
	{

		$ministryId = $this->Session->read('Auth.User.Person.ministry_id');
		$transversalCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 1), 'order' => array('order' => 'ASC')));
		$sectoralCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 0, 'Commitment.ministry_id' => $ministryId), 'order' => array('order' => 'ASC'))); //debug($this->Session->read('Auth.User')); exit;
		$ministryName = $this->Commitment->Ministry->field('name', array('id' => $this->Session->read('Auth.User.Person.ministry_id')));

		if ($this->request->is('post')) { //debug($this->request->data); exit;
			$this->Commitment->create();
			if ($this->Commitment->save($this->request->data)) {
				$this->Flash->success(__('Acción realizada de manera correcta.'));
				return $this->redirect(array('action' => 'index_sectoral'));
			} else {
				$this->Flash->error(__('The commitment could not be saved. Please, try again.'));
			}
		}

		$categories = $this->Commitment->Category->find('list', array('conditions' => array('parent_id <>' => NULL, 'all' => 0)));
		$ministries = $this->Commitment->Ministry->find('list');
		$approval = $this->Commitment->Ministry->Approval->find('first', array('conditions' => array('level' => 1, 'approval_type_id' => '66ee3361-1ec0-4532-94a0-5834e043f920', 'Approval.ministry_id' => $ministryId, 'status' => 1)));
		$observation = $this->Commitment->Ministry->Approval->find('first', array('conditions' => array('level' => 7, 'approval_type_id' => '66ee3361-1ec0-4532-94a0-5834e043f920', 'Approval.ministry_id' => $ministryId, 'status' => 0)));

		$this->set(compact('transversalCommitments', 'ministryName', 'sectoralCommitments', 'categories', 'ministries', 'ministryId', 'approval', 'observation'));
	}

	/**
	 * index_sectoral_implementation method
	 *
	 * @return void
	 */
	public function index_sectoral_implementation($year = null, $phase = null)
	{

		$ministryId = $this->Session->read('Auth.User.Person.ministry_id');
		$transversalCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 1), 'order' => array('order' => 'ASC')));
		$sectoralCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 0, 'Commitment.ministry_id' => $ministryId), 'order' => array('order' => 'ASC'))); //debug($this->Session->read('Auth.User')); exit;
		$ministryName = $this->Commitment->Ministry->field('name', array('id' => $this->Session->read('Auth.User.Person.ministry_id')));
		if ($this->request->is('post')) {
			$this->Commitment->create();
			if ($this->Commitment->save($this->request->data)) {
				$this->Flash->success(__('Acción realizada de manera correcta.'));
				return $this->redirect(array('action' => 'index_sectoral'));
			} else {
				$this->Flash->error(__('The commitment could not be saved. Please, try again.'));
			}
		}
		$categories = $this->Commitment->Category->find('list', array('conditions' => array('parent_id <>' => NULL, 'all' => 0)));
		$ministries = $this->Commitment->Ministry->find('list');

		$this->set(compact('transversalCommitments', 'ministryName', 'sectoralCommitments', 'categories', 'ministries', 'ministryId', 'phase', 'year'));
	}

	/**
	 * index_sectoral_evaluation method
	 *
	 * @return void
	 */
	public function index_sectoral_evaluation($year = null)
	{

		$this->loadModel('Approval');

		$ministryId = $this->Session->read('Auth.User.Person.ministry_id');
		$transversalCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 1), 'order' => array('order' => 'ASC')));
		$sectoralCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 0, 'Commitment.ministry_id' => $ministryId), 'order' => array('order' => 'ASC'))); //debug($this->Session->read('Auth.User')); exit;
		$ministryName = $this->Commitment->Ministry->field('name', array('id' => $this->Session->read('Auth.User.Person.ministry_id')));

		if ($this->request->is('post')) {
			$this->Commitment->create();
			if ($this->Commitment->save($this->request->data)) {
				$this->Flash->success(__('Acción realizada de manera correcta.'));
				return $this->redirect(array('action' => 'index_sectoral'));
			} else {
				$this->Flash->error(__('The commitment could not be saved. Please, try again.'));
			}
		}

		$categories = $this->Commitment->Category->find('list', array('conditions' => array('parent_id <>' => NULL, 'all' => 0)));
		$ministries = $this->Commitment->Ministry->find('list');
		$observation = $this->Approval->field('observation', array('level' => 2, 'status' => 0, 'active' => 1, 'approval_type_id' => 'd30326c2-2bb1-4c8b-8bb2-edcc5a0ea4e4', 'ministry_id' => $ministryId));

		$this->set(compact('transversalCommitments', 'ministryName', 'sectoralCommitments', 'categories', 'ministries', 'ministryId', 'phase', 'year', 'observation'));
	}

	/**
	 * index_sectorialist method
	 *
	 * @return void
	 */
	public function index_sectorialist($ministryId = null)
	{

		$this->loadModel('Person');
		$this->loadModel('Ministry');
		//--------------------------------------------------------//
		/*$this->loadModel('Period');
		$periodYear = $this->Session->read('Auth.User.period');
		$period = $this->Period->find('first', array(
			'conditions' => array('period_var' => $periodYear),
			'fields' => array('id')
		));

		if (!empty($period)) {
			$periodId = $period['Period']['id'];
		} else {
			$this->Flash->error(__('No se encontró un periodo válido. Seleccione uno desde el dashboard.'));
			return $this->redirect($this->referer());
		}*/
		//--------------------------------------------------------//

		$transversalCommitments = NULL;
		$sectoralCommitments = NULL;

		$groupId = $this->Session->read('Auth.User.group_id');
		$personId = $this->Session->read('Auth.User.Person.id');
		$people = $this->Person->find('all', array('conditions' => array('Person.parent_id' => $personId)));
		$ministries = Hash::combine($people, '{n}.Ministry.id', '{n}.Ministry.name');

		if (($groupId == 5) or ($groupId == 8)):
			$ministries = $this->Ministry->find('list', array('order' => array('name' => 'ASC')));
		else:
			$ministries = Hash::combine($people, '{n}.Ministry.id', '{n}.Ministry.name');
		endif;

		if ($this->request->is('post')) { //debug($this->request->data); exit;

			$ministryId = $this->request->data['Data']['ministry_id'];
			$transversalCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 1), 'order' => array('order' => 'ASC')));

		}

		if (!is_null($ministryId)) {
			$transversalCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 1), 'order' => array('order' => 'ASC')));
		}

		$sectoralCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 0, 'Commitment.ministry_id' => $ministryId), 'order' => array('order' => 'ASC')));
		$categories = $this->Commitment->Category->find('list', array('conditions' => array('parent_id <>' => NULL, 'all' => 0)));

		$this->set(compact('transversalCommitments', 'sectoralCommitments', 'categories', 'ministries', 'ministryId'));
	}


	/**
	 * index_sectorialist_implementation method
	 *
	 * @return void
	 */
	public function index_sectorialist_implementation($period = null, $phase = null, $ministryId = null)
	{

		$this->loadModel('Person');
		$this->loadModel('Ministry');
		//--------------------------------------------------------//
		/*$this->loadModel('Period');
		$periodYear = $this->Session->read('Auth.User.period');
		$period = $this->Period->find('first', array(
			'conditions' => array('period_var' => $periodYear),
			'fields' => array('id')
		));

		if (!empty($period)) {
			$periodId = $period['Period']['id'];
		} else {
			$this->Flash->error(__('No se encontró un periodo válido. Seleccione uno desde el dashboard.'));
			return $this->redirect($this->referer());
		}*/
		//--------------------------------------------------------//

		$transversalCommitments = NULL;
		$sectoralCommitments = NULL;

		$personId = $this->Session->read('Auth.User.Person.id');
		$groupId = $this->Session->read('Auth.User.group_id');
		$people = $this->Person->find('all', array('conditions' => array('Person.parent_id' => $personId)));

		if (($groupId == 5) or ($groupId == 8)):
			$ministries = $this->Ministry->find('list', array('order' => array('name' => 'ASC')));
		else:
			$ministries = Hash::combine($people, '{n}.Ministry.id', '{n}.Ministry.name');
		endif;

		if ($this->request->is('post')) { //debug($this->request->data); exit;

			$ministryId = $this->request->data['Data']['ministry_id'];
			$transversalCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 1), 'order' => array('order' => 'ASC')));

		}

		if (!is_null($ministryId)) {
			$transversalCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 1), 'order' => array('order' => 'ASC')));
		}

		$sectoralCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 0, 'Commitment.ministry_id' => $ministryId), 'order' => array('order' => 'ASC')));
		$categories = $this->Commitment->Category->find('list', array('conditions' => array('parent_id <>' => NULL, 'all' => 0)));

		$this->set(compact('transversalCommitments', 'sectoralCommitments', 'categories', 'ministries', 'ministryId', 'period', 'phase', 'groupId'));
	}



	/**
	 * index_minister_sector_evaluation method
	 *
	 * @return void
	 */
	public function index_minister_sector_evaluation($year = null)
	{

		$this->loadModel('Approval');
		$this->loadModel('Question');

		$ministryId = $this->Session->read('Auth.User.Person.ministry_id');
		$transversalCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 1), 'order' => array('order' => 'ASC')));
		$sectoralCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 0, 'Commitment.ministry_id' => $ministryId), 'order' => array('order' => 'ASC'))); //debug($this->Session->read('Auth.User')); exit;
		$ministryName = $this->Commitment->Ministry->field('name', array('id' => $this->Session->read('Auth.User.Person.ministry_id')));

		if ($this->request->is('post')) {
			$this->Commitment->create();
			if ($this->Commitment->save($this->request->data)) {
				$this->Flash->success(__('Acción realizada de manera correcta.'));
				return $this->redirect(array('action' => 'index_sectoral'));
			} else {
				$this->Flash->error(__('The commitment could not be saved. Please, try again.'));
			}
		}

		$categories = $this->Commitment->Category->find('list', array('conditions' => array('parent_id <>' => NULL, 'all' => 0)));
		$ministries = $this->Commitment->Ministry->find('list');
		$observation = $this->Approval->field('observation', array('level' => 2, 'status' => 0, 'active' => 1, 'approval_type_id' => 'd30326c2-2bb1-4c8b-8bb2-edcc5a0ea4e4', 'ministry_id' => $ministryId));
		$questions = $this->Question->find('all', array('conditions' => array('form_type_id' => '1baa19e8-420c-4da0-9814-8fcf0f781682'), 'order' => array('Question.order' => 'ASC')));

		$this->set(compact('transversalCommitments', 'ministryName', 'sectoralCommitments', 'categories', 'ministries', 'ministryId', 'phase', 'year', 'observation', 'questions'));
	}

	/**
	 * index_sectorialist_evaluation method
	 *
	 * @return void
	 */
	public function index_sectorialist_evaluation($year = null, $ministryId = null)
	{

		$this->loadModel('Person');
		//--------------------------------------------------------//
		/*$this->loadModel('Period');
		$periodYear = $this->Session->read('Auth.User.period');
		$this->set('periodYear', $periodYear);
		$period = $this->Period->find('first', array(
			'conditions' => array('period_var' => $periodYear),
			'fields' => array('id')
		));

		if (!empty($period)) {
			$periodId = $period['Period']['id'];
		} else {
			$this->Flash->error(__('No se encontró un periodo válido. Seleccione uno desde el dashboard.'));
			return $this->redirect($this->referer());
		}*/
		//--------------------------------------------------------//

		$transversalCommitments = NULL;
		$sectoralCommitments = NULL;

		$personId = $this->Session->read('Auth.User.Person.id');
		$people = $this->Person->find('all', array('conditions' => array('Person.parent_id' => $personId)));
		$ministries = Hash::combine($people, '{n}.Ministry.id', '{n}.Ministry.name');

		if ($this->request->is('post')) { //debug($this->request->data); exit;

			$ministryId = $this->request->data['Data']['ministry_id'];
			$transversalCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 1), 'order' => array('order' => 'ASC')));

		}

		if (!is_null($ministryId)) {
			$transversalCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 1), 'order' => array('order' => 'ASC')));
		}

		$sectoralCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 0, 'Commitment.ministry_id' => $ministryId), 'order' => array('order' => 'ASC')));
		$categories = $this->Commitment->Category->find('list', array('conditions' => array('parent_id <>' => NULL, 'all' => 0)));

		$this->set(compact('transversalCommitments', 'sectoralCommitments', 'categories', 'ministries', 'ministryId', 'year'));
	}



	/**
	 * index_dpi_evaluation method
	 *
	 * @return void
	 */
	public function index_dpi_evaluation($year = null, $ministryId = null)
	{

		$this->loadModel('Person');

		$transversalCommitments = NULL;
		$sectoralCommitments = NULL;

		$personId = $this->Session->read('Auth.User.Person.id');
		$people = $this->Person->find('all');
		$ministries = Hash::combine($people, '{n}.Ministry.id', '{n}.Ministry.name');

		if ($this->request->is('post')) { //debug($this->request->data); exit;

			$ministryId = $this->request->data['Data']['ministry_id'];
			$transversalCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 1), 'order' => array('order' => 'ASC')));

		}

		if (!is_null($ministryId)) {
			$transversalCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 1), 'order' => array('order' => 'ASC')));
		}

		$sectoralCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 0, 'Commitment.ministry_id' => $ministryId), 'order' => array('order' => 'ASC')));
		$categories = $this->Commitment->Category->find('list', array('conditions' => array('parent_id <>' => NULL, 'all' => 0)));

		$this->set(compact('transversalCommitments', 'sectoralCommitments', 'categories', 'ministries', 'ministryId', 'year'));
	}

	/**
	 * index_ministry_evaluation method
	 *
	 * @return void
	 */
	public function index_ministry_evaluation($year = null, $ministryId = null)
	{

		$this->loadModel('Person');

		$transversalCommitments = NULL;
		$sectoralCommitments = NULL;

		$personId = $this->Session->read('Auth.User.Person.id');
		$people = $this->Person->find('all');
		$ministries = Hash::combine($people, '{n}.Ministry.id', '{n}.Ministry.name');

		if ($this->request->is('post')) { //debug($this->request->data); exit;

			$ministryId = $this->request->data['Data']['ministry_id'];
			$transversalCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 1), 'order' => array('order' => 'ASC')));

		}

		if (!is_null($ministryId)) {
			$transversalCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 1), 'order' => array('order' => 'ASC')));
		}

		$sectoralCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 0, 'Commitment.ministry_id' => $ministryId), 'order' => array('order' => 'ASC')));
		$categories = $this->Commitment->Category->find('list', array('conditions' => array('parent_id <>' => NULL, 'all' => 0)));

		$this->set(compact('transversalCommitments', 'sectoralCommitments', 'categories', 'ministries', 'ministryId', 'year'));
	}

	/**
	 * dpi method
	 *
	 * @return void
	 */
	public function index_dpi($ministryId = null)
	{

		$level = $this->Level->find('first', array('conditions' => array('Level.id' => 'c4346dab-49cf-46bd-bcdf-c61e0b9412fe')));
		$fechaFin = $level['ChildLevel'][0]['end'];
		$transversalCommitments = NULL;
		$sectoralCommitments = NULL;

		$personId = $this->Session->read('Auth.User.Person.id');
		$ministries = $this->Person->Ministry->find('list');

		if ($this->request->is('post')) { //debug($this->request->data); exit;

			$ministryId = $this->request->data['Data']['ministry_id'];
			$transversalCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 1), 'order' => array('order' => 'ASC')));

		}

		if (!is_null($ministryId)) {
			$transversalCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 1), 'order' => array('order' => 'ASC')));
		}

		$sectoralCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 0, 'Commitment.ministry_id' => $ministryId), 'order' => array('order' => 'ASC')));
		$categories = $this->Commitment->Category->find('list', array('conditions' => array('parent_id <>' => NULL, 'all' => 0)));

		$this->set(compact('transversalCommitments', 'fechaFin', 'sectoralCommitments', 'categories', 'ministries', 'ministryId'));
	}

	/**
	 * index_minister method
	 *
	 * @return void
	 */
	public function index_minister($ministryId = null)
	{

		$level = $this->Level->find('first', array('conditions' => array('Level.id' => 'c4346dab-49cf-46bd-bcdf-c61e0b9412fe')));
		$fechaFin = $level['ChildLevel'][0]['end'];

		$transversalCommitments = NULL;
		$sectoralCommitments = NULL;

		$personId = $this->Session->read('Auth.User.Person.id');
		$ministries = $this->Person->Ministry->find('list');

		if ($this->request->is('post')) { //debug($this->request->data); exit;

			$ministryId = $this->request->data['Data']['ministry_id'];
			$transversalCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 1), 'order' => array('order' => 'ASC')));

		}

		if (!is_null($ministryId)) {
			$transversalCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 1), 'order' => array('order' => 'ASC')));
		}

		$sectoralCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 0, 'Commitment.ministry_id' => $ministryId), 'order' => array('order' => 'ASC')));
		$categories = $this->Commitment->Category->find('list', array('conditions' => array('parent_id <>' => NULL, 'all' => 0)));

		$this->set(compact('transversalCommitments', 'fechaFin', 'sectoralCommitments', 'categories', 'ministries', 'ministryId'));
	}

	/**
	 * index_minister_sector method
	 *
	 * @return void
	 */
	public function index_minister_sector($ministryId = null)
	{

		$this->loadModel('Person');

		$personId = $this->Session->read('Auth.User.Person.id');
		$ministryId = $this->Session->read('Auth.User.Person.ministry_id');

		$transversalCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 1), 'order' => array('order' => 'ASC')));
		$sectoralCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 0, 'Commitment.ministry_id' => $ministryId), 'order' => array('order' => 'ASC')));
		$categories = $this->Commitment->Category->find('list', array('conditions' => array('parent_id <>' => NULL, 'all' => 0)));

		$this->set(compact('transversalCommitments', 'sectoralCommitments', 'categories', 'ministries', 'ministryId'));
	}

	/**
	 * view method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function view($id = null)
	{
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
	public function add()
	{
		if ($this->request->is('post')) {
			$this->Commitment->create();
			if ($this->Commitment->save($this->request->data)) {
				$this->Flash->success(__('Acción realizada de manera correcta.'));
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
	public function add_sectoral($ministryId = null)
	{
		if ($this->request->is('post')) { //debug($this->request->data); exit;
			$this->Commitment->create();
			if ($this->Commitment->save($this->request->data)) {
				$this->Flash->success(__('Acción realizada de manera correcta.'));

				if ($ministryId):
					return $this->redirect(array('action' => 'index_sectoral_edit', $ministryId));
				else:
					return $this->redirect(array('action' => 'index_sectoral'));
				endif;

			} else {
				$this->Flash->error(__('The commitment could not be saved. Please, try again.'));
			}
		}
		$categories = $this->Commitment->Category->find('list', array('conditions' => array('parent_id <>' => NULL, 'all' => 0)));
		$ministries = $this->Commitment->Ministry->find('list');
		$ministryId = ($ministryId) ? $ministryId : $this->Session->read('Auth.User.Person.ministry_id');
		$this->set(compact('categories', 'ministries', 'ministryId'));
	}

	/**
	 * edit method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function edit($id = null)
	{
		if (!$this->Commitment->exists($id)) {
			throw new NotFoundException(__('Invalid commitment'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->Commitment->save($this->request->data)) {
				$this->Flash->success(__('Acción realizada de manera correcta.'));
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
	 * edit_sectoral method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function edit_sectoral($id = null, $ministryId = null)
	{
		if (!$this->Commitment->exists($id)) {
			throw new NotFoundException(__('Invalid commitment'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->Commitment->save($this->request->data)) {
				$this->Flash->success(__('Acción realizada de manera correcta.'));
				return $this->redirect(array('action' => 'index_sectoral_edit', $ministryId));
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
	public function delete($id = null)
	{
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
	public function get_status($id = null)
	{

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
	 * get_status_implementation method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function get_status_implementation($id = null, $period = null, $type = null, $phase = null)
	{ //debug($type);

		$this->loadModel('Approval');
		$this->loadModel('Period');

		$ministryId = $this->Session->read('Auth.User.Person.ministry_id');

		if ($phase == 1):
			$formTypeId = ($type == 1) ? 'aff1358e-9d62-4650-97f7-e54b69e0eb99' : '3c22706e-9400-4227-bd25-8255de800f1f'; // Reporte Transversal 1er     :       Reporte Sectorial 1er
		elseif ($phase == 2):
			$formTypeId = ($type == 1) ? '327ef72e-b537-11ee-924e-00090ffe0001' : '327f07d9-b537-11ee-924e-00090ffe0001'; // Reporte Transversal 2do     :       Reporte Sectorial 2do
		elseif ($phase == 3):
			$formTypeId = ($type == 1) ? 'e35b0575-bc5f-40bf-b54a-ff14855741f9' : 'c0584c8a-16e3-438b-94d7-42548404e288'; // Reporte Transversal 3er     :       Reporte Sectorial 3er
		endif;

		$periodActived = $this->Period->field('period_var', array('active' => 1));

		$answers = $this->Commitment->Answer->find('all', array('conditions' => array('Answer.commitment_id' => $id, 'Answer.ministry_id' => $ministryId, 'period' => $periodActived, 'Question.form_type_id' => $formTypeId))); //debug($answers); exit;


		$answerBlank = $this->Commitment->Answer->find('first', array('conditions' => array('Answer.commitment_id' => $id, 'Answer.ministry_id' => $ministryId, 'Answer.name' => '', 'period' => $periodActived, 'Question.form_type_id' => $formTypeId)));
		debug($answerBlank);

		if ($phase == 1): // 'approval_type_id' => 'd070732d-cd31-4b0d-a3ca-2a44ec44990e' ---   ImplementaciÃ³n 1er Periodo
			$status = $this->Approval->field('status', array('approval_type_id' => 'd070732d-cd31-4b0d-a3ca-2a44ec44990e', 'ministry_id' => $ministryId, 'active' => 1, 'reporting_period' => $periodActived));
			$level = $this->Approval->field('level', array('approval_type_id' => 'd070732d-cd31-4b0d-a3ca-2a44ec44990e', 'ministry_id' => $ministryId, 'active' => 1, 'reporting_period' => $periodActived));
		elseif ($phase == 2):  // 'approval_type_id' => '7ce9dc87-bd68-4db7-94d7-9b777ddb19d6' ---   ImplementaciÃ³n 2do Periodo
			$status = $this->Approval->field('status', array('approval_type_id' => '7ce9dc87-bd68-4db7-94d7-9b777ddb19d6', 'ministry_id' => $ministryId, 'active' => 1, 'reporting_period' => $periodActived));
			$level = $this->Approval->field('level', array('approval_type_id' => '7ce9dc87-bd68-4db7-94d7-9b777ddb19d6', 'ministry_id' => $ministryId, 'active' => 1, 'reporting_period' => $periodActived));
		elseif ($phase == 3):  //  ImplementaciÃ³n 3er Periodo
			$status = $this->Approval->field('status', array('approval_type_id' => '2d052351-4d63-4bb9-bc5f-354304c9760b', 'ministry_id' => $ministryId, 'active' => 1, 'reporting_period' => $periodActived));
			$level = $this->Approval->field('level', array('approval_type_id' => '2d052351-4d63-4bb9-bc5f-354304c9760b', 'ministry_id' => $ministryId, 'active' => 1, 'reporting_period' => $periodActived));
		endif;

		$this->set(compact('status', 'level', 'ministryId', 'answers', 'answerBlank', 'type'));

		$this->render('/Elements/status_implementation', 'ajax');

	}
	/*public function get_status_implementation($id = null, $period = null, $type = null, $phase = null)
										   {
											   $this->loadModel('Approval');
											   $this->loadModel('Period');

											   $ministryId = $this->Session->read('Auth.User.Person.ministry_id');

											   // Identifica el formTypeId según el tipo y la fase
											   if ($phase == 1):
												   $formTypeId = ($type == 1) ? 'aff1358e-9d62-4650-97f7-e54b69e0eb99' : '3c22706e-9400-4227-bd25-8255de800f1f';
											   elseif ($phase == 2):
												   $formTypeId = ($type == 1) ? '327ef72e-b537-11ee-924e-00090ffe0001' : '327f07d9-b537-11ee-924e-00090ffe0001';
											   elseif ($phase == 3):
												   $formTypeId = ($type == 1) ? 'e35b0575-bc5f-40bf-b54a-ff14855741f9' : 'c0584c8a-16e3-438b-94d7-42548404e288';
											   endif;

											   // ✅ Ahora usamos la ID del período activo
											   $periodData = $this->Period->find('first', array('conditions' => array('active' => 1)));
											   $periodId = $periodData['Period']['id']; // ID real de la tabla
											   $periodVar = $periodData['Period']['period_var']; // Por si lo necesitas

											   // Buscamos respuestas y respuestas vacías
											   $answers = $this->Commitment->Answer->find('all', array(
												   'conditions' => array(
													   'Answer.commitment_id' => $id,
													   'Answer.ministry_id' => $ministryId,
													   'Answer.period' => $periodId, // ✅ CAMBIO aquí
													   'Question.form_type_id' => $formTypeId
												   )
											   ));

											   $answerBlank = $this->Commitment->Answer->find('first', array(
												   'conditions' => array(
													   'Answer.commitment_id' => $id,
													   'Answer.ministry_id' => $ministryId,
													   'Answer.name' => '',
													   'Answer.period' => $periodId, // ✅ CAMBIO aquí
													   'Question.form_type_id' => $formTypeId
												   )
											   ));

											   // Buscamos el status y level correcto
											   if ($phase == 1):
												   $approvalTypeId = 'd070732d-cd31-4b0d-a3ca-2a44ec44990e';
											   elseif ($phase == 2):
												   $approvalTypeId = '7ce9dc87-bd68-4db7-94d7-9b777ddb19d6';
											   elseif ($phase == 3):
												   $approvalTypeId = '2d052351-4d63-4bb9-bc5f-354304c9760b';
											   endif;

											   $status = $this->Approval->field('status', array(
												   'approval_type_id' => $approvalTypeId,
												   'ministry_id' => $ministryId,
												   'active' => 1,
												   'reporting_period' => $periodId // ✅ CAMBIO aquí
											   ));

											   $level = $this->Approval->field('level', array(
												   'approval_type_id' => $approvalTypeId,
												   'ministry_id' => $ministryId,
												   'active' => 1,
												   'reporting_period' => $periodId // ✅ CAMBIO aquí
											   ));

											   $this->set(compact('status', 'level', 'ministryId', 'answers', 'answerBlank', 'type'));
											   $this->render('/Elements/status_implementation', 'ajax');
										   }*/


	/**
	 * get_status_evaluation method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function get_status_evaluation($id = null, $period = null)
	{

		$this->loadModel('Approval');

		$ministryId = $this->Session->read('Auth.User.Person.ministry_id');

		$answers = $this->Commitment->Answer->find('all', array('conditions' => array('Answer.commitment_id' => $id, 'Answer.ministry_id' => $ministryId, 'period' => $period, 'Question.form_type_id' => '1baa19e8-420c-4da0-9814-8fcf0f781682'))); //debug($answers); exit;
		$answerBlank = $this->Commitment->Answer->find('first', array('conditions' => array('Answer.commitment_id' => $id, 'Answer.ministry_id' => $ministryId, 'Answer.name' => '', 'period' => $period, 'Question.form_type_id' => '1baa19e8-420c-4da0-9814-8fcf0f781682'))); //debug($answerBlank);

		$status = $this->Approval->field('status', array('approval_type_id' => 'd30326c2-2bb1-4c8b-8bb2-edcc5a0ea4e4', 'ministry_id' => $ministryId, 'active' => 1));
		$level = $this->Approval->field('level', array('approval_type_id' => 'd30326c2-2bb1-4c8b-8bb2-edcc5a0ea4e4', 'ministry_id' => $ministryId, 'active' => 1));

		$this->set(compact('status', 'level', 'ministryId', 'answers', 'answerBlank', 'type'));

		$this->render('/Elements/status_evaluation', 'ajax');

	}

	/**
	 * get_status2_evaluation method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function get_status2_evaluation($id = null, $period = null)
	{

		$this->loadModel('Approval');

		$ministryId = $this->Session->read('Auth.User.Person.ministry_id');

		$answers = $this->Commitment->Answer->find('all', array('conditions' => array('Answer.commitment_id' => $id, 'Answer.ministry_id' => $ministryId, 'period' => $period, 'Question.form_type_id' => '1baa19e8-420c-4da0-9814-8fcf0f781682'))); //debug($answers); exit;
		$answerBlank = $this->Commitment->Answer->find('first', array('conditions' => array('Answer.commitment_id' => $id, 'Answer.ministry_id' => $ministryId, 'Answer.name' => '', 'period' => $period, 'Question.form_type_id' => '1baa19e8-420c-4da0-9814-8fcf0f781682'))); //debug($answerBlank);

		$status = $this->Approval->field('status', array('approval_type_id' => 'd30326c2-2bb1-4c8b-8bb2-edcc5a0ea4e4', 'ministry_id' => $ministryId, 'active' => 1));
		$level = $this->Approval->field('level', array('approval_type_id' => 'd30326c2-2bb1-4c8b-8bb2-edcc5a0ea4e4', 'ministry_id' => $ministryId, 'active' => 1));

		$this->set(compact('status', 'level', 'ministryId', 'answers', 'answerBlank', 'type'));

		$this->render('/Elements/status2_evaluation', 'ajax');

	}

	/**
	 * get_status3_evaluation method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function get_status3_evaluation($id = null, $period = null, $ministryId = null)
	{

		$this->loadModel('Approval');

		$answers = $this->Commitment->Answer->find('all', array('conditions' => array('Answer.commitment_id' => $id, 'Answer.ministry_id' => $ministryId, 'period' => $period, 'Question.form_type_id' => '1baa19e8-420c-4da0-9814-8fcf0f781682'))); //debug($answers); exit;
		$answerBlank = $this->Commitment->Answer->find('first', array('conditions' => array('Answer.commitment_id' => $id, 'Answer.ministry_id' => $ministryId, 'Answer.name' => '', 'period' => $period, 'Question.form_type_id' => '1baa19e8-420c-4da0-9814-8fcf0f781682'))); //debug($answerBlank);

		$status = $this->Approval->field('status', array('approval_type_id' => 'd30326c2-2bb1-4c8b-8bb2-edcc5a0ea4e4', 'ministry_id' => $ministryId, 'active' => 1));
		$level = $this->Approval->field('level', array('approval_type_id' => 'd30326c2-2bb1-4c8b-8bb2-edcc5a0ea4e4', 'ministry_id' => $ministryId, 'active' => 1));

		$this->set(compact('status', 'level', 'ministryId', 'answers', 'answerBlank', 'type'));

		$this->render('/Elements/status3_evaluation', 'ajax');

	}

	/**
	 * get_buttons method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function get_buttons($id = null, $type = null)
	{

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
	 * get_buttons_implementation method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function get_buttons_implementation($id = null, $type = null, $year = null, $phase = null)
	{ //debug($id); exit;

		$this->loadModel('Approval');
		$this->loadModel('Period');

		$ministryId = $this->Session->read('Auth.User.Person.ministry_id');

		/*if ($phase == 1):
																																					  $formTypeId = ($type == 1) ? 'aff1358e-9d62-4650-97f7-e54b69e0eb99' : '3c22706e-9400-4227-bd25-8255de800f1f';// Reporte Transversal 1er     :       Reporte Sectorial 1er
																																				  else:
																																					  $formTypeId = ($type == 1) ? '327ef72e-b537-11ee-924e-00090ffe0001' : '327f07d9-b537-11ee-924e-00090ffe0001';// Reporte Transversal 2do     :       Reporte Sectorial 2do
																																				  endif;*/
		if ($phase == 1):
			$formTypeId = ($type == 1) ? 'aff1358e-9d62-4650-97f7-e54b69e0eb99' : '3c22706e-9400-4227-bd25-8255de800f1f'; // Reporte Transversal 1er     :       Reporte Sectorial 1er
		elseif ($phase == 2):
			$formTypeId = ($type == 1) ? '327ef72e-b537-11ee-924e-00090ffe0001' : '327f07d9-b537-11ee-924e-00090ffe0001'; // Reporte Transversal 2do     :       Reporte Sectorial 2do
		elseif ($phase == 3):
			$formTypeId = ($type == 1) ? 'e35b0575-bc5f-40bf-b54a-ff14855741f9' : 'c0584c8a-16e3-438b-94d7-42548404e288'; // Reporte Transversal 3er     :       Reporte Sectorial 3er
		endif;

		$periodActived = $this->Period->field('period_var', array('active' => 1)); //debug($periodActived);

		$answers = $this->Commitment->Answer->find('all', array('conditions' => array('Answer.commitment_id' => $id, 'Answer.ministry_id' => $ministryId, 'period' => $periodActived, 'Question.form_type_id' => $formTypeId))); //debug($answers); exit;
		$answerBlank = $this->Commitment->Answer->find('first', array('conditions' => array('Answer.commitment_id' => $id, 'Answer.ministry_id' => $ministryId, 'Answer.name' => '', 'period' => $periodActived, 'Question.form_type_id' => $formTypeId))); //debug($answerBlank);

		if ($phase == 1):  // 'approval_type_id' => 'd070732d-cd31-4b0d-a3ca-2a44ec44990e' ---   ImplementaciÃ³n 1er Periodo
			$status = $this->Approval->field('status', array('approval_type_id' => 'd070732d-cd31-4b0d-a3ca-2a44ec44990e', 'ministry_id' => $ministryId, 'active' => 1, 'reporting_period' => $periodActived));
			$level = $this->Approval->field('level', array('approval_type_id' => 'd070732d-cd31-4b0d-a3ca-2a44ec44990e', 'ministry_id' => $ministryId, 'active' => 1, 'reporting_period' => $periodActived));
		elseif ($phase == 2): // 'approval_type_id' => '7ce9dc87-bd68-4db7-94d7-9b777ddb19d6' ---   ImplementaciÃ³n 2do Periodo
			$status = $this->Approval->field('status', array('approval_type_id' => '7ce9dc87-bd68-4db7-94d7-9b777ddb19d6', 'ministry_id' => $ministryId, 'active' => 1, 'reporting_period' => $periodActived));
			$level = $this->Approval->field('level', array('approval_type_id' => '7ce9dc87-bd68-4db7-94d7-9b777ddb19d6', 'ministry_id' => $ministryId, 'active' => 1, 'reporting_period' => $periodActived));
		elseif ($phase == 3): // ImplementaciÃ³n 3er Periodo
			$status = $this->Approval->field('status', array('approval_type_id' => '2d052351-4d63-4bb9-bc5f-354304c9760b', 'ministry_id' => $ministryId, 'active' => 1, 'reporting_period' => $periodActived));
			$level = $this->Approval->field('level', array('approval_type_id' => '2d052351-4d63-4bb9-bc5f-354304c9760b', 'ministry_id' => $ministryId, 'active' => 1, 'reporting_period' => $periodActived));
		endif;

		$this->set(compact('status', 'level', 'ministryId', 'type', 'id', 'year', 'phase', 'answers', 'answerBlank'));

		$this->render('/Elements/buttons_implementation', 'ajax');

	}

	/**
	 * 
	 * 
	 * s_evaluation method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function get_buttons_evaluation($id = null, $type = null, $year = null)
	{ //debug($id); exit;

		$this->loadModel('Approval');

		$ministryId = $this->Session->read('Auth.User.Person.ministry_id');

		$answers = $this->Commitment->Answer->find('all', array('conditions' => array('Answer.commitment_id' => $id, 'Answer.ministry_id' => $ministryId, 'period' => $year, 'Question.form_type_id' => '1baa19e8-420c-4da0-9814-8fcf0f781682'))); //debug($answers); exit;
		$answerBlank = $this->Commitment->Answer->find('first', array('conditions' => array('Answer.commitment_id' => $id, 'Answer.ministry_id' => $ministryId, 'Answer.name' => '', 'period' => $year, 'Question.form_type_id' => '1baa19e8-420c-4da0-9814-8fcf0f781682'))); //debug($answerBlank);

		$status = $this->Approval->field('status', array('approval_type_id' => 'd30326c2-2bb1-4c8b-8bb2-edcc5a0ea4e4', 'ministry_id' => $ministryId, 'active' => 1));
		$level = $this->Approval->field('level', array('approval_type_id' => 'd30326c2-2bb1-4c8b-8bb2-edcc5a0ea4e4', 'ministry_id' => $ministryId, 'active' => 1));

		$this->set(compact('status', 'level', 'ministryId', 'type', 'id', 'year', 'answers', 'answerBlank'));

		$this->render('/Elements/buttons_evaluation', 'ajax');

	}

	/**
	 * get_buttons2_evaluation method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function get_buttons2_evaluation($id = null, $type = null, $year = null)
	{ //debug($id); exit;

		$this->loadModel('Approval');

		$ministryId = $this->Session->read('Auth.User.Person.ministry_id');

		$answers = $this->Commitment->Answer->find('all', array('conditions' => array('Answer.commitment_id' => $id, 'Answer.ministry_id' => $ministryId, 'period' => $year, 'Question.form_type_id' => '1baa19e8-420c-4da0-9814-8fcf0f781682'))); //debug($answers); exit;
		$answerBlank = $this->Commitment->Answer->find('first', array('conditions' => array('Answer.commitment_id' => $id, 'Answer.ministry_id' => $ministryId, 'Answer.name' => '', 'period' => $year, 'Question.form_type_id' => '1baa19e8-420c-4da0-9814-8fcf0f781682'))); //debug($answerBlank);

		$status = $this->Approval->field('status', array('approval_type_id' => 'd30326c2-2bb1-4c8b-8bb2-edcc5a0ea4e4', 'ministry_id' => $ministryId, 'active' => 1));
		$level = $this->Approval->field('level', array('approval_type_id' => 'd30326c2-2bb1-4c8b-8bb2-edcc5a0ea4e4', 'ministry_id' => $ministryId, 'active' => 1));

		$this->set(compact('status', 'level', 'ministryId', 'type', 'id', 'year', 'answers', 'answerBlank'));

		$this->render('/Elements/buttons2_evaluation', 'ajax');

	}

	/**
	 * get_buttons3_evaluation method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function get_buttons3_evaluation($id = null, $type = null, $year = null, $ministryId = null)
	{ //debug($id); exit;

		$this->loadModel('Approval');

		$answers = $this->Commitment->Answer->find('all', array('conditions' => array('Answer.commitment_id' => $id, 'Answer.ministry_id' => $ministryId, 'period' => $year, 'Question.form_type_id' => '1baa19e8-420c-4da0-9814-8fcf0f781682'))); //debug($answers); exit;
		$answerBlank = $this->Commitment->Answer->find('first', array('conditions' => array('Answer.commitment_id' => $id, 'Answer.ministry_id' => $ministryId, 'Answer.name' => '', 'period' => $year, 'Question.form_type_id' => '1baa19e8-420c-4da0-9814-8fcf0f781682'))); //debug($answerBlank);

		$status = $this->Approval->field('status', array('approval_type_id' => 'd30326c2-2bb1-4c8b-8bb2-edcc5a0ea4e4', 'ministry_id' => $ministryId, 'active' => 1));
		$level = $this->Approval->field('level', array('approval_type_id' => 'd30326c2-2bb1-4c8b-8bb2-edcc5a0ea4e4', 'ministry_id' => $ministryId, 'active' => 1));

		$this->set(compact('status', 'level', 'ministryId', 'type', 'id', 'year', 'answers', 'answerBlank'));

		$this->render('/Elements/buttons3_evaluation', 'ajax');

	}

	/**
	 * get_buttons method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function get_button_send()
	{

		$this->loadModel('Approval');
		$this->loadModel('Attachment');

		$ministryId = $this->Session->read('Auth.User.Person.ministry_id');
		$transversalCommitments = $this->Commitment->find('list', array('fields' => array('id', 'id'), 'conditions' => array('ministry_id' => NULL))); //debug($transversalCommitments); //exit;

		$countTransversal = count($transversalCommitments); //debug($countTransversal);

		foreach ($transversalCommitments as $transversalId):

			$answers = $this->Commitment->Answer->field('id', array('Answer.name' => '', 'commitment_id' => $transversalId, 'Answer.ministry_id' => $ministryId));

			$answersExist = $this->Commitment->Answer->field('id', array('commitment_id' => $transversalId, 'Answer.ministry_id' => $ministryId));

			if (empty($answers) and !empty($answersExist)):
				$countTransversal--;
			endif;

		endforeach; //debug($countTransversal);

		$sectoralCommitments = $this->Commitment->find('list', array('fields' => array('id', 'id'), 'conditions' => array('Commitment.ministry_id' => $ministryId), 'order' => array('order' => 'ASC'))); //debug($this->Session->read('Auth.User')); exit;
		$totalSectoral = $this->Commitment->find('all', array('conditions' => array('Commitment.ministry_id' => $ministryId), 'group' => array('category_id')));

		$countSectoral = count($sectoralCommitments); //debug($countSectoral);

		foreach ($sectoralCommitments as $sectoralId):

			$answers = $this->Commitment->Answer->field('id', array('Answer.name' => '', 'commitment_id' => $sectoralId, 'Answer.ministry_id' => $ministryId));

			$answersExist = $this->Commitment->Answer->field('id', array('commitment_id' => $sectoralId, 'Answer.ministry_id' => $ministryId));

			if (empty($answers) and !empty($answersExist)):
				$countSectoral--;
			endif;

		endforeach; //debug($countSectoral);

		$approval = $this->Approval->field('status', array('approval_type_id' => '66ee3361-1ec0-4532-94a0-5834e043f920', 'ministry_id' => $ministryId));
		$status = $this->Approval->field('status', array('approval_type_id' => '66ee3361-1ec0-4532-94a0-5834e043f920', 'ministry_id' => $ministryId, 'active' => 1));
		$level = $this->Approval->field('level', array('approval_type_id' => '66ee3361-1ec0-4532-94a0-5834e043f920', 'ministry_id' => $ministryId, 'active' => 1));

		$viewFormTransversal = $this->Session->read('Auth.User.Form.transversal');
		$viewFormSectorial = $this->Session->read('Auth.User.Form.sectorial');

		$commitmentTransversal = $this->Commitment->Category->find('first', array('conditions' => array('Period.active' => 1, 'Category.all' => 1)));
		$commitmentSectorial = $this->Commitment->Category->find('first', array('conditions' => array('Period.active' => 1, 'Category.all' => 0)));

		$resolutionFile = $this->Attachment->find('first', array('conditions' => array('attachment_type_id' => 'bcce0b85-cebf-4a59-b3fe-8028c2326387', 'ministry_id' => $ministryId)));

		$this->set(compact('countTransversal', 'countSectoral', 'totalSectoral', 'approval', 'status', 'level', 'ministryId', 'viewFormTransversal', 'viewFormSectorial', 'commitmentTransversal', 'commitmentSectorial', 'resolutionFile'));

		$this->render('/Elements/button_send', 'ajax');

	}

	/**
	 * get_button_send_implementation method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function get_button_send_implementation($period = null, $phase = null)
	{

		$this->loadModel('Approval');
		$this->loadModel('Period');

		$ministryId = $this->Session->read('Auth.User.Person.ministry_id');
		$periodActived = $this->Period->field('period_var', array('active' => 1)); //debug($periodActived);

		$transversalCommitments = $this->Commitment->find('list', array('fields' => array('id', 'id'), 'conditions' => array('ministry_id' => NULL))); //debug($transversalCommitments); //exit;
		$countTransversal = count($transversalCommitments); //debug($countTransversal);

		foreach ($transversalCommitments as $transversalId):

			if ($phase == 1):
				$answers = $this->Commitment->Answer->find('first', array('conditions' => array('Answer.name' => '', 'commitment_id' => $transversalId, 'Answer.ministry_id' => $ministryId, 'period' => $periodActived, 'Question.form_type_id' => 'aff1358e-9d62-4650-97f7-e54b69e0eb99')));
				//aff1358e-9d62-4650-97f7-e54b69e0eb99 --- 	Reporte Transversal 1er
				$answersExist = $this->Commitment->Answer->find('first', array('conditions' => array('commitment_id' => $transversalId, 'Answer.ministry_id' => $ministryId, 'period' => $periodActived, 'Question.form_type_id' => 'aff1358e-9d62-4650-97f7-e54b69e0eb99')));
				//aff1358e-9d62-4650-97f7-e54b69e0eb99 --- 	Reporte Transversal 1er
			elseif ($phase == 2):
				$answers = $this->Commitment->Answer->find('first', array('conditions' => array('Answer.name' => '', 'commitment_id' => $transversalId, 'Answer.ministry_id' => $ministryId, 'period' => $periodActived, 'Question.form_type_id' => '327ef72e-b537-11ee-924e-00090ffe0001')));
				//327ef72e-b537-11ee-924e-00090ffe0001 --- 	Reporte Transversal 2do
				$answersExist = $this->Commitment->Answer->find('first', array('conditions' => array('commitment_id' => $transversalId, 'Answer.ministry_id' => $ministryId, 'period' => $periodActived, 'Question.form_type_id' => '327ef72e-b537-11ee-924e-00090ffe0001')));
				//327ef72e-b537-11ee-924e-00090ffe0001 --- 	Reporte Transversal 2do
			elseif ($phase == 3):
				$answers = $this->Commitment->Answer->find('first', array('conditions' => array('Answer.name' => '', 'commitment_id' => $transversalId, 'Answer.ministry_id' => $ministryId, 'period' => $periodActived, 'Question.form_type_id' => 'e35b0575-bc5f-40bf-b54a-ff14855741f9')));
				//e35b0575-bc5f-40bf-b54a-ff14855741f9 --- 	Reporte Transversal 3er
				$answersExist = $this->Commitment->Answer->find('first', array('conditions' => array('commitment_id' => $transversalId, 'Answer.ministry_id' => $ministryId, 'period' => $periodActived, 'Question.form_type_id' => 'e35b0575-bc5f-40bf-b54a-ff14855741f9')));
				//e35b0575-bc5f-40bf-b54a-ff14855741f9 --- 	Reporte Transversal 3er
			endif;

			if (empty($answers) and !empty($answersExist)):
				$countTransversal--;
			endif;

		endforeach; //debug($countTransversal);

		$sectoralCommitments = $this->Commitment->find('list', array('fields' => array('id', 'id'), 'conditions' => array('Commitment.ministry_id' => $ministryId), 'order' => array('order' => 'ASC'))); //debug($this->Session->read('Auth.User')); exit;
		$countSectoral = count($sectoralCommitments); //debug($countSectoral);

		foreach ($sectoralCommitments as $sectoralId):

			if ($phase == 1):
				$answers = $this->Commitment->Answer->find('first', array('conditions' => array('Answer.name' => '', 'commitment_id' => $sectoralId, 'Answer.ministry_id' => $ministryId, 'period' => $periodActived, 'Question.form_type_id' => '3c22706e-9400-4227-bd25-8255de800f1f'))); //3c22706e-9400-4227-bd25-8255de800f1f  -- Reporte Sectorial 1er
				$answersExist = $this->Commitment->Answer->find('first', array('conditions' => array('commitment_id' => $sectoralId, 'Answer.ministry_id' => $ministryId, 'period' => $periodActived, 'Question.form_type_id' => '3c22706e-9400-4227-bd25-8255de800f1f'))); //3c22706e-9400-4227-bd25-8255de800f1f  -- Reporte Sectorial 1er
			elseif ($phase == 2):
				$answers = $this->Commitment->Answer->find('first', array('conditions' => array('Answer.name' => '', 'commitment_id' => $sectoralId, 'Answer.ministry_id' => $ministryId, 'period' => $periodActived, 'Question.form_type_id' => '327f07d9-b537-11ee-924e-00090ffe0001'))); //327f07d9-b537-11ee-924e-00090ffe0001  -- Reporte Sectorial 2do
				$answersExist = $this->Commitment->Answer->find('first', array('conditions' => array('commitment_id' => $sectoralId, 'Answer.ministry_id' => $ministryId, 'period' => $periodActived, 'Question.form_type_id' => '327f07d9-b537-11ee-924e-00090ffe0001'))); //327f07d9-b537-11ee-924e-00090ffe0001  -- Reporte Sectorial 2do
			elseif ($phase == 3):
				$answers = $this->Commitment->Answer->find('first', array('conditions' => array('Answer.name' => '', 'commitment_id' => $sectoralId, 'Answer.ministry_id' => $ministryId, 'period' => $periodActived, 'Question.form_type_id' => 'c0584c8a-16e3-438b-94d7-42548404e288'))); //c0584c8a-16e3-438b-94d7-42548404e288  -- Reporte Sectorial 3er
				$answersExist = $this->Commitment->Answer->find('first', array('conditions' => array('commitment_id' => $sectoralId, 'Answer.ministry_id' => $ministryId, 'period' => $periodActived, 'Question.form_type_id' => 'c0584c8a-16e3-438b-94d7-42548404e288'))); //c0584c8a-16e3-438b-94d7-42548404e288  -- Reporte Sectorial 3er
			endif;

			if (empty($answers) and !empty($answersExist)):
				$countSectoral--;
			endif;

		endforeach; //debug($countSectoral);

		if ($phase == 1): // 'approval_type_id' => 'd070732d-cd31-4b0d-a3ca-2a44ec44990e' --- ImplementaciÃ³n 1er Periodo
			$status = $this->Approval->field('status', array('approval_type_id' => 'd070732d-cd31-4b0d-a3ca-2a44ec44990e', 'ministry_id' => $ministryId, 'active' => 1, 'reporting_period' => $periodActived));
			$level = $this->Approval->field('level', array('approval_type_id' => 'd070732d-cd31-4b0d-a3ca-2a44ec44990e', 'ministry_id' => $ministryId, 'active' => 1, 'reporting_period' => $periodActived));
		elseif ($phase == 2): // 'approval_type_id' => '7ce9dc87-bd68-4db7-94d7-9b777ddb19d6' --- ImplementaciÃ³n 2do Periodo
			$status = $this->Approval->field('status', array('approval_type_id' => '7ce9dc87-bd68-4db7-94d7-9b777ddb19d6', 'ministry_id' => $ministryId, 'active' => 1, 'reporting_period' => $periodActived));
			$level = $this->Approval->field('level', array('approval_type_id' => '7ce9dc87-bd68-4db7-94d7-9b777ddb19d6', 'ministry_id' => $ministryId, 'active' => 1, 'reporting_period' => $periodActived));
		elseif ($phase == 3): //  ImplementaciÃ³n 3er Periodo
			$status = $this->Approval->field('status', array('approval_type_id' => '2d052351-4d63-4bb9-bc5f-354304c9760b', 'ministry_id' => $ministryId, 'active' => 1, 'reporting_period' => $periodActived));
			$level = $this->Approval->field('level', array('approval_type_id' => '2d052351-4d63-4bb9-bc5f-354304c9760b', 'ministry_id' => $ministryId, 'active' => 1, 'reporting_period' => $periodActived));
		endif;

		$this->set(compact('countTransversal', 'countSectoral', 'status', 'level', 'ministryId', 'period', 'phase'));

		$this->render('/Elements/button_send_implementation', 'ajax');

	}

	/**
	 * get_button_send_evaluation method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function get_button_send_evaluation($period = null)
	{//debug($period);

		$this->loadModel('Approval');

		$ministryId = $this->Session->read('Auth.User.Person.ministry_id');

		$transversalCommitments = $this->Commitment->find('list', array('fields' => array('id', 'id'), 'conditions' => array('ministry_id' => NULL))); //debug($transversalCommitments); //exit;
		$countTransversal = count($transversalCommitments); //debug($countTransversal);

		foreach ($transversalCommitments as $transversalId):

			$answers = $this->Commitment->Answer->find('first', array('conditions' => array('Answer.name' => '', 'commitment_id' => $transversalId, 'Answer.ministry_id' => $ministryId, 'period' => $period, 'Question.form_type_id' => 'aff1358e-9d62-4650-97f7-e54b69e0eb99')));

			$answersExist = $this->Commitment->Answer->find('first', array('conditions' => array('commitment_id' => $transversalId, 'Answer.ministry_id' => $ministryId, 'period' => $period, 'Question.form_type_id' => '1baa19e8-420c-4da0-9814-8fcf0f781682')));

			if (empty($answers) and !empty($answersExist)):
				$countTransversal--;
			endif;

		endforeach; //debug($countTransversal);

		$sectoralCommitments = $this->Commitment->find('list', array('fields' => array('id', 'id'), 'conditions' => array('Commitment.ministry_id' => $ministryId), 'order' => array('order' => 'ASC'))); //debug($this->Session->read('Auth.User')); exit;
		$countSectoral = count($sectoralCommitments); //debug($countSectoral);

		foreach ($sectoralCommitments as $sectoralId):

			$answers = $this->Commitment->Answer->find('first', array('conditions' => array('Answer.name' => '', 'commitment_id' => $sectoralId, 'Answer.ministry_id' => $ministryId, 'period' => $period, 'Question.form_type_id' => '1baa19e8-420c-4da0-9814-8fcf0f781682')));

			$answersExist = $this->Commitment->Answer->find('first', array('conditions' => array('commitment_id' => $sectoralId, 'Answer.ministry_id' => $ministryId, 'period' => $period, 'Question.form_type_id' => '1baa19e8-420c-4da0-9814-8fcf0f781682')));

			if (empty($answers) and !empty($answersExist)):
				$countSectoral--;
			endif;

		endforeach; //debug($countSectoral);

		$status = $this->Approval->field('status', array('approval_type_id' => 'd30326c2-2bb1-4c8b-8bb2-edcc5a0ea4e4', 'ministry_id' => $ministryId, 'active' => 1));
		$level = $this->Approval->field('level', array('approval_type_id' => 'd30326c2-2bb1-4c8b-8bb2-edcc5a0ea4e4', 'ministry_id' => $ministryId, 'active' => 1));

		$this->set(compact('countTransversal', 'countSectoral', 'status', 'level', 'ministryId', 'period', 'phase'));

		$this->render('/Elements/button_send_evaluation', 'ajax');

	}

	/**
	 * get_button_send2_evaluation method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function get_button_send2_evaluation($period = null)
	{

		$this->loadModel('Approval');

		$ministryId = $this->Session->read('Auth.User.Person.ministry_id');

		$transversalCommitments = $this->Commitment->find('list', array('fields' => array('id', 'id'), 'conditions' => array('ministry_id' => NULL))); //debug($transversalCommitments); //exit;
		$countTransversal = count($transversalCommitments); //debug($countTransversal);

		foreach ($transversalCommitments as $transversalId):

			$answers = $this->Commitment->Answer->find('first', array('conditions' => array('Answer.name' => '', 'commitment_id' => $transversalId, 'Answer.ministry_id' => $ministryId, 'period' => $period, 'Question.form_type_id' => 'aff1358e-9d62-4650-97f7-e54b69e0eb99')));

			$answersExist = $this->Commitment->Answer->find('first', array('conditions' => array('commitment_id' => $transversalId, 'Answer.ministry_id' => $ministryId, 'period' => $period, 'Question.form_type_id' => 'aff1358e-9d62-4650-97f7-e54b69e0eb99')));

			if (empty($answers) and !empty($answersExist)):
				$countTransversal--;
			endif;

		endforeach; //debug($countTransversal);

		$sectoralCommitments = $this->Commitment->find('list', array('fields' => array('id', 'id'), 'conditions' => array('Commitment.ministry_id' => $ministryId), 'order' => array('order' => 'ASC'))); //debug($this->Session->read('Auth.User')); exit;
		$countSectoral = count($sectoralCommitments); //debug($countSectoral);

		foreach ($sectoralCommitments as $sectoralId):

			$answers = $this->Commitment->Answer->find('first', array('conditions' => array('Answer.name' => '', 'commitment_id' => $sectoralId, 'Answer.ministry_id' => $ministryId, 'period' => $period, 'Question.form_type_id' => '1baa19e8-420c-4da0-9814-8fcf0f781682')));

			$answersExist = $this->Commitment->Answer->find('first', array('conditions' => array('commitment_id' => $sectoralId, 'Answer.ministry_id' => $ministryId, 'period' => $period, 'Question.form_type_id' => '1baa19e8-420c-4da0-9814-8fcf0f781682')));

			if (empty($answers) and !empty($answersExist)):
				$countSectoral--;
			endif;

		endforeach; //debug($countSectoral);

		$status = $this->Approval->field('status', array('approval_type_id' => 'd30326c2-2bb1-4c8b-8bb2-edcc5a0ea4e4', 'ministry_id' => $ministryId, 'active' => 1));
		$level = $this->Approval->field('level', array('approval_type_id' => 'd30326c2-2bb1-4c8b-8bb2-edcc5a0ea4e4', 'ministry_id' => $ministryId, 'active' => 1));

		$this->set(compact('countTransversal', 'countSectoral', 'status', 'level', 'ministryId', 'period', 'phase'));

		$this->render('/Elements/button_send2_evaluation', 'ajax');

	}

	/**
	 * get_button_send3_evaluation method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function get_button_send3_evaluation($period = null, $ministryId = null)
	{

		$this->loadModel('Approval');

		$transversalCommitments = $this->Commitment->find('list', array('fields' => array('id', 'id'), 'conditions' => array('ministry_id' => NULL))); //debug($transversalCommitments); //exit;
		$countTransversal = count($transversalCommitments); //debug($countTransversal);

		foreach ($transversalCommitments as $transversalId):

			$answers = $this->Commitment->Answer->find('first', array('conditions' => array('Answer.name' => '', 'commitment_id' => $transversalId, 'Answer.ministry_id' => $ministryId, 'period' => $period, 'Question.form_type_id' => 'aff1358e-9d62-4650-97f7-e54b69e0eb99')));

			$answersExist = $this->Commitment->Answer->find('first', array('conditions' => array('commitment_id' => $transversalId, 'Answer.ministry_id' => $ministryId, 'period' => $period, 'Question.form_type_id' => 'aff1358e-9d62-4650-97f7-e54b69e0eb99')));

			if (empty($answers) and !empty($answersExist)):
				$countTransversal--;
			endif;

		endforeach; //debug($countTransversal);

		$sectoralCommitments = $this->Commitment->find('list', array('fields' => array('id', 'id'), 'conditions' => array('Commitment.ministry_id' => $ministryId), 'order' => array('order' => 'ASC'))); //debug($this->Session->read('Auth.User')); exit;
		$countSectoral = count($sectoralCommitments); //debug($countSectoral);

		foreach ($sectoralCommitments as $sectoralId):

			$answers = $this->Commitment->Answer->find('first', array('conditions' => array('Answer.name' => '', 'commitment_id' => $sectoralId, 'Answer.ministry_id' => $ministryId, 'period' => $period, 'Question.form_type_id' => '1baa19e8-420c-4da0-9814-8fcf0f781682')));

			$answersExist = $this->Commitment->Answer->find('first', array('conditions' => array('commitment_id' => $sectoralId, 'Answer.ministry_id' => $ministryId, 'period' => $period, 'Question.form_type_id' => '1baa19e8-420c-4da0-9814-8fcf0f781682')));

			if (empty($answers) and !empty($answersExist)):
				$countSectoral--;
			endif;

		endforeach; //debug($countSectoral);

		$status = $this->Approval->field('status', array('approval_type_id' => 'd30326c2-2bb1-4c8b-8bb2-edcc5a0ea4e4', 'ministry_id' => $ministryId, 'active' => 1));
		$level = $this->Approval->field('level', array('approval_type_id' => 'd30326c2-2bb1-4c8b-8bb2-edcc5a0ea4e4', 'ministry_id' => $ministryId, 'active' => 1));

		$questionsMemo = $this->Commitment->Answer->Question->find('list', array('fields' => array('id', 'id'), 'conditions' => array('form_type_id' => '825b797d-598d-42d7-be39-7e8e94f3f966')));
		$answerMemo = $this->Commitment->Answer->find('first', array('conditions' => array('Answer.question_id' => $questionsMemo, 'Answer.ministry_id' => $ministryId, 'Answer.period' => $period))); //debug($sectorialBlank);
		$answerBlankMemo = $this->Commitment->Answer->find('first', array('conditions' => array('Answer.question_id' => $questionsMemo, 'Answer.ministry_id' => $ministryId, 'Answer.period' => $period, 'Answer.name' => ''))); //debug($sectorialBlank);

		$this->set(compact('countTransversal', 'countSectoral', 'status', 'level', 'ministryId', 'period', 'phase', 'answerBlankMemo', 'answerMemo'));

		$this->render('/Elements/button_send3_evaluation', 'ajax');

	}

	/**
	 * get_status2 method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function get_status2($id = null, $ministryId = null)
	{

		$this->loadModel('Approval');

		$status = $this->Approval->field('status', array('approval_type_id' => '66ee3361-1ec0-4532-94a0-5834e043f920', 'ministry_id' => $ministryId, 'active' => 1));
		$level = $this->Approval->field('level', array('approval_type_id' => '66ee3361-1ec0-4532-94a0-5834e043f920', 'ministry_id' => $ministryId, 'active' => 1));

		$this->set(compact('status', 'level'));

		$this->render('/Elements/status2', 'ajax');

	}

	/**
	 * get_status2v_implementation method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function get_status2_implementation($commitmentId = null, $ministryId = null, $period = null, $type = null, $phase = null)
	{

		$this->loadModel('Approval');

		if ($phase == '1'): // IMPLEMENTACIÓN 1ER PERIODO
			$status = $this->Approval->field('status', array('approval_type_id' => 'd070732d-cd31-4b0d-a3ca-2a44ec44990e', 'ministry_id' => $ministryId, 'active' => 1));
			$level = $this->Approval->field('level', array('approval_type_id' => 'd070732d-cd31-4b0d-a3ca-2a44ec44990e', 'ministry_id' => $ministryId, 'active' => 1));
			$questionList = $this->Commitment->Answer->Question->find('list', array('fields' => array('id', 'id'), 'conditions' => array('form_type_id' => 'aff1358e-9d62-4650-97f7-e54b69e0eb99')));
		elseif ($phase == '2'):  //IMPLEMENTACIÓN 2DO PERIODO							//debug($ministryId);
			$status = $this->Approval->field('status', array('approval_type_id' => '7ce9dc87-bd68-4db7-94d7-9b777ddb19d6', 'ministry_id' => $ministryId, 'active' => 1));
			$level = $this->Approval->field('level', array('approval_type_id' => '7ce9dc87-bd68-4db7-94d7-9b777ddb19d6', 'ministry_id' => $ministryId, 'active' => 1));
			$questionList = $this->Commitment->Answer->Question->find('list', array('fields' => array('id', 'id'), 'conditions' => array('form_type_id' => '327ef72e-b537-11ee-924e-00090ffe0001')));
		elseif ($phase == '3'):  //IMPLEMENTACIÓN 3er PERIODO	
			$status = $this->Approval->field('status', array('approval_type_id' => '2d052351-4d63-4bb9-bc5f-354304c9760b', 'ministry_id' => $ministryId, 'active' => 1));
			$level = $this->Approval->field('level', array('approval_type_id' => '2d052351-4d63-4bb9-bc5f-354304c9760b', 'ministry_id' => $ministryId, 'active' => 1));
			$questionList = $this->Commitment->Answer->Question->find('list', array('fields' => array('id', 'id'), 'conditions' => array('form_type_id' => 'e35b0575-bc5f-40bf-b54a-ff14855741f9')));
		endif;
		//debug($questionList); 
		//debug($status);
		//debug($level); exit;
		//$questionList = $this->Commitment->Answer->Question->find('list', array('fields' => array('id', 'id'), 'conditions' => array('form_type_id' => '163f8b25-c6d9-4827-81be-35d39b3a15de')));
		$answerBlank = $this->Commitment->Answer->find('first', array('conditions' => array('Answer.commitment_id' => $commitmentId, 'Answer.ministry_id' => $ministryId, 'Answer.period' => $period, 'Answer.name' => '', 'question_id' => $questionList))); //debug($answerBlank);
		$answers = $this->Commitment->Answer->find('all', array('conditions' => array('Answer.commitment_id' => $commitmentId, 'Answer.ministry_id' => $ministryId, 'Answer.period' => $period, 'question_id' => $questionList))); //debug($answers); exit;

		/*debug($commitmentId);
																																							  debug($ministryId);
																																							  debug($period);
																																							  debug($questionList);
																																							  exit;*/


		$this->set(compact('status', 'level', 'answerBlank', 'answers', 'type'));

		$this->render('/Elements/status2_implementation', 'ajax');

	}

	/**
	 * get_buttons2 method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function get_buttons2($id = null, $ministryId = null)
	{

		$this->loadModel('Approval');

		$status = $this->Approval->field('status', array('approval_type_id' => '66ee3361-1ec0-4532-94a0-5834e043f920', 'ministry_id' => $ministryId, 'active' => 1));
		$level = $this->Approval->field('level', array('approval_type_id' => '66ee3361-1ec0-4532-94a0-5834e043f920', 'ministry_id' => $ministryId, 'active' => 1));

		$this->set(compact('status', 'level', 'ministryId', 'id'));

		$this->render('/Elements/buttons2', 'ajax');

	}

	/**
	 * get_buttons2_implementation method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function get_buttons2_implementation($id = null, $type = null, $year = null, $phase = null, $ministryId = null)
	{

		$this->loadModel('Approval');

		/*$status = $this->Approval->field('status', array('approval_type_id' => 'd070732d-cd31-4b0d-a3ca-2a44ec44990e', 'ministry_id' => $ministryId, 'active' => 1));
																																							  $level = $this->Approval->field('level', array('approval_type_id' => 'd070732d-cd31-4b0d-a3ca-2a44ec44990e', 'ministry_id' => $ministryId, 'active' => 1));*/
		//debug($phase);
		if ($phase == '1'): //IMPLEMENTACIÓN 1ER PERIODO
			$status = $this->Approval->field('status', array('approval_type_id' => 'd070732d-cd31-4b0d-a3ca-2a44ec44990e', 'ministry_id' => $ministryId, 'active' => 1));
			$level = $this->Approval->field('level', array('approval_type_id' => 'd070732d-cd31-4b0d-a3ca-2a44ec44990e', 'ministry_id' => $ministryId, 'active' => 1));
			$questionList = $this->Commitment->Answer->Question->find('list', array('fields' => array('id', 'id'), 'conditions' => array('form_type_id' => 'aff1358e-9d62-4650-97f7-e54b69e0eb99')));
		elseif ($phase == '2'): //IMPLEMENTACIÓN 2DO PERIODO							 //debug($phase);
			$status = $this->Approval->field('status', array('approval_type_id' => '7ce9dc87-bd68-4db7-94d7-9b777ddb19d6', 'ministry_id' => $ministryId, 'active' => 1));
			$level = $this->Approval->field('level', array('approval_type_id' => '7ce9dc87-bd68-4db7-94d7-9b777ddb19d6', 'ministry_id' => $ministryId, 'active' => 1));
			$questionList = $this->Commitment->Answer->Question->find('list', array('fields' => array('id', 'id'), 'conditions' => array('form_type_id' => '327ef72e-b537-11ee-924e-00090ffe0001')));
		elseif ($phase == '3'):  //IMPLEMENTACIÓN 3er PERIODO	
			$status = $this->Approval->field('status', array('approval_type_id' => '2d052351-4d63-4bb9-bc5f-354304c9760b', 'ministry_id' => $ministryId, 'active' => 1));
			$level = $this->Approval->field('level', array('approval_type_id' => '2d052351-4d63-4bb9-bc5f-354304c9760b', 'ministry_id' => $ministryId, 'active' => 1));
			$questionList = $this->Commitment->Answer->Question->find('list', array('fields' => array('id', 'id'), 'conditions' => array('form_type_id' => 'e35b0575-bc5f-40bf-b54a-ff14855741f9')));
		endif;

		$this->set(compact('status', 'level', 'ministryId', 'id', 'type', 'year', 'phase'));

		$this->render('/Elements/buttons2_implementation', 'ajax');

	}

	/**
	 * get_button_send2 method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function get_button_send2($ministryId = null)
	{ //debug($ministryId);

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
	 * get_button_send2_implementation method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function get_button_send2_implementation($ministryId = null, $period = null, $phase = null)
	{ //debug($ministryId);

		$this->loadModel('Approval');
		$this->loadModel('Level');
		$this->loadModel('Attachment');

		if ($phase == 1)://IMPLEMENTACIÓN 1ER PERIODO
			$status = $this->Approval->field('status', array('approval_type_id' => 'd070732d-cd31-4b0d-a3ca-2a44ec44990e', 'ministry_id' => $ministryId, 'active' => 1));
			$level = $this->Approval->field('level', array('approval_type_id' => 'd070732d-cd31-4b0d-a3ca-2a44ec44990e', 'ministry_id' => $ministryId, 'active' => 1));
		elseif ($phase == 2)://IMPLEMENTACIÓN 2DO PERIODO
			$status = $this->Approval->field('status', array('approval_type_id' => '7ce9dc87-bd68-4db7-94d7-9b777ddb19d6', 'ministry_id' => $ministryId, 'active' => 1));
			$level = $this->Approval->field('level', array('approval_type_id' => '7ce9dc87-bd68-4db7-94d7-9b777ddb19d6', 'ministry_id' => $ministryId, 'active' => 1));
		elseif ($phase == 3)://IMPLEMENTACIÓN 3ER PERIODO
			$status = $this->Approval->field('status', array('approval_type_id' => '2d052351-4d63-4bb9-bc5f-354304c9760b', 'ministry_id' => $ministryId, 'active' => 1));
			$level = $this->Approval->field('level', array('approval_type_id' => '2d052351-4d63-4bb9-bc5f-354304c9760b', 'ministry_id' => $ministryId, 'active' => 1));
		endif;

		$transversalCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 1), 'order' => array('order' => 'ASC'))); //debug($transversalCommitments);
		$sectoralCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 0, 'Commitment.ministry_id' => $ministryId), 'order' => array('order' => 'ASC'))); //debug($this->Session->read('Auth.User')); exit;
		$questionList = $this->Commitment->Answer->Question->find('list', array('fields' => array('id', 'id'), 'conditions' => array('form_type_id' => '163f8b25-c6d9-4827-81be-35d39b3a15de'))); //debug($questionList);

		$all = true;
		/*foreach($transversalCommitments as $transversal):

																																								  $answer = $this->Commitment->Answer->find('first', array('conditions' => array('Answer.question_id' => $questionList , 'Answer.ministry_id' => $ministryId, 'Answer.period' => $period, 'commitment_id' => $transversal['Commitment']['id']))); 

																																								  if(empty($answer)):
																																									  $all = false; break;
																																								  endif;
																																							  endforeach;*/

		foreach ($sectoralCommitments as $sectoral):

			$answer = $this->Commitment->Answer->find('first', array('conditions' => array('Answer.question_id' => $questionList, 'Answer.ministry_id' => $ministryId, 'Answer.period' => $period, 'commitment_id' => $sectoral['Commitment']['id'])));

			if (empty($answer)):
				$all = false;
				break;
			endif;
		endforeach;

		if ($phase == 1):
			$questionList1 = $this->Commitment->Answer->Question->find('list', array('fields' => array('id', 'id'), 'conditions' => array('form_type_id' => 'a96ea554-30ed-4e98-b996-58c509660639'))); //Sectorialista Observacion Transversal 1er Periodo
			$questionList2 = $this->Commitment->Answer->Question->find('list', array('fields' => array('id', 'id'), 'conditions' => array('form_type_id' => '6ec33d00-8edf-48f7-8b72-97146e49d6f4'))); //Sectorialista Observacion Sectoriales 1er Periodo
		elseif ($phase == 2):
			$questionList1 = $this->Commitment->Answer->Question->find('list', array('fields' => array('id', 'id'), 'conditions' => array('form_type_id' => 'ac6d60e8-3e78-4443-a94f-909425e8ff20'))); //Sectorialista Observacion Transversal 2do Periodo
			$questionList2 = $this->Commitment->Answer->Question->find('list', array('fields' => array('id', 'id'), 'conditions' => array('form_type_id' => '41ec0df6-ba62-4e77-ab1c-3ad0f272fa2a'))); //Sectorialista Observacion Sectoriales 2do Periodo
		elseif ($phase == 3):
			$questionList1 = $this->Commitment->Answer->Question->find('list', array('fields' => array('id', 'id'), 'conditions' => array('form_type_id' => '3ce4a908-8668-4b6a-a134-8403bf83ede7'))); //Sectorialista Observacion Transversal 2do Periodo
			$questionList2 = $this->Commitment->Answer->Question->find('list', array('fields' => array('id', 'id'), 'conditions' => array('form_type_id' => '38d078fd-da70-4f42-ac21-6f4b5cadf831'))); //Sectorialista Observacion Sectoriales 3ER Periodo
		endif;

		$answerObs1Blank = $this->Commitment->Answer->find('first', array('conditions' => array('Answer.question_id' => $questionList1, 'Answer.ministry_id' => $ministryId, 'Answer.period' => $period, 'Answer.name' => '')));
		$answerObs1 = $this->Commitment->Answer->find('all', array('conditions' => array('Answer.question_id' => $questionList1, 'Answer.ministry_id' => $ministryId, 'Answer.period' => $period)));

		$answerObs2Blank = $this->Commitment->Answer->find('first', array('conditions' => array('Answer.question_id' => $questionList2, 'Answer.ministry_id' => $ministryId, 'Answer.period' => $period, 'Answer.name' => '')));
		$answerObs2 = $this->Commitment->Answer->find('all', array('conditions' => array('Answer.question_id' => $questionList2, 'Answer.ministry_id' => $ministryId, 'Answer.period' => $period))); //debug($sectorialBlank);

		if ($phase == 1):
			$questionsBlog = $this->Commitment->Answer->Question->find('list', array('fields' => array('id', 'id'), 'conditions' => array('form_type_id' => '58558ab5-8297-4b15-9159-584c416d39a0'))); //Minuta 1er Periodo
			$attachTypeId = '2dbaa018-67cf-46f2-a798-1e47971930b7'; //ATACHMENT_TYPES -- Minuta 1er Periodo
		elseif ($phase == 2):
			$questionsBlog = $this->Commitment->Answer->Question->find('list', array('fields' => array('id', 'id'), 'conditions' => array('form_type_id' => '5a12e04a-fce2-4e49-ad0e-d2e600dbfed1'))); //Minuta 2do Periodo
			$attachTypeId = 'fd1ded9e-285a-4e8d-a809-e1a7ba387a27'; //ATACHMENT_TYPES -- Minuta 2DO Periodo
		elseif ($phase == 3):
			$questionsBlog = $this->Commitment->Answer->Question->find('list', array('fields' => array('id', 'id'), 'conditions' => array('form_type_id' => '8fc18ff2-daaa-460e-8863-2a2a40e87b84'))); //Minuta 3ER Periodo
			$attachTypeId = '8f9f49af-6c7b-4ca0-a38e-36b008e4de7f'; //ATACHMENT_TYPES -- Minuta 2DO Periodo
		endif;


		$answerBlog = $this->Commitment->Answer->find('first', array('conditions' => array('Answer.question_id' => $questionsBlog, 'Answer.ministry_id' => $ministryId, 'Answer.period' => $period))); //debug($sectorialBlank);
		$answerBlankBlog = $this->Commitment->Answer->find('first', array('conditions' => array('Answer.question_id' => $questionsBlog, 'Answer.ministry_id' => $ministryId, 'Answer.period' => $period, 'Answer.name' => ''))); //debug($sectorialBlank);
		$attach = $this->Attachment->find('first', array('conditions' => array('ministry_id' => $ministryId, 'attachment_type_id' => $attachTypeId)));

		$this->set(compact('status', 'level', 'ministryId', 'period', 'phase', 'all', 'answerObs1Blank', 'answerObs2Blank', 'answerBlog', 'answerBlankBlog', 'attach', 'answerObs1', 'answerObs2'));

		$this->render('/Elements/button_send2_implementation', 'ajax');

	}

	/**
	 * get_status3 method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function get_status3($id = null, $ministryId = null)
	{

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
	public function get_buttons3($id = null, $ministryId = null)
	{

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
	public function get_button_send3($ministryId = null)
	{ //debug($ministryId);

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

	/**
	 * get_status4 method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function get_status4($id = null, $ministryId = null)
	{

		$this->loadModel('Approval');

		$status = $this->Approval->field('status', array('approval_type_id' => '66ee3361-1ec0-4532-94a0-5834e043f920', 'ministry_id' => $ministryId, 'active' => 1));
		$level = $this->Approval->field('level', array('approval_type_id' => '66ee3361-1ec0-4532-94a0-5834e043f920', 'ministry_id' => $ministryId, 'active' => 1));

		$this->set(compact('status', 'level'));

		$this->render('/Elements/status4', 'ajax');

	}

	/**
	 * get_buttons4 method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function get_buttons4($id = null, $ministryId = null)
	{

		$this->loadModel('Approval');

		$status = $this->Approval->field('status', array('approval_type_id' => '66ee3361-1ec0-4532-94a0-5834e043f920', 'ministry_id' => $ministryId, 'active' => 1));
		$level = $this->Approval->field('level', array('approval_type_id' => '66ee3361-1ec0-4532-94a0-5834e043f920', 'ministry_id' => $ministryId, 'active' => 1));

		$this->set(compact('status', 'level', 'ministryId', 'id'));

		$this->render('/Elements/buttons4', 'ajax');

	}

	/**
	 * get_button_send4 method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function get_button_send4($ministryId = null)
	{ //debug($ministryId);

		$this->loadModel('Approval');
		$this->loadModel('Level');

		$status = $this->Approval->field('status', array('approval_type_id' => '66ee3361-1ec0-4532-94a0-5834e043f920', 'ministry_id' => $ministryId, 'active' => 1));
		$level = $this->Approval->field('level', array('approval_type_id' => '66ee3361-1ec0-4532-94a0-5834e043f920', 'ministry_id' => $ministryId, 'active' => 1));
		$groupId = $this->Session->read('Auth.User.Group.id');

		$commitmentTransversal = $this->Commitment->Category->find('first', array('conditions' => array('Period.active' => 1, 'Category.all' => 1)));
		$commitmentSectorial = $this->Commitment->Category->find('first', array('conditions' => array('Period.active' => 1, 'Category.all' => 0)));

		$datesAuthorities = $this->Level->find('first', array('conditions' => array('Level.id' => '46e3e3bf-4916-4488-90f4-06c4aec48f65'))); //debug($datesAuthorities ); exit;

		$this->set(compact('status', 'level', 'ministryId', 'commitmentSectorial', 'commitmentTransversal', 'groupId', 'datesAuthorities'));

		$this->render('/Elements/button_send4', 'ajax');

	}

	/**
	 * beforeFilter method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function beforeFilter()
	{
		parent::beforeFilter();
		$this->Auth->allow('index_transversal_edit'); // We can remove this line after we're finished
	}
}
