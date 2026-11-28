<?php

use app\models\Category;
use yii\bootstrap5\LinkPager;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\CategorySearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Thể loại';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="category-index">

    <div class="lib-page-head">
        <div>
            <div class="lib-eyebrow">Quản lý</div>
            <h1><?= Html::encode($this->title) ?></h1>
            <p class="lib-sub">Các nhóm sách trong thư viện.</p>
        </div>
        <div>
            <?= Html::a('+ Thêm thể loại', ['create'], ['class' => 'btn btn-primary']) ?>
        </div>
    </div>

    <div class="lib-table-wrap">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'tableOptions' => ['class' => 'table table-hover'],
            'pager' => ['class' => LinkPager::class],
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],
                'id',
                [
                    'attribute' => 'name',
                    'format' => 'raw',
                    'value' => fn (Category $model) => Html::a(Html::encode($model->name), ['view', 'id' => $model->id], ['class' => 'fw-semibold']),
                ],
                [
                    'label' => 'Số sách',
                    'value' => fn (Category $model) => $model->getBooks()->count() . ' cuốn',
                ],
                [
                    'class' => ActionColumn::className(),
                    'urlCreator' => function ($action, Category $model, $key, $index, $column) {
                        return Url::toRoute([$action, 'id' => $model->id]);
                    },
                ],
            ],
        ]); ?>
    </div>

</div>
