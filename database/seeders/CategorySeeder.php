<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Hà Nội',
                'description' => 'Du lịch thủ đô, khám phá lịch sử và văn hóa Hà Nội',
            ],
            [
                'name' => 'TP. Hồ Chí Minh',
                'description' => 'Thành phố Hồ Chí Minh - trung tâm kinh tế, hiện đại và nhộn nhịp',
            ],
            [
                'name' => 'Hội An',
                'description' => 'Thành phố cổ xinh đẹp, di sản thế giới UNESCO',
            ],
            [
                'name' => 'Nha Trang',
                'description' => 'Bãi biển đẹp, thành phố biển du lịch hàng đầu',
            ],
            [
                'name' => 'Đà Lạt',
                'description' => 'Thành phố lạnh, đi bộ đường rừng, hoa và tinh thần lãng mạn',
            ],
            [
                'name' => 'Vịnh Hạ Long',
                'description' => 'Di sản thiên nhiên thế giới, du thuyền và khám phá hang động',
            ],
            [
                'name' => 'Phú Quốc',
                'description' => 'Đảo ngọc, bãi biển trắng, lặn biển và câu cá',
            ],
            [
                'name' => 'Sapa',
                'description' => 'Vùng núi cao, du lịch sinh thái, gặp gỡ dân tộc thiểu số',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
