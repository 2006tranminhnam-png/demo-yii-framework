<?php
// Bài 2: view của trang Hello. Biến $ten được gửi sang từ SiteController::actionHello().
use yii\helpers\Html;
?>
<h1>   Xin chào <?= Html::encode($ten) ?></h1>
<p> đây là trang mình tự viết </p>
