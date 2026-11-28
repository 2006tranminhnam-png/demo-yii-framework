<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Category $model */

$this->title = 'Sửa thể loại: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Thể loại', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Sửa';
?>
<div class="category-update">

    <div class="lib-page-head">
        <div>
            <div class="lib-eyebrow">Sửa thể loại</div>
            <h1><?= Html::encode($model->name) ?></h1>
        </div>
    </div>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
