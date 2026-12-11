<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * PhotosLabels Model
 *
 * @property \App\Model\Table\PhotosTable&\Cake\ORM\Association\BelongsTo $Photos
 * @property \App\Model\Table\LabelsTable&\Cake\ORM\Association\BelongsTo $Labels
 *
 * @method \App\Model\Entity\PhotosLabel newEmptyEntity()
 * @method \App\Model\Entity\PhotosLabel newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\PhotosLabel> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\PhotosLabel get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\PhotosLabel findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\PhotosLabel patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\PhotosLabel> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\PhotosLabel|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\PhotosLabel saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\PhotosLabel>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\PhotosLabel>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\PhotosLabel>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\PhotosLabel> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\PhotosLabel>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\PhotosLabel>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\PhotosLabel>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\PhotosLabel> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class PhotosLabelsTable extends Table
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

        $this->setTable('photos_labels');
        $this->setDisplayField('photo_id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Photos', [
            'foreignKey' => 'photo_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Labels', [
            'foreignKey' => 'label_id',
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
            ->scalar('photo_id')
            ->maxLength('photo_id', 36)
            ->notEmptyString('photo_id');

        $validator
            ->nonNegativeInteger('label_id')
            ->notEmptyString('label_id');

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
        $rules->add($rules->existsIn(['photo_id'], 'Photos'), ['errorField' => 'photo_id']);
        $rules->add($rules->existsIn(['label_id'], 'Labels'), ['errorField' => 'label_id']);

        return $rules;
    }
}
