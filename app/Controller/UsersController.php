<?php
App::uses('AppController', 'Controller');
/**
 * Users Controller
 *
 * @property User $User
 * @property PaginatorComponent $Paginator
 */
class UsersController extends AppController
{

	/**
	 * Components
	 *
	 * @var array
	 */
	public $components = array('Paginator', 'Captcha.Captcha' => array('field' => 'security_code'));

	/**
	 * index method
	 *
	 * @return void
	 */
	public function index()
	{
		$this->User->recursive = 0;
		$this->set('users', $this->Paginator->paginate());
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
		if (!$this->User->exists($id)) {
			throw new NotFoundException(__('Invalid user'));
		}
		$options = array('conditions' => array('User.' . $this->User->primaryKey => $id));
		$this->set('user', $this->User->find('first', $options));
	}

	/**
	 * add method
	 *
	 * @return void
	 */
	public function add()
	{

		if ($this->request->is('post')) { //debug($this->request->data); exit;

			$userExist = $this->User->field('id', array('username' => $this->request->data['User']['username']));

			if ($userExist):
				$this->Flash->error(__('El/La usuario/a ingresado/a ya existe. Por favor, inténte con otro nombre de usuario/a.'));
			else:
				$this->User->create();
				if ($this->User->save($this->request->data)) {
					$this->Flash->success(__('The user has been saved.'));
					return $this->redirect(array('action' => 'index'));
				} else {
					$this->Flash->error(__('The user could not be saved. Please, try again.'));
				}
			endif;
		}
		$peopleAll = $this->User->Person->find('all', array('order' => array('Person.name' => 'ASC')));
		$people = Hash::combine($peopleAll, '{n}.Person.id', array('%s %s', '{n}.Person.name', '{n}.Person.lastname'));
		$groups = $this->User->Group->find('list');
		$this->set(compact('people', 'groups'));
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
		if (!$this->User->exists($id)) {
			throw new NotFoundException(__('Invalid user'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->User->save($this->request->data)) {
				$this->Flash->success(__('The user has been saved.'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Flash->error(__('The user could not be saved. Please, try again.'));
			}
		} else {
			$options = array('conditions' => array('User.' . $this->User->primaryKey => $id));
			$this->request->data = $this->User->find('first', $options);
		}
		$peopleAll = $this->User->Person->find('all', array('order' => array('Person.name' => 'ASC')));
		$people = Hash::combine($peopleAll, '{n}.Person.id', array('%s %s', '{n}.Person.name', '{n}.Person.lastname'));
		$groups = $this->User->Group->find('list');
		$this->set(compact('people', 'groups'));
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
		if (!$this->User->exists($id)) {
			throw new NotFoundException(__('Invalid user'));
		}
		$this->request->allowMethod('post', 'delete');
		if ($this->User->delete($id)) {
			$this->Flash->success(__('The user has been deleted.'));
		} else {
			$this->Flash->error(__('The user could not be deleted. Please, try again.'));
		}
		return $this->redirect(array('action' => 'index'));
	}

	/**
	 * login method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function login()
	{

		$this->theme = 'CakeAdminLTE';

		if ($this->request->is('post')) {
			$captchaCode = $this->Captcha->getCode('Signup.security_code');
			$captchaInsert = strtolower($this->request->data['Signup']['security_code']);

			if (($this->Auth->login()) and ($captchaCode === $captchaInsert)) {

				$first = $this->Session->read('Auth.User.first');

				if ($first == 1):
					$this->redirect(array('action' => 'change_pass'));
				else:
					return $this->redirect(array('action' => 'dashboard'));
				endif;
			} else {
				$this->Session->setFlash(__('Your username or password was incorrect.'), 'flash/error');
				$this->Session->destroy();
				$this->redirect(array('action' => 'logout'));

			}
		}
	}


	/**
	 * captcha method
	 *
	 * @return void
	 */
	public function captcha()
	{

		$this->autoRender = false;
		$this->layout = 'ajax';

		if (!isset($this->Captcha)) { //if you didn't load in the header
			$this->Captcha = $this->Components->load('Captcha.Captcha'); //load it
		}

		$this->Captcha->create();
	}

	/**
	 * logout method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function logout()
	{


		$this->Session->setFlash('Good-Bye');

		$this->Session->destroy();

		$this->redirect($this->Auth->logout());

	}

	/**
	 * dashboard method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function dashboard()
	{

		$this->theme = 'CakeAdminLTE';

		$this->loadModel('Level');
		$this->loadModel('Period');

		$dateReportOne = $this->Level->find('first', array('conditions' => array('Level.id' => '7556e1bd-6b4f-44d9-8550-cce84504906b')));
		$dateReportSecond = $this->Level->find('first', array('conditions' => array('Level.id' => '492ec805-2249-4e1e-9550-f41f43210aab')));
		$dateReportThird = $this->Level->find('first', array('conditions' => array('Level.id' => 'fbaf211e-60f3-4fef-b46d-d63fa8ac871a')));
		$dateFinal = $this->Period->find('first', array('conditions' => array('active' => 1)));
		$dateFinalReport = $this->Level->find('first', array('conditions' => array('Level.id' => '0e5c165c-b83a-4bab-9314-1770046fddb1')));
		$dateFormulation = $this->Level->find('first', array('conditions' => array('Level.id' => 'c4346dab-49cf-46bd-bcdf-c61e0b9412fe')));
		$firstReportPeriod = $this->Level->field('reporting_period', array('id' => '7556e1bd-6b4f-44d9-8550-cce84504906b')); //debug($reportPeriod);
		$secondReportPeriod = $this->Level->field('reporting_period', array('id' => '492ec805-2249-4e1e-9550-f41f43210aab')); //debug($reportPeriod);
		$thirdReportPeriod = $this->Level->field('reporting_period', array('id' => 'fbaf211e-60f3-4fef-b46d-d63fa8ac871a')); //debug($reportPeriod);


		/*$periods = $this->Period->find('list', array(
			'fields' => array('period_var', 'period_var'),
			'conditions' => array('period_var' => array('2024', '2025')),
			'order' => array('period_var' => 'DESC')
		));*/


		//$this->set(compact('dateReportOne', 'dateReportSecond', 'dateReportThird', 'dateFinal', 'dateFinalReport', 'dateFormulation', 'firstReportPeriod', 'secondReportPeriod', 'thirdReportPeriod', 'periods'));
		$this->set(compact('dateReportOne', 'dateReportSecond', 'dateReportThird', 'dateFinal', 'dateFinalReport', 'dateFormulation', 'firstReportPeriod', 'secondReportPeriod', 'thirdReportPeriod'));
	}

	/**
	 * home method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function home()
	{

		$this->theme = 'CakeAdminLTE';

	}

	/**
	 * change_pass method
	 *
	 * @throws NotFoundException
	 * @throws MethodNotAllowedException
	 * @param string $id
	 * @return void
	 */

	public function change_pass()
	{

		if ($this->request->is('post')) { //debug($this->request->data); exit;

			$this->User->id = $this->request->data['User']['id'];
			$this->User->save($this->request->data['User']);

			$this->Session->setFlash(__('Contraseña actualziada de manera correcta.'), 'flash/success');
			$this->Session->destroy();
			$this->redirect($this->Auth->logout());
		}

		$id = $this->Session->read('Auth.User.Person.organization_id');
		$userId = $this->Session->read('Auth.User.id');

		$this->set(compact('userId'));
	}

	/*public function set_period()
	{
		if ($this->request->is('post')) {
			$this->Session->write('Auth.User.period', $this->request->data['PeriodoActivo']['period']);
		}
		return $this->redirect($this->referer());
	}*/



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
		$this->Auth->allow('initDB', 'logout', 'home', 'captcha', 'change_period'); // We can remove this line after we're finished
	}

	/**
	 * initDB method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */

	public function initDB()
	{
		$group = $this->User->Group;

		// Allow admin to everything
		$group->id = 1;
		$this->Acl->allow($group, 'controllers');

		// allow asesora to posts and widgets
		$group->id = 2;
		$this->Acl->allow($group, 'controllers');

		// allow generico to posts and widgets
		$group->id = 3;
		$this->Acl->allow($group, 'controllers');

		// allow sectorialista to posts and widgets
		$group->id = 4;
		$this->Acl->allow($group, 'controllers');

		// allow Jefatura DPI to posts and widgets
		$group->id = 5;
		$this->Acl->allow($group, 'controllers');

		// allow Ministra to posts and widgets
		$group->id = 6;
		$this->Acl->allow($group, 'controllers');

		// allow Ministra to posts and widgets
		$group->id = 6;
		$this->Acl->allow($group, 'controllers');

		// allow Ministra/o Sector to posts and widgets
		$group->id = 7;
		$this->Acl->allow($group, 'controllers');

		// allow MSectorialista Administradora to posts and widgets
		$group->id = 8;
		$this->Acl->allow($group, 'controllers');

		// allow MSectorialista Administradora to posts and widgets
		$group->id = 9;
		$this->Acl->allow($group, 'controllers');

		// we add an exit to avoid an ugly "missing views" error message
		echo "all done";
		exit;
	}

}
