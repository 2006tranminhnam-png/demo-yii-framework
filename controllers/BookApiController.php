<?php
// Bài 9.1: API cho sách. ActiveController tự tạo 5 action: index, view, create, update, delete.
namespace app\controllers;

use app\models\Book;
use yii\rest\ActiveController;
use yii\filters\auth\HttpBearerAuth;

class BookApiController extends ActiveController
{
    public $modelClass = Book::class;

    // Bài 9.2: xem (index, view) thì ai cũng được; thêm/sửa/xóa phải gửi kèm token (Authorization: Bearer ...).
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['authenticator'] = [
            'class' => HttpBearerAuth::class,
            'except' => ['index', 'view'],
        ];
        return $behaviors;
    }
}
