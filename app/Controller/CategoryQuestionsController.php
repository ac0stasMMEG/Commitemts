<?php
App::uses('AppController', 'Controller');
/**
 * CategoryQuestions Controller
 *
 * @property CategoryQuestion $CategoryQuestion
 * @property PaginatorComponent $Paginator
 * @property SessionComponent $Session
 * @property FlashComponent $Flash
 */
class CategoryQuestionsController extends AppController {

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
		$this->CategoryQuestion->recursive = 0;
		$this->set('categoryQuestions', $this->Paginator->paginate());
	}

/**
 * view method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function view($id = null) {
		if (!$this->CategoryQuestion->exists($id)) {
			throw new NotFoundException(__('Invalid category question'));
		}
		$options = array('conditions' => array('CategoryQuestion.' . $this->CategoryQuestion->primaryKey => $id));
		$this->set('categoryQuestion', $this->CategoryQuestion->find('first', $options));
	}

/**
 * add method
 *
 * @return void
 */
	public function add() {
		if ($this->request->is('post')) { //debug($this->request->data); //exit;

			$categoryId = $this->request->data['Category']['category_id'];
			$data = $this->request->data['Question']['question_id'];

			foreach($data as $num => $questionId):
				$this->request->data['CategoryQuestion'][$num]['category_id'] = $categoryId;
				$this->request->data['CategoryQuestion'][$num]['question_id'] = $questionId;
			endforeach; //debug($this->request->data); exit;

			if ($this->CategoryQuestion->saveAll($this->request->data['CategoryQuestion'])) {
				$this->Flash->success(__('The category question has been saved.'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Flash->error(__('The category question could not be saved. Please, try again.'));
			}
		}
		$results = $this->CategoryQuestion->Category->find('all', array('conditions' => array('Category.id <>' => 'd78b94ff-4c85-41b0-8422-ad3d964fbfd4'))); //debug($categories); //exit;
		$categories = Hash::combine($results, '{n}.Category.id', '{n}.Category.name','{n}.ParentCategory.name'); //debug($result); exit;
		$results = $this->CategoryQuestion->Question->find('all', array('order' => array('order' => 'ASC')));
		$questions = Hash::combine($results, '{n}.Question.id', '{n}.Question.name','{n}.FormType.name'); //debug($results); exit;
		
		$this->set(compact('categories', 'questions'));
	}

/**
 * edit method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function edit($id = null) {
		if (!$this->CategoryQuestion->exists($id)) {
			throw new NotFoundException(__('Invalid category question'));
		}
		if ($this->request->is(array('post', 'put'))) { //debug($this->request->data); exit;
			if ($this->CategoryQuestion->save($this->request->data)) {
				$this->Flash->success(__('The category question has been saved.'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Flash->error(__('The category question could not be saved. Please, try again.'));
			}
		} else {
			$options = array('conditions' => array('CategoryQuestion.' . $this->CategoryQuestion->primaryKey => $id));
			$this->request->data = $this->CategoryQuestion->find('first', $options);
		}
		$results = $this->CategoryQuestion->Category->find('all'); //debug($categories); //exit;
		$categories = Hash::combine($results, '{n}.Category.id', '{n}.Category.name','{n}.ParentCategory.name'); //debug($result); exit;
		$results = $this->CategoryQuestion->Question->find('all', array('order' => array('order' => 'ASC')));
		$questions = Hash::combine($results, '{n}.Question.id', '{n}.Question.name','{n}.FormType.name'); //debug($results); exit;
		$this->set(compact('categories', 'questions'));
	}

/**
 * delete method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function delete($id = null) {
		if (!$this->CategoryQuestion->exists($id)) {
			throw new NotFoundException(__('Invalid category question'));
		}
		$this->request->allowMethod('post', 'delete');
		if ($this->CategoryQuestion->delete($id)) {
			$this->Flash->success(__('The category question has been deleted.'));
		} else {
			$this->Flash->error(__('The category question could not be deleted. Please, try again.'));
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
	public function select($id = null) {

		$name = $this->CategoryQuestion->Category->field('name', array('id' => $id)); //debug($name); exit;
		$results = $this->CategoryQuestion->Question->find('all', array('conditions' => array('FormType.name LIKE' => '%'.$name.'%'), 'order' => array('order' => 'ASC'))); //debug($results); exit;
		
		$questions = Hash::combine($results, '{n}.Question.id', '{n}.Question.name'); //debug($questions); exit;

		$this->set(compact('questions'));

		$this->render('/Elements/select', 'ajax');
	}
}
