<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "book".
 *
 * @property int $id
 * @property string $title
 * @property string|null $author
 * @property float|null $price
 * @property int|null $published_year
 * @property int $category_id
 * @property string|null $cover
 *
 * @property Category $category
 */
class Book extends \yii\db\ActiveRecord
{
    /** Thư mục chứa ảnh bìa (bên trong web/). */
    public const COVER_DIR = 'uploads/covers';

    /**
     * File ảnh người dùng chọn ở form (không phải cột trong bảng).
     * @var \yii\web\UploadedFile|null
     */
    public $coverFile;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'book';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['author', 'price', 'published_year'], 'default', 'value' => null],
            [['title', 'category_id'], 'required'],
            [['price'], 'number', 'min' => 0, 'tooSmall' => 'Giá trị không được nhỏ hơn 0'],
            [['published_year'], 'integer', 'min' => 1900, 'max' => 2100, 'tooSmall' => 'Năm xuất bản phải từ 1900', 'tooBig' => 'Năm xuất bản không được quá 2100'],
            [['category_id'], 'integer'],
            [['title'], 'string', 'max' => 255],
            [['author'], 'string', 'max' => 100],
            [['category_id'], 'exist', 'skipOnError' => true, 'targetClass' => Category::class, 'targetAttribute' => ['category_id' => 'id']],
            [['cover'], 'string', 'max' => 255],
            // Ảnh bìa: không bắt buộc; chỉ nhận file ảnh, tối đa 2 MB.
            [['coverFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg, webp', 'maxSize' => 2 * 1024 * 1024,
                'tooBig' => 'Ảnh bìa không được lớn hơn 2 MB'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'Mã sách',
            'title' => 'Tên sách',
            'author' => 'Tác giả',
            'price' => 'Giá',
            'published_year' => 'Năm xuất bản',
            'category_id' => 'Thể loại',
            'cover' => 'Ảnh bìa',
            'coverFile' => 'Ảnh bìa',
        ];
    }

    /**
     * Lưu file ảnh bìa vừa tải lên vào web/uploads/covers và ghi tên file vào cột cover.
     * Gọi SAU khi validate() thành công, TRƯỚC khi save(false).
     */
    public function uploadCover(): void
    {
        if ($this->coverFile === null) {
            return;
        }
        $dir = \Yii::getAlias('@webroot/' . self::COVER_DIR);
        \yii\helpers\FileHelper::createDirectory($dir);
        $name = \Yii::$app->security->generateRandomString(12) . '.' . strtolower($this->coverFile->extension);
        if ($this->coverFile->saveAs($dir . '/' . $name)) {
            $this->cover = $name;
        }
    }

    /** Đường dẫn ảnh bìa để dùng trong thẻ img; null nếu sách chưa có ảnh. */
    public function getCoverUrl(): ?string
    {
        return $this->cover ? \Yii::getAlias('@web/' . self::COVER_DIR . '/' . $this->cover) : null;
    }

    /** Giá hiển thị kiểu Việt Nam, ví dụ 65.000 đ. */
    public function getPriceText(): string
    {
        return $this->price === null ? 'Chưa có giá' : number_format((float) $this->price, 0, ',', '.') . ' đ';
    }

    /**
     * Gets query for [[Category]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCategory()
    {
        return $this->hasOne(Category::class, ['id' => 'category_id']);
    }

}
