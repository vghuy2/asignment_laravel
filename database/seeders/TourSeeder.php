<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Tour;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TourSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tours = [
            // Hà Nội
            [
                'name' => 'Khám phá Hà Nội cổ - 3 ngày 2 đêm',
                'description' => 'Tham quan các di tích lịch sử, kiến trúc độc đáo, thưởng thức ẩm thực Hà Nội. Bao gồm: Lăng Hồ Chí Minh, Hoàng thành Thăng Long, Hồ Hoàn Kiếm, phố cổ.',
                'price' => 3500000,
                'duration' => 3,
                'image' => 'https://images.unsplash.com/photo-1596422844551-e57b85b0d3a1?w=800&h=600&fit=crop',
                'category_id' => 1,
            ],
            [
                'name' => 'Tour ăn vặt Hà Nội - 1 ngày',
                'description' => 'Khám phá ẩm thực đường phố Hà Nội nổi tiếng với cơm tấm, phở, bánh mì, ếch nướng. Dừa đầy cơm tấm, phố Tạ Hiện.',
                'price' => 1200000,
                'duration' => 1,
                'image' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=800&h=600&fit=crop',
                'category_id' => 1,
            ],
            [
                'name' => 'Hà Nội - Vịnh Hạ Long - 4 ngày 3 đêm',
                'description' => 'Từ Hà Nội tới Vịnh Hạ Long, tham quan Hạ Long, hang động Sửng Sốt, Thiên Cung. Du thuyền 5 sao trên vịnh.',
                'price' => 6500000,
                'duration' => 4,
                'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=800&h=600&fit=crop',
                'category_id' => 1,
            ],

            // TP. Hồ Chí Minh
            [
                'name' => 'Sài Gòn Retro - Khám phá lịch sử - 2 ngày',
                'description' => 'Tham quan Dinh Độc Lập, Bảo tàng Chiến tranh, Nhà thờ Đức Bà, Bến Nhâm. Dạo phố Nguyễn Huệ, Tao Đàn.',
                'price' => 2800000,
                'duration' => 2,
                'image' => 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=800&h=600&fit=crop',
                'category_id' => 2,
            ],
            [
                'name' => 'Sài Gòn Ban Đêm & Chợ Bến Thành - 1 ngày',
                'description' => 'Tham quan chợ Bến Thành, mua sắm quà lưu niệm, thưởng thức cà phê Saigon, dạo phố đi bộ Nguyễn Huệ ban đêm.',
                'price' => 1500000,
                'duration' => 1,
                'image' => 'https://images.unsplash.com/photo-1480714378408-67cf0d13bc1b?w=800&h=600&fit=crop',
                'category_id' => 2,
            ],
            [
                'name' => 'Mekong Delta - 2 ngày 1 đêm',
                'description' => 'Khám phá sông Mekong, nhà cổ truyền, vườn trái cây, chợ nổi Cái Bè. Tham gia lao động nông nghiệp với dân địa phương.',
                'price' => 3200000,
                'duration' => 2,
                'image' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800&h=600&fit=crop',
                'category_id' => 2,
            ],

            // Hội An
            [
                'name' => 'Hội An Cổ Kính - 2 ngày 1 đêm',
                'description' => 'Dạo phố cổ Hội An, phố Tạng kiến, chụp ảnh với lồng đèn, tham gia lớp nấu ăn Việt Nam.',
                'price' => 2500000,
                'duration' => 2,
                'image' => 'https://images.unsplash.com/photo-1514565131-fce0801e5785?w=800&h=600&fit=crop',
                'category_id' => 3,
            ],
            [
                'name' => 'Hội An - My Khe - Đà Nẵng - 3 ngày 2 đêm',
                'description' => 'Khám phá Hội An cổ kính, bãi biển My Khe đẹp, Mỹ Sơn, Đà Nẵng hiện đại.',
                'price' => 4200000,
                'duration' => 3,
                'image' => 'https://images.unsplash.com/photo-1503452158828-6474ff1ca042?w=800&h=600&fit=crop',
                'category_id' => 3,
            ],
            [
                'name' => 'Hội An Giáp Nước - Kayaking & Thôn Nông - 1 ngày',
                'description' => 'Chèo kayak, tham quan thôn nông, bắt cá, tham quan cối xay nước, lồng câu cá gió đêm.',
                'price' => 1800000,
                'duration' => 1,
                'image' => 'https://images.unsplash.com/photo-1439066615861-d1af74d74000?w=800&h=600&fit=crop',
                'category_id' => 3,
            ],

            // Nha Trang
            [
                'name' => 'Nha Trang Biển - Lặn Ngắm San Hô - 2 ngày 1 đêm',
                'description' => 'Lặn biển ngắm san hô, thăm đảo Hòn Mun, Hòn Tằm. Thư giãn tại bãi biển Nha Trang.',
                'price' => 3000000,
                'duration' => 2,
                'image' => 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=800&h=600&fit=crop',
                'category_id' => 4,
            ],
            [
                'name' => 'Nha Trang Spa & Thư Giãn - 3 ngày 2 đêm',
                'description' => 'Thư giãn tại các spa cao cấp, massage truyền thống Việt, đắm mình trong nước khoáng Thúp Nham, tham quan Pagoda Long Sơn.',
                'price' => 4500000,
                'duration' => 3,
                'image' => 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=800&h=600&fit=crop',
                'category_id' => 4,
            ],
            [
                'name' => 'Nha Trang - Tắm Bùn Khoáng & Câu Cá - 1 ngày',
                'description' => 'Tắm bùn khoáng Thúp Nham, tắm biển, câu cá ban đêm, ăn hải sản tươi sống.',
                'price' => 2000000,
                'duration' => 1,
                'image' => 'https://images.unsplash.com/photo-1505142468610-359e7d316be0?w=800&h=600&fit=crop',
                'category_id' => 4,
            ],

            // Đà Lạt
            [
                'name' => 'Đà Lạt Lãng Mạn - 2 ngày 1 đêm',
                'description' => 'Tham quan hoa, nhà thờ Thánh Nicolas, hồ Than Thở, chợ Đà Lạt. Tối dạo phố tình yêu, cà phê Đà Lạt.',
                'price' => 2200000,
                'duration' => 2,
                'image' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800&h=600&fit=crop',
                'category_id' => 5,
            ],
            [
                'name' => 'Đà Lạt - Leo Núi & Đi Bộ - 2 ngày',
                'description' => 'Trekking tại Langbiang, Thiền Viện Trúc Lâm, thác Datanla, tham gia team building, câu cá tại hồ Tuyền Lâm.',
                'price' => 2800000,
                'duration' => 2,
                'image' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800&h=600&fit=crop',
                'category_id' => 5,
            ],
            [
                'name' => 'Đà Lạt Cà Phê & Hoa - 1 ngày',
                'description' => 'Thăm trại cà phê, nhà vườn hoa, vườn dâu tây, nấu cà phê truyền thống Việt.',
                'price' => 1600000,
                'duration' => 1,
                'image' => 'https://images.unsplash.com/photo-1447933601403-0c6688bceb4d?w=800&h=600&fit=crop',
                'category_id' => 5,
            ],

            // Vịnh Hạ Long
            [
                'name' => 'Hạ Long Bay - Du Thuyền Sang Trọng - 3 ngày 2 đêm',
                'description' => 'Du thuyền 5 sao trên vịnh Hạ Long, tham quan hang Sửng Sốt, Thiên Cung, lặn biển ngắm san hô.',
                'price' => 8500000,
                'duration' => 3,
                'image' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800&h=600&fit=crop',
                'category_id' => 6,
            ],
            [
                'name' => 'Hạ Long - Hang Song Sốt & Thiên Cung - 2 ngày 1 đêm',
                'description' => 'Khám phá hang Sửng Sốt, Thiên Cung, Dau Go. Du thuyền trên vịnh, chèo thuyền kayak.',
                'price' => 5500000,
                'duration' => 2,
                'image' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800&h=600&fit=crop',
                'category_id' => 6,
            ],

            // Phú Quốc
            [
                'name' => 'Phú Quốc - Đảo Ngọc - 3 ngày 2 đêm',
                'description' => 'Bãi biển trắng, lặn biển ngắm san hô, thăm nhà tù Phú Quốc, tham gia câu cá ban đêm.',
                'price' => 5500000,
                'duration' => 3,
                'image' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=800&h=600&fit=crop',
                'category_id' => 7,
            ],
            [
                'name' => 'Phú Quốc - Lặn Biển & Khám Phá - 2 ngày 1 đêm',
                'description' => 'Lặn biển chuyên nghiệp, ngắm san hô, tentacles, thủy tức, tham quan chợ đêm, ăn hải sản tươi.',
                'price' => 4200000,
                'duration' => 2,
                'image' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=800&h=600&fit=crop',
                'category_id' => 7,
            ],

            // Sapa
            [
                'name' => 'Sapa - Trekking & Dân Tộc - 2 ngày 1 đêm',
                'description' => 'Trekking núi Fansipan, gặp gỡ người H\' Mông, người Dao, tham quan thị trấn Sapa, ngồi look out point.',
                'price' => 3500000,
                'duration' => 2,
                'image' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800&h=600&fit=crop',
                'category_id' => 8,
            ],
            [
                'name' => 'Sapa - Leo Fansipan - 3 ngày 2 đêm',
                'description' => 'Leo núi Fansipan cao nhất Đông Dương (3143m), trekking qua các bvillage H\' Mông, Dao. Cáp treo Fansipan.',
                'price' => 5200000,
                'duration' => 3,
                'image' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800&h=600&fit=crop',
                'category_id' => 8,
            ],
        ];

        foreach ($tours as $tour) {
            Tour::create($tour);
        }
    }
}
