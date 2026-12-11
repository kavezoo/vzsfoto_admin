<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * CategoriesFixture
 */
class CategoriesFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'name' => 'Lorem ipsum dolor sit amet',
                'visible' => 1,
                'pos' => 1,
                'gallery_count' => 1,
                'photo_count' => 1,
                'created' => '2026-12-11 12:31:20',
                'modified' => '2026-12-11 12:31:20',
            ],
        ];
        parent::init();
    }
}
