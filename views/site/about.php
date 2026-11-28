<?php

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'Giới thiệu';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-about">
    <div class="lib-detail" style="max-width: 760px;">
        <div class="lib-eyebrow mb-2">Về dự án</div>
        <h1><?= Html::encode(Yii::$app->name) ?></h1>
        <p class="lib-by">Demo đề tài “Tìm hiểu Yii Framework” – môn Web sử dụng Framework.</p>
        <p>Ứng dụng quản lý sách xây dựng trên <b>Yii 2</b> (mẫu Basic), PHP và MySQL. Các chức năng chính:</p>
        <ul>
            <li>Thêm, sửa, xóa, xem sách và thể loại (CRUD sinh bằng Gii), kèm ảnh bìa.</li>
            <li>Kiểm tra dữ liệu nhập bằng <code>rules()</code>, báo lỗi tiếng Việt.</li>
            <li>Tìm kiếm, lọc theo thể loại, sắp xếp, xem dạng lưới hoặc bảng.</li>
            <li>Đăng nhập, phân quyền: khách chỉ xem, người đăng nhập mới được sửa.</li>
            <li>REST API tại <code>/books</code>, khóa thêm/sửa/xóa bằng token.</li>
            <li>Tối ưu tốc độ bằng cache và eager loading.</li>
        </ul>
        <p class="mb-0 text-body-secondary">Nhóm thực hiện: Nam (trưởng nhóm) – Danh – Trung.</p>
    </div>
</div>
