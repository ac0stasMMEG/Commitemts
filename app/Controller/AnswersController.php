<?php
App::uses('AppController', 'Controller');
/**
 * Answers Controller
 *
 * @property Answer $Answer
 * @property PaginatorComponent $Paginator
 */
class AnswersController extends AppController
{

	/**
	 * Components
	 *
	 * @var array
	 */
	public $components = array('Paginator', 'RequestHandler');
	public $uses = array('Ministry', 'Commitment', 'Answer', 'Person', 'User', 'Group');
	/**
	 * index method
	 *
	 * @return void
	 */
	public function index()
	{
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
	public function view($commitmentId = null, $ministryId = null)
	{

		$questions = $this->Answer->find('all', array('conditions' => array('commitment_id' => $commitmentId, 'Answer.ministry_id' => $ministryId), 'order' => array('Answer.period' => 'ASC', 'Question.order' => 'ASC')));
		$results = Hash::combine($questions, '{n}.Question.order', '{n}', '{n}.Answer.period');
		$commitment = $this->Answer->Commitment->find('first', array('conditions' => array('Commitment.id' => $commitmentId))); //debug($commitment); exit;

		$this->set(compact('results', 'commitment'));
	}

	/**
	 * view_html method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function view_html($commitmentId = null, $ministryId = null, $pdf = null)
	{

		$questions = $this->Answer->find('all', array('conditions' => array('commitment_id' => $commitmentId, 'Answer.ministry_id' => $ministryId), 'order' => array('Answer.period' => 'ASC', 'Question.order' => 'ASC')));
		$results = Hash::combine($questions, '{n}.Question.order', '{n}', '{n}.Answer.period');
		$commitment = $this->Answer->Commitment->find('first', array('conditions' => array('Commitment.id' => $commitmentId))); //debug($commitment); exit;

		$this->set(compact('results', 'commitment', 'pdf'));

		$this->render('/Elements/view_html', 'ajax');
	}

	/**
	 * view_period_html method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function view_period_html($commitmentId = null, $ministryId = null, $period = null)
	{

		$questions = $this->Answer->find('all', array('conditions' => array('commitment_id' => $commitmentId, 'Answer.ministry_id' => $ministryId, 'Answer.period' => $period), 'order' => array('Question.order' => 'ASC'))); //debug($questions); exit;
		$commitment = $this->Answer->Commitment->find('first', array('conditions' => array('Commitment.id' => $commitmentId))); //debug($commitment); exit;

		$this->set(compact('questions', 'commitment', 'period'));

		$this->render('/Elements/view_period_html', 'ajax');
	}

	/**
	 * pdf method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function pdf($ministryId = null)
	{

		$this->layout = false;

		$nameMinistry = $this->Ministry->find('first', array('conditions' => array('Ministry.id' => $ministryId)));
		$nameMinistry = $nameMinistry['Ministry']['name'];
		$nameMinistry2 = $this->Person->find('all', array('conditions' => array('Person.ministry_id' => $ministryId)));
		//debug($nameMinistry2);
		$results = Hash::combine($nameMinistry2, '{n}.User.{n}.group_id', '{n}.User.{n}.group_id');

		$grupos = $this->Group->find('all', array('conditions' => array('Group.id' => $results)));
		//debug($grupos);debug($results);exit;
		$transversalCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 1), 'order' => array('order' => 'ASC')));

		$sectoralCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 0, 'Commitment.ministry_id' => $ministryId), 'order' => array('order' => 'ASC')));
		$categories = $this->Commitment->Category->find('list', array('conditions' => array('parent_id <>' => NULL, 'all' => 0)));

		/*$this->pdfConfig = array(
							  'download' => false,
							  'filename' => 'Compromisos Ministeriales.pdf',
						  );*/

		$this->set(compact('transversalCommitments', 'sectoralCommitments', 'grupos', 'nameMinistry2', 'ministryId', 'nameMinistry', 'perfil'));
	}

	/**
	 * view_form method
	 *
	 * @return void
	 */
	public function view_form($type = null, $ministryId = null)
	{

		if ($this->request->is('post')) { //debug($this->request->data); exit;
			if ($this->Answer->saveAll($this->request->data['Answer'])) {
				$this->Flash->success(__('Acción realizada de manera correcta.'));
				return $this->redirect(array('controller' => 'commitments', 'action' => 'index_sectorialist', $ministryId));
			} else {
				$this->Flash->error(__('The answer could not be saved. Please, try again.'));
			}
		}

		if ($this->Session->read('Auth.User.Group.id') == 2):
			if ($type == 1):
				$this->Session->write('Auth.User.Form.transversal', 1);
			elseif ($type == 2):
				$this->Session->write('Auth.User.Form.sectorial', 1);
			endif;
		endif;

		if ($type == 1):
			$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => '51acadaa-e7fb-412b-9fec-285c7ae45cd8'), 'order' => array('order' => 'ASC'))); //debug($questions); exit;
			$countRow = $this->Answer->Commitment->find('count', array('conditions' => array('ministry_id' => NULL)));
			$commitment = $this->Answer->Commitment->Category->find('first', array('conditions' => array('Period.active' => 1, 'Category.all' => 1)));
		elseif ($type == 2):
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
	public function add()
	{
		if ($this->request->is('post')) {
			$this->Answer->create();
			if ($this->Answer->save($this->request->data)) {
				$this->Flash->success(__('Acción realizada de manera correcta.'));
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
	public function add_sectoral($commitmentId = null, $ministryId = null)
	{

		$groupId = $this->Session->read('Auth.User.group_id');

		if ($this->request->is('post')) {
			$campo = "";
			foreach ($this->request->data['Answer'] as $key => $value) {
				if ($value['question_id'] == 'ff4a5f36-7cb0-4388-8c84-89b24331a9d9') {
					// Comprobar si $value['name'] es un array antes de usar foreach
					if (is_array($value['name'])) {
						foreach ($value['name'] as $llave => $valor) {
							if ($llave == 0) {
								$campo = $valor;
							} else {
								$campo = $campo . "/" . $valor;
							}
						}
					}
					if ($this->request->data['Answer'][$key]['period'] == '2023'):
						unset($this->request->data['Answer'][3]['name']);
						$this->request->data['Answer'][3]['name'] = $campo;
					elseif ($this->request->data['Answer'][$key]['period'] == '2024'):
						unset($this->request->data['Answer'][13]['name']);
						$this->request->data['Answer'][13]['name'] = $campo;
					elseif ($this->request->data['Answer'][$key]['period'] == '2025'):
						unset($this->request->data['Answer'][13]['name']);
						$this->request->data['Answer'][23]['name'] = $campo;
					elseif ($this->request->data['Answer'][$key]['period'] == '2026'):
						unset($this->request->data['Answer'][13]['name']);
						$this->request->data['Answer'][33]['name'] = $campo;
					else:
						unset($this->request->data['Answer'][23]['name']);
						$this->request->data['Answer'][23]['name'] = $campo;
					endif;
				}
			}

			$this->Answer->Commitment->save($this->request->data['Commitment']);

			if ($this->Answer->saveAll($this->request->data['Answer'])) {
				$this->Flash->success(__('Acción realizada de manera correcta.'));

				if ($groupId == 8):
					return $this->redirect(array('controller' => 'commitments', 'action' => 'index_sectoral_edit', $ministryId));
				else:
					return $this->redirect(array('controller' => 'commitments', 'action' => 'index_sectoral'));
				endif;
			} else {
				$this->Flash->error(__('The answer could not be saved. Please, try again.'));
			}
		}

		$categoryId = $this->Answer->Commitment->field('category_id', array('id' => $commitmentId));
		$ministryId = (!empty($ministryId)) ? $ministryId : $this->Session->read('Auth.User.Person.ministry_id');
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
	public function add_transversal($commitmentId = null, $ministryId = null)
	{
		$groupId = $this->Session->read('Auth.User.group_id');

		if ($this->request->is('post')) {
			if ($this->Answer->saveAll($this->request->data['Answer'])) {
				$this->Flash->success(__('Acción realizada de manera correcta.'));

				if ($groupId == 8):
					return $this->redirect(array('controller' => 'commitments', 'action' => 'index_transversal_edit', $ministryId));
				else:
					return $this->redirect(array('controller' => 'commitments', 'action' => 'index_sectoral'));
				endif;
			} else {
				$this->Flash->error(__('The answer could not be saved. Please, try again.'));
			}
		}

		$ministryId = (!empty($ministryId)) ? $ministryId : $this->Session->read('Auth.User.Person.ministry_id');
		$questions = $this->Answer->Question->CategoryQuestion->find('all', array('recursive' => 2, 'conditions' => array('category_id' => '3ad3c4b7-57de-4f22-a465-b9718995b55a'), 'order' => array('order' => 'ASC'))); //debug($questions); exit;
		$periodStart = $this->Answer->Commitment->Category->Period->field('start', array('active' => 1));
		$periodEnd = ($this->Answer->Commitment->Category->Period->field('end', array('active' => 1)) - 1);
		$commitment = $this->Answer->Commitment->find('first', array('conditions' => array('Commitment.id' => $commitmentId)));
		$this->set(compact('commitmentId', 'questions', 'periodStart', 'periodEnd', 'commitment', 'ministryId'));
	}

	/**
	 * report_sectoral method
	 *
	 * @return void
	 */
	public function report_sectoral($commitmentId = null, $year = null, $phase = null)
	{

		$this->loadModel('Attachment');

		if ($this->request->is('post')) { //debug($this->request->data); //exit;

			if ($this->request->data['Data']['file']['name'] <> ''):
				if ($this->Attachment->save($this->request->data['Data']['file'])) {
					mkdir('../webroot/files/' . $this->Attachment->getInsertID(), 0777, true);
					if (move_uploaded_file($this->request->data['Data']['file']['tmp_name'], '../webroot/files/' . $this->Attachment->getInsertID() . '/' . $this->request->data['Data']['file']['name'])) {
					} else {
						rmdir($this->Attachment->getInsertID());
					}
				}
			endif;

			if ($this->Answer->saveAll($this->request->data['Answer'])) {
				$this->Flash->success(__('Acción realizada de manera correcta.'));
				return $this->redirect(array('controller' => 'commitments', 'action' => 'index_sectoral_implementation', $year, $phase));
			} else {
				$this->Flash->error(__('The answer could not be saved. Please, try again.'));
			}
		}

		$sectorialist = $this->Answer->Ministry->Person->find('first', array('conditions' => array('Person.id' => $this->Session->read('Auth.User.Person.parent_id'))));
		$ministryId = $this->Session->read('Auth.User.Person.ministry_id');
		$ministryName = $this->Answer->Ministry->field('name', array('Ministry.id' => $ministryId));

		if ($phase == 1):  // 'form_type_id' => '3c22706e-9400-4227-bd25-8255de800f1f' --  Reporte Sectorial 1er
			$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => '3c22706e-9400-4227-bd25-8255de800f1f'), 'order' => array('Question.order' => 'ASC')));
		elseif ($phase == 2): //  Reporte Sectorial 2do
			$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => '327f07d9-b537-11ee-924e-00090ffe0001'), 'order' => array('Question.order' => 'ASC')));
		elseif ($phase == 3): //  Reporte Sectorial 3er
			$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => 'c0584c8a-16e3-438b-94d7-42548404e288'), 'order' => array('Question.order' => 'ASC')));
		endif; //debug($questions); exit;

		$commitment = $this->Answer->Commitment->find('first', array('conditions' => array('Commitment.id' => $commitmentId)));

		//$attachmentTypeId = ($phase == 1) ? 'ad0e6f32-58fd-44ff-a19d-5d99e7dd56fe' : '1c91cc44-8dc7-4cad-a9d3-f0d03b28d14e';  // Reporte Sectorial 1er Periodo    :  Reporte Sectorial 2do Periodo (ATTACH)
		//$attach = $this->Attachment->find('first', array('conditions' => array('attachment_type_id' => $attachmentTypeId, 'ministry_id' => $ministryId, 'commitment_id' => $commitmentId)));
		if ($phase == 1) {
			$attachmentTypeId = 'ad0e6f32-58fd-44ff-a19d-5d99e7dd56fe'; // Reporte Sectorial 1er Periodo
		} elseif ($phase == 2) {
			$attachmentTypeId = '1c91cc44-8dc7-4cad-a9d3-f0d03b28d14e'; // Reporte Sectorial 2do Periodo
		} elseif ($phase == 3) {
			$attachmentTypeId = '7e9f9a08-a9e2-45dd-931f-416c5c1cae5d'; // Reporte Sectorial 3er Periodo
		}

		$attach = $this->Attachment->find('first', array(
			'conditions' => array(
				'attachment_type_id' => $attachmentTypeId,
				'ministry_id' => $ministryId,
				'commitment_id' => $commitmentId
			)
		));


		$this->set(compact('commitmentId', 'questions', 'commitment', 'ministryId', 'year', 'ministryName', 'sectorialist', 'phase', 'attach'));
	}

	/**
	 * report_sectoral_admin method
	 *
	 * @return void
	 */
	public function report_sectoral_admin($ministryId = null, $commitmentId = null, $year = null, $phase = null)
	{

		$this->loadModel('Attachment');

		if ($this->request->is('post')) { //debug($this->request->data); //exit;

			if ($this->request->data['Data']['file']['name'] <> ''):
				if ($this->Attachment->save($this->request->data['Data']['file'])) {
					mkdir('../webroot/files/' . $this->Attachment->getInsertID(), 0777, true);
					if (move_uploaded_file($this->request->data['Data']['file']['tmp_name'], '../webroot/files/' . $this->Attachment->getInsertID() . '/' . $this->request->data['Data']['file']['name'])) {
					} else {
						rmdir($this->Attachment->getInsertID());
					}
				}
			endif;

			if ($this->Answer->saveAll($this->request->data['Answer'])) {
				$this->Flash->success(__('Acción realizada de manera correcta.'));
				return $this->redirect(array('controller' => 'commitments', 'action' => 'index_sectoral_edit', $ministryId));
			} else {
				$this->Flash->error(__('The answer could not be saved. Please, try again.'));
			}
		}

		$advisor = $this->Answer->Ministry->Person->User->find('first', array('conditions' => array('Person.ministry_id' => $ministryId, 'Group.id' => 2)));
		$sectorialist = $this->Answer->Ministry->Person->User->find('first', array('conditions' => array('Person.id' => $advisor['Person']['parent_id'])));

		$ministryName = $this->Answer->Ministry->field('name', array('Ministry.id' => $ministryId));

		if ($phase == 1):  // 'form_type_id' => '3c22706e-9400-4227-bd25-8255de800f1f' --  Reporte Sectorial 1er
			$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => '3c22706e-9400-4227-bd25-8255de800f1f'), 'order' => array('Question.order' => 'ASC')));
		elseif ($phase == 2): // 'form_type_id' => '327f07d9-b537-11ee-924e-00090ffe0001' --  Reporte Sectorial 2do
			$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => '327f07d9-b537-11ee-924e-00090ffe0001'), 'order' => array('Question.order' => 'ASC')));
		elseif ($phase == 3): //Reporte Sectorial 3er
			$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => 'c0584c8a-16e3-438b-94d7-42548404e288'), 'order' => array('Question.order' => 'ASC')));
		endif; //debug($questions); exit;

		$commitment = $this->Answer->Commitment->find('first', array('conditions' => array('Commitment.id' => $commitmentId)));

		//$attachmentTypeId = ($phase == 1) ? 'ad0e6f32-58fd-44ff-a19d-5d99e7dd56fe' : '1c91cc44-8dc7-4cad-a9d3-f0d03b28d14e'; // Reporte Sectorial 1er Periodo    :  Reporte Sectorial 2do Periodo
		//$attach = $this->Attachment->find('first', array('conditions' => array('attachment_type_id' => $attachmentTypeId, 'ministry_id' => $ministryId, 'commitment_id' => $commitmentId)));

		if ($phase == 1) {
			$attachmentTypeId = 'ad0e6f32-58fd-44ff-a19d-5d99e7dd56fe'; // Reporte Sectorial 1er Periodo
		} elseif ($phase == 2) {
			$attachmentTypeId = '1c91cc44-8dc7-4cad-a9d3-f0d03b28d14e'; // Reporte Sectorial 2do Periodo
		} elseif ($phase == 3) {
			$attachmentTypeId = '7e9f9a08-a9e2-45dd-931f-416c5c1cae5d'; // Reporte Sectorial 3er Periodo
		}

		$attach = $this->Attachment->find('first', array(
			'conditions' => array(
				'attachment_type_id' => $attachmentTypeId,
				'ministry_id' => $ministryId,
				'commitment_id' => $commitmentId
			)
		));


		$this->set(compact('commitmentId', 'questions', 'commitment', 'ministryId', 'year', 'ministryName', 'sectorialist', 'phase', 'attach', 'advisor'));
	}

	/**
	 * report_sectoral_view method
	 *
	 * @return void
	 */
	public function report_sectoral_view($commitmentId = null, $year = null, $phase = null, $ministryId = null)
	{

		$this->loadModel('Attachment');

		if ($this->Session->read('Auth.User.group_id') == 4):
			$personId = $this->Session->read('Auth.User.Person.id');
			$sectorialist = $this->Answer->Ministry->Person->find('first', array('conditions' => array('Person.id' => $personId)));
		elseif ($this->Session->read('Auth.User.group_id') == 8):
			$advisor = $this->Answer->Ministry->Person->User->find('first', array('conditions' => array('Person.ministry_id' => $ministryId, 'group_id' => 2))); //debug($advisor); exit;
			$sectorialist = $this->Answer->Ministry->Person->find('first', array('conditions' => array('Person.id' => $advisor['Person']['parent_id']))); //debug($sectorialist); exit;
		else:
			$personId = $this->Session->read('Auth.User.Person.parent_id');
			$sectorialist = $this->Answer->Ministry->Person->find('first', array('conditions' => array('Person.id' => $personId)));
		endif;


		if (empty($ministryId)):
			$ministryId = $this->Session->read('Auth.User.Person.ministry_id');
		endif;

		$ministryName = $this->Answer->Ministry->field('name', array('Ministry.id' => $ministryId));

		if ($phase == 1): 	// 'form_type_id' => '3c22706e-9400-4227-bd25-8255de800f1f' --  Reporte Sectorial 1er
			$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => '3c22706e-9400-4227-bd25-8255de800f1f'), 'order' => array('Question.order' => 'ASC')));
		elseif ($phase == 2): // 'form_type_id' => '327f07d9-b537-11ee-924e-00090ffe0001' --  Reporte Sectorial 2do
			$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => '327f07d9-b537-11ee-924e-00090ffe0001'), 'order' => array('Question.order' => 'ASC')));
		elseif ($phase == 3): //Reporte Sectorial 3er
			$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => 'c0584c8a-16e3-438b-94d7-42548404e288'), 'order' => array('Question.order' => 'ASC')));
		endif; //debug($questions); exit;

		$commitment = $this->Answer->Commitment->find('first', array('conditions' => array('Commitment.id' => $commitmentId)));

		/*$attachmentTypeId = ($phase == 1) ? 'ad0e6f32-58fd-44ff-a19d-5d99e7dd56fe' : '1c91cc44-8dc7-4cad-a9d3-f0d03b28d14e'; // Reporte Sectorial 1er Periodo    :  Reporte Sectorial 2do Periodo
						  $attach = $this->Attachment->find('first', array('conditions' => array('attachment_type_id' => $attachmentTypeId, 'ministry_id' => $ministryId, 'commitment_id' => $commitmentId)));*/
		if ($phase == 1) {
			$attachmentTypeId = 'ad0e6f32-58fd-44ff-a19d-5d99e7dd56fe'; // Reporte Sectorial 1er Periodo
		} elseif ($phase == 2) {
			$attachmentTypeId = '1c91cc44-8dc7-4cad-a9d3-f0d03b28d14e'; // Reporte Sectorial 2do Periodo
		} elseif ($phase == 3) {
			$attachmentTypeId = '7e9f9a08-a9e2-45dd-931f-416c5c1cae5d'; // Reporte Sectorial 3er Periodo
		}

		$attach = $this->Attachment->find('first', array(
			'conditions' => array(
				'attachment_type_id' => $attachmentTypeId,
				'ministry_id' => $ministryId,
				'commitment_id' => $commitmentId
			)
		));


		$this->set(compact('commitmentId', 'questions', 'commitment', 'ministryId', 'year', 'ministryName', 'sectorialist', 'phase', 'attach', 'advisor'));
	}

	/**
	 * add_transversal method
	 *
	 * @return void
	 */
	public function report_transversal($commitmentId = null, $year = null, $phase = null)
	{

		$this->loadModel('Attachment');

		if ($this->request->is('post')) { //debug($this->request->data); exit;

			if ($this->request->data['Data']['file']['name'] <> ''):
				if ($this->Attachment->save($this->request->data['Data']['file'])) {
					mkdir('../webroot/files/' . $this->Attachment->getInsertID(), 0777, true);
					if (move_uploaded_file($this->request->data['Data']['file']['tmp_name'], '../webroot/files/' . $this->Attachment->getInsertID() . '/' . $this->request->data['Data']['file']['name'])) {
					} else {
						rmdir($this->Attachment->getInsertID());
					}
				}
			endif;

			if ($this->Answer->saveAll($this->request->data['Answer'])) {
				$this->Flash->success(__('Acción realizada de manera correcta.'));
				return $this->redirect(array('controller' => 'commitments', 'action' => 'index_sectoral_implementation', $year, $phase));
			} else {
				$this->Flash->error(__('The answer could not be saved. Please, try again.'));
			}
		}

		$sectorialist = $this->Answer->Ministry->Person->find('first', array('conditions' => array('Person.id' => $this->Session->read('Auth.User.Person.parent_id'))));
		$ministryId = $this->Session->read('Auth.User.Person.ministry_id');
		$ministryName = $this->Answer->Ministry->field('name', array('Ministry.id' => $ministryId));

		if ($phase == 1): //'form_type_id' => 'aff1358e-9d62-4650-97f7-e54b69e0eb99' --- Reporte Transversal 1er
			$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => 'aff1358e-9d62-4650-97f7-e54b69e0eb99'), 'order' => array('Question.order' => 'ASC')));
		elseif ($phase == 2): //'form_type_id' => '327ef72e-b537-11ee-924e-00090ffe0001' --- Reporte Transversal 2do
			$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => '327ef72e-b537-11ee-924e-00090ffe0001'), 'order' => array('Question.order' => 'ASC')));
		elseif ($phase == 3): //Reporte Transversal 3er
			$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => 'e35b0575-bc5f-40bf-b54a-ff14855741f9'), 'order' => array('Question.order' => 'ASC')));
		endif; //debug($questions); exit;
		$commitment = $this->Answer->Commitment->find('first', array('conditions' => array('Commitment.id' => $commitmentId)));

		/*$attachmentTypeId = ($phase == 1) ? 'e975ee48-1391-4341-8537-d4b5bdd52950' : '012e5825-43ea-4295-a5ff-9ff41b3c92ee'; // Reporte Transversal 1er Periodo    :  Reporte Transversal 2do Periodo
						  $attach = $this->Attachment->find('first', array('conditions' => array('attachment_type_id' => $attachmentTypeId, 'ministry_id' => $ministryId, 'commitment_id' => $commitmentId)));*/
		if ($phase == 1) {
			$attachmentTypeId = 'e975ee48-1391-4341-8537-d4b5bdd52950'; // Reporte Transversal 1er Periodo
		} elseif ($phase == 2) {
			$attachmentTypeId = '012e5825-43ea-4295-a5ff-9ff41b3c92ee'; // Reporte Transversal 2do Periodo
		} elseif ($phase == 3) {
			$attachmentTypeId = 'c19b4759-37fb-471b-bdae-88b114666afa'; // Reporte Transversal 3er Periodo
		}

		$attach = $this->Attachment->find('first', array(
			'conditions' => array(
				'attachment_type_id' => $attachmentTypeId,
				'ministry_id' => $ministryId,
				'commitment_id' => $commitmentId
			)
		));


		$this->set(compact('commitmentId', 'questions', 'commitment', 'ministryId', 'year', 'ministryName', 'sectorialist', 'phase', 'attach'));
	}

	/**
	 * add_transversal_view method
	 *
	 * @return void
	 */
	public function report_transversal_view($commitmentId = null, $year = null, $phase = null, $ministryId = null)
	{ //debug($phase);
		
		$this->loadModel('Attachment');

		if ($this->Session->read('Auth.User.group_id') == 4):
			$personId = $this->Session->read('Auth.User.Person.id');
			$sectorialist = $this->Answer->Ministry->Person->find('first', array('conditions' => array('Person.id' => $personId)));
		elseif ($this->Session->read('Auth.User.group_id') == 8):
			$advisor = $this->Answer->Ministry->Person->User->find('first', array('conditions' => array('Person.ministry_id' => $ministryId, 'group_id' => 2))); //debug($advisor); exit;
			$sectorialist = $this->Answer->Ministry->Person->find('first', array('conditions' => array('Person.id' => $advisor['Person']['parent_id']))); //debug($sectorialist); exit;
		else:
			$personId = $this->Session->read('Auth.User.Person.parent_id');
			$sectorialist = $this->Answer->Ministry->Person->find('first', array('conditions' => array('Person.id' => $personId)));
		endif;



		if (empty($ministryId)):
			$ministryId = $this->Session->read('Auth.User.Person.ministry_id');
		endif;

		$ministryName = $this->Answer->Ministry->field('name', array('Ministry.id' => $ministryId));

		if ($phase == 1):	//'form_type_id' => 'aff1358e-9d62-4650-97f7-e54b69e0eb99' --- Reporte Transversal 1er
			$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => 'aff1358e-9d62-4650-97f7-e54b69e0eb99'), 'order' => array('Question.order' => 'ASC')));
		elseif ($phase == 2):	//'form_type_id' => '327ef72e-b537-11ee-924e-00090ffe0001' --- Reporte Transversal 2do
			$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => '327ef72e-b537-11ee-924e-00090ffe0001'), 'order' => array('Question.order' => 'ASC')));
		elseif ($phase == 3):	//Reporte Transversal 3er
			$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => 'e35b0575-bc5f-40bf-b54a-ff14855741f9'), 'order' => array('Question.order' => 'ASC')));
		endif; //debug($questions); exit;

		$commitment = $this->Answer->Commitment->find('first', array('conditions' => array('Commitment.id' => $commitmentId)));

		/*$attachmentTypeId = ($phase == 1) ? 'e975ee48-1391-4341-8537-d4b5bdd52950' : '012e5825-43ea-4295-a5ff-9ff41b3c92ee'; // Reporte Transversal 1er Periodo    :  Reporte Transversal 2do Periodo
						  $attach = $this->Attachment->find('first', array('conditions' => array('attachment_type_id' => $attachmentTypeId, 'ministry_id' => $ministryId, 'commitment_id' => $commitmentId)));*/
		if ($phase == 1) {
			$attachmentTypeId = 'e975ee48-1391-4341-8537-d4b5bdd52950'; // Reporte Transversal 1er Periodo
		} elseif ($phase == 2) {
			$attachmentTypeId = '012e5825-43ea-4295-a5ff-9ff41b3c92ee'; // Reporte Transversal 2do Periodo
		} elseif ($phase == 3) {
			$attachmentTypeId = 'c19b4759-37fb-471b-bdae-88b114666afa'; // Reporte Transversal 3er Periodo
		}

		$attach = $this->Attachment->find('first', array(
			'conditions' => array(
				'attachment_type_id' => $attachmentTypeId,
				'ministry_id' => $ministryId,
				'commitment_id' => $commitmentId
			)
		));


		$this->set(compact('commitmentId', 'questions', 'commitment', 'ministryId', 'year', 'ministryName', 'sectorialist', 'phase', 'attach', 'advisor'));
	}	/**
		 * report_sectoral_view method
		 *
		 * @return void
		 */
	public function report_view($year = null, $ministryId = null, $phase = null)
	{

		$advisor = $this->Answer->Ministry->Person->User->find('first', array('conditions' => array('Person.ministry_id' => $ministryId, 'group_id' => 2))); //debug($advisor); exit;
		$sectorialist = $this->Answer->Ministry->Person->find('first', array('conditions' => array('Person.id' => $advisor['Person']['parent_id']))); //debug($sectorialist); exit;

		$ministryName = $this->Answer->Ministry->field('name', array('Ministry.id' => $ministryId));

		if ($phase == 1):
			$questionsTransversal = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => 'aff1358e-9d62-4650-97f7-e54b69e0eb99'), 'order' => array('Question.order' => 'ASC'))); //Reporte Transversal 1er
			$questionsSectoral = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => '3c22706e-9400-4227-bd25-8255de800f1f'), 'order' => array('Question.order' => 'ASC'))); //Reporte Sectorial 1er
		elseif ($phase == 2):
			$questionsTransversal = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => '327ef72e-b537-11ee-924e-00090ffe0001'), 'order' => array('Question.order' => 'ASC'))); //Reporte Transversal 2do

			$questionsSectoral = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => '327f07d9-b537-11ee-924e-00090ffe0001'), 'order' => array('Question.order' => 'ASC'))); ////Reporte Sectorial 2do
		elseif ($phase == 3):
			$questionsTransversal = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => 'e35b0575-bc5f-40bf-b54a-ff14855741f9'), 'order' => array('Question.order' => 'ASC'))); //Reporte Transversal 3er

			$questionsSectoral = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => 'c0584c8a-16e3-438b-94d7-42548404e288'), 'order' => array('Question.order' => 'ASC'))); ////Reporte Sectorial 3er
		endif;

		$transversalCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 1), 'order' => array('order' => 'ASC')));

		$sectoralCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 0, 'Commitment.ministry_id' => $ministryId), 'order' => array('order' => 'ASC')));

		$commitment = $this->Answer->Commitment->find('first', array('conditions' => array('Commitment.ministry_id' => $ministryId)));

		$this->pdfConfig = array(
			'download' => false,
			'filename' => $ministryName . ' - ' . 'Reportes_Compromisos_Ministeriales_Género.pdf',
		);

		$this->set(compact('commitmentId', 'questionsTransversal', 'questionsSectoral', 'commitment', 'ministryId', 'year', 'ministryName', 'sectorialist', 'advisor', 'sectoralCommitments', 'transversalCommitments'));
	}

	/**
	 * add_transversal_view method
	 *
	 * @return void
	 */
	public function report_transversal_view_html($commitmentId = null, $year = null, $phase = null, $ministryId = null)
	{

		$this->loadModel('Attachment');

		if ($this->Session->read('Auth.User.group_id') == 4):
			$personId = $this->Session->read('Auth.User.Person.id');
		else:
			$personId = $this->Session->read('Auth.User.Person.parent_id');
		endif;

		$sectorialist = $this->Answer->Ministry->Person->find('first', array('conditions' => array('Person.id' => $personId)));

		if (empty($ministryId)):
			$ministryId = $this->Session->read('Auth.User.Person.ministry_id');
		endif;

		$ministryName = $this->Answer->Ministry->field('name', array('Ministry.id' => $ministryId));

		if ($phase == 1):	//'form_type_id' => 'aff1358e-9d62-4650-97f7-e54b69e0eb99' --- Reporte Transversal 1er
			$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => 'aff1358e-9d62-4650-97f7-e54b69e0eb99'), 'order' => array('Question.order' => 'ASC')));
		elseif ($phase == 2):	//'form_type_id' => '327ef72e-b537-11ee-924e-00090ffe0001' --- Reporte Transversal 2do
			$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => '327ef72e-b537-11ee-924e-00090ffe0001'), 'order' => array('Question.order' => 'ASC')));
		elseif ($phase == 3):	// Reporte Transversal 3
			$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => 'e35b0575-bc5f-40bf-b54a-ff14855741f9'), 'order' => array('Question.order' => 'ASC')));
		endif; //debug($questions); exit;

		$commitment = $this->Answer->Commitment->find('first', array('conditions' => array('Commitment.id' => $commitmentId)));

		/*$attachmentTypeId = ($phase == 1) ? 'e975ee48-1391-4341-8537-d4b5bdd52950' : '012e5825-43ea-4295-a5ff-9ff41b3c92ee'; // Reporte Transversal 1er Periodo    :  Reporte Transversal 2do Periodo
					$attach = $this->Attachment->find('first', array('conditions' => array('attachment_type_id' => $attachmentTypeId, 'ministry_id' => $ministryId, 'commitment_id' => $commitmentId)));*/
		if ($phase == 1) {
			$attachmentTypeId = 'e975ee48-1391-4341-8537-d4b5bdd52950'; // Reporte Transversal 1er Periodo
		} elseif ($phase == 2) {
			$attachmentTypeId = '012e5825-43ea-4295-a5ff-9ff41b3c92ee'; // Reporte Transversal 2do Periodo
		} elseif ($phase == 3) {
			$attachmentTypeId = 'c19b4759-37fb-471b-bdae-88b114666afa'; // Reporte Transversal 3er Periodo
		}

		$attach = $this->Attachment->find('first', array(
			'conditions' => array(
				'attachment_type_id' => $attachmentTypeId,
				'ministry_id' => $ministryId,
				'commitment_id' => $commitmentId
			)
		));


		$this->set(compact('commitmentId', 'questions', 'commitment', 'ministryId', 'year', 'ministryName', 'sectorialist', 'phase', 'attach'));

		$this->render('/Elements/pop_up', 'ajax');
	}

	/**
	 * add_form method
	 *
	 * @return void
	 */
	public function add_form($type = null, $ministryId = null)
	{

		if ($this->request->is('post')) { //debug($this->request->data); exit;
			if ($this->Answer->saveAll($this->request->data['Answer'])) {
				$this->Flash->success(__('Acción realizada de manera correcta.'));
				return $this->redirect(array('controller' => 'commitments', 'action' => 'index_sectorialist', $ministryId));
			} else {
				$this->Flash->error(__('The answer could not be saved. Please, try again.'));
			}
		}

		if ($type == 1):
			$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => '51acadaa-e7fb-412b-9fec-285c7ae45cd8'), 'order' => array('order' => 'ASC'))); //debug($questions); exit;
			$countRow = $this->Answer->Commitment->find('count', array('conditions' => array('ministry_id' => NULL)));
			$commitment = $this->Answer->Commitment->Category->find('first', array('conditions' => array('Period.active' => 1, 'Category.all' => 1)));
		elseif ($type == 2):
			$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => '1c42bc8d-771e-4850-8381-7bb60183db57'), 'order' => array('order' => 'ASC'))); //debug($questions); exit;
			$countRow = $this->Answer->Commitment->find('count', array('conditions' => array('Category.all' => 0, 'Commitment.ministry_id' => $ministryId), 'order' => array('order' => 'ASC')));
			$commitment = $this->Answer->Commitment->Category->find('first', array('conditions' => array('Period.active' => 1, 'Category.all' => 0)));
		endif;

		$this->set(compact('questions', 'countRow', 'commitment', 'ministryId'));
	}

	/**
	 * add_observation
	 *
	 * @return void
	 */
	public function add_observation($type = null, $ministryId = null, $commitmentId = null)
	{

		$this->loadModel('User');

		$groupId = $this->Session->read('Auth.User.Group.id');
		$name = $this->Session->read('Auth.User.Person.name') . ' ' . $this->Session->read('Auth.User.Person.lastname');

		if ($this->request->is('post')) { //debug($this->request->data); exit;
			if ($this->Answer->saveAll($this->request->data['Answer'])) {
				$this->Flash->success(__('Acción realizada de manera correcta.'));

				if ($groupId == 5):
					return $this->redirect(array('controller' => 'commitments', 'action' => 'index_dpi', $ministryId));
				elseif ($groupId == 6):
					return $this->redirect(array('controller' => 'commitments', 'action' => 'index_minister', $ministryId));
				elseif ($groupId == 4):
					return $this->redirect(array('controller' => 'commitments', 'action' => 'index_sectorialist', $ministryId));
				endif;
			} else {
				$this->Flash->error(__('The answer could not be saved. Please, try again.'));
			}
		}

		$commitment = $this->Answer->Commitment->find('first', array('conditions' => array('Commitment.id' => $commitmentId)));

		if ($type == 1):
			$questions = $this->Answer->Question->find('all', array('conditions' => array('Question.id' => '564ce829-8232-455b-987b-94a7d84120f1'), 'order' => array('order' => 'ASC'))); //debug($questions); exit;
		elseif ($type == 2):
			$questions = $this->Answer->Question->find('all', array('conditions' => array('Question.id' => '7d4cd2c1-42b8-472c-aabb-a6bbc3400c8f'), 'order' => array('order' => 'ASC'))); //debug($questions); exit;
		elseif ($type == 3):
			$commitmentTransversal = $this->Answer->Commitment->Category->find('first', array('conditions' => array('Period.active' => 1, 'Category.all' => 1)));

			$obsDPI = $this->Answer->field('name', array('Answer.question_id' => '564ce829-8232-455b-987b-94a7d84120f1', 'Answer.commitment_id' => $commitmentTransversal['Commitment'][0]['id'], 'Answer.ministry_id' => $ministryId));
			$obsMinister = $this->Answer->field('name', array('Answer.question_id' => '7d4cd2c1-42b8-472c-aabb-a6bbc3400c8f', 'Answer.commitment_id' => $commitmentTransversal['Commitment'][0]['id'], 'Answer.ministry_id' => $ministryId));

			$questions = $this->Answer->Question->find('all', array('conditions' => array('Question.id' => '5435146a-f347-4a47-9f09-4d491910862d'), 'order' => array('order' => 'ASC'))); //debug($questions); exit;
		elseif ($type == 4):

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
	public function edit($id = null)
	{
		if (!$this->Answer->exists($id)) {
			throw new NotFoundException(__('Invalid answer'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->Answer->save($this->request->data)) {
				$this->Flash->success(__('Acción realizada de manera correcta.'));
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
	public function delete($id = null)
	{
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
	public function delete_commitment($id = null, $type = null)
	{

		$ministryId = $this->Session->read('Auth.User.Person.ministry_id');
		$delete = $this->Answer->deleteAll(array('Answer.commitment_id' => $id, 'Answer.ministry_id' => $ministryId));

		if ($type == 0):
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
	public function get_value($questionId = null, $commitmentId = null, $period = null, $ministrId = null, $field = null)
	{ //debug($period);

		$period = ($period == 'NULL') ? NULL : $period;
		$commitmentId = ($commitmentId == 'NULL') ? NULL : $commitmentId;

		$value = $this->Answer->field($field, array('question_id' => $questionId, 'period' => $period, 'commitment_id' => $commitmentId, 'ministry_id' => $ministrId));

		return $value;
	}

	/**observation method
	 *
	 * @return void
	 */
	public function view_observation($type = null, $ministryId = null, $commitmentId = null)
	{

		$this->loadModel('User');

		$groupId = $this->Session->read('Auth.User.Group.id');
		$name = $this->Session->read('Auth.User.Person.name') . ' ' . $this->Session->read('Auth.User.Person.lastname');

		$commitment = $this->Answer->Commitment->find('first', array('conditions' => array('Commitment.id' => $commitmentId)));

		if ($this->Session->read('Auth.User.Group.id') == 2):
			if ($type == 1):
				$this->Session->write('Auth.User.Form.transversal', 1);
			elseif ($type == 2):
				$this->Session->write('Auth.User.Form.sectorial', 1);
			endif;
		endif;

		if ($type == 1):
			$commitmentTransversal = $this->Answer->Commitment->Category->find('first', array('conditions' => array('Period.active' => 1, 'Category.all' => 1)));

			$obsDPI = $this->Answer->field('name', array('Answer.question_id' => '564ce829-8232-455b-987b-94a7d84120f1', 'Answer.commitment_id' => $commitmentTransversal['Commitment'][0]['id'], 'Answer.ministry_id' => $ministryId));
			$obsMinister = $this->Answer->field('name', array('Answer.question_id' => '7d4cd2c1-42b8-472c-aabb-a6bbc3400c8f', 'Answer.commitment_id' => $commitmentTransversal['Commitment'][0]['id'], 'Answer.ministry_id' => $ministryId));

			$questions = $this->Answer->Question->find('all', array('conditions' => array('Question.id' => '5435146a-f347-4a47-9f09-4d491910862d'), 'order' => array('order' => 'ASC'))); //debug($questions); exit;
		elseif ($type == 2):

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
	 * add_observation_sectorialist
	 *
	 * @return void
	 */
	public function add_observation_sectorialist($type = null, $ministryId = null, $period = null, $phase = null)
	{

		$this->loadModel('Attachment');

		if ($this->request->is('post')) { //debug($this->request->data); exit;

			if ($this->request->data['Data']['file']['name'] <> ''):
				if ($this->Attachment->save($this->request->data['Data']['file'])) {
					mkdir('../webroot/files/' . $this->Attachment->getInsertID(), 0777, true);
					if (move_uploaded_file($this->request->data['Data']['file']['tmp_name'], '../webroot/files/' . $this->Attachment->getInsertID() . '/' . $this->request->data['Data']['file']['name'])) {
					} else {
						rmdir($this->Attachment->getInsertID());
					}
				}
			endif;

			if ($this->Answer->saveAll($this->request->data['Answer'])) {
				$this->Flash->success(__('Acción realizada de manera correcta.'));

				return $this->redirect(array('controller' => 'commitments', 'action' => 'index_sectorialist_implementation', $period, $phase, $ministryId));
			} else {
				$this->Flash->error(__('The answer could not be saved. Please, try again.'));
			}
		}

		if ($type == 1):

			$commitment = $this->Answer->Commitment->Category->find('first', array('conditions' => array('Period.active' => 1, 'Category.all' => 1)));

			if ($phase == 1):
				$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => 'a96ea554-30ed-4e98-b996-58c509660639'), 'order' => array('order' => 'ASC')));
				//Sectorialista Observacion Transversal 1er Periodo
				$attachTypeId = '21e29961-75de-4981-8333-7c877e3c4478'; //Observacion Transversal 1er Periodo
				$attach = $this->Attachment->find('first', array('conditions' => array('ministry_id' => $ministryId, 'attachment_type_id' => $attachTypeId)));

			elseif ($phase == 2):
				$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => 'ac6d60e8-3e78-4443-a94f-909425e8ff20'), 'order' => array('order' => 'ASC')));
				//Sectorialista Observacion Transversal 2do Periodo
				$attachTypeId = 'bfdf3e73-2f9a-41b6-bae6-51d944623a44'; //Observacion Transversal 2do Periodo
				$attach = $this->Attachment->find('first', array('conditions' => array('ministry_id' => $ministryId, 'attachment_type_id' => $attachTypeId)));

			elseif ($phase == 3):
				$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => '3ce4a908-8668-4b6a-a134-8403bf83ede7'), 'order' => array('order' => 'ASC')));
				//Sectorialista Observacion Transversal 3er Periodo
				$attachTypeId = '39120be7-c264-4e39-9e91-17b3d251b9ad'; //Observacion Transversal 3er Periodo
				$attach = $this->Attachment->find('first', array('conditions' => array('ministry_id' => $ministryId, 'attachment_type_id' => $attachTypeId)));
			endif;

		elseif ($type == 2):

			$commitment = $this->Answer->Commitment->Category->find('first', array('conditions' => array('Period.active' => 1, 'Category.all' => 0)));

			if ($phase == 1):
				$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => '6ec33d00-8edf-48f7-8b72-97146e49d6f4'), 'order' => array('order' => 'ASC'))); //Sectorialista Observacion Sectoriales 1er Periodo

				$attachTypeId = 'f5f4819e-1581-4fcc-81a2-cbb15946e5b9'; //Observacion Sectorial 1er Periodo
				$attach = $this->Attachment->find('first', array('conditions' => array('ministry_id' => $ministryId, 'attachment_type_id' => $attachTypeId)));

			elseif ($phase == 2):
				$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => '41ec0df6-ba62-4e77-ab1c-3ad0f272fa2a'), 'order' => array('order' => 'ASC'))); //Sectorialista Observacion Sectoriales 2do Periodo

				$attachTypeId = '85f9ff90-19cc-480d-9c4b-d0910589a12b'; //Observacion Sectorial 2do Periodo
				$attach = $this->Attachment->find('first', array('conditions' => array('ministry_id' => $ministryId, 'attachment_type_id' => $attachTypeId)));

			elseif ($phase == 3):
				$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => '38d078fd-da70-4f42-ac21-6f4b5cadf831'), 'order' => array('order' => 'ASC')));
				//Sectorialista Observacion Sectoriales 3er Periodo
				$attachTypeId = '2a8edd27-5bc1-462b-9621-5a7f2a04cb3c'; //Observacion Sectoriales 3er Periodo
				$attach = $this->Attachment->find('first', array('conditions' => array('ministry_id' => $ministryId, 'attachment_type_id' => $attachTypeId)));

			endif;

		endif; //debug($questions); //exit;

		$this->set(compact('questions', 'type', 'commitment', 'ministryId', 'period', 'attachTypeId', 'attach'));
	}

	/**
	 * view_observation_sectorialist
	 *
	 * @return void
	 */
	public function view_observation_sectorialist($type = null, $ministryId = null, $period = null, $phase = null)
	{

		$this->loadModel('Attachment');

		if ($type == 1):

			$commitment = $this->Answer->Commitment->Category->find('first', array('conditions' => array('Period.active' => 1, 'Category.all' => 1)));

			if ($phase == 1):
				$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => 'a96ea554-30ed-4e98-b996-58c509660639'), 'order' => array('order' => 'ASC'))); //Sectorialista Observacion Transversal 1er Periodo

				$attachTypeId = '21e29961-75de-4981-8333-7c877e3c4478'; //Observacion Transversal 1er Periodo
				$attach = $this->Attachment->find('first', array('conditions' => array('ministry_id' => $ministryId, 'attachment_type_id' => $attachTypeId)));

			elseif ($phase == 2):
				$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => 'ac6d60e8-3e78-4443-a94f-909425e8ff20'), 'order' => array('order' => 'ASC'))); //Sectorialista Observacion Transversal 2do Periodo

				$attachTypeId = 'bfdf3e73-2f9a-41b6-bae6-51d944623a44'; //Observacion Transversal 2do Periodo
				$attach = $this->Attachment->find('first', array('conditions' => array('ministry_id' => $ministryId, 'attachment_type_id' => $attachTypeId)));

			elseif ($phase == 3):
				$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => '3ce4a908-8668-4b6a-a134-8403bf83ede7'), 'order' => array('order' => 'ASC')));
				//Sectorialista Observacion Transversal 3er Periodo
				$attachTypeId = '39120be7-c264-4e39-9e91-17b3d251b9ad'; //Observacion Transversal 3er Periodo
				$attach = $this->Attachment->find('first', array('conditions' => array('ministry_id' => $ministryId, 'attachment_type_id' => $attachTypeId)));

			endif;

		elseif ($type == 2):

			$commitment = $this->Answer->Commitment->Category->find('first', array('conditions' => array('Period.active' => 1, 'Category.all' => 0)));

			if ($phase == 1):
				$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => '6ec33d00-8edf-48f7-8b72-97146e49d6f4'), 'order' => array('order' => 'ASC'))); //Sectorialista Observacion Sectoriales 1er Periodo

				$attachTypeId = 'f5f4819e-1581-4fcc-81a2-cbb15946e5b9'; //Observacion Sectorial 1er Periodo
				$attach = $this->Attachment->find('first', array('conditions' => array('ministry_id' => $ministryId, 'attachment_type_id' => $attachTypeId)));

			elseif ($phase == 2):
				$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => '41ec0df6-ba62-4e77-ab1c-3ad0f272fa2a'), 'order' => array('order' => 'ASC'))); //Sectorialista Observacion Sectoriales 2do Periodo

				$attachTypeId = '85f9ff90-19cc-480d-9c4b-d0910589a12b'; //Observacion Sectorial 2do Periodo
				$attach = $this->Attachment->find('first', array('conditions' => array('ministry_id' => $ministryId, 'attachment_type_id' => $attachTypeId)));

			elseif ($phase == 3):
				$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => '38d078fd-da70-4f42-ac21-6f4b5cadf831'), 'order' => array('order' => 'ASC')));
				//Sectorialista Observacion Sectoriales 3er Periodo
				$attachTypeId = '2a8edd27-5bc1-462b-9621-5a7f2a04cb3c'; //Observacion Sectoriales 3er Periodo
				$attach = $this->Attachment->find('first', array('conditions' => array('ministry_id' => $ministryId, 'attachment_type_id' => $attachTypeId)));

			endif;

		endif; //debug($questions); //exit;

		$this->set(compact('questions', 'type', 'commitment', 'ministryId', 'period', 'attachTypeId', 'attach', 'phase'));
	}

	/**
	 * add_feedback
	 *
	 * @return void
	 */
	public function add_feedback($commitmentId = null, $period = null, $phase = null, $ministryId = null, $type = null)
	{

		$this->loadModel('Attachment');

		if ($this->request->is('post')) { //debug($this->request->data); exit;

			if ($this->request->data['Data']['file']['name'] <> ''):
				if ($this->Attachment->save($this->request->data['Data']['file'])) {
					mkdir('../webroot/files/' . $this->Attachment->getInsertID(), 0777, true);
					if (move_uploaded_file($this->request->data['Data']['file']['tmp_name'], '../webroot/files/' . $this->Attachment->getInsertID() . '/' . $this->request->data['Data']['file']['name'])) {
					} else {
						rmdir($this->Attachment->getInsertID());
					}
				}
			endif;

			if ($this->Answer->saveAll($this->request->data['Answer'])) {
				$this->Flash->success(__('Acción realizada de manera correcta.'));

				return $this->redirect(array('controller' => 'commitments', 'action' => 'index_sectorialist_implementation', $period, $phase, $ministryId));
			} else {
				$this->Flash->error(__('The answer could not be saved. Please, try again.'));
			}
		}

		$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => '163f8b25-c6d9-4827-81be-35d39b3a15de'), 'order' => array('Question.order' => 'ASC')));

		$attachTypeId = '28632a40-9646-4458-9f86-e225c8e5e2de';
		$attach = $this->Attachment->find('first', array('conditions' => array('ministry_id' => $ministryId, 'attachment_type_id' => $attachTypeId, 'commitment_id' => $commitmentId)));

		$this->set(compact('questions', 'type', 'commitmentId', 'ministryId', 'period', 'attachTypeId', 'attach'));
	}

	/**
	 * view_feedback
	 *
	 * @return void
	 */
	public function view_feedback($commitmentId = null, $period = null, $phase = null, $ministryId = null, $type = null)
	{

		$this->loadModel('Attachment');

		$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => '163f8b25-c6d9-4827-81be-35d39b3a15de'), 'order' => array('Question.order' => 'ASC')));

		$attachTypeId = '28632a40-9646-4458-9f86-e225c8e5e2de';
		$attach = $this->Attachment->find('first', array('conditions' => array('ministry_id' => $ministryId, 'attachment_type_id' => $attachTypeId, 'commitment_id' => $commitmentId)));

		$this->set(compact('questions', 'type', 'commitmentId', 'ministryId', 'period', 'attachTypeId', 'attach', 'phase'));
	}

	/**
	 * add_blog
	 *
	 * @return void
	 */
	public function add_blog($period = null, $phase = null, $ministryId = null)
	{

		$this->loadModel('Attachment');

		if ($this->request->is('post')) { //debug($this->request->data); exit;

			if ($this->request->data['Data']['file']['name'] <> '') {
				if ($this->Attachment->save($this->request->data['Data']['file'])) {
					mkdir('../webroot/files/' . $this->Attachment->getInsertID(), 0777, true);
					if (move_uploaded_file($this->request->data['Data']['file']['tmp_name'], '../webroot/files/' . $this->Attachment->getInsertID() . '/' . $this->request->data['Data']['file']['name'])) {
					} else {
						rmdir($this->Attachment->getInsertID());
					}
				}
			} else {
				//debug(debug($this->request->data)); exit;
				$this->Attachment->save($this->request->data['Data']['file']);
			}


			if ($this->Answer->saveAll($this->request->data['Answer'])) {
				$this->Flash->success(__('Acción realizada de manera correcta.'));

				return $this->redirect(array('controller' => 'commitments', 'action' => 'index_sectorialist_implementation', $period, $phase, $ministryId));
			} else {
				$this->Flash->error(__('The answer could not be saved. Please, try again.'));
			}
		}

		/*if ($phase == 1):
			$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => '58558ab5-8297-4b15-9159-584c416d39a0'), 'order' => array('Question.order' => 'ASC')));
			$attachTypeId = '2dbaa018-67cf-46f2-a798-1e47971930b7'; //Minuta 1er Periodo
		else:
			$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => '5a12e04a-fce2-4e49-ad0e-d2e600dbfed1'), 'order' => array('Question.order' => 'ASC')));
			$attachTypeId = 'fd1ded9e-285a-4e8d-a809-e1a7ba387a27'; //Minuta 2do Periodo
		endif;*/
		if ($phase == 1):
			$questions = $this->Answer->Question->find('all', array(
				'conditions' => array('form_type_id' => '58558ab5-8297-4b15-9159-584c416d39a0'),
				'order' => array('Question.order' => 'ASC')
			));
			$attachTypeId = '2dbaa018-67cf-46f2-a798-1e47971930b7'; // Minuta 1er Periodo
		
		elseif ($phase == 2):
			$questions = $this->Answer->Question->find('all', array(
				'conditions' => array('form_type_id' => '5a12e04a-fce2-4e49-ad0e-d2e600dbfed1'),
				'order' => array('Question.order' => 'ASC')
			));
			$attachTypeId = 'fd1ded9e-285a-4e8d-a809-e1a7ba387a27'; // Minuta 2do Periodo
		
		elseif ($phase == 3):
			$questions = $this->Answer->Question->find('all', array(
				'conditions' => array('form_type_id' => '8fc18ff2-daaa-460e-8863-2a2a40e87b84'),
				'order' => array('Question.order' => 'ASC')
			));
			$attachTypeId = '8f9f49af-6c7b-4ca0-a38e-36b008e4de7f'; // Minuta 3er Periodo
		endif;
		


		$attach = $this->Attachment->find('first', array('conditions' => array('ministry_id' => $ministryId, 'attachment_type_id' => $attachTypeId), 'order' => array('Attachment.created' => 'DESC')));
		$this->set(compact('questions', 'type', 'ministryId', 'period', 'attachTypeId', 'attach'));
	}

	/**
	 * add_blog
	 *
	 * @return void
	 */
	public function view_blog($period = null, $phase = null, $ministryId = null)
	{

		$this->loadModel('Attachment');

		/*if ($phase == 1):
			$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => '58558ab5-8297-4b15-9159-584c416d39a0'), 'order' => array('Question.order' => 'ASC')));
			$attachTypeId = '2dbaa018-67cf-46f2-a798-1e47971930b7'; //Minuta 1er Periodo
		else:
			$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => '5a12e04a-fce2-4e49-ad0e-d2e600dbfed1'), 'order' => array('Question.order' => 'ASC')));
			$attachTypeId = 'fd1ded9e-285a-4e8d-a809-e1a7ba387a27';//Minuta 2do Periodo
		endif;*/
		if ($phase == 1):
			$questions = $this->Answer->Question->find('all', array(
				'conditions' => array('form_type_id' => '58558ab5-8297-4b15-9159-584c416d39a0'),
				'order' => array('Question.order' => 'ASC')
			));
			$attachTypeId = '2dbaa018-67cf-46f2-a798-1e47971930b7'; // Minuta 1er Periodo
		
		elseif ($phase == 2):
			$questions = $this->Answer->Question->find('all', array(
				'conditions' => array('form_type_id' => '5a12e04a-fce2-4e49-ad0e-d2e600dbfed1'),
				'order' => array('Question.order' => 'ASC')
			));
			$attachTypeId = 'fd1ded9e-285a-4e8d-a809-e1a7ba387a27'; // Minuta 2do Periodo
		
		elseif ($phase == 3):
			$questions = $this->Answer->Question->find('all', array(
				'conditions' => array('form_type_id' => '8fc18ff2-daaa-460e-8863-2a2a40e87b84'),
				'order' => array('Question.order' => 'ASC')
			));
			$attachTypeId = '8f9f49af-6c7b-4ca0-a38e-36b008e4de7f'; // Minuta 3er Periodo
		endif;
		


		$attach = $this->Attachment->find('first', array('conditions' => array('ministry_id' => $ministryId, 'attachment_type_id' => $attachTypeId)));

		$this->set(compact('questions', 'type', 'ministryId', 'period', 'attachTypeId', 'attach', 'phase'));
	}

	/**
	 * add_final_report memorandum
	 *
	 * @return void
	 */
	public function add_final_report($commitmentId = null, $period = null, $ministryId = null, $type = null)
	{

		$this->loadModel('Attachment');
		$this->loadModel('Period');

		if ($this->request->is('post')) { //debug($this->request->data); exit;
			if (!empty($this->request->data['Delete'])):
				foreach ($this->request->data['Delete'] as $data): //debug($data); exit;
					if ($data['view'] == 1):
						$this->Attachment->id = $data['id'];
						$this->Attachment->saveField('name', '');
					endif;
				endforeach;
			endif;
			if ($this->request->data['Data']['file'] <> '') {
				foreach ($this->request->data['Data']['file'] as $attach => $value):
					//debug($value); 
					if ($value['name'] <> ''):
						//if ($this->Attachment->save($value)) {
						$this->Attachment->create();

						if ($this->Attachment->save($value)) {

							mkdir('../webroot/files/' . $this->Attachment->getInsertID(), 0777, true);

							if (move_uploaded_file($value['tmp_name'], '../webroot/files/' . $this->Attachment->getInsertID() . '/' . $value['name'])) {
							} else {
								rmdir($this->Attachment->getInsertID());
							}
							//}
						}
					endif;

				endforeach;
				//exit;
			}

			if ($this->Answer->saveAll($this->request->data['Answer'])) {
				$this->Flash->success(__('Acción realizada de manera correcta.'));

				return $this->redirect(array('controller' => 'commitments', 'action' => 'index_sectoral_evaluation', $period));
			} else {
				$this->Flash->error(__('The answer could not be saved. Please, try again.'));
			}
		}

		$commitment = $this->Answer->Commitment->find('first', array('conditions' => array('Commitment.id' => $commitmentId)));
		$periods = $this->Period->find('first', array('conditions' => array('active' => 1))); //debug($periods);

		$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => '1baa19e8-420c-4da0-9814-8fcf0f781682'), 'order' => array('Question.order' => 'ASC')));

		$attach = $this->Attachment->find('all', array('conditions' => array('Attachment.name >' => '', 'ministry_id' => $ministryId, 'attachment_type_id' => 'c08fc49e-d050-4c56-b40d-a3d826a89a23', 'commitment_id' => $commitmentId), 'order' => array('Attachment.created' => 'DESC')));

		$this->set(compact('questions', 'type', 'ministryId', 'period', 'attach', 'commitmentId', 'commitment', 'periods'));
	}

	/**
	 * add_memorandum
	 *
	 * @return void
	 */
	public function add_memorandum($period = null, $ministryId = null)
	{

		$this->loadModel('Attachment');
		$this->loadModel('Ministry');

		if ($this->request->is('post')) { //debug($this->request->data); exit;

			if ($this->request->data['Data']['file']['name'] <> '') {
				if ($this->Attachment->save($this->request->data['Data']['file'])) {
					mkdir('../webroot/files/' . $this->Attachment->getInsertID(), 0777, true);
					if (move_uploaded_file($this->request->data['Data']['file']['tmp_name'], '../webroot/files/' . $this->Attachment->getInsertID() . '/' . $this->request->data['Data']['file']['name'])) {
					} else {
						rmdir($this->Attachment->getInsertID());
					}
				}
			}

			if ($this->Answer->saveAll($this->request->data['Answer'])) {
				$this->Flash->success(__('Acción realizada de manera correcta.'));

				return $this->redirect(array('controller' => 'commitments', 'action' => 'index_sectorialist_evaluation', $period, $ministryId));
			} else {
				$this->Flash->error(__('The answer could not be saved. Please, try again.'));
			}
		}

		$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => '825b797d-598d-42d7-be39-7e8e94f3f966'), 'order' => array('Question.order' => 'ASC')));
		$ministryName = $this->Ministry->field('name', array('id' => $ministryId));
		$attach = $this->Attachment->find('first', array('conditions' => array('ministry_id' => $ministryId, 'attachment_type_id' => 'fcd29638-8960-4134-8e0f-2e8c58cc2f29'), 'order' => array('Attachment.created' => 'DESC')));

		$this->set(compact('questions', 'type', 'ministryId', 'period', 'attach', 'commitmentId', 'ministryName'));
	}

	/**
	 * view_final_report
	 *
	 * @return void
	 */
	public function view_final_report($commitmentId = null, $period = null, $ministryId = null, $type = null)
	{

		$this->loadModel('Attachment');
		$this->loadModel('Period');

		$commitment = $this->Answer->Commitment->find('first', array('conditions' => array('Commitment.id' => $commitmentId)));
		$periods = $this->Period->find('first', array('conditions' => array('active' => 1))); //debug($periods);

		$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => '1baa19e8-420c-4da0-9814-8fcf0f781682'), 'order' => array('Question.order' => 'ASC')));

		$attach = $this->Attachment->find('first', array('conditions' => array('ministry_id' => $ministryId, 'attachment_type_id' => 'c08fc49e-d050-4c56-b40d-a3d826a89a23', 'commitment_id' => $commitmentId), 'order' => array('Attachment.created' => 'DESC')));

		$this->set(compact('questions', 'type', 'ministryId', 'period', 'attach', 'commitmentId', 'commitment', 'periods'));
	}

	/**
	 * pdf_final
	 *
	 * @return void
	 */
	public function pdf_final($period = null, $ministryId = null)
	{

		$this->loadModel('Attachment');
		$this->loadModel('Period');
		$this->loadModel('Commitment');

		$transversalCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 1), 'order' => array('order' => 'ASC')));

		$sectoralCommitments = $this->Commitment->find('all', array('conditions' => array('Category.all' => 0, 'Commitment.ministry_id' => $ministryId), 'order' => array('order' => 'ASC')));

		//$commitment = $this->Answer->Commitment->find('first', array('conditions' => array('Commitment.id' => $commitmentId)));
		$periods = $this->Period->find('first', array('conditions' => array('active' => 1))); //debug($periods);

		$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => '1baa19e8-420c-4da0-9814-8fcf0f781682'), 'order' => array('Question.order' => 'ASC')));

		//$attach = $this->Attachment->find('first', array('conditions' => array('ministry_id' => $ministryId,'attachment_type_id' => 'c08fc49e-d050-4c56-b40d-a3d826a89a23', 'commitment_id' => $commitmentId),'order' => array('Attachment.created' => 'DESC')));

		$this->pdfConfig = array(
			'download' => false,
			'filename' => 'Reportes_Finales_Compromisos_Ministeriales_Género.pdf',
		);

		$this->set(compact('questions', 'type', 'ministryId', 'period', 'commitmentId', 'periods', 'transversalCommitments', 'sectoralCommitments'));
	}

	/**
	 * view_memorandum
	 *
	 * @return void
	 */
	public function view_memorandum($period = null, $ministryId = null)
	{

		$this->loadModel('Attachment');

		$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => '825b797d-598d-42d7-be39-7e8e94f3f966'), 'order' => array('Question.order' => 'ASC')));

		$attach = $this->Attachment->find('first', array('conditions' => array('ministry_id' => $ministryId, 'attachment_type_id' => 'fcd29638-8960-4134-8e0f-2e8c58cc2f29'), 'order' => array('Attachment.created' => 'DESC')));

		$this->set(compact('questions', 'type', 'ministryId', 'period', 'attach', 'commitmentId'));
	}

	/**
	 * pdf_memorandum
	 *
	 * @return void
	 */
	public function pdf_memorandum($period = null, $ministryId = null)
	{

		$this->loadModel('Attachment');

		$questions = $this->Answer->Question->find('all', array('conditions' => array('form_type_id' => '825b797d-598d-42d7-be39-7e8e94f3f966'), 'order' => array('Question.order' => 'ASC')));

		$attach = $this->Attachment->find('first', array('conditions' => array('ministry_id' => $ministryId, 'attachment_type_id' => 'fcd29638-8960-4134-8e0f-2e8c58cc2f29'), 'order' => array('Attachment.created' => 'DESC')));

		$this->pdfConfig = array(
			'download' => false,
			'filename' => 'Minuta.pdf',
		);

		$this->set(compact('questions', 'type', 'ministryId', 'period', 'attach', 'commitmentId'));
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
		$this->Auth->allow('report_view', 'report_sectoral_admin'); // We can remove this line after we're finished
	}
}
