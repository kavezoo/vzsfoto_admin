<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Gallery Entity
 *
 * @property int $id
 * @property int $category_id
 * @property int $city_id
 * @property string $name
 * @property string $slug
 * @property string $subtitle
 * @property bool $visible
 * @property int $pos
 * @property int|null $photo_count
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \App\Model\Entity\Category $category
 * @property \App\Model\Entity\City $city
 * @property \App\Model\Entity\Photo[] $photos
 */
class Gallery extends Entity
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
        'slug' => true,
        'subtitle' => true,
        'visible' => true,
        'pos' => true,
        'photo_count' => true,
        'created' => true,
        'modified' => true,
        'category' => true,
        'city' => true,
        'photos' => true,
    ];
}
