<?php

namespace app\controllers;

use app\models\Book;
use app\models\BookSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\web\UploadedFile;

class BookController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
                // Bài 8.2: bảo vệ ở cửa – ai cũng xem được, chỉ người đã đăng nhập (@) mới thêm/sửa/xóa.
                'access' =>
                    [
                        'class' => AccessControl::class,
                        'rules' => [
                            [
                                'allow' => true,
                                'actions' => ['index','view'],

                            ],
                            [
                                'allow' => true,
                                'actions' => ['create', 'update', 'delete'],
                                'roles' => ['@'],
                            ]
                        ]

                    ]
            ]
        );
    }

    /**
     * Lists all Book models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new BookSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);
        // Giao diện: kiểu hiển thị – 'luoi' (lưới ảnh bìa, mặc định) hoặc 'bang' (bảng GridView)
        $kieu = $this->request->get('kieu') === 'bang' ? 'bang' : 'luoi';

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'kieu' => $kieu,
        ]);
    }

    /**
     * Displays a single Book model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new Book model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Book();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $this->saveWithCover($model)) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Book model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $this->saveWithCover($model)) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Book model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $cover = $model->cover;
        if ($model->delete()) {
            $this->removeCoverFile($cover);
        }

        return $this->redirect(['index']);
    }

    /**
     * Giao diện: lưu sách kèm ảnh bìa (nếu người dùng có chọn file).
     * 1. Lấy file từ ô "Ảnh bìa"  2. validate() chạy rules() (cả luật file)
     * 3. Lưu file vào web/uploads/covers  4. save(false) vì đã kiểm tra ở bước 2.
     */
    private function saveWithCover(Book $model): bool
    {
        $model->coverFile = UploadedFile::getInstance($model, 'coverFile');
        if (!$model->validate()) {
            return false;
        }
        $oldCover = $model->getOldAttribute('cover');
        $model->uploadCover();
        if (!$model->save(false)) {
            return false;
        }
        if ($oldCover && $oldCover !== $model->cover) {
            $this->removeCoverFile($oldCover);
        }
        return true;
    }

    /** Xóa file ảnh bìa cũ khỏi thư mục uploads (nếu có). */
    private function removeCoverFile(?string $cover): void
    {
        if ($cover) {
            $path = \Yii::getAlias('@webroot/' . Book::COVER_DIR . '/' . basename($cover));
            if (is_file($path)) {
                @unlink($path);
            }
        }
    }

    /**
     * Finds the Book model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Book the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Book::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
