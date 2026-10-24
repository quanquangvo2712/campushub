<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateMemberRoleRequest;
use App\Services\ClubService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** Quản lý thành viên nội bộ CLB – uỷ quyền hoàn toàn cho ClubService. */
class ClubMemberController extends Controller
{
    public function __construct(
        private readonly ClubService $clubService
    ) {}

    /** Danh sách thành viên của CLB. TODO: thêm middleware auth khi có Auth module. */
    public function index(int $clubId): View
    {
        $club    = $this->clubService->getClubById($clubId);
        $members = $this->clubService->getClubMembersForManager($clubId);

        return view('clubs.manage.members.index', compact('club', 'members'));
    }

    /** Cập nhật chức vụ và vai trò ban chủ nhiệm của một thành viên. */
    public function updateRole(
        UpdateMemberRoleRequest $request,
        int $clubId,
        int $memberId
    ): RedirectResponse {
        $this->clubService->updateMemberRole(
            memberId: $memberId,
            clubId:   $clubId,
            data:     $request->validated()
        );

        return redirect()
            ->route('manage.clubs.members.index', $clubId)
            ->with('success', 'Đã cập nhật vai trò thành viên thành công.');
    }

    /** Xoá thành viên khỏi CLB. */
    public function destroy(int $clubId, int $memberId): RedirectResponse
    {
        $this->clubService->removeMember(
            memberId: $memberId,
            clubId:   $clubId
        );

        return redirect()
            ->route('manage.clubs.members.index', $clubId)
            ->with('success', 'Đã xoá thành viên khỏi câu lạc bộ.');
    }
}
