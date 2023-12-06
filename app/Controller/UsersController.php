<?php
App::uses('AppController', 'Controller');
/**
 * Users Controller
 *
 * @property User $User
 * @property PaginatorComponent $Paginator
 */
class UsersController extends AppController {

/**
 * Components
 *
 * @var array
 */
public $components = array('Paginator', 'Captcha.Captcha'=>array('field'=>'security_code'));

/**
 * index method
 *
 * @return void
 */
	public function index() {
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
	public function view($id = null) {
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
	public function add() {
		if ($this->request->is('post')) {
			$this->User->create();
			if ($this->User->save($this->request->data)) {
				$this->Flash->success(__('The user has been saved.'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Flash->error(__('The user could not be saved. Please, try again.'));
			}
		}
		$people = $this->User->Person->find('list');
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
	public function edit($id = null) {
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
		$people = $this->User->Person->find('list');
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
	public function delete($id = null) {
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
	public function login() {
		if ($this->request->is('post')) {
			$captchaCode = $this->Captcha->getCode('Signup.security_code');
            $captchaInsert = strtolower($this->request->data['Signup']['security_code']); 
            
            if (($this->Auth->login()) AND ($captchaCode === $captchaInsert)) {
				$this->Session->setFlash(__('Welcome.'));
				return $this->redirect(array('action' => 'home'));
			}else{
				$this->Session->setFlash(__('Your username or password was incorrect.'), 'flash/error');
				$this->redirect(array('action' => 'logout'));
			}
		}
	}


	/**
 * captcha method
 *
 * @return void
 */    
public function captcha()	{

	$this->autoRender = false;
	$this->layout='ajax';

	if(!isset($this->Captcha))	{ //if you didn't load in the header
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
	public function logout() {
		$this->Session->setFlash('Good-Bye');
		$this->redirect($this->Auth->logout());
	}

/**
 * dashboard method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function dashboard() {
		
	}

/**
 * home method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function home() {

		$this->layout = 'home';
			
	}

/**
 * beforeFilter method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function beforeFilter() {
		parent::beforeFilter();
		$this->Auth->allow('initDB', 'logout', 'home', 'captcha'); // We can remove this line after we're finished
	}

/**
 * initDB method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */

	public function initDB() {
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

		// we add an exit to avoid an ugly "missing views" error message
		echo "all done";
		exit;
	}

}
