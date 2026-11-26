<?php

namespace Tests\Feature;

use App\Enums\NguoiDungTrangThai;
use App\Enums\NguoiDungVaiTro;
use App\Enums\SuKienLoai;
use App\Enums\TrangThaiDangKy;
use App\Models\CauLacBo;
use App\Models\DangKy;
use App\Models\NguoiDung;
use App\Models\SuKien;
use App\Models\ThanhVienCLB;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class QrCheckInTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $username, string $mssv, string $email): NguoiDung
    {
        return NguoiDung::create([
            'TenTaiKhoan' => $username,
            'MatKhauHash' => Hash::make('password123'),
            'MSSV' => $mssv,
            'HoTen' => 'Sinh viên ' . $mssv,
            'Email' => $email,
            'NgaySinh' => '2004-01-01',
            'VaiTro' => NguoiDungVaiTro::USER,
            'TrangThai' => NguoiDungTrangThai::HOAT_DONG,
        ]);
    }

    public function test_manager_can_open_attendance_and_qr_checkin_verifies_registration(): void
    {
        $manager = $this->createUser('manager_qr', '22520001', 'manager@uit.edu.vn');
        $registered = $this->createUser('sv_reg', '22520002', 'reg@uit.edu.vn');
        $unregistered = $this->createUser('sv_unreg', '22520003', 'unreg@uit.edu.vn');

        $club = CauLacBo::create([
            'TenCLB' => 'CLB Công nghệ Test',
            'TrangThai' => 'DANG_HOAT_DONG',
            'NgayTao' => now(),
        ]);

        ThanhVienCLB::create([
            'MaCLB' => $club->MaCLB,
            'MaNguoiDung' => $manager->MaNguoiDung,
            'ChucVu' => 'CHU_NHIEM',
            'NgayThamGia' => now(),
            'TrangThai' => 'DANG_HOAT_DONG',
        ]);

        $event = SuKien::create([
            'TenSuKien' => 'Hội thảo AI & Ứng dụng',
            'SoLuongToiDa' => 50,
            'ThoiGianMoDangKy' => now()->subDay(),
            'ThoiGianDongDangKy' => now()->addDay(),
            'ThoiGianBatDau' => now(),
            'ThoiGianKetThuc' => now()->addHours(3),
            'LoaiSuKien' => SuKienLoai::CONG_KHAI->value,
            'MaCLB' => $club->MaCLB,
        ]);

        DangKy::create([
            'MaNguoiDung' => $registered->MaNguoiDung,
            'MaSuKien' => $event->MaSuKien,
            'TrangThai' => TrangThaiDangKy::DA_XAC_NHAN,
            'NgayDangKy' => now(),
        ]);

        $this->actingAs($manager)
            ->get(route('sukien.attendance', $event->MaSuKien))
            ->assertOk()
            ->assertSee('Hội thảo AI & Ứng dụng');

        $event->refresh();
        $this->assertNotEmpty($event->QRCheckInSecret);
        $this->assertFalse($event->TrangThaiCheckIn);

        $qrUrl = route('sukien.qr.checkin', [$event->MaSuKien, $event->QRCheckInSecret]);

        $this->actingAs($registered)
            ->get($qrUrl)
            ->assertOk()
            ->assertSee('Phiên điểm danh đang đóng');

        $this->actingAs($manager)
            ->post(route('sukien.attendance.toggle', $event->MaSuKien))
            ->assertRedirect(route('sukien.attendance', $event->MaSuKien));

        $this->actingAs($unregistered)
            ->get($qrUrl)
            ->assertOk()
            ->assertSee('Chưa có trong danh sách đăng ký');

        $this->assertDatabaseMissing('dang_kies', [
            'MaNguoiDung' => $unregistered->MaNguoiDung,
            'MaSuKien' => $event->MaSuKien,
        ]);

        $this->actingAs($registered)
            ->get($qrUrl)
            ->assertOk()
            ->assertSee('Điểm danh thành công!');

        $this->assertDatabaseHas('dang_kies', [
            'MaNguoiDung' => $registered->MaNguoiDung,
            'MaSuKien' => $event->MaSuKien,
            'TrangThai' => TrangThaiDangKy::DA_CHECK_IN->value,
            'PhuongThucCheckIn' => 'QR_SELF',
        ]);

        $this->actingAs($registered)
            ->get($qrUrl)
            ->assertOk()
            ->assertSee('Đã điểm danh trước đó');

        $this->actingAs($manager)
            ->getJson(route('sukien.attendance.data', $event->MaSuKien))
            ->assertOk()
            ->assertJsonPath('stats.checkedIn', 1)
            ->assertJsonPath('stats.qrSelf', 1)
            ->assertJsonPath('checkedInList.0.mssv', '22520002');
    }

    public function test_guest_scanning_qr_is_redirected_to_login(): void
    {
        $event = SuKien::create([
            'TenSuKien' => 'Workshop Laravel',
            'SoLuongToiDa' => 30,
            'ThoiGianMoDangKy' => now()->subDay(),
            'ThoiGianDongDangKy' => now()->addDay(),
            'ThoiGianBatDau' => now(),
            'ThoiGianKetThuc' => now()->addHours(2),
            'LoaiSuKien' => SuKienLoai::CONG_KHAI->value,
            'QRCheckInSecret' => 'test-secret-token',
            'TrangThaiCheckIn' => true,
        ]);

        $this->get(route('sukien.qr.checkin', [$event->MaSuKien, 'test-secret-token']))
            ->assertRedirect(route('login'));
    }
}
