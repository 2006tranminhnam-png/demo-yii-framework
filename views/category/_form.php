<?php

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Category $model */
/** @var yii\bootstrap5\ActiveForm $form */
?>

<div class="category-form lib-form-card" style="max-width: 560px;">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true, 'placeholder' => 'Ví dụ: Thiếu nhi']) ?>

    <div class="d-flex gap-2">
        <?= Html::submitButton('Lưu thể loại', ['class' => 'btn btn-primary px-4']) ?>
        <?= Html::a('Hủy', ['index'], ['class' => 'btn btn-link']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
