<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * PhotosFixture
 */
class PhotosFixture extends TestFixture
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
                'id' => '2af79cb2-1f70-4237-8f39-2ff4a78b6e2d',
                'category_id' => 1,
                'city_id' => 1,
                'name' => 'Lorem ipsum dolor sit amet',
                'description' => 'Lorem ipsum dolor sit amet, aliquet feugiat. Convallis morbi fringilla gravida, phasellus feugiat dapibus velit nunc, pulvinar eget sollicitudin venenatis cum nullam, vivamus ut a sed, mollitia lectus. Nulla vestibulum massa neque ut et, id hendrerit sit, feugiat in taciti enim proin nibh, tempor dignissim, rhoncus duis vestibulum nunc mattis convallis.',
                'slug' => 'Lorem ipsum dolor sit amet',
                'filename' => 'Lorem ipsum dolor sit amet',
                'location' => 'Lorem ipsum dolor sit amet',
                'camera' => 'Lorem ipsum dolor sit amet',
                'lens' => 'Lorem ipsum dolor sit amet',
                'exposure' => 'Lorem ipsum dolor sit amet',
                'aperture' => 'Lorem ipsum dolor sit amet',
                'iso' => 'Lorem ipsum dolor sit amet',
                'focal' => 'Lorem ipsum dolor sit amet',
                'shot_date' => '2026-12-11',
                'shot_time' => '12:31:21',
                'dimensions' => 'Lorem ipsum dolor sit amet',
                'gallery_count' => 1,
                'visible' => 1,
                'pos' => 1,
                'created' => '2026-12-11 12:31:21',
                'modified' => '2026-12-11 12:31:21',
            ],
        ];
        parent::init();
    }
}
