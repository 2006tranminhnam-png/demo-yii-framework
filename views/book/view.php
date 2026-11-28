<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Book $model */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Kho sách', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="book-view lib-detail">
    <div class="row g-4 align-items-start">
        <div class="col-md-4">
            <?= $this->render('_cover', ['model' => $model]) ?>
        </div>

        <div class="col-md-8">
            <?php if ($model->category): ?>
                <?= Html::a(Html::encode($model->category->name), ['index', 'BookSearch[category_id]' => $model->category_id], ['class' => 'lib-tag mb-2']) ?>
            <?php endif; ?>
            <h1><?= Html::encode($model->title) ?></h1>
            <p class="lib-by">Tác giả: <b><?= Html::encode($model->author ?: 'Chưa rõ') ?></b></p>

            <div class="lib-facts">
                <div class="lib-fact"><span>Giá</span><b class="lib-price"><?= Html::encode($model->getPriceText()) ?></b></div>
                <div class="lib-fact"><span>Năm xuất bản</span><b><?= Html::encode($model->published_year ?: 'Chưa rõ') ?></b></div>
                <div class="lib-fact"><span>Thể loại</span><b><?= Html::encode($model->category->name ?? 'Chưa phân loại') ?></b></div>
                <div class="lib-fact"><span>Mã sách</span><b>#<?= Html::encode($model->id) ?></b></div>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <?= Html::a('← Về kho sách', ['index'], ['class' => 'btn btn-outline-primary']) ?>
                <?php if (!Yii::$app->user->isGuest): ?>
                    <?= Html::a('Sửa thông tin', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
                    <?= Html::a('Xóa sách', ['delete', 'id' => $model->id], [
                        'class' => 'btn btn-outline-danger',
                        'data' => [
                            'confirm' => 'Bạn chắc chắn muốn xóa cuốn "' . $model->title . '"?',
                            'method' => 'post',
                        ],
                    ]) ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
