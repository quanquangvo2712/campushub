<?php

namespace App\Http\Controllers;

use App\Http\Requests\BanRequest;
use App\Http\Requests\OnboardMemberRequest;
use App\Http\Requests\SyncMemberBansRequest;
use App\Services\ClubService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** Quản lý ban trực thuộc CLB và phân ban thành viên (UC7). */
class ClubBanController extends Controller
{
    public function __construct(
        private readonly ClubService $clubService
    ) {}

    /** Danh sách ban trực thuộc CLB. */
    public function index(int $clubId): View
    {
        $club = $this->clubService->getClubById($clubId);
        $bans = $this->clubService->getBansByClub($clubId);

        return view('clubs.manage.bans.index', compact('club', 'bans'));
    }

    /** Lưu ban mới vào CLB. */
    public function store(BanRequest $request, int $clubId): RedirectResponse
    {
        $this->clubService->createBan($clubId, $request->validated());

        return redirect()
            ->route('manage.clubs.bans.index', $clubId)
            ->with('success', 'Đã thêm ban thành công.');
    }

    /** Cập nhật thông tin ban. */
    public function update(BanRequest $request, int $clubId, int $banId): RedirectResponse
    {
        $this->clubService->updateBan($banId, $clubId, $request->validated());

        return redirect()
            ->route('manage.clubs.bans.index', $clubId)
            ->with('success', 'Đã cập nhật ban thành công.');
    }

    /** Xoá ban khỏi CLB. */
    public function destroy(int $clubId, int $banId): RedirectResponse
    {
        $this->clubService->deleteBan($banId, $clubId);

        return redirect()
            ->route('manage.clubs.bans.index', $clubId)
            ->with('success', 'Đã xoá ban thành công.');
    }

    /** Cập nhật danh sách ban được phân cho một thành viên (sync). */
    public function syncMemberBans(SyncMemberBansRequest $request, int $clubId, int $memberId): RedirectResponse
    {
        $this->clubService->syncMemberBans(
            memberId: $memberId,
            clubId:   $clubId,
            banIds:   $request->validated()['ban_ids'] ?? []
        );

        return redirect()
            ->route('manage.clubs.members.index', $clubId)
            ->with('success', 'Đã cập nhật phân ban thành viên thành công.');
    }

    /** Tiếp nhận thành viên mới vào CLB và phân ban (UC7). */
    public function onboard(OnboardMemberRequest $request, int $clubId): RedirectResponse
    {
        try {
            $this->clubService->onboardMember($clubId, $request->validated());

            return redirect()
                ->route('manage.clubs.members.index', $clubId)
                ->with('success', 'Đã tiếp nhận thành viên mới vào CLB thành công.');
        } catch (\InvalidArgumentException $e) {
            return redirect()
                ->route('manage.clubs.members.index', $clubId)
                ->with('error', $e->getMessage());
        }
    }
}

