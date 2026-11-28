<?php

use yii\db\Migration;

/**
 * Dữ liệu mẫu cho demo: 2 thể loại và 5 cuốn sách (kèm ảnh bìa có sẵn trong web/uploads/covers).
 * Chỉ thêm khi bảng còn TRỐNG, nên chạy trên máy đã có dữ liệu cũng không bị trùng.
 */
class m261128_170000_seed_sample_data extends Migration
{
    public function safeUp()
    {
        $daCoDuLieu = (new \yii\db\Query())->from('{{%book}}')->exists($this->db)
            || (new \yii\db\Query())->from('{{%category}}')->exists($this->db);
        if ($daCoDuLieu) {
            echo "    > Bảng đã có dữ liệu, bỏ qua bước thêm dữ liệu mẫu.\n";
            return true;
        }

        $this->batchInsert('{{%category}}', ['id', 'name'], [
            [1, 'Văn học'],
            [2, 'Khoa học'],
        ]);

        $this->batchInsert(
            '{{%book}}',
            ['id', 'title', 'author', 'price', 'published_year', 'category_id', 'cover'],
            [
                [1, 'Tắt đèn', 'Ngô Tất Tố', 65000, 1939, 1, 'tat-den.webp'],
                [2, 'Dế Mèn phiêu lưu ký', 'Tô Hoài', 65000, 1941, 1, 'de-men-phieu-luu-ky.webp'],
                [3, 'Số đỏ', 'Vũ Trọng Phụng', 70000, 1936, 1, 'so-do.webp'],
                [4, 'Lược sử thời gian', 'Stephen Hawking', 120000, 1988, 2, 'luoc-su-thoi-gian.png'],
                [5, 'Truyện Kiều', 'Nguyễn Du', 45000, null, 1, 'truyen-kieu.webp'],
            ],
        );

        return true;
    }

    public function safeDown()
    {
        $this->delete('{{%book}}', ['id' => [1, 2, 3, 4, 5]]);
        $this->delete('{{%category}}', ['id' => [1, 2]]);

        return true;
    }
}
