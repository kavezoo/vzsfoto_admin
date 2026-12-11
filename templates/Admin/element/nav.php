<?php
/**
 * Admin sidebar — templates/Admin/element/nav.php
 *
 * @var \Cake\View\View $this
 * @var string $controller
 * @var string $prefix
 */
$current = (string)($controller ?? $this->request->getParam('controller') ?? '');
$prefixName = (string)($prefix ?? $this->request->getParam('prefix') ?? 'Admin');
?>
<aside class="menu-sidebar" id="main-sidebar">
    <div class="logo">
        <a class="logo-link" href="<?= $this->Url->build('/') ?>" aria-label="JeffAdmin home">
            <span class="logo-mark" aria-hidden="true">J</span>
            <span class="logo-text">JeffAdmin</span>
        </a>
        <button type="button" class="sidebar-close js-sidebar-toggle" aria-label="Close navigation">
            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>
    </div>
    <div class="menu-sidebar__content js-scrollbar1">
        <nav class="navbar-sidebar">
            <ul class="list-unstyled navbar__list">
                <li<?= $current === 'Galleries' ? ' class="active"' : '' ?>>
                    <?= $this->Html->link(
                        '<i class="fa-solid fa-images" aria-hidden="true"></i>' . h(__('Galleries')),
                        ['prefix' => $prefixName, 'controller' => 'Galleries', 'action' => 'index'],
                        ['escape' => false]
                    ) ?>
                </li>
                <li<?= $current === 'Photos' ? ' class="active"' : '' ?>>
                    <?= $this->Html->link(
                        '<i class="fa-solid fa-image" aria-hidden="true"></i>' . h(__('Photos')),
                        ['prefix' => $prefixName, 'controller' => 'Photos', 'action' => 'index'],
                        ['escape' => false]
                    ) ?>
                </li>
                <li<?= $current === 'Cities' ? ' class="active"' : '' ?>>
                    <?= $this->Html->link(
                        '<i class="fa-solid fa-city" aria-hidden="true"></i>' . h(__('Cities')),
                        ['prefix' => $prefixName, 'controller' => 'Cities', 'action' => 'index'],
                        ['escape' => false]
                    ) ?>
                </li>
                <li<?= $current === 'Categories' ? ' class="active"' : '' ?>>
                    <?= $this->Html->link(
                        '<i class="fa-solid fa-folder-tree" aria-hidden="true"></i>' . h(__('Categories')),
                        ['prefix' => $prefixName, 'controller' => 'Categories', 'action' => 'index'],
                        ['escape' => false]
                    ) ?>
                </li>
                <li<?= $current === 'Labels' ? ' class="active"' : '' ?>>
                    <?= $this->Html->link(
                        '<i class="fa-solid fa-tags" aria-hidden="true"></i>' . h(__('Labels')),
                        ['prefix' => $prefixName, 'controller' => 'Labels', 'action' => 'index'],
                        ['escape' => false]
                    ) ?>
                </li>

                <li<?= $current === 'PhotosLabels' ? ' class="active"' : '' ?>>
                    <?= $this->Html->link(
                        '<i class="fa-solid fa-tag" aria-hidden="true"></i>' . h(__('PhotosLabels')),
                        ['prefix' => $prefixName, 'controller' => 'PhotosLabels', 'action' => 'index'],
                        ['escape' => false]
                    ) ?>
                </li>
                <li<?= $current === 'GalleriesPhotos' ? ' class="active"' : '' ?>>
                    <?= $this->Html->link(
                        '<i class="fa-solid fa-layer-group" aria-hidden="true"></i>' . h(__('GalleriesPhotos')),
                        ['prefix' => $prefixName, 'controller' => 'GalleriesPhotos', 'action' => 'index'],
                        ['escape' => false]
                    ) ?>
                </li>

            </ul>
        </nav>
    </div>
</aside>
