<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Tour;
use App\Models\Review;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Tạo tài khoản Admin
        User::updateOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name'     => 'Administrator',
                'email'    => 'admin@admin.com',
                'password' => Hash::make('password'),
                'role'     => 1,
            ]
        );

        // Tạo user mẫu
        User::updateOrCreate(
            ['email' => 'user@user.com'],
            [
                'name'     => 'Người dùng',
                'email'    => 'user@user.com',
                'password' => Hash::make('password'),
                'role'     => 0,
            ]
        );

        // Tạo categories mẫu
        $categories = [
            ['name' => 'Tour Biển', 'description' => 'Các tour du lịch biển đảo'],
            ['name' => 'Tour Núi', 'description' => 'Khám phá vùng núi hùng vĩ'],
            ['name' => 'Tour Thành Phố', 'description' => 'Tham quan các thành phố lớn'],
            ['name' => 'Tour Nước Ngoài', 'description' => 'Du lịch quốc tế'],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['name' => $cat['name']], $cat);
        }

        // Tạo tours mẫu
        $catBien = Category::where('name', 'Tour Biển')->first();
        $catNui  = Category::where('name', 'Tour Núi')->first();
        $catTP   = Category::where('name', 'Tour Thành Phố')->first();
        $catNN   = Category::where('name', 'Tour Nước Ngoài')->first();

        $tours = [
            [
                'name'        => 'Tour Phú Quốc 4N3Đ',
                'description' => 'Khám phá đảo ngọc Phú Quốc với bãi biển trong xanh, hải sản tươi ngon và nhiều hoạt động thú vị.',
                'price'       => 4500000,
                'duration'    => 4,
                'image'       => 'tours/phuquoc.png',
                'category_id' => $catBien?->id ?? 1,
            ],
            [
                'name'        => 'Tour Đà Lạt 3N2Đ',
                'description' => 'Thành phố ngàn hoa với khí hậu mát mẻ, những vườn hoa rực rỡ và cà phê thơm ngon.',
                'price'       => 2800000,
                'duration'    => 3,
                'image'       => 'tours/dalat.png',
                'category_id' => $catNui?->id ?? 2,
            ],
            [
                'name'        => 'Tour Hội An 2N1Đ',
                'description' => 'Thành phố cổ kính với đèn lồng lung linh, ẩm thực đặc sắc và kiến trúc độc đáo.',
                'price'       => 1800000,
                'duration'    => 2,
                'image'       => 'tours/hoian.png',
                'category_id' => $catTP?->id ?? 3,
            ],
            [
                'name'        => 'Tour Singapore 5N4Đ',
                'description' => 'Khám phá đảo quốc sư tử với Gardens by the Bay, Marina Bay Sands và ẩm thực đa dạng.',
                'price'       => 12000000,
                'duration'    => 5,
                'image'       => 'tours/singapore.png',
                'category_id' => $catNN?->id ?? 4,
            ],
            [
                'name'        => 'Tour Hạ Long 2N1Đ',
                'description' => 'Du ngoạn vịnh Hạ Long hùng vĩ với hàng nghìn đảo đá vôi thơ mộng.',
                'price'       => 2200000,
                'duration'    => 2,
                'image'       => 'tours/halong.png',
                'category_id' => $catBien?->id ?? 1,
            ],
            [
                'name'        => 'Tour Sapa 3N2Đ',
                'description' => 'Chinh phục đỉnh Fansipan và khám phá ruộng bậc thang tuyệt đẹp.',
                'price'       => 3200000,
                'duration'    => 3,
                'image'       => 'tours/sapa.png',
                'category_id' => $catNui?->id ?? 2,
            ],
        ];

        foreach ($tours as $tour) {
            Tour::updateOrCreate(['name' => $tour['name']], $tour);
        }

        // Tạo Dummy Reviews
        $allTours = Tour::all();
        $user = User::where('email', 'user@user.com')->first();
        if ($user && $allTours->count()) {
            foreach ($allTours as $t) {
                // Mỗi tour cho đại 1 review từ user
                Review::updateOrCreate(
                    ['user_id' => $user->id, 'tour_id' => $t->id],
                    [
                        'rating' => rand(4, 5),
                        'comment' => 'Tour này rất tuyệt vời, tôi đánh giá cao chuyến đi này!',
                    ]
                );
            }
        }

        $this->command->info('✅ Đã tạo: 2 users (admin + user), 4 categories, 6 tours và các reviews mẫu.');
        $this->command->info('📧 Admin: admin@admin.com | Mật khẩu: password');
        $this->command->info('📧 User:  user@user.com  | Mật khẩu: password');
    }
}
