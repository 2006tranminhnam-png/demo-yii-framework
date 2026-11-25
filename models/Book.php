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
 *
 * @property Category $category
 */
class Book extends \yii\db\ActiveRecord
{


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
        ];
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
