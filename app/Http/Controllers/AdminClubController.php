<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdminClubFilterRequest;
use App\Models\Club;
use App\Services\ClubService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** Quản trị danh sách CLB dành cho Admin – uỷ quyền hoàn toàn cho ClubService. */
class AdminClubController extends Controller
{
    public function __construct(
        private readonly ClubService $clubService
    ) {}

    /** Danh sách CLB với bộ lọc trạng thái và tìm kiếm tên. */
    public function index(AdminClubFilterRequest $request): View
    {
        $filters = $request->only(['status', 'search']);
        $clubs   = $this->clubService->getClubsForAdmin($filters);

        return view('admin.clubs.index', [
            'clubs'          => $clubs,
            'currentStatus'  => $request->input('status', 'all'),
            'currentSearch'  => $request->input('search', ''),
            'statusCounts'   => $this->clubService->getStatusCounts(),
        ]);
    }

    /**
     * Chuyển đổi trạng thái active ↔ inactive của một CLB.
     * PATCH /admin/clubs/{clubId}/toggle-status
     */
    public function toggleStatus(int $clubId): RedirectResponse
    {
        $club = $this->clubService->toggleStatus($clubId);

        $label = $club->status === Club::STATUS_ACTIVE ? 'kích hoạt' : 'khoá';

        return redirect()
            ->route('admin.clubs.index')
            ->with('success', "Đã {$label} câu lạc bộ «{$club->name}» thành công.");
    }

    /**
     * Duyệt CLB đang ở trạng thái pending, chuyển sang active.
     * PATCH /admin/clubs/{clubId}/approve
     */
    public function approve(int $clubId): RedirectResponse
    {
        try {
            $club = $this->clubService->approveClub($clubId);

            return redirect()
                ->route('admin.clubs.index')
                ->with('success', "Đã duyệt câu lạc bộ «{$club->name}» thành công.");
        } catch (\InvalidArgumentException $e) {
            return redirect()
                ->route('admin.clubs.index')
                ->with('error', $e->getMessage());
        }
    }
}
