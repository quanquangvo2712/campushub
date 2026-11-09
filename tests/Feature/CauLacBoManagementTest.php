<?php

namespace Tests\Feature;

use App\Models\CauLacBo;
use App\Models\SuKien;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CauLacBoManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_management_page_shows_club_summary_and_creates_a_club(): void
    {
        $this->get(route('caulacbo.index'))
            ->assertOk()
            ->assertSee('Quản lý Câu lạc bộ của bạn')
            ->assertSee('Tạo Câu lạc bộ Mới')
            ->assertSee('Bộ câu lạc bộ')
            ->assertDontSee('Quản lý Sự kiện')
            ->assertSee('Danh sách câu lạc bộ')
            ->assertSee('CLB ĐANG ĐIỀU HÀNH')
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('type="file" name="URLLogo"', false)
            ->assertSee('type="file" name="URLAnhNen"', false)
            ->assertSee('Chọn logo từ thiết bị')
            ->assertSee('Chọn ảnh nền từ thiết bị')
            ->assertDontSee('URL logo')
            ->assertDontSee('URL ảnh nền')
            ->assertSee('Cùng UniClub tạo nên những sự kiện đáng nhớ')
            ->assertSee('Quản lý câu lạc bộ')
            ->assertDontSee('Danh sách sự kiện</a>', false)
            ->assertDontSee('Hệ thống đang hoạt động')
            ->assertSee('Chưa có câu lạc bộ nào');

        $response = $this->post(route('caulacbo.store'), [
            'TenCLB' => 'Câu lạc bộ Tình nguyện',
            'MoTa' => 'Hoạt động cộng đồng',
            'TrangThai' => 'DANG_HOAT_DONG',
            'MaDanhMucCLB' => 3,
        ])->assertRedirect(route('caulacbo.index').'#club-1');

        $this->get(route('caulacbo.index'))
            ->assertOk()
            ->assertSee('Câu lạc bộ Tình nguyện')
            ->assertSee('id="club-1"', false)
            ->assertSee('Danh mục #3')
            ->assertSee('DANG HOAT DONG')
            ->assertSee('Hiển thị 1–1 trong 1 câu lạc bộ')
            ->assertSee(route('sukien.create', ['ma_clb' => 1]), false);
    }

    public function test_club_logo_and_cover_can_be_uploaded_and_replaced(): void
    {
        Storage::fake('public');

        $this->post(route('caulacbo.store'), [
            'TenCLB' => 'CLB có ảnh',
            'URLLogo' => UploadedFile::fake()->create('logo.png', 100, 'image/png'),
            'URLAnhNen' => UploadedFile::fake()->create('cover.jpg', 100, 'image/jpeg'),
        ])->assertRedirect(route('caulacbo.index').'#club-1');

        $club = CauLacBo::query()->findOrFail(1);
        $firstLogoPath = ltrim(substr(parse_url($club->URLLogo, PHP_URL_PATH), strlen('/storage/')), '/');
        $firstCoverPath = ltrim(substr(parse_url($club->URLAnhNen, PHP_URL_PATH), strlen('/storage/')), '/');
        Storage::disk('public')->assertExists($firstLogoPath);
        Storage::disk('public')->assertExists($firstCoverPath);

        $this->put(route('caulacbo.update', $club->MaCLB), [
            'TenCLB' => $club->TenCLB,
            'URLLogo' => UploadedFile::fake()->create('replacement.png', 100, 'image/png'),
        ])->assertRedirect(route('caulacbo.index'));

        $club->refresh();
        $secondLogoPath = ltrim(substr(parse_url($club->URLLogo, PHP_URL_PATH), strlen('/storage/')), '/');
        $coverPath = ltrim(substr(parse_url($club->URLAnhNen, PHP_URL_PATH), strlen('/storage/')), '/');

        $this->assertNotSame($firstLogoPath, $secondLogoPath);
        Storage::disk('public')->assertExists($secondLogoPath);
        Storage::disk('public')->assertMissing($firstLogoPath);
        Storage::disk('public')->assertExists($coverPath);
        $this->assertSame($firstCoverPath, $coverPath);
    }

    public function test_club_upload_rejects_non_image_files(): void
    {
        Storage::fake('public');

        $this->from(route('caulacbo.index'))->post(route('caulacbo.store'), [
            'TenCLB' => 'CLB ảnh lỗi',
            'URLLogo' => UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'),
        ])->assertRedirect(route('caulacbo.index'))
            ->assertSessionHasErrors('URLLogo');

        $this->assertDatabaseMissing('cau_lac_bos', ['TenCLB' => 'CLB ảnh lỗi']);
        Storage::disk('public')->assertDirectoryEmpty('clubs/logos');
    }

    public function test_club_page_search_filter_update_and_delete_work(): void
    {
        $club = CauLacBo::create([
            'TenCLB' => 'Câu lạc bộ Công nghệ',
            'TrangThai' => 'DANG_HOAT_DONG',
            'MaDanhMucCLB' => 5,
        ]);
        $event = SuKien::create([
            'TenSuKien' => 'Sự kiện của CLB Công nghệ',
            'SoLuongToiDa' => 35,
            'ThoiGianBatDau' => '2026-11-06 09:00:00',
            'ThoiGianKetThuc' => '2026-11-06 11:00:00',
            'TrangThai' => 'SAP_DIEN_RA',
            'MaCLB' => $club->MaCLB,
        ]);
        CauLacBo::create([
            'TenCLB' => 'Câu lạc bộ Âm nhạc',
            'TrangThai' => 'TAM_DUNG',
            'MaDanhMucCLB' => 8,
        ]);

        $this->get(route('caulacbo.index', ['q' => 'Công nghệ']))
            ->assertOk()
            ->assertSee('Câu lạc bộ Công nghệ')
            ->assertDontSee('Câu lạc bộ Âm nhạc');

        $this->get(route('caulacbo.index', ['filter' => 'active']))
            ->assertOk()
            ->assertSee('Câu lạc bộ Công nghệ')
            ->assertDontSee('Câu lạc bộ Âm nhạc');

        $this->get(route('caulacbo.index', ['category' => 8]))
            ->assertOk()
            ->assertSee('Câu lạc bộ Âm nhạc')
            ->assertDontSee('Câu lạc bộ Công nghệ');

        $this->put(route('caulacbo.update', $club->MaCLB), [
            'TenCLB' => 'Câu lạc bộ Công nghệ mới',
            'TrangThai' => 'TAM_DUNG',
        ])->assertRedirect(route('caulacbo.index'));

        $this->assertDatabaseHas('cau_lac_bos', [
            'MaCLB' => $club->MaCLB,
            'TenCLB' => 'Câu lạc bộ Công nghệ mới',
        ]);

        $this->delete(route('caulacbo.destroy', $club->MaCLB))
            ->assertRedirect(route('caulacbo.index'));

        $this->assertDatabaseMissing('cau_lac_bos', ['MaCLB' => $club->MaCLB]);
        $this->assertDatabaseHas('su_kiens', [
            'MaSuKien' => $event->MaSuKien,
            'MaCLB' => null,
        ]);
    }

    public function test_club_card_shows_real_related_events_and_event_list_can_be_filtered_by_club(): void
    {
        $club = CauLacBo::create([
            'TenCLB' => 'Câu lạc bộ Khoa học',
            'TrangThai' => 'DANG_HOAT_DONG',
        ]);
        $otherClub = CauLacBo::create([
            'TenCLB' => 'Câu lạc bộ Ngoại ngữ',
            'TrangThai' => 'DANG_HOAT_DONG',
        ]);
        $event = SuKien::create([
            'TenSuKien' => 'Workshop nghiên cứu',
            'SoLuongToiDa' => 35,
            'ThoiGianBatDau' => '2026-11-06 09:00:00',
            'ThoiGianKetThuc' => '2026-11-06 11:00:00',
            'TrangThai' => 'SAP_DIEN_RA',
            'MaCLB' => $club->MaCLB,
        ]);
        SuKien::create([
            'TenSuKien' => 'Buổi sinh hoạt ngoại ngữ',
            'SoLuongToiDa' => 25,
            'ThoiGianBatDau' => '2026-11-07 09:00:00',
            'ThoiGianKetThuc' => '2026-11-07 11:00:00',
            'TrangThai' => 'SAP_DIEN_RA',
            'MaCLB' => $otherClub->MaCLB,
        ]);

        $this->get(route('caulacbo.index'))
            ->assertOk()
            ->assertSee('Workshop nghiên cứu')
            ->assertSee('1 TỔNG CỘNG')
            ->assertSee(route('sukien.index', ['ma_clb' => $club->MaCLB]), false);

        $this->get(route('sukien.index', ['ma_clb' => $club->MaCLB]))
            ->assertOk()
            ->assertSee('Danh sách sự kiện thuộc CLB #'.$club->MaCLB)
            ->assertSee('<strong>1 <span>sự kiện đang quản lý</span></strong>', false)
            ->assertSee('Tổng 1 sự kiện trong hệ thống')
            ->assertSee('Workshop nghiên cứu')
            ->assertDontSee('Buổi sinh hoạt ngoại ngữ')
            ->assertSee('ma_clb='.$club->MaCLB.'&amp;trang_thai=SAP_DIEN_RA', false)
            ->assertSee(route('sukien.create', ['ma_clb' => $club->MaCLB]), false)
            ->assertSee('data-select-all', false)
            ->assertSee('Chỉnh sửa')
            ->assertSee('Xóa');
    }

    public function test_events_can_be_created_updated_and_deleted_from_a_clubs_event_list(): void
    {
        $club = CauLacBo::create([
            'TenCLB' => 'Câu lạc bộ Thiết kế',
            'TrangThai' => 'DANG_HOAT_DONG',
        ]);
        $listUrl = route('sukien.index', ['ma_clb' => $club->MaCLB]);

        $this->post(route('sukien.store'), [
            'TenSuKien' => 'Workshop Thiết kế',
            'SoLuongToiDa' => 40,
            'ThoiGianBatDau' => '2026-11-10 09:00:00',
            'ThoiGianKetThuc' => '2026-11-10 11:00:00',
            'TrangThai' => 'CHUA_MO_DANG_KY',
            'MaCLB' => $club->MaCLB,
        ])->assertRedirect($listUrl);

        $event = SuKien::query()->where('TenSuKien', 'Workshop Thiết kế')->firstOrFail();
        $this->assertDatabaseHas('su_kiens', [
            'MaSuKien' => $event->MaSuKien,
            'MaCLB' => $club->MaCLB,
        ]);

        $this->put(route('sukien.update', $event->MaSuKien), [
            'TenSuKien' => 'Workshop Thiết kế cập nhật',
            'SoLuongToiDa' => 45,
            'ThoiGianBatDau' => '2026-11-10 09:00:00',
            'ThoiGianKetThuc' => '2026-11-10 11:00:00',
            'TrangThai' => 'DANG_MO_DANG_KY',
            'MaCLB' => $club->MaCLB,
        ])->assertRedirect($listUrl);

        $this->assertDatabaseHas('su_kiens', [
            'MaSuKien' => $event->MaSuKien,
            'TenSuKien' => 'Workshop Thiết kế cập nhật',
        ]);

        $this->delete(route('sukien.destroy', $event->MaSuKien))
            ->assertRedirect($listUrl);
        $this->assertDatabaseMissing('su_kiens', ['MaSuKien' => $event->MaSuKien]);
    }
}
