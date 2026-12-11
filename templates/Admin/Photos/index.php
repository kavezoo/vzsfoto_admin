<?php
/**
 * Lista — megjelenítési kapcsolók ($show, plugin config + helyi felülírás)
 * rowCheckbox, rowId, name, visible, pos, created, modified, counts,
 * viewButton, editButton, deleteButton, rowDblClick
 *
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Photo> $photos
 * @var string|null $lastRecordId
 * @var int|null $lastRecordPage
 */

use Cake\Core\Configure;
use Cake\Utility\Inflector;

$show = Configure::read('JeffAdmin');
$showLocal = [];

$showLocal['index'] = [
//    'rowCheckbox'     => true,
//    'rowId'           => true,
//    'name'            => false,
//    'visible'         => false,
//    'pos'             => false,
//    'created'         => false,
//    'modified'        => false,
//    'counts'          => false,
//    'viewButton'      => false,
//    'editButton'      => false,
//    'deleteButton'    => false,
//    'relatedTables'   => false,
//    'rowDblClick'     => 'view',   // 'edit' | 'view' | 'none'
];

$show = array_merge($show['index'] ?? [], $showLocal['index']);

$rowDblClick = $show['rowDblClick'] ?? 'edit';
if (!in_array($rowDblClick, ['edit', 'view'], true)) {
    $rowDblClick = 'none';
}

$listPage = max(1, (int)$this->request->getQuery('page', 1));

$countColumns = [];
if (!empty($show['counts'])) {
    foreach ($photos as $photo) {
        foreach (array_keys($photo->toArray()) as $field) {
            if (str_ends_with($field, '_count')) {
                $countColumns[$field] = Inflector::humanize(substr($field, 0, -6)) . ' count';
            }
        }
        break;
    }
}

$tableAttrs = '';
if (!empty($show['rowCheckbox'])) {
    $tableAttrs .= ' data-table-select';
}
if ($rowDblClick !== 'none') {
    $tableAttrs .= ' data-row-dblclick="' . h($rowDblClick) . '"';
}
?>
              <div class="row row-tight" style="margin-top: 16px;">
                <div class="col-md-12">
                  <div class="card shadow" aria-labelledby="photos-title">
                    <div class="card-header index-card-header">
                      <div class="index-card-header__title">
                        <strong id="photos-title"><?= __('Photos') ?></strong>
                        <small class="d-block"><?= __('All photos') ?></small>
                      </div>
                      <ul class="nav nav-tabs card-header-tabs index-card-header__tabs" id="indexTabs" role="tablist">
<?php if (!empty($show['relatedTables'])) : ?>
                        <li class="nav-item dropdown" role="presentation">
                          <a class="nav-link dropdown-toggle" href="#" id="tab-related-btn" role="button" data-bs-toggle="dropdown" aria-expanded="false"><?= __('Related tables') ?></a>
                          <ul class="dropdown-menu" aria-labelledby="tab-related-btn">
                            <li><?= $this->Html->link(__('List Categories'), ['controller' => 'Categories', 'action' => 'index'], ['class' => 'dropdown-item']) ?></li>
                            <li><?= $this->Html->link(__('List Cities'), ['controller' => 'Cities', 'action' => 'index'], ['class' => 'dropdown-item']) ?></li>
                            <li><?= $this->Html->link(__('List Galleries'), ['controller' => 'Galleries', 'action' => 'index'], ['class' => 'dropdown-item']) ?></li>
                            <li><?= $this->Html->link(__('List Labels'), ['controller' => 'Labels', 'action' => 'index'], ['class' => 'dropdown-item']) ?></li>
                          </ul>
                        </li>
<?php endif; ?>

                      </ul>
                      <div class="index-card-header__actions">
                        <?= $this->Html->link(
                            $this->Icon->outline('plus') . ' ' . __('Add new photo'),
                            ['action' => 'add'],
                            ['class' => 'btn btn-success', 'escape' => false]
                        ) ?>
                      </div>
                    </div>

                    <div class="card-body p-0">
                      <div class="table-responsive text-nowrap">
                        <table class="table table-data2 table-border table-hover table-striped table-custom-hover mb-0"<?= $tableAttrs ?>>
                          <thead>
                            <tr>
<?php if (!empty($show['rowCheckbox'])) : ?>
                              <th class="select-col">
                                <label class="au-checkbox">
                                  <input type="checkbox" data-select-all aria-label="<?= h(__('Select all')) ?>">
                                  <span class="au-checkmark"></span>
                                </label>
                              </th>
<?php endif; ?>
<?php if (!empty($show['rowId'])) : ?>
                              <th class="integer id-col"><?= $this->Paginator->sort('id') ?></th>
<?php endif; ?>
<?php if (!empty($show['name'])) : ?>
                              <th class="string"><?= $this->Paginator->sort('name') ?></th>
<?php endif; ?>
<?php /*
                              <th class="string"><?= $this->Paginator->sort('category_id', __('Category')) ?></th>
*/ ?>
<?php /*
                              <th class="string"><?= $this->Paginator->sort('city_id', __('City')) ?></th>
*/ ?>
<?php /*
                              <th class="string"><?= $this->Paginator->sort('slug') ?></th>
*/ ?>
<?php /*
                              <th class="string"><?= $this->Paginator->sort('filename') ?></th>
*/ ?>
<?php /*
                              <th class="string"><?= $this->Paginator->sort('location') ?></th>
*/ ?>
<?php /*
                              <th class="string"><?= $this->Paginator->sort('camera') ?></th>
*/ ?>
<?php /*
                              <th class="string"><?= $this->Paginator->sort('lens') ?></th>
*/ ?>
<?php /*
                              <th class="string"><?= $this->Paginator->sort('exposure') ?></th>
*/ ?>
<?php /*
                              <th class="string"><?= $this->Paginator->sort('aperture') ?></th>
*/ ?>
<?php /*
                              <th class="string"><?= $this->Paginator->sort('iso') ?></th>
*/ ?>
<?php /*
                              <th class="string"><?= $this->Paginator->sort('focal') ?></th>
*/ ?>
<?php /*
                              <th class="date"><?= $this->Paginator->sort('shot_date') ?></th>
*/ ?>
<?php /*
                              <th class="time"><?= $this->Paginator->sort('shot_time') ?></th>
*/ ?>
<?php /*
                              <th class="string"><?= $this->Paginator->sort('dimensions') ?></th>
*/ ?>
<?php if (!empty($show['counts'])) : ?>
<?php     foreach ($countColumns as $countKey => $countLabel) : ?>
                              <th class="count"><?= $this->Paginator->sort($countKey, $countLabel) ?></th>
<?php     endforeach; ?>
<?php endif; ?>
<?php if (!empty($show['visible'])) : ?>
                              <th class="boolean"><?= $this->Paginator->sort('visible') ?></th>
<?php endif; ?>
<?php if (!empty($show['pos'])) : ?>
                              <th class="integer pos"><?= $this->Paginator->sort('pos') ?></th>
<?php endif; ?>
<?php if (!empty($show['created']) || !empty($show['modified'])) : ?>
                              <th class="datetime-meta">
<?php     if (!empty($show['created'])) : ?>
                                <?= $this->Paginator->sort('created') ?>
<?php     endif; ?>
<?php     if (!empty($show['created']) && !empty($show['modified'])) : ?>
                                <br>
<?php     endif; ?>
<?php     if (!empty($show['modified'])) : ?>
                                <?= $this->Paginator->sort('modified') ?>
<?php     endif; ?>
                              </th>
<?php endif; ?>
<?php if (!empty($show['viewButton']) || !empty($show['editButton']) || !empty($show['deleteButton'])) : ?>
                              <th class="action"><?= __('Actions') ?></th>
<?php endif; ?>
                            </tr>
                          </thead>
                          <tbody class="table-group-divider">
<?php foreach ($photos as $photo) :
    $dblClickUrl = $rowDblClick === 'none'
        ? null
        : $this->Url->build([
            'action' => $rowDblClick,
            $photo->id,
            '?' => ['listPage' => $listPage],
        ]);
    $rowClass = (isset($lastRecordId) && (string)$lastRecordId === (string)$photo->id)
        ? ' is-last-touched'
        : '';
    $rowAttrs = ' data-id="' . h((string)$photo->id) . '"'
        . ' id="row-' . h((string)$photo->id) . '"';
    if ($dblClickUrl) {
        $rowAttrs .= ' data-dblclick-url="' . h($dblClickUrl) . '"';
    }
    if ($rowClass !== '') {
        $rowAttrs .= ' class="' . trim($rowClass) . '"';
    }
?>
                            <tr<?= $rowAttrs ?>>
<?php if (!empty($show['rowCheckbox'])) : ?>
                              <td class="select-col">
                                <label class="au-checkbox">
                                  <input type="checkbox" data-select-row value="<?= h((string)$photo->id) ?>" aria-label="<?= h(__('Select row')) ?>">
                                  <span class="au-checkmark"></span>
                                </label>
                              </td>
<?php endif; ?>
<?php if (!empty($show['rowId'])) : ?>
                              <td class="integer id-col"><?= h((string)$photo->id) ?></td>
<?php endif; ?>
<?php if (!empty($show['name'])) : ?>
                              <td class="string"><?= h($photo->name) ?></td>
<?php endif; ?>
<?php /*
                              <td class="string">
                                <?= $photo->hasValue('category')
                                    ? $this->Html->link(
                                        h((string)$photo->category->name)
                                            . $this->Icon->outline('link-chain', 'record-link__icon'),
                                        ['controller' => 'Categories', 'action' => 'view', $photo->category->id],
                                        [
                                            'class' => 'text-decoration-none text-dark fw-bold record-link',
                                            'escape' => false,
                                            'data-bs-toggle' => 'tooltip',
                                            'data-bs-title' => __('View {0}: {1}', __('Category'), (string)$photo->category->name),
                                        ]
                                    )
                                    : '' ?>
                              </td>
*/ ?>
<?php /*
                              <td class="string">
                                <?= $photo->hasValue('city')
                                    ? $this->Html->link(
                                        h((string)$photo->city->name)
                                            . $this->Icon->outline('link-chain', 'record-link__icon'),
                                        ['controller' => 'Cities', 'action' => 'view', $photo->city->id],
                                        [
                                            'class' => 'text-decoration-none text-dark fw-bold record-link',
                                            'escape' => false,
                                            'data-bs-toggle' => 'tooltip',
                                            'data-bs-title' => __('View {0}: {1}', __('City'), (string)$photo->city->name),
                                        ]
                                    )
                                    : '' ?>
                              </td>
*/ ?>
<?php /*
                              <td class="string"><?= h($photo->slug) ?></td>
*/ ?>
<?php /*
                              <td class="string"><?= h($photo->filename) ?></td>
*/ ?>
<?php /*
                              <td class="string"><?= h($photo->location) ?></td>
*/ ?>
<?php /*
                              <td class="string"><?= h($photo->camera) ?></td>
*/ ?>
<?php /*
                              <td class="string"><?= h($photo->lens) ?></td>
*/ ?>
<?php /*
                              <td class="string"><?= h($photo->exposure) ?></td>
*/ ?>
<?php /*
                              <td class="string"><?= h($photo->aperture) ?></td>
*/ ?>
<?php /*
                              <td class="string"><?= h($photo->iso) ?></td>
*/ ?>
<?php /*
                              <td class="string"><?= h($photo->focal) ?></td>
*/ ?>
<?php /*
                              <td class="date"><?= $this->Input->formatDate($photo->shot_date) ?></td>
*/ ?>
<?php /*
                              <td class="time"><?= $this->Input->formatTime($photo->shot_time) ?></td>
*/ ?>
<?php /*
                              <td class="string"><?= h($photo->dimensions) ?></td>
*/ ?>
<?php if (!empty($show['counts'])) : ?>
<?php     foreach ($countColumns as $countKey => $countLabel) :
        $countVal = $photo->get($countKey) ?? 0;
        $countIsZero = ((float)$countVal) == 0.0;
?>
                              <td class="count<?= $countIsZero ? ' count--zero' : '' ?>"><?= h((string)$countVal) ?></td>
<?php     endforeach; ?>
<?php endif; ?>
<?php if (!empty($show['visible'])) : ?>
                              <td class="boolean visible"><?= $this->Icon->boolean($photo->visible) ?></td>
<?php endif; ?>
<?php if (!empty($show['pos'])) : ?>
                              <td class="integer pos"><?= $photo->pos === null ? '' : h((string)$photo->pos) ?></td>
<?php endif; ?>
<?php if (!empty($show['created']) || !empty($show['modified'])) : ?>
                              <td class="datetime created-modified">
<?php     if (!empty($show['created'])) : ?>
                                <span class="created"><?= $this->Input->formatDatetime($photo->created) ?></span>
<?php     endif; ?>
<?php     if (!empty($show['created']) && !empty($show['modified'])) : ?>
                                <br>
<?php     endif; ?>
<?php     if (!empty($show['modified'])) : ?>
                                <span class="modified"><?= $this->Input->formatDatetime($photo->modified) ?></span>
<?php     endif; ?>
                              </td>
<?php endif; ?>
<?php if (!empty($show['viewButton']) || !empty($show['editButton']) || !empty($show['deleteButton'])) : ?>
                              <td class="action">
                                <div class="table-data-feature">
<?php     if (!empty($show['viewButton'])) : ?>
                                  <?= $this->Action->view($photo->id) ?>
<?php     endif; ?>
<?php     if (!empty($show['editButton'])) : ?>
                                  <?= $this->Action->edit($photo->id) ?>
<?php     endif; ?>
<?php     if (!empty($show['deleteButton'])) : ?>
                                  <?= $this->Action->delete($photo->id, [], ['entity' => $photo]) ?>
<?php     endif; ?>
                                </div>
                              </td>
<?php endif; ?>
                            </tr>
<?php endforeach; ?>
                          </tbody>
                        </table>
                      </div>
                    </div>

                    <div class="card-footer border-top d-flex align-items-center justify-content-between">
                      <?= $this->element('JeffAdmin.pagination') ?>
                    </div>
                  </div>
                </div>
              </div>
