<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\PhotosLabelsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\PhotosLabelsTable Test Case
 */
class PhotosLabelsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\PhotosLabelsTable
     */
    protected $PhotosLabels;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.PhotosLabels',
        'app.Photos',
        'app.Labels',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('PhotosLabels') ? [] : ['className' => PhotosLabelsTable::class];
        $this->PhotosLabels = $this->getTableLocator()->get('PhotosLabels', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->PhotosLabels);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\PhotosLabelsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\PhotosLabelsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
