<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Photo Entity
 *
 * @property string $id
 * @property int $category_id
 * @property int $city_id
 * @property string $name
 * @property string|null $description
 * @property string $slug
 * @property string $filename
 * @property string|null $location
 * @property string|null $camera
 * @property string|null $lens
 * @property string|null $exposure
 * @property string|null $aperture
 * @property string|null $iso
 * @property string|null $focal
 * @property \Cake\I18n\Date|null $shot_date
 * @property \Cake\I18n\Time|null $shot_time
 * @property string|null $dimensions
 * @property int|null $gallery_count
 * @property bool $visible
 * @property int $pos
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \App\Model\Entity\Category $category
 * @property \App\Model\Entity\City $city
 * @property \App\Model\Entity\Gallery[] $galleries
 * @property \App\Model\Entity\Label[] $labels
 */
class Photo extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'category_id' => true,
        'city_id' => true,
        'name' => true,
        'description' => true,
        'slug' => true,
        'filename' => true,
        'location' => true,
        'camera' => true,
        'lens' => true,
        'exposure' => true,
        'aperture' => true,
        'iso' => true,
        'focal' => true,
        'shot_date' => true,
        'shot_time' => true,
        'dimensions' => true,
        'gallery_count' => true,
        'visible' => true,
        'pos' => true,
        'created' => true,
        'modified' => true,
        'category' => true,
        'city' => true,
        'galleries' => true,
        'labels' => true,
    ];
}
