<?php
App::uses('FormType', 'Model');

/**
 * FormType Test Case
 */
class FormTypeTest extends CakeTestCase {

/**
 * Fixtures
 *
 * @var array
 */
	public $fixtures = array(
		'app.form_type',
		'app.question'
	);

/**
 * setUp method
 *
 * @return void
 */
	public function setUp() {
		parent::setUp();
		$this->FormType = ClassRegistry::init('FormType');
	}

/**
 * tearDown method
 *
 * @return void
 */
	public function tearDown() {
		unset($this->FormType);

		parent::tearDown();
	}

}
