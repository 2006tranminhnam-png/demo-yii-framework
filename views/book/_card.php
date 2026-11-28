<?php
// Giao diện: 1 thẻ sách trong lưới (ListView gọi file này cho từng cuốn).

use yii\helpers\Html;
use yii\helpers\Url;

/** @var app\models\Book $model */
?>
<a class="lib-book" href="<?= Url::to(['book/view', 'id' => $model->id]) ?>">
    <?= $this->render('/book/_cover', ['model' => $model]) ?>
    <h3 class="lib-book-title"><?= Html::encode($model->title) ?></h3>
    <p class="lib-book-author"><?= Html::encode($model->author ?: 'Chưa rõ tác giả') ?></p>
    <div class="lib-book-foot">
        <span class="lib-tag"><?= Html::encode($model->category->name ?? 'Chưa phân loại') ?></span>
        <span class="lib-price"><?= Html::encode($model->getPriceText()) ?></span>
    </div>
</a>
