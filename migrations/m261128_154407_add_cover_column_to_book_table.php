<?php

use yii\db\Migration;

/**
 * Giao diện: thêm cột `cover` (tên file ảnh bìa, nằm trong web/uploads/covers/) vào bảng book.
 */
class m261128_154407_add_cover_column_to_book_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%book}}', 'cover', $this->string(255));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%book}}', 'cover');
    }
}
