<?php

namespace Database\Seeders;

use App\Models\Ban;
use App\Models\Club;
use App\Models\ClubCategory;
use App\Models\ClubMember;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Seeder dữ liệu mẫu cho module Câu lạc bộ (dùng để demo & kiểm thử).
 */
class ClubSeeder extends Seeder
{
    public function run(): void
    {
        // -------- Thể loại CLB --------
        $categories = [
            ['name' => 'Học thuật & Nghiên cứu', 'slug' => 'hoc-thuat',  'icon' => 'bi-book'],
            ['name' => 'Thể thao',               'slug' => 'the-thao',   'icon' => 'bi-trophy'],
            ['name' => 'Văn nghệ & Nghệ thuật',  'slug' => 'van-nghe',   'icon' => 'bi-music-note-beamed'],
            ['name' => 'Tình nguyện & Cộng đồng','slug' => 'tinh-nguyen','icon' => 'bi-heart'],
            ['name' => 'Công nghệ & Lập trình',  'slug' => 'cong-nghe',  'icon' => 'bi-cpu'],
        ];

        foreach ($categories as $cat) {
            ClubCategory::firstOrCreate(['slug' => $cat['slug']], $cat);
        }

        // -------- Dữ liệu CLB mẫu --------
        $clubs = [
            [
                'category_slug'     => 'cong-nghe',
                'name'              => 'CLB Lập trình UIT',
                'short_description' => 'Nơi hội tụ của những lập trình viên đam mê code và giải thuật.',
                'description'       => "CLB Lập trình UIT được thành lập năm 2015, là một trong những CLB lớn và uy tín nhất trường.\n\nChúng tôi tổ chức các buổi workshop về thuật toán, thi lập trình, hackathon và nhiều hoạt động học thuật khác.\n\nMục tiêu: đào tạo những lập trình viên xuất sắc, sẵn sàng cho thị trường việc làm.",
                'founded_year'      => '2015',
                'member_count'      => 320,
                'email'             => 'lap-trinh@uit.edu.vn',
                'facebook_url'      => 'https://facebook.com',
            ],
            [
                'category_slug'     => 'hoc-thuat',
                'name'              => 'CLB Khoa học Máy tính',
                'short_description' => 'Nghiên cứu chuyên sâu về AI, Machine Learning và Khoa học dữ liệu.',
                'description'       => "CLB Khoa học Máy tính tập trung vào nghiên cứu các lĩnh vực tiên tiến như AI, Deep Learning, Big Data.\n\nThành viên được tham gia vào các đề tài nghiên cứu khoa học cùng giảng viên và trao đổi với chuyên gia trong ngành.",
                'founded_year'      => '2018',
                'member_count'      => 180,
                'email'             => 'khmt@uit.edu.vn',
                'facebook_url'      => 'https://facebook.com',
            ],
            [
                'category_slug'     => 'the-thao',
                'name'              => 'CLB Cầu lông UIT',
                'short_description' => 'Rèn luyện sức khoẻ và tinh thần thể thao qua môn cầu lông.',
                'description'       => "CLB Cầu lông UIT hoạt động thường xuyên với các buổi tập hàng tuần tại sân thể thao trường.\n\nCLB đã giành nhiều thành tích cao trong các giải thi đấu cấp trường và khu vực.",
                'founded_year'      => '2012',
                'member_count'      => 95,
                'email'             => null,
                'facebook_url'      => 'https://facebook.com',
            ],
            [
                'category_slug'     => 'van-nghe',
                'name'              => 'CLB Âm nhạc & Văn nghệ',
                'short_description' => 'Sân chơi sáng tạo cho những tâm hồn yêu nghệ thuật và âm nhạc.',
                'description'       => "CLB Âm nhạc & Văn nghệ UIT là nơi sinh viên thể hiện tài năng ca hát, nhảy múa, guitar, và nhiều bộ môn nghệ thuật khác.\n\nCLB tổ chức các đêm nhạc hàng kỳ và tham gia biểu diễn trong các sự kiện lớn của trường.",
                'founded_year'      => '2014',
                'member_count'      => 140,
                'email'             => 'amnhac@uit.edu.vn',
                'facebook_url'      => null,
            ],
            [
                'category_slug'     => 'tinh-nguyen',
                'name'              => 'CLB Tình nguyện Xanh',
                'short_description' => 'Kết nối trái tim nhân ái, lan toả yêu thương đến cộng đồng.',
                'description'       => "CLB Tình nguyện Xanh thực hiện các hoạt động thiện nguyện như hỗ trợ trẻ em vùng khó khăn, dạy học miễn phí và các chiến dịch môi trường.\n\nTham gia CLB là cách để bạn vừa học tập vừa cống hiến cho xã hội.",
                'founded_year'      => '2016',
                'member_count'      => 210,
                'email'             => 'tinhnguyen@uit.edu.vn',
                'facebook_url'      => 'https://facebook.com',
            ],
            [
                'category_slug'     => 'cong-nghe',
                'name'              => 'CLB Phát triển Game',
                'short_description' => 'Thiết kế và phát triển các tựa game từ indie đến mobile.',
                'description'       => "CLB Phát triển Game UIT là nơi sinh viên học cách thiết kế game, lập trình bằng Unity/Godot, vẽ đồ hoạ 2D/3D.\n\nCLB định kỳ tổ chức Game Jam và ra mắt các sản phẩm game do sinh viên tự làm.",
                'founded_year'      => '2020',
                'member_count'      => 75,
                'email'             => null,
                'facebook_url'      => 'https://facebook.com',
            ],
        ];

        foreach ($clubs as $data) {
            $category = ClubCategory::where('slug', $data['category_slug'])->first();

            $club = Club::firstOrCreate(
                ['slug' => Str::slug($data['name'])],
                [
                    'club_category_id'  => $category->id,
                    'name'              => $data['name'],
                    'short_description' => $data['short_description'],
                    'description'       => $data['description'],
                    'founded_year'      => $data['founded_year'],
                    'member_count'      => $data['member_count'],
                    'email'             => $data['email'],
                    'facebook_url'      => $data['facebook_url'],
                    'status'            => 'active',
                ]
            );

            // Tạo ban chủ nhiệm mẫu cho mỗi CLB
            $positions = [
                ['position' => 'Chủ nhiệm CLB',       'sort_order' => 1],
                ['position' => 'Phó chủ nhiệm',        'sort_order' => 2],
                ['position' => 'Thư ký',               'sort_order' => 3],
            ];

            foreach ($positions as $i => $pos) {
                ClubMember::firstOrCreate(
                    ['club_id' => $club->id, 'position' => $pos['position']],
                    [
                        'full_name'     => 'Nguyễn Văn ' . chr(65 + $i),
                        'email'         => 'member' . ($i + 1) . '@uit.edu.vn',
                        'is_board'      => true,
                        'sort_order'    => $pos['sort_order'],
                        'academic_year' => '2024-2025',
                        'avatar'        => null,
                        'joined_at'     => now()->subMonths(6),
                        'status'        => 'active',
                    ]
                );
            }

            // Tạo ban mẫu cho mỗi CLB
            $banNames = ['Ban Kỹ thuật', 'Ban Truyền thông', 'Ban Nội dung'];
            $createdBans = [];
            foreach ($banNames as $banName) {
                $createdBans[] = Ban::firstOrCreate(
                    ['club_id' => $club->id, 'name' => $banName],
                    ['description' => null]
                );
            }

            // Gán thành viên ban chủ nhiệm vào ban (mỗi thành viên vào 1 ban theo thứ tự)
            $boardMembers = ClubMember::where('club_id', $club->id)->where('is_board', true)->get();
            foreach ($boardMembers as $index => $member) {
                if (isset($createdBans[$index])) {
                    $member->bans()->syncWithoutDetaching([$createdBans[$index]->id]);
                }
            }
        }
    }
}
