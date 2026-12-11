                                            <?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Category $category
 */

use Cake\Core\Configure;

$show = Configure::read('JeffAdmin');
$showLocal = [];

$showLocal['view'] = [
//    'editButton'      => false,
//    'cancelButton'    => false,
//    'deleteButton'    => false,
//    'relatedTables'   => false,
//    'posStep'         => 5,   // pos spinner lépés (alap: 10)
];

$show = array_merge($show['view'] ?? [], $showLocal['view']);
$relatedShow = array_merge(
    ['deleteGuardByCounts' => true],
    Configure::read('JeffAdmin.index') ?? []
);
// Kapcsolt tábla felülírás asszociáció alias szerint (pl. 'Items'):
$relatedLocal = [
//    'Items' => [
//        'deleteGuardByCounts' => false, // *_count ne tiltsa a törlést
//        // 'deleteButton' => false,
//    ],
];
?>
              <div class="row row-tight" style="margin-top: 16px;">
                <div class="col-12 col-xxl-11">
                  <?= $this->Form->create($category, [
                      'class' => 'form-horizontal',
                      'id' => 'category-view-form',
                      'onsubmit' => 'return false;',
                  ]) ?>
                  <div class="card shadow" aria-labelledby="category-form-title">
                    <div class="card-header form-card-header">
                      <div class="form-card-header__title">
                        <strong id="category-form-title"><?= __('View Category') ?></strong>
                        <small class="d-block"><?= h($category->name) ?></small>
                      </div>

                      <ul class="nav nav-tabs card-header-tabs form-card-header__tabs" id="formTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                          <a class="nav-link active" id="tab-basic-btn" data-bs-toggle="tab" href="#tab-basic" role="tab" aria-controls="tab-basic" aria-current="page" aria-selected="true"><?= __('Basic data') ?></a>
                        </li>
<?php if (!empty($show['relatedTables'])) : ?>
                        <li class="nav-item dropdown ms-auto" role="presentation">
                          <a class="nav-link dropdown-toggle" href="#" id="tab-related-btn" role="button" data-bs-toggle="dropdown" aria-expanded="false"><?= __('Related tables') ?></a>
                          <ul class="dropdown-menu" aria-labelledby="tab-related-btn">
                            <li><?= $this->Html->link(__('List Galleries'), ['controller' => 'Galleries', 'action' => 'index'], ['class' => 'dropdown-item']) ?></li>
                            <li><?= $this->Html->link(__('List Photos'), ['controller' => 'Photos', 'action' => 'index'], ['class' => 'dropdown-item']) ?></li>
                          </ul>
                        </li>
<?php endif; ?>
                        <li class="nav-item<?= empty($show['relatedTables']) ? ' ms-auto' : '' ?>" role="presentation">
                          <a class="nav-link" id="tab-settings-btn" data-bs-toggle="tab" href="#tab-settings" role="tab" aria-controls="tab-settings" aria-selected="false"><?= __('Settings') ?></a>
                        </li>

                      </ul>

                      <?= $this->Action->close($category->id) ?>
                    </div>

                    <div class="card-body form-card-body">
                      <div class="tab-content">

                        <div class="tab-pane fade show active" id="tab-basic" role="tabpanel" aria-labelledby="tab-basic-btn" tabindex="0">
                          <div class="row mb-3">
                            <div class="col-12 col-md-2 text-start text-md-end">
                              <?= $this->Form->label('name', __('Name') . ':', ['class' => 'form-control-label fw-bold']) ?>
                            </div>
                            <div class="col-12 col-md-9">
                              <?= $this->Input->control('name', ['class' => 'form-control', 'disabled' => true]) ?>
                            </div>
                          </div>
                        </div>

                        <div class="tab-pane fade" id="tab-settings" role="tabpanel" aria-labelledby="tab-settings-btn" tabindex="0">
                          <section class="form-section">
                            <h5 class="form-section__title"><?= __('Record settings') ?></h5>
                            <div class="row mb-3 align-items-center">
                              <div class="col-12 col-md-2 text-start text-md-end">
                                <?= $this->Form->label('visible', __('Visible') . ':', ['class' => 'form-control-label fw-bold mb-0']) ?>
                              </div>
                              <div class="col-12 col-md-9 d-flex align-items-center flex-wrap pt-1">
                                <div class="form-check form-check-inline mb-0">
                                  <?= $this->Form->checkbox('visible', ['class' => 'form-check-input', 'id' => 'visible', 'disabled' => true]) ?>
                                  <?= $this->Form->label('visible', __('Visible'), ['class' => 'form-check-label']) ?>
                                </div>
                              </div>
                            </div>
                            <?php
                            $posStep = max(1, (int)($show['posStep'] ?? 10));
                            ?>
                            <div class="row mb-3">
                              <div class="col-12 col-md-2 text-start text-md-end">
                                <?= $this->Form->label('pos', __('Pos') . ':', ['class' => 'form-control-label fw-bold']) ?>
                              </div>
                              <div class="col-12 col-md-9">
                                <?= $this->Input->control('pos', ['type' => 'text', 'class' => 'form-control', 'data-number-spinner' => true, 'data-integer' => '1', 'inputmode' => 'numeric', 'min' => '0', 'step' => (string)$posStep, 'autocomplete' => 'off', 'placeholder' => '0', 'disabled' => true]) ?>
                              </div>
                            </div>
                          </section>
                        </div>

                      </div>
                    </div>

                    <div class="card-footer border-top">
                      <div class="d-flex align-items-center flex-wrap gap-2 offset-md-2">
<?php if (!empty($show['editButton'])) : ?>
                        <?= $this->Action->editButton($category->id) ?>
<?php endif; ?>
<?php if (!empty($show['cancelButton'])) : ?>
                        <?= $this->Action->cancelButton($category->id) ?>
<?php endif; ?>
<?php if (!empty($show['deleteButton'])) : ?>
                        <div class="ms-auto">
                          <?= $this->Action->deleteButton($category->id, [], ['entity' => $category]) ?>
                        </div>
<?php endif; ?>
                      </div>
                    </div>
                  </div>
                  <?= $this->Form->end() ?>

<?php if (!empty($show['relatedTables'])) : ?>
                  <div class="card shadow related-card" style="margin-top: 16px;" aria-labelledby="category-related-title">
                    <div class="card-header related-card-header">
                      <div class="related-card-header__title">
                        <span id="category-related-title"><?= __('Related records') ?>: <?= h($category->name) ?></span>
                      </div>

                      <ul class="nav nav-tabs card-header-tabs related-card-header__tabs" id="relatedTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                          <a class="nav-link active" id="related-tab-galleries-btn" data-bs-toggle="tab" href="#related-tab-galleries" role="tab" aria-controls="related-tab-galleries" aria-current="page" aria-selected="true"><?= __('Galleries') ?></a>
                        </li>
                        <li class="nav-item" role="presentation">
                          <a class="nav-link" id="related-tab-photos-btn" data-bs-toggle="tab" href="#related-tab-photos" role="tab" aria-controls="related-tab-photos" aria-selected="false"><?= __('Photos') ?></a>
                        </li>
                      </ul>
                    </div>

                    <div class="card-body p-0">
                      <div class="tab-content">
                        <?php // ========== Related: Galleries (start) ========== ?>
                        <div class="tab-pane fade show active" id="related-tab-galleries" role="tabpanel" aria-labelledby="related-tab-galleries-btn" tabindex="0">
                          <?php
                          $relShow = array_merge($relatedShow, $relatedLocal['Galleries'] ?? []);
                          ?>
                          <div class="table-responsive text-nowrap">
                            <table class="table table-data2 table-border table-hover table-striped table-custom-hover mb-0">
                              <thead>
                                <tr>
<?php if (!empty($relShow['rowId'])) : ?>
                                  <th class="integer id-col"><?= __('Id') ?></th>
<?php endif; ?>
<?php if (!empty($relShow['name'])) : ?>
                                  <th class="string"><?= __('Name') ?></th>
<?php endif; ?>
<?php /*
                                  <th class="string"><?= __('City Id') ?></th>
                                  <th class="string"><?= __('Slug') ?></th>
                                  <th class="string"><?= __('Subtitle') ?></th>
*/ ?>
<?php if (!empty($relShow['visible'])) : ?>
                                  <th class="boolean"><?= __('Visible') ?></th>
<?php endif; ?>
<?php if (!empty($relShow['pos'])) : ?>
                                  <th class="integer pos"><?= __('Pos') ?></th>
<?php endif; ?>
<?php if (!empty($relShow['created']) || !empty($relShow['modified'])) : ?>
                                  <th class="datetime-meta">
<?php     if (!empty($relShow['created'])) : ?>
                                    <?= __('Created') ?>
<?php     endif; ?>
<?php     if (!empty($relShow['created']) && !empty($relShow['modified'])) : ?>
                                    <br>
<?php     endif; ?>
<?php     if (!empty($relShow['modified'])) : ?>
                                    <?= __('Modified') ?>
<?php     endif; ?>
                                  </th>
<?php endif; ?>
<?php if (!empty($relShow['viewButton']) || !empty($relShow['editButton']) || !empty($relShow['deleteButton'])) : ?>
                                  <th class="action"><?= __('Actions') ?></th>
<?php endif; ?>
                                </tr>
                              </thead>
                              <tbody class="table-group-divider">
<?php foreach ($category->galleries as $gallery) : ?>
                                <tr data-id="<?= h((string)$gallery->id) ?>">
<?php if (!empty($relShow['rowId'])) : ?>
                                  <td class="integer id-col"><?= h((string)$gallery->id) ?></td>
<?php endif; ?>
<?php if (!empty($relShow['name'])) : ?>
                                  <td class="string"><?= h($gallery->name) ?></td>
<?php endif; ?>
<?php /*
                                  <td class="string"><?= h($gallery->city_id) ?></td>
                                  <td class="string"><?= h($gallery->slug) ?></td>
                                  <td class="string"><?= h($gallery->subtitle) ?></td>
*/ ?>
<?php if (!empty($relShow['visible'])) : ?>
                                  <td class="boolean visible"><?= $this->Icon->boolean($gallery->visible) ?></td>
<?php endif; ?>
<?php if (!empty($relShow['pos'])) : ?>
                                  <td class="integer pos"><?= $gallery->pos === null ? '' : h((string)$gallery->pos) ?></td>
<?php endif; ?>
<?php if (!empty($relShow['created']) || !empty($relShow['modified'])) : ?>
                                  <td class="datetime created-modified">
<?php     if (!empty($relShow['created'])) : ?>
                                    <span class="created"><?= $this->Input->formatDatetime($gallery->created) ?></span>
<?php     endif; ?>
<?php     if (!empty($relShow['created']) && !empty($relShow['modified'])) : ?>
                                    <br>
<?php     endif; ?>
<?php     if (!empty($relShow['modified'])) : ?>
                                    <span class="modified"><?= $this->Input->formatDatetime($gallery->modified) ?></span>
<?php     endif; ?>
                                  </td>
<?php endif; ?>
<?php if (!empty($relShow['viewButton']) || !empty($relShow['editButton']) || !empty($relShow['deleteButton'])) : ?>
                                  <td class="action">
                                    <div class="table-data-feature">
<?php         if (!empty($relShow['viewButton'])) : ?>
                                      <?= $this->Action->view($gallery->id, ['controller' => 'Galleries']) ?>
<?php         endif; ?>
<?php         if (!empty($relShow['editButton'])) : ?>
                                      <?= $this->Action->edit($gallery->id, ['controller' => 'Galleries']) ?>
<?php         endif; ?>
<?php         if (!empty($relShow['deleteButton'])) : ?>
                                      <?= $this->Action->delete($gallery->id, ['controller' => 'Galleries'], [
                                          'entity' => $gallery,
                                          'checkCounts' => ($relShow['deleteGuardByCounts'] ?? true) !== false,
                                      ]) ?>
<?php         endif; ?>
                                    </div>
                                  </td>
<?php endif; ?>
                                </tr>
<?php endforeach; ?>
                              </tbody>
                            </table>
                          </div>
                        </div>
                        <?php // ========== Related: Galleries (end) ========== ?>
                        <?php // ========== Related: Photos (start) ========== ?>
                        <div class="tab-pane fade" id="related-tab-photos" role="tabpanel" aria-labelledby="related-tab-photos-btn" tabindex="0">
                          <?php
                          $relShow = array_merge($relatedShow, $relatedLocal['Photos'] ?? []);
                          ?>
                          <div class="table-responsive text-nowrap">
                            <table class="table table-data2 table-border table-hover table-striped table-custom-hover mb-0">
                              <thead>
                                <tr>
<?php if (!empty($relShow['rowId'])) : ?>
                                  <th class="integer id-col"><?= __('Id') ?></th>
<?php endif; ?>
<?php if (!empty($relShow['name'])) : ?>
                                  <th class="string"><?= __('Name') ?></th>
<?php endif; ?>
<?php /*
                                  <th class="string"><?= __('City Id') ?></th>
                                  <th class="string"><?= __('Description') ?></th>
                                  <th class="string"><?= __('Slug') ?></th>
                                  <th class="string"><?= __('Filename') ?></th>
                                  <th class="string"><?= __('Location') ?></th>
                                  <th class="string"><?= __('Camera') ?></th>
                                  <th class="string"><?= __('Lens') ?></th>
                                  <th class="string"><?= __('Exposure') ?></th>
                                  <th class="string"><?= __('Aperture') ?></th>
                                  <th class="string"><?= __('Iso') ?></th>
                                  <th class="string"><?= __('Focal') ?></th>
                                  <th class="string"><?= __('Shot Date') ?></th>
                                  <th class="string"><?= __('Shot Time') ?></th>
                                  <th class="string"><?= __('Dimensions') ?></th>
*/ ?>
<?php if (!empty($relShow['visible'])) : ?>
                                  <th class="boolean"><?= __('Visible') ?></th>
<?php endif; ?>
<?php if (!empty($relShow['pos'])) : ?>
                                  <th class="integer pos"><?= __('Pos') ?></th>
<?php endif; ?>
<?php if (!empty($relShow['created']) || !empty($relShow['modified'])) : ?>
                                  <th class="datetime-meta">
<?php     if (!empty($relShow['created'])) : ?>
                                    <?= __('Created') ?>
<?php     endif; ?>
<?php     if (!empty($relShow['created']) && !empty($relShow['modified'])) : ?>
                                    <br>
<?php     endif; ?>
<?php     if (!empty($relShow['modified'])) : ?>
                                    <?= __('Modified') ?>
<?php     endif; ?>
                                  </th>
<?php endif; ?>
<?php if (!empty($relShow['viewButton']) || !empty($relShow['editButton']) || !empty($relShow['deleteButton'])) : ?>
                                  <th class="action"><?= __('Actions') ?></th>
<?php endif; ?>
                                </tr>
                              </thead>
                              <tbody class="table-group-divider">
<?php foreach ($category->photos as $photo) : ?>
                                <tr data-id="<?= h((string)$photo->id) ?>">
<?php if (!empty($relShow['rowId'])) : ?>
                                  <td class="integer id-col"><?= h((string)$photo->id) ?></td>
<?php endif; ?>
<?php if (!empty($relShow['name'])) : ?>
                                  <td class="string"><?= h($photo->name) ?></td>
<?php endif; ?>
<?php /*
                                  <td class="string"><?= h($photo->city_id) ?></td>
                                  <td class="string"><?= h($photo->description) ?></td>
                                  <td class="string"><?= h($photo->slug) ?></td>
                                  <td class="string"><?= h($photo->filename) ?></td>
                                  <td class="string"><?= h($photo->location) ?></td>
                                  <td class="string"><?= h($photo->camera) ?></td>
                                  <td class="string"><?= h($photo->lens) ?></td>
                                  <td class="string"><?= h($photo->exposure) ?></td>
                                  <td class="string"><?= h($photo->aperture) ?></td>
                                  <td class="string"><?= h($photo->iso) ?></td>
                                  <td class="string"><?= h($photo->focal) ?></td>
                                  <td class="string"><?= h($photo->shot_date) ?></td>
                                  <td class="string"><?= h($photo->shot_time) ?></td>
                                  <td class="string"><?= h($photo->dimensions) ?></td>
*/ ?>
<?php if (!empty($relShow['visible'])) : ?>
                                  <td class="boolean visible"><?= $this->Icon->boolean($photo->visible) ?></td>
<?php endif; ?>
<?php if (!empty($relShow['pos'])) : ?>
                                  <td class="integer pos"><?= $photo->pos === null ? '' : h((string)$photo->pos) ?></td>
<?php endif; ?>
<?php if (!empty($relShow['created']) || !empty($relShow['modified'])) : ?>
                                  <td class="datetime created-modified">
<?php     if (!empty($relShow['created'])) : ?>
                                    <span class="created"><?= $this->Input->formatDatetime($photo->created) ?></span>
<?php     endif; ?>
<?php     if (!empty($relShow['created']) && !empty($relShow['modified'])) : ?>
                                    <br>
<?php     endif; ?>
<?php     if (!empty($relShow['modified'])) : ?>
                                    <span class="modified"><?= $this->Input->formatDatetime($photo->modified) ?></span>
<?php     endif; ?>
                                  </td>
<?php endif; ?>
<?php if (!empty($relShow['viewButton']) || !empty($relShow['editButton']) || !empty($relShow['deleteButton'])) : ?>
                                  <td class="action">
                                    <div class="table-data-feature">
<?php         if (!empty($relShow['viewButton'])) : ?>
                                      <?= $this->Action->view($photo->id, ['controller' => 'Photos']) ?>
<?php         endif; ?>
<?php         if (!empty($relShow['editButton'])) : ?>
                                      <?= $this->Action->edit($photo->id, ['controller' => 'Photos']) ?>
<?php         endif; ?>
<?php         if (!empty($relShow['deleteButton'])) : ?>
                                      <?= $this->Action->delete($photo->id, ['controller' => 'Photos'], [
                                          'entity' => $photo,
                                          'checkCounts' => ($relShow['deleteGuardByCounts'] ?? true) !== false,
                                      ]) ?>
<?php         endif; ?>
                                    </div>
                                  </td>
<?php endif; ?>
                                </tr>
<?php endforeach; ?>
                              </tbody>
                            </table>
                          </div>
                        </div>
                        <?php // ========== Related: Photos (end) ========== ?>
                      </div>
                    </div>
                  </div>
<?php endif; ?>
                </div>
              </div>
