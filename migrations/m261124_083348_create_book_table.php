<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%book}}`.
 * Has foreign keys to the tables:
 *
 * - `{{%category}}`
 */
class m261124_083348_create_book_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%book}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string(255)->notNull(),
            'author' => $this->string(100),
            'price' => $this->decimal(10,2),
            'published_year' => $this->integer(),
            'category_id' => $this->integer()->notNull(),
        ]);

        // creates index for column `category_id`
        $this->createIndex(
            '{{%idx-book-category_id}}',
            '{{%book}}',
            'category_id'
        );

        // add foreign key for table `{{%category}}`
        $this->addForeignKey(
            '{{%fk-book-category_id}}',
            '{{%book}}',
            'category_id',
            '{{%category}}',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        // drops foreign key for table `{{%category}}`
        $this->dropForeignKey(
            '{{%fk-book-category_id}}',
            '{{%book}}'
        );

        // drops index for column `category_id`
        $this->dropIndex(
            '{{%idx-book-category_id}}',
            '{{%book}}'
        );

        $this->dropTable('{{%book}}');
    }
}
