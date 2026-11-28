<?php

/** @var yii\web\View $this */

use app\models\Book;
use app\models\Category;
use yii\helpers\Html;

// Giao diện: trang chủ thư viện – số liệu, kệ sách, sách mới, thể loại.
// (Lấy dữ liệu ngay trong view cho gọn; dự án lớn nên đưa phần này vào SiteController::actionIndex.)
$this->title = Yii::$app->name;

$tongSach = Book::find()->count();
$tongTheLoai = Category::find()->count();
$tongGiaTri = (float) Book::find()->sum('price');
$sachMoi = Book::find()->with('category')->orderBy(['id' => SORT_DESC])->limit(5)->all();
$sachCoBia = Book::find()->where(['not', ['cover' => null]])->orderBy(['id' => SORT_DESC])->limit(3)->all();
$theLoai = Category::find()
    ->select(['category.*', 'so_sach' => 'COUNT(book.id)'])
    ->leftJoin('book', 'book.category_id = category.id')
    ->groupBy('category.id')
    ->orderBy('category.name')
    ->asArray()
    ->all();
?>
<div class="site-index">

    <section class="lib-hero">
        <div class="row align-items-center g-4 position-relative">
            <div class="col-lg-7">
                <div class="lib-eyebrow mb-2">Hệ thống quản lý sách</div>
                <h1>Mọi cuốn sách của thư viện, gọn trong một nơi.</h1>
                <p class="lead">Tra cứu theo tên, lọc theo thể loại, xem chi tiết từng cuốn và cập nhật kho sách chỉ với vài cú nhấp.</p>
                <div class="d-flex flex-wrap gap-2 mt-3">
                    <?= Html::a('Vào kho sách', ['book/index'], ['class' => 'btn btn-primary btn-lg px-4']) ?>
                    <?php if (Yii::$app->user->isGuest): ?>
                        <?= Html::a('Đăng nhập quản lý', ['site/login'], ['class' => 'btn btn-outline-primary btn-lg px-4']) ?>
                    <?php else: ?>
                        <?= Html::a('+ Thêm sách', ['book/create'], ['class' => 'btn btn-accent btn-lg px-4']) ?>
                    <?php endif; ?>
                </div>
                <div class="lib-stats">
                    <div class="lib-stat"><b><?= $tongSach ?></b><span>đầu sách</span></div>
                    <div class="lib-stat"><b><?= $tongTheLoai ?></b><span>thể loại</span></div>
                    <div class="lib-stat"><b><?= number_format($tongGiaTri, 0, ',', '.') ?> đ</b><span>tổng giá trị</span></div>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <div class="lib-shelf" aria-hidden="true">
                    <?php foreach ($sachCoBia as $sach): ?>
                        <?= $this->render('/book/_cover', ['model' => $sach]) ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="mb-5">
        <div class="lib-section-title">
            <h2>Sách mới thêm</h2>
            <?= Html::a('Xem tất cả →', ['book/index']) ?>
        </div>
        <?php if ($sachMoi): ?>
            <div class="lib-book-grid">
                <?php foreach ($sachMoi as $sach): ?>
                    <?= $this->render('/book/_card', ['model' => $sach]) ?>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="lib-empty">Thư viện chưa có cuốn sách nào.</div>
        <?php endif; ?>
    </section>

    <section class="mb-4">
        <div class="lib-section-title">
            <h2>Duyệt theo thể loại</h2>
            <?= Html::a('Quản lý thể loại →', ['category/index']) ?>
        </div>
        <div class="row g-3">
            <?php foreach ($theLoai as $tl): ?>
                <div class="col-sm-6 col-lg-4">
                    <?= Html::a(
                        '<b>' . Html::encode($tl['name']) . '</b><span class="lib-count">' . (int) $tl['so_sach'] . ' cuốn →</span>',
                        ['book/index', 'BookSearch[category_id]' => $tl['id']],
                        ['class' => 'lib-cat-card'],
                    ) ?>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

</div>
