<?php

use app\models\Book;
use app\models\Category;
use yii\bootstrap5\LinkPager;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ListView;

/** @var yii\web\View $this */
/** @var app\models\BookSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var string $kieu 'luoi' (lưới ảnh bìa) hoặc 'bang' (bảng GridView) */

$this->title = 'Kho sách';
$this->params['breadcrumbs'][] = $this->title;

$laKhach = Yii::$app->user->isGuest;
$danhSachTheLoai = Category::getList();
// Các cách sắp xếp cho ô "Sắp xếp" (giá trị là tham số sort của Yii, dấu - là giảm dần)
$cachSapXep = [
    '' => 'Mới nhất',
    'title' => 'Tên A → Z',
    '-title' => 'Tên Z → A',
    'price' => 'Giá thấp → cao',
    '-price' => 'Giá cao → thấp',
    '-published_year' => 'Năm xuất bản mới nhất',
];
?>
<div class="book-index">

    <div class="lib-page-head">
        <div>
            <div class="lib-eyebrow">Quản lý</div>
            <h1><?= Html::encode($this->title) ?></h1>
            <p class="lib-sub">Tìm, lọc và sắp xếp toàn bộ sách trong thư viện.</p>
        </div>
        <div>
            <?php if ($laKhach): ?>
                <?= Html::a('Đăng nhập để thêm sách', ['site/login'], ['class' => 'btn btn-outline-primary']) ?>
            <?php else: ?>
                <?= Html::a('+ Thêm sách', ['create'], ['class' => 'btn btn-primary']) ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Thanh công cụ: tìm theo tên, lọc thể loại, sắp xếp, đổi kiểu xem -->
    <form class="lib-toolbar row g-2 align-items-center" method="get" action="<?= Url::to(['book/index']) ?>">
        <?= Html::hiddenInput('kieu', $kieu) ?>
        <div class="col-12 col-md-5">
            <?= Html::textInput('BookSearch[title]', $searchModel->title, [
                'class' => 'form-control', 'placeholder' => 'Tìm theo tên sách…', 'aria-label' => 'Tìm theo tên sách',
            ]) ?>
        </div>
        <div class="col-6 col-md-2">
            <?= Html::dropDownList('BookSearch[category_id]', $searchModel->category_id, $danhSachTheLoai, [
                'class' => 'form-select', 'prompt' => 'Mọi thể loại', 'aria-label' => 'Lọc theo thể loại',
            ]) ?>
        </div>
        <div class="col-6 col-md-2">
            <?= Html::dropDownList('sort', Yii::$app->request->get('sort', ''), $cachSapXep, [
                'class' => 'form-select', 'aria-label' => 'Sắp xếp',
            ]) ?>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">Lọc</button>
            <?= Html::a('Xóa lọc', ['index', 'kieu' => $kieu], ['class' => 'btn btn-link']) ?>
        </div>
        <div class="col-auto ms-md-auto">
            <div class="btn-group lib-view-switch" role="group" aria-label="Kiểu hiển thị">
                <?= Html::a('▦ Lưới', array_merge(['index'], Yii::$app->request->get(), ['kieu' => 'luoi']), [
                    'class' => 'btn btn-outline-primary' . ($kieu === 'luoi' ? ' active' : ''),
                ]) ?>
                <?= Html::a('☰ Bảng', array_merge(['index'], Yii::$app->request->get(), ['kieu' => 'bang']), [
                    'class' => 'btn btn-outline-primary' . ($kieu === 'bang' ? ' active' : ''),
                ]) ?>
            </div>
        </div>
    </form>

    <?php if ($kieu === 'luoi'): ?>

        <?= ListView::widget([
            'dataProvider' => $dataProvider,
            'itemView' => '_card',
            'itemOptions' => ['tag' => false],
            'layout' => "<p class=\"lib-summary\">{summary}</p>\n<div class=\"lib-book-grid\">{items}</div>\n{pager}",
            'summary' => 'Hiển thị <b>{begin}–{end}</b> trong <b>{totalCount}</b> cuốn sách.',
            'emptyText' => '<div class="lib-empty">Không tìm thấy cuốn sách nào phù hợp.</div>',
            'emptyTextOptions' => ['tag' => false],
            'pager' => ['class' => LinkPager::class],
        ]) ?>

    <?php else: ?>

        <div class="lib-table-wrap">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'tableOptions' => ['class' => 'table table-hover'],
                'pager' => ['class' => LinkPager::class],
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],
                    // Giao diện: cột ảnh bìa thu nhỏ
                    [
                        'label' => 'Bìa',
                        'format' => 'raw',
                        'value' => fn (Book $model) => $model->getCoverUrl()
                            ? Html::img($model->getCoverUrl(), ['class' => 'lib-thumb', 'alt' => ''])
                            : '<span class="lib-thumb-empty"></span>',
                    ],
                    'id',
                    [
                        'attribute' => 'title',
                        'format' => 'raw',
                        'value' => fn (Book $model) => Html::a(Html::encode($model->title), ['view', 'id' => $model->id], ['class' => 'fw-semibold']),
                    ],
                    'author',
                    [
                        'attribute' => 'price',
                        'value' => fn (Book $model) => $model->getPriceText(),
                    ],
                    'published_year',
                    // Bài 7.1: cột Thể loại hiện TÊN (qua quan hệ category) thay vì mã số.
                    [
                        'attribute' => 'category_id',
                        'value' => 'category.name',
                        'filter' => $danhSachTheLoai,
                    ],
                    [
                        'class' => ActionColumn::className(),
                        'urlCreator' => function ($action, Book $model, $key, $index, $column) {
                            return Url::toRoute([$action, 'id' => $model->id]);
                        },
                        // Khách chỉ thấy nút Xem (AccessControl vẫn chặn ở server – bài 8.2)
                        'visibleButtons' => ['update' => !$laKhach, 'delete' => !$laKhach],
                    ],
                ],
            ]); ?>
        </div>

    <?php endif; ?>

</div>
