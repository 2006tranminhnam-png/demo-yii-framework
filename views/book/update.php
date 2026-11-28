<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Book $model */

$this->title = 'Sửa sách: ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Kho sách', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Sửa';
?>
<div class="book-update">

    <div class="lib-page-head">
        <div>
            <div class="lib-eyebrow">Sửa thông tin</div>
            <h1><?= Html::encode($model->title) ?></h1>
        </div>
    </div>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
