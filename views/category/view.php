<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Category $model */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Thể loại', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);

$sach = $model->getBooks()->with('category')->orderBy(['id' => SORT_DESC])->all();
?>
<div class="category-view">

    <div class="lib-page-head">
        <div>
            <div class="lib-eyebrow">Thể loại · Mã #<?= Html::encode($model->id) ?></div>
            <h1><?= Html::encode($this->title) ?></h1>
            <p class="lib-sub"><?= count($sach) ?> cuốn sách thuộc thể loại này.</p>
        </div>
        <div class="d-flex gap-2">
            <?= Html::a('Sửa tên', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Xóa', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-outline-danger',
                'data' => [
                    'confirm' => 'Bạn chắc chắn muốn xóa thể loại "' . $model->name . '"?',
                    'method' => 'post',
                ],
            ]) ?>
        </div>
    </div>

    <?php if ($sach): ?>
        <div class="lib-book-grid">
            <?php foreach ($sach as $s): ?>
                <?= $this->render('/book/_card', ['model' => $s]) ?>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="lib-empty">Chưa có cuốn sách nào thuộc thể loại này.</div>
    <?php endif; ?>

</div>
