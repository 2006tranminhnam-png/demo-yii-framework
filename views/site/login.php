<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */

/** @var app\models\LoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Đăng nhập';
$this->params['breadcrumbs'][] = $this->title;
$htmlIcon = <<<HTML
{label}<div class="input-group"><span class="input-group-text" aria-hidden="true">%s</span>{input}</div>{error}{hint}
HTML;
$labelOptions = ['class' => 'form-label fw-semibold small'];
?>
<div class="site-login d-flex align-items-center justify-content-center py-5">
    <div class="card border-0 overflow-hidden login-split-card">
        <div class="row g-0">

            <!-- Brand panel -->
            <div class="col-md-5 d-none d-md-flex login-brand-panel text-white">
                <div class="d-flex flex-column justify-content-between p-4 p-lg-5 w-100">
                    <div class="lib-serif fw-bold fs-5"><?= Html::encode(Yii::$app->name) ?></div>
                    <div>
                        <h2 class="fw-bold mb-3 login-brand-title">
                            Chào mừng<br>quay lại
                        </h2>
                        <p class="opacity-75 mb-0 login-brand-text">
                            Đăng nhập để thêm, sửa và xóa sách trong kho của thư viện.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Form panel -->
            <div class="col-md-7">
                <div class="p-4 p-lg-5">
                    <div class="text-center mb-4">
                        <h1 class="h3 fw-bold mb-1"><?= Html::encode($this->title) ?></h1>
                        <p class="text-body-secondary small">Nhập tài khoản quản lý để tiếp tục</p>
                    </div>

                    <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>

                    <div class="mb-3">
                        <?= $form->field($model, 'username', [
                            'options' => ['class' => 'mb-0'],
                            'template' => sprintf($htmlIcon, '&#128100;'),
                            'inputOptions' => [
                                'class' => 'form-control',
                                'placeholder' => 'Tên đăng nhập',
                                'autofocus' => true,
                            ],
                        ])->textInput()->label('Tên đăng nhập', $labelOptions) ?>
                    </div>

                    <div class="mb-3">
                        <?= $form->field($model, 'password', [
                            'options' => ['class' => 'mb-0'],
                            'template' => sprintf($htmlIcon, '&#128274;'),
                            'inputOptions' => [
                                'class' => 'form-control',
                                'placeholder' => 'Mật khẩu',
                            ],
                        ])->passwordInput()->label('Mật khẩu', $labelOptions) ?>
                    </div>

                    <div class="mb-4">
                        <?= $form->field($model, 'rememberMe')->checkbox()->label('Ghi nhớ đăng nhập (30 ngày)') ?>
                    </div>

                    <div class="d-grid">
                        <?= Html::submitButton(
                            'Đăng nhập',
                            [
                                'class' => 'btn btn-primary btn-lg rounded-3',
                                'name' => 'login-button',
                            ],
                        ) ?>
                    </div>

                    <?php ActiveForm::end(); ?>

                    <div class="text-body-secondary text-center mt-3 small">
                        Tài khoản demo: <strong>admin / admin</strong> hoặc <strong>demo / demo</strong>.
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
