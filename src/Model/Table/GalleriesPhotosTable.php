<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * GalleriesPhotos Model
 *
 * @property \App\Model\Table\GalleriesTable&\Cake\ORM\Association\BelongsTo $Galleries
 * @property \App\Model\Table\PhotosTable&\Cake\ORM\Association\BelongsTo $Photos
 *
 * @method \App\Model\Entity\GalleriesPhoto newEmptyEntity()
 * @method \App\Model\Entity\GalleriesPhoto newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\GalleriesPhoto> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\GalleriesPhoto get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\GalleriesPhoto findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\GalleriesPhoto patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\GalleriesPhoto> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\GalleriesPhoto|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\GalleriesPhoto saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\GalleriesPhoto>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\GalleriesPhoto>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\GalleriesPhoto>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\GalleriesPhoto> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\GalleriesPhoto>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\GalleriesPhoto>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\GalleriesPhoto>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\GalleriesPhoto> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class GalleriesPhotosTable extends Table
{
    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('galleries_photos');
        $this->setDisplayField('photo_id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Galleries', [
            'foreignKey' => 'gallery_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Photos', [
            'foreignKey' => 'photo_id',
            'joinType' => 'INNER',
        ]);
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->nonNegativeInteger('gallery_id')
            ->notEmptyString('gallery_id');

        $validator
            ->scalar('photo_id')
            ->maxLength('photo_id', 36)
            ->notEmptyString('photo_id');

        $validator
            ->boolean('visible')
            ->notEmptyString('visible');

        $validator
            ->integer('pos')
            ->notEmptyString('pos');

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['gallery_id'], 'Galleries'), ['errorField' => 'gallery_id']);
        $rules->add($rules->existsIn(['photo_id'], 'Photos'), ['errorField' => 'photo_id']);

        return $rules;
    }
}
