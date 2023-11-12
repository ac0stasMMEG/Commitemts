<?php
App::uses('Commitment', 'Model');

/**
 * Commitment Test Case
 */
class CommitmentTest extends CakeTestCase {

/**
 * Fixtures
 *
 * @var array
 */
	public $fixtures = array(
		'app.commitment',
		'app.category',
		'app.answer',
		'app.person',
		'app.ministry',
		'app.user',
		'app.group',
		'app.question'
	);

/**
 * setUp method
 *
 * @return void
 */
	public function setUp() {
		parent::setUp();
		$this->Commitment = ClassRegistry::init('Commitment');
	}

/**
 * tearDown method
 *
 * @return void
 */
	public function tearDown() {
		unset($this->Commitment);

		parent::tearDown();
	}

}
