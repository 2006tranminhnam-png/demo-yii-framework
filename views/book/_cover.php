<?php
// Giao diện: ảnh bìa của 1 cuốn sách. Chưa có ảnh thì vẽ bìa tạm (nền xanh + tên sách).

use yii\helpers\Html;

/** @var app\models\Book $model */
/** @var string $class thêm class CSS nếu cần */

$class = $class ?? '';
?>
<?php if ($model->getCoverUrl()): ?>
    <div class="lib-cover <?= Html::encode($class) ?>">
        <?= Html::img($model->getCoverUrl(), ['alt' => 'Bìa sách ' . $model->title, 'loading' => 'lazy']) ?>
    </div>
<?php else: ?>
    <div class="lib-cover lib-cover-empty <?= Html::encode($class) ?>">
        <div>
            <?= Html::encode($model->title) ?>
            <small><?= Html::encode($model->author ?: 'Chưa rõ tác giả') ?></small>
        </div>
    </div>
<?php endif; ?>
