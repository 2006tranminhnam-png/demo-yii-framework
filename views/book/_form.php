<?php

use app\models\Category;
use yii\helpers\Html;
// Bài 6: dùng ActiveForm của Bootstrap 5 để lỗi hiện màu đỏ.
use yii\bootstrap5\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Book $model */
/** @var yii\bootstrap5\ActiveForm $form */
?>

<div class="book-form lib-form-card">

    <?php // Giao diện: enctype multipart/form-data thì form mới gửi được file ảnh ?>
    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

    <div class="row g-4">
        <div class="col-lg-8">
            <?= $form->field($model, 'title')->textInput(['maxlength' => true, 'placeholder' => 'Ví dụ: Truyện Kiều']) ?>

            <?= $form->field($model, 'author')->textInput(['maxlength' => true, 'placeholder' => 'Ví dụ: Nguyễn Du']) ?>

            <div class="row">
                <div class="col-sm-6">
                    <?= $form->field($model, 'price')->textInput(['maxlength' => true, 'placeholder' => 'Ví dụ: 45000']) ?>
                </div>
                <div class="col-sm-6">
                    <?= $form->field($model, 'published_year')->textInput(['placeholder' => 'Từ 1900 đến 2100']) ?>
                </div>
            </div>

            <?php // Giao diện: chọn thể loại từ danh sách thay vì gõ mã số ?>
            <?= $form->field($model, 'category_id')->dropDownList(Category::getList(), ['prompt' => '— Chọn thể loại —']) ?>
        </div>

        <div class="col-lg-4">
            <div class="lib-cover-preview">
                <?= $this->render('_cover', ['model' => $model]) ?>
            </div>
            <?= $form->field($model, 'coverFile')->fileInput(['accept' => 'image/png,image/jpeg,image/webp'])
                ->hint($model->cover ? 'Chọn ảnh mới nếu muốn thay bìa hiện tại.' : 'PNG, JPG hoặc WEBP, tối đa 2 MB.') ?>
        </div>
    </div>

    <div class="d-flex gap-2 mt-2">
        <?= Html::submitButton('Lưu sách', ['class' => 'btn btn-primary px-4']) ?>
        <?= Html::a('Hủy', $model->isNewRecord ? ['index'] : ['view', 'id' => $model->id], ['class' => 'btn btn-link']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
