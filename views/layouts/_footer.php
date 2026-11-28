<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\helpers\Html;

?>
<footer id="footer" class="mt-auto py-3">
    <div class="container">
        <div class="row text-body-secondary small">
            <div class="col-md-6 text-center text-md-start">
                &copy; <?= date('Y') ?> <?= Html::encode(Yii::$app->name) ?> · Demo môn Web sử dụng Framework
            </div>
            <div class="col-md-6 text-center text-md-end">
                Xây dựng bằng <a href="https://www.yiiframework.com/" rel="external" class="text-body-secondary">Yii Framework 2</a>
            </div>
        </div>
    </div>
</footer>
