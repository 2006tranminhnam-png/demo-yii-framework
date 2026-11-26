<?php
// Bài 8.1c: trang "Tôi là ai?" (route site/toi). Biến $laKhach, $loiChao do SiteController::actionToi() gửi sang.
use yii\helpers\Html;

?>
<h1><?=Html::encode($loiChao)?></h1>

<?php if ($laKhach): ?>
    <?=Html::a('Đăng nhập',['site/login'],['class'=>'btn btn-primary'])?>
<?php else: ?>
    <?=Html::a('Thêm sách',['book/create'],['class'=>'btn btn-success'])?>
    <?=Html::a('Đăng xuất',['site/logout'],['class'=>'btn btn-danger','data-method'=>'post'])?>
<?php endif; ?>
