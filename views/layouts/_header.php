<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\helpers\Html;

// Giao diện: menu tiếng Việt. 'active' tô sáng mục đang xem theo controller hiện tại.
$controllerId = Yii::$app->controller->id;
$items = [
    [
        'label' => 'Trang chủ',
        'url' => ['/site/index'],
    ],
    [
        'label' => 'Kho sách',
        'url' => ['/book/index'],
        'active' => $controllerId === 'book',
    ],
    [
        'label' => 'Thể loại',
        'url' => ['/category/index'],
        'active' => $controllerId === 'category',
    ],
    [
        'label' => 'Giới thiệu',
        'url' => ['/site/about'],
    ],
];
$userItems = [
    [
        'label' => 'Đăng nhập',
        'url' => ['/site/login'],
        'visible' => Yii::$app->user->isGuest,
    ],
    [
        'label' => 'Đăng xuất (' . Html::encode(Yii::$app->user->identity?->username ?? '') . ')',
        'url' => ['/site/logout'],
        'linkOptions' => [
            'data-method' => 'post',
            'class' => 'nav-link logout',
        ],
        'visible' => !Yii::$app->user->isGuest,
    ],
];

// Biểu tượng cuốn sách mở (SVG vẽ trực tiếp, không cần file ảnh)
$brandIcon = '<svg class="lib-brand-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
    . '<path d="M2 5.5C4.5 4 8 4 12 6c4-2 7.5-2 10-.5V19c-2.5-1.5-6-1.5-10 .5-4-2-7.5-2-10-.5z"/><path d="M12 6v13.5"/></svg>';

?>
<header id="header">
    <?php NavBar::begin(
        [
            'brandLabel' => $brandIcon . Html::encode(Yii::$app->name),
            'brandUrl' => Yii::$app->homeUrl,
            'options' => ['class' => 'navbar-expand-md fixed-top'],
        ],
    ) ?>
    <?= Nav::widget(
        [
            'options' => ['class' => 'navbar-nav me-auto'],
            'items' => $items,
        ],
    ) ?>
    <?= Nav::widget(
        [
            'options' => ['class' => 'navbar-nav'],
            'encodeLabels' => false,
            'items' => $userItems,
        ],
    ) ?>
    <?= Html::button(
        '&#127769;',
        [
            'id' => 'theme-toggle',
            'class' => 'btn btn-link nav-link fs-5 ms-md-2',
            'aria-label' => 'Đổi giao diện sáng/tối',
        ],
    ) ?>
    <?php NavBar::end() ?>
</header>
