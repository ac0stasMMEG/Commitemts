<?php
App::uses('AppController', 'Controller');
/**
 * Attachments Controller
 *
 * @property Attachment $Attachment
 * @property PaginatorComponent $Paginator
 * @property SessionComponent $Session
 * @property FlashComponent $Flash
 */
class AttachmentsController extends AppController
{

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
	public function index()
	{
		$this->Attachment->recursive = 0;
		$this->set('attachments', $this->Paginator->paginate());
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
		if (!$this->Attachment->exists($id)) {
			throw new NotFoundException(__('Invalid attachment'));
		}
		$options = array('conditions' => array('Attachment.' . $this->Attachment->primaryKey => $id));
		$this->set('attachment', $this->Attachment->find('first', $options));
	}

	/**
	 * add method
	 *
	 * @return void
	 */
	public function add()
	{
		if ($this->request->is('post')) {
			$this->Attachment->create();
			if ($this->Attachment->save($this->request->data)) {
				$this->Flash->success(__('The attachment has been saved.'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Flash->error(__('The attachment could not be saved. Please, try again.'));
			}
		}
		$attachmentTypes = $this->Attachment->AttachmentType->find('list');
		$ministries = $this->Attachment->Ministry->find('list');
		$this->set(compact('attachmentTypes', 'ministries'));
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
		if (!$this->Attachment->exists($id)) {
			throw new NotFoundException(__('Invalid attachment'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->Attachment->save($this->request->data)) {
				$this->Flash->success(__('The attachment has been saved.'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Flash->error(__('The attachment could not be saved. Please, try again.'));
			}
		} else {
			$options = array('conditions' => array('Attachment.' . $this->Attachment->primaryKey => $id));
			$this->request->data = $this->Attachment->find('first', $options);
		}
		$attachmentTypes = $this->Attachment->AttachmentType->find('list');
		$ministries = $this->Attachment->Ministry->find('list');
		$this->set(compact('attachmentTypes', 'ministries'));
	}

	/**
	 * delete method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	/*public function delete($id = null)
							   {
								   if (!$this->Attachment->exists($id)) {
									   throw new NotFoundException(__('Invalid attachment'));
								   }
								   $this->request->allowMethod('post', 'delete');
								   if ($this->Attachment->delete($id)) {
									   $this->Flash->success(__('The attachment has been deleted.'));
								   } else {
									   $this->Flash->error(__('The attachment could not be deleted. Please, try again.'));
								   }
								   return $this->redirect(array('action' => 'index'));
							   }*/
	public function delete($id = null)
	{
		if (!$this->Attachment->exists($id)) {
			throw new NotFoundException(__('Invalid attachment'));
		}

		$this->request->allowMethod('post', 'delete');

		if ($this->Attachment->delete($id)) {
			$this->Flash->success(__('Se ha eliminado el archivo adjunto'));
		} else {
			$this->Flash->error(__('The attachment could not be deleted. Please, try again.'));
		}

		// 🔹 Detectar si la solicitud viene de una vista específica
		$refererUrl = $this->referer();

		if (strpos($refererUrl, 'regional_repository') !== false) {
			return $this->redirect($refererUrl); // 🔹 Redirige a la misma vista si es "regional_repository"
		}

		return $this->redirect(array('action' => 'index')); // 🔹 Redirige a index en otros casos
	}



	/**
	 * repository method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function repository($attachmentTypeID = null)
	{
		$this->loadModel('Ministry');

		if (!$attachmentTypeID) {
			throw new NotFoundException(__('Tipo de documento no especificado.'));
		}

		// 🔹 Obtener listado de regiones (ministries donde regional = 1)
		$regions = $this->Ministry->find('list', array(
			'conditions' => array('Ministry.regional' => 1),
			'order' => array('Ministry.name' => 'ASC')
		));

		$selectedRegion = null;
		$documents = array(); // 🔹 Inicialmente vacío
		$period = date('Y'); // 🔹 Por defecto, el año actual

		if ($this->request->is('post')) {
			$selectedRegion = $this->request->data['Data']['region_id']; // Región seleccionada

			// 🔹 Solo buscar documentos si se ha seleccionado una región
			if (!empty($selectedRegion)) {
				$documents = $this->Attachment->find('all', array(
					'conditions' => array(
						'Attachment.attachment_type_id' => $attachmentTypeID,
						'Attachment.ministry_id' => $selectedRegion
					),
					'order' => array('Attachment.created' => 'DESC')
				));

				// 🔹 Obtener el período del primer documento disponible
				if (!empty($documents)) {
					$period = $documents[0]['Attachment']['reporting_period'];
				}
			}
		}

		// Enviar los datos a la vista
		$this->set(compact('attachmentTypeID', 'documents', 'regions', 'selectedRegion', 'period'));
	}



	/**
	 * regionanl_repository method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */

	/*public function regional_repository($attachmentTypeID = null)
	{
		$this->loadModel('Ministry'); // Cargar el modelo Ministry

		if (!$attachmentTypeID) {
			throw new NotFoundException(__('Tipo de documento no especificado.'));
		}

		if ($this->request->is('post')) {
			$this->Attachment->create();

			$fileData = $this->request->data['Data']['file'];

			// Reorganizar los datos del archivo en 'Attachment'
			$this->request->data['Attachment'] = array(
				'description' => isset($fileData['description']) ? $fileData['description'] : '',
				'name' => $fileData['name'],
				'type' => $fileData['type'],
				'size' => $fileData['size'],
				'ministry_id' => $this->Session->read('Auth.User.Person.ministry_id'),
				'attachment_type_id' => $attachmentTypeID,
				'reporting_period' => isset($fileData['reporting_period']) ? $fileData['reporting_period'] : date('Y')
			);


			if ($this->Attachment->save($this->request->data)) {
				$attachmentId = $this->Attachment->getInsertID();
				$uploadDir = WWW_ROOT . 'files' . DS . $attachmentId;
				error_log("🛠 Intentando crear directorio: " . $uploadDir);

				if (!is_dir($uploadDir)) {
					if (!mkdir($uploadDir, 0777, true)) {
						$this->Flash->error(__('No se pudo crear la carpeta para el archivo.'));
						return;
					}
				}

				if (
					move_uploaded_file(
						$fileData['tmp_name'],
						$uploadDir . DS . $fileData['name']
					)
				) {
					$this->Flash->success(__('El archivo ha sido guardado.'));
					return $this->redirect($this->here);
				} else {
					if (is_dir($uploadDir) && count(scandir($uploadDir)) == 2) {
						rmdir($uploadDir);
					}
					$this->Flash->error(__('Error al subir el archivo.'));
				}
			} else {
				$this->Flash->error(__('No se pudo guardar el archivo. Inténtalo de nuevo.'));
			}
		}


		// Obtener listado de regiones (ministries donde regional = 1)
		$regions = $this->Ministry->find('list', array(
			'conditions' => array('Ministry.regional' => 1),
			'order' => array('Ministry.name' => 'ASC')
		));

		$selectedRegion = $this->Session->read('Auth.User.Person.ministry_id');
		$period = date('Y'); // Año actual por defecto

		// Obtener el nombre de la región seleccionada
		$regionName = null;
		if (!empty($selectedRegion)) {
			$region = $this->Ministry->findById($selectedRegion);
			$regionName = !empty($region) ? $region['Ministry']['name'] : null;
		}

		// 🔹 Obtener SOLO los archivos con el `attachmentTypeID` y la región seleccionada
		$conditions = array(
			'Attachment.attachment_type_id' => $attachmentTypeID
		);

		if (!empty($selectedRegion)) {
			$conditions['Attachment.ministry_id'] = $selectedRegion;
		}

		$documents = $this->Attachment->find('all', array(
			'conditions' => $conditions,
			'order' => array('Attachment.created' => 'DESC')
		));

		// Enviar a la vista el tipo de documento actual y la información de la región
		$this->set(compact('attachmentTypeID', 'documents', 'regions', 'selectedRegion', 'regionName', 'period'));
	}*/

	public function regional_repository($attachmentTypeID = null)
	{
		$this->loadModel('Ministry'); // Cargar el modelo Ministry

		if (!$attachmentTypeID) {
			throw new NotFoundException(__('Tipo de documento no especificado.'));
		}

		if ($this->request->is('post')) {
			$this->Attachment->create();

			$ministryId = $this->Session->read('Auth.User.Person.ministry_id');
			//debug($ministryId);exit;
			$reportingPeriod = !empty($this->request->data['Data']['file']['reporting_period'])
				? $this->request->data['Data']['file']['reporting_period']
				: date('Y');

			$this->request->data['Attachment'] = array(
				'description' => $this->request->data['Data']['file']['description'],
				'name' => $this->request->data['Data']['file']['name'],
				'type' => $this->request->data['Data']['file']['type'],
				'size' => $this->request->data['Data']['file']['size'],
				'ministry_id' => $ministryId,
				'attachment_type_id' => $attachmentTypeID,
				'reporting_period' => $reportingPeriod,
			);//debug($this->request->data['Attachment']);exit;

			if ($this->Attachment->save($this->request->data)) {
				$attachmentId = $this->Attachment->getInsertID();
				mkdir('../webroot/files_regional/' . $attachmentId, 0777, true);
				if (
					move_uploaded_file(
						$this->request->data['Data']['file']['tmp_name'],
						'../webroot/files_regional/' . $attachmentId . '/' . $this->request->data['Data']['file']['name']
					)
				) {
					$this->Flash->success(__('El archivo ha sido guardado.'));
					return $this->redirect($this->here);
				} else {
					//rmdir('../webroot/files_regional/' . $attachmentId);
					if (is_dir('../webroot/files_regional/' . $attachmentId) && count(scandir('../webroot/files_regional/' . $attachmentId)) == 2) {
						rmdir('../webroot/files_regional/' . $attachmentId);
					}
					
					$this->Flash->error(__('Error al subir el archivo.'));
				}
			} else {
				$this->Flash->error(__('No se pudo guardar el archivo. Inténtalo de nuevo.'));
			}
			
		}

		// Obtener listado de regiones (ministries donde regional = 1)
		$regions = $this->Ministry->find('list', array(
			'conditions' => array('Ministry.regional' => 1),
			'order' => array('Ministry.name' => 'ASC')
		));

		$selectedRegion = $this->Session->read('Auth.User.Person.ministry_id');
		$period = date('Y'); // Año actual por defecto

		// Obtener el nombre de la región seleccionada
		$regionName = null;
		if (!empty($selectedRegion)) {
			$region = $this->Ministry->findById($selectedRegion);
			$regionName = !empty($region) ? $region['Ministry']['name'] : null;
		}

		// 🔹 Obtener SOLO los archivos con el attachmentTypeID y la región seleccionada
		$conditions = array(
			'Attachment.attachment_type_id' => $attachmentTypeID
		);

		if (!empty($selectedRegion)) {
			$conditions['Attachment.ministry_id'] = $selectedRegion;
		}

		$documents = $this->Attachment->find('all', array(
			'conditions' => $conditions,
			'order' => array('Attachment.created' => 'DESC')
		));

		// Enviar a la vista el tipo de documento actual y la información de la región
		$this->set(compact('attachmentTypeID', 'documents', 'regions', 'selectedRegion', 'regionName', 'period'));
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
		$this->Auth->allow('repository', 'regional_repository'); // We can remove this line after we're finished
	}
}
