<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * PhotosLabel Entity
 *
 * @property int $id
 * @property string $photo_id
 * @property int $label_id
 * @property bool $visible
 * @property int $pos
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \App\Model\Entity\Photo $photo
 * @property \App\Model\Entity\Label $label
 */
class PhotosLabel extends Entity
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
        'photo_id' => true,
        'label_id' => true,
        'visible' => true,
        'pos' => true,
        'created' => true,
        'modified' => true,
        'photo' => true,
        'label' => true,
    ];
}
