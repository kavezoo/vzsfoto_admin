<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * GalleriesPhotosFixture
 */
class GalleriesPhotosFixture extends TestFixture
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
                'gallery_id' => 1,
                'photo_id' => 'Lorem ipsum dolor sit amet',
                'visible' => 1,
                'pos' => 1,
                'created' => '2026-12-11 12:31:21',
                'modified' => '2026-12-11 12:31:21',
            ],
        ];
        parent::init();
    }
}
