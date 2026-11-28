<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "category".
 *
 * @property int $id
 * @property string $name
 *
 * @property Book[] $books
 */
class Category extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'category';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name'], 'required'],
            [['name'], 'string', 'max' => 100],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'Mã thể loại',
            'name' => 'Tên thể loại',
        ];
    }

    /**
     * Danh sách [id => tên] dùng cho ô chọn thể loại (form sách, ô lọc GridView).
     * Ví dụ: [1 => 'Văn học', 2 => 'Khoa học']
     */
    public static function getList(): array
    {
        return \yii\helpers\ArrayHelper::map(self::find()->orderBy('name')->all(), 'id', 'name');
    }

    /**
     * Gets query for [[Books]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBooks()
    {
        return $this->hasMany(Book::class, ['category_id' => 'id']);
    }

}
