<?php

namespace App\Http\Controllers;

use App\Enums\NguoiDungVaiTro;
use App\Http\Requests\BulkSuKienRequest;
use App\Http\Requests\ConfirmQrCheckInRequest;
use App\Http\Requests\SuKienRequest;
use App\Models\NguoiDung;
use App\Models\SuKien;
use App\Services\CauLacBoService;
use App\Services\SuKienService;
use Illuminate\Http\Request;

class SuKienController extends Controller
{
    protected SuKienService $suKienService;

    public function __construct(
        SuKienService $suKienService,
        protected CauLacBoService $cauLacBoService,
    ) {
        $this->suKienService = $suKienService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $clubId = $request->integer('ma_clb') ?: null;
        $user = $request->user() instanceof NguoiDung ? $request->user() : null;
        if ($clubId !== null && $user !== null && ! $this->cauLacBoService->canManageClub($user, $clubId)) {
            abort(403, 'Bạn không có quyền quản lý sự kiện của câu lạc bộ này.');
        }

        return view('sukien.index', [
            ...$this->suKienService->getIndexData(
                $request->query('trang_thai'),
                $request->query('q'),
                $request->boolean('marked'),
                $clubId,
            ),
            'managementNavigation' => $this->cauLacBoService->getManagementNavigationData(
                $clubId,
            ),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $clubId = $request->integer('ma_clb') ?: null;
        $user = $request->user() instanceof NguoiDung ? $request->user() : null;
        $this->authorizeEventManagement($user, $clubId, 'Bạn không có quyền tạo sự kiện cho câu lạc bộ này.');

        return view('sukien.create');
    }

    public function show(string $id)
    {
        return view('sukien.show', [
            'suKien' => $this->suKienService->getById($id),
        ]);
    }

    public function attendance(Request $request, string $id)
    {
        $event = $this->suKienService->getById($id);
        $user = $request->user() instanceof NguoiDung ? $request->user() : null;
        $this->authorizeEventManagement($user, $event->MaCLB, 'Bạn không có quyền quản lý điểm danh sự kiện của câu lạc bộ này.');

        return view('sukien.attendance', $this->suKienService->getAttendanceData($id));
    }

    public function attendanceData(Request $request, string $id)
    {
        $event = $this->suKienService->getById($id);
        $user = $request->user() instanceof NguoiDung ? $request->user() : null;
        $this->authorizeEventManagement($user, $event->MaCLB, 'Bạn không có quyền xem dữ liệu điểm danh sự kiện của câu lạc bộ này.');

        $data = $this->suKienService->getAttendanceData($id);

        return response()->json([
            'isOpen' => (bool) $data['suKien']->TrangThaiCheckIn,
            'qrUrl' => $data['qrUrl'],
            'backupCode' => $data['backupCode'],
            'stats' => $data['stats'],
            'checkedInList' => $data['checkedInList']->map(fn ($dk) => [
                'id' => $dk->MaDangKy,
                'name' => $dk->nguoiDung?->HoTen ?? 'Không rõ',
                'mssv' => $dk->nguoiDung?->MSSV ?? '—',
                'email' => $dk->nguoiDung?->Email ?? '—',
                'method' => $dk->PhuongThucCheckIn === 'MANUAL' ? 'Thủ công' : 'Tự quét QR',
                'methodCode' => $dk->PhuongThucCheckIn ?? 'QR_SELF',
                'checkedInAt' => $dk->ThoiGianCheckIn?->format('H:i:s d/m/Y') ?? '—',
            ])->values(),
            'pendingList' => $data['pendingList']->map(fn ($dk) => [
                'id' => $dk->MaDangKy,
                'name' => $dk->nguoiDung?->HoTen ?? 'Không rõ',
                'mssv' => $dk->nguoiDung?->MSSV ?? '—',
                'email' => $dk->nguoiDung?->Email ?? '—',
                'manualUrl' => route('sukien.attendance.manual', [$data['suKien']->MaSuKien, $dk->MaDangKy]),
            ])->values(),
        ]);
    }

    public function toggleCheckIn(Request $request, string $id)
    {
        $event = $this->suKienService->getById($id);
        $user = $request->user() instanceof NguoiDung ? $request->user() : null;
        $this->authorizeEventManagement($user, $event->MaCLB, 'Bạn không có quyền quản lý điểm danh sự kiện của câu lạc bộ này.');

        $updated = $this->suKienService->toggleCheckIn($id);
        $msg = $updated->TrangThaiCheckIn
            ? 'Đã mở phiên điểm danh QR cho sự kiện.'
            : 'Đã đóng phiên điểm danh QR cho sự kiện.';

        return redirect()->route('sukien.attendance', $id)->with('success', $msg);
    }

    public function regenerateQr(Request $request, string $id)
    {
        $event = $this->suKienService->getById($id);
        $user = $request->user() instanceof NguoiDung ? $request->user() : null;
        $this->authorizeEventManagement($user, $event->MaCLB, 'Bạn không có quyền quản lý điểm danh sự kiện của câu lạc bộ này.');

        $this->suKienService->regenerateQrToken($id);

        return redirect()->route('sukien.attendance', $id)
            ->with('success', 'Đã tạo mã QR mới cho sự kiện (mã cũ đã vô hiệu).');
    }

    public function manualCheckIn(Request $request, string $id, int $maDangKy)
    {
        $event = $this->suKienService->getById($id);
        $user = $request->user() instanceof NguoiDung ? $request->user() : null;
        $this->authorizeEventManagement($user, $event->MaCLB, 'Bạn không có quyền quản lý điểm danh sự kiện của câu lạc bộ này.');

        $this->suKienService->manualCheckIn($id, $maDangKy);

        return redirect()->route('sukien.attendance', $id)
            ->with('success', 'Đã xác nhận điểm danh thủ công thành công.');
    }

    public function qrCheckIn(Request $request, string $id, string $token)
    {
        $user = $request->user();
        if (! $user instanceof NguoiDung) {
            abort(403, 'Vui lòng đăng nhập bằng tài khoản sinh viên để điểm danh.');
        }

        if ($request->expectsJson()) {
            return $this->qrPreview($request, $id, $token);
        }

        if (view()->exists('sukien.qr_confirm')) {
            $data = $this->suKienService->getQrConfirmationData($id, $token, $user);

            if ($data['status'] !== 'ready') {
                return view('sukien.qr_result', $data);
            }

            return view('sukien.qr_confirm', $data);
        }

        $result = $this->suKienService->processQrCheckIn($id, $token, $user);

        return view('sukien.qr_result', $result);
    }

    public function qrPreview(Request $request, string $id, string $token)
    {
        $user = $request->user();
        if (! $user instanceof NguoiDung) {
            return response()->json([
                'status' => 'unauthenticated',
                'message' => 'Vui lòng đăng nhập bằng tài khoản sinh viên để điểm danh.',
            ], 403);
        }

        $data = $this->suKienService->getQrConfirmationData($id, $token, $user);
        $event = $data['event'];

        return response()->json([
            'status' => $data['status'],
            'message' => $data['message'],
            'confirmUrl' => route('sukien.qr.confirm', [$event->MaSuKien, $token]),
            'event' => [
                'id' => $event->MaSuKien,
                'tenSuKien' => $event->TenSuKien,
                'clb' => $event->cauLacBo?->TenCLB ?? 'Sự kiện chung',
                'diaDiem' => $event->DiaDiem ?: 'Chưa cập nhật',
                'thoiGianBatDau' => $event->ThoiGianBatDau?->format('H:i d/m/Y') ?? 'Chưa cập nhật',
                'thoiGianKetThuc' => $event->ThoiGianKetThuc?->format('H:i d/m/Y') ?? 'Chưa cập nhật',
                'loaiSuKien' => $event->LoaiSuKien?->label() ?? 'Không rõ',
                'soLuongToiDa' => $event->SoLuongToiDa,
            ],
            'user' => [
                'HoTen' => $user->HoTen ?? '',
                'MSSV' => $user->MSSV ?? '',
                'Email' => $user->Email ?? '',
                'SDT' => $user->SDT ?? '',
                'Khoa' => $user->Khoa ?? '',
                'Nganh' => $user->Nganh ?? '',
                'KhoaHoc' => $user->KhoaHoc ?? '',
            ],
            'checkedInAt' => isset($data['dangKy'])
                ? ($data['dangKy']->ThoiGianCheckIn?->format('H:i:s d/m/Y') ?? '—')
                : null,
        ]);
    }

    public function confirmQrCheckIn(ConfirmQrCheckInRequest $request, string $id, string $token)
    {
        $user = $request->user();
        if (! $user instanceof NguoiDung) {
            abort(403, 'Vui lòng đăng nhập bằng tài khoản sinh viên để điểm danh.');
        }

        $result = $this->suKienService->processQrCheckIn($id, $token, $user, $request->validated());

        if ($request->expectsJson()) {
            $dangKy = $result['dangKy'] ?? null;
            $event = $result['event'];

            return response()->json([
                'status' => $result['status'],
                'message' => $result['message'],
                'checkedInAt' => $dangKy?->ThoiGianCheckIn?->format('H:i:s d/m/Y'),
                'historyItem' => $dangKy ? [
                    'id' => $dangKy->MaDangKy,
                    'tenSuKien' => $event->TenSuKien,
                    'clb' => $event->cauLacBo?->TenCLB ?? 'Sự kiện chung',
                    'clubCode' => $event->MaCLB ? 'CLB-'.str_pad((string) $event->MaCLB, 4, '0', STR_PAD_LEFT) : null,
                    'diaDiem' => $event->DiaDiem ?: 'Chưa cập nhật',
                    'loaiSuKien' => $event->LoaiSuKien?->label() ?? 'Sự kiện',
                    'thoiGianCheckIn' => $dangKy->ThoiGianCheckIn?->format('H:i:s d/m/Y') ?? '—',
                    'checkInTime' => $dangKy->ThoiGianCheckIn?->format('H:i:s') ?? '—',
                    'checkInDate' => $dangKy->ThoiGianCheckIn?->format('d/m/Y') ?? '—',
                    'phuongThuc' => $dangKy->PhuongThucCheckIn === 'MANUAL' ? 'Thủ công' : 'Tự quét QR',
                    'methodCode' => $dangKy->PhuongThucCheckIn ?? 'QR_SELF',
                    'eventUrl' => route('sukien.show', $event->MaSuKien),
                ] : null,
            ]);
        }

        return view('sukien.qr_result', $result);
    }

    public function qrScanner(Request $request)
    {
        $user = $request->user() instanceof NguoiDung ? $request->user() : null;

        return view('sukien.qr_scanner', $this->suKienService->getQrScannerData($user));
    }

    public function resolveQrCode(Request $request)
    {
        $user = $request->user();
        if (! $user instanceof NguoiDung) {
            return response()->json([
                'status' => 'unauthenticated',
                'message' => 'Vui lòng đăng nhập bằng tài khoản sinh viên để điểm danh.',
            ], 403);
        }

        $code = (string) $request->input('code', '');
        $resolved = $this->suKienService->resolveQrInput($code);

        if ($resolved === null) {
            return response()->json([
                'status' => 'not_found',
                'message' => 'Mã Token / đường dẫn QR không hợp lệ hoặc không thuộc sự kiện nào trên hệ thống.',
            ], 404);
        }

        return response()->json([
            'status' => 'found',
            'previewUrl' => $resolved['previewUrl'],
            'eventId' => $resolved['eventId'],
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SuKienRequest $request)
    {
        $clubId = $request->integer('MaCLB') ?: null;
        $user = $request->user() instanceof NguoiDung ? $request->user() : null;
        $this->authorizeEventManagement($user, $clubId, 'Bạn không có quyền tạo sự kiện cho câu lạc bộ này.');

        $event = $this->suKienService->create($request->validated());

        return redirect()->route('sukien.index', $event->MaCLB ? ['ma_clb' => $event->MaCLB] : [])
            ->with('success', 'Đã thêm sự kiện thành công!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, string $id)
    {
        $event = $this->suKienService->getById($id);
        $user = $request->user() instanceof NguoiDung ? $request->user() : null;
        $this->authorizeEventManagement($user, $event->MaCLB, 'Bạn không có quyền chỉnh sửa sự kiện của câu lạc bộ này.');

        return view('sukien.edit', $this->suKienService->getEditData($id));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SuKienRequest $request, string $id)
    {
        $event = $this->suKienService->getById($id);
        $user = $request->user() instanceof NguoiDung ? $request->user() : null;
        $this->authorizeEventManagement($user, $event->MaCLB, 'Bạn không có quyền cập nhật sự kiện của câu lạc bộ này.');

        if ($request->exists('MaCLB')) {
            $newClubId = $request->integer('MaCLB') ?: null;
            if ($newClubId !== $event->MaCLB) {
                $this->authorizeEventManagement($user, $newClubId, 'Bạn không có quyền chuyển sự kiện sang câu lạc bộ này.');
            }
        }

        $updatedEvent = $this->suKienService->update($id, $request->validated());

        return redirect()->route('sukien.index', $updatedEvent->MaCLB ? ['ma_clb' => $updatedEvent->MaCLB] : [])
            ->with('success', 'Đã cập nhật sự kiện thành công!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        $event = $this->suKienService->getById($id);
        $user = $request->user() instanceof NguoiDung ? $request->user() : null;
        $this->authorizeEventManagement($user, $event->MaCLB, 'Bạn không có quyền xóa sự kiện của câu lạc bộ này.');

        $clubId = $this->suKienService->deleteAndGetClubId($id);

        return redirect()->route('sukien.index', $clubId ? ['ma_clb' => $clubId] : [])
            ->with('success', 'Đã xóa sự kiện thành công!');
    }

    public function bulk(BulkSuKienRequest $request)
    {
        $user = $request->user() instanceof NguoiDung ? $request->user() : null;
        $validated = $request->validated();
        $events = SuKien::query()->whereIn('MaSuKien', $validated['event_ids'])->get();

        foreach ($events as $event) {
            $this->authorizeEventManagement($user, $event->MaCLB, 'Bạn không có quyền thực hiện thao tác hàng loạt trên sự kiện này.');
        }

        $message = $this->suKienService->performBulkAction(
            $validated['event_ids'],
            $validated['action'],
        );

        return redirect()->route('sukien.index', $request->only('trang_thai', 'marked', 'q', 'page', 'ma_clb'))
            ->with('success', $message);
    }

    private function authorizeEventManagement(?NguoiDung $user, ?int $clubId, string $forbiddenMessage): void
    {
        if ($user === null) {
            abort(403, $forbiddenMessage);
        }

        if ($clubId === null) {
            if ($user->VaiTro !== NguoiDungVaiTro::ADMIN) {
                abort(403, 'Chỉ Quản trị viên mới có quyền thao tác trên sự kiện chung.');
            }

            return;
        }

        if (! $this->cauLacBoService->canManageClub($user, $clubId)) {
            abort(403, $forbiddenMessage);
        }
    }
}
