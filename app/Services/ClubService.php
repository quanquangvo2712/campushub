<?php

namespace App\Services;

use App\Models\Ban;
use App\Models\Club;
use App\Models\ClubCategory;
use App\Models\ClubMember;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

/**
 * ClubService – toàn bộ logic nghiệp vụ liên quan đến câu lạc bộ
 * (Controller chỉ gọi service, không xử lý query trực tiếp).
 */
class ClubService
{
    /**
     * Lấy danh sách CLB đang hoạt động, có hỗ trợ tìm kiếm & lọc thể loại.
     *
     * @param  string|null $search      Từ khoá tìm kiếm
     * @param  int|null    $categoryId  ID thể loại cần lọc
     * @param  int         $perPage     Số bản ghi mỗi trang
     */
    public function getPaginatedClubs(
        ?string $search,
        ?int $categoryId,
        int $perPage = 12
    ): LengthAwarePaginator {
        return Club::with('category')
            ->active()
            ->when($search, fn ($q, $s) => $q->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('short_description', 'like', "%{$s}%");
            }))
            ->when($categoryId, fn ($q, $id) => $q->where('club_category_id', $id))
            ->orderBy('name')
            ->paginate($perPage)
            ->withQueryString();
    }

    /** Lấy tất cả danh mục thể loại (dùng cho select/filter). */
    public function getAllCategories(): Collection
    {
        return ClubCategory::orderBy('name')->get();
    }

    /**
     * Lấy chi tiết một CLB theo slug, kèm ban chủ nhiệm.
     * Ném ModelNotFoundException nếu không tìm thấy.
     */
    public function getClubBySlug(string $slug): Club
    {
        return Club::with(['category', 'boardMembers'])
            ->active()
            ->where('slug', $slug)
            ->firstOrFail();
    }

    /** Lấy CLB theo ID cho giao diện quản lý, không lọc theo status. */
    public function getClubById(int $clubId): Club
    {
        return Club::with('category')->findOrFail($clubId);
    }

    /**
     * Lấy danh sách thành viên của một CLB có phân trang, kèm theo ban đã phân.
     * Sắp xếp: ban chủ nhiệm lên trước, sau đó theo sort_order.
     *
     * @param  int $clubId   ID câu lạc bộ
     * @param  int $perPage  Số bản ghi mỗi trang
     */
    public function getClubMembersForManager(int $clubId, int $perPage = 20): LengthAwarePaginator
    {
        return ClubMember::with(['user', 'bans'])
            ->where('club_id', $clubId)
            ->orderByDesc('is_board')
            ->orderBy('sort_order')
            ->orderBy('full_name')
            ->paginate($perPage);
    }

    /**
     * Lấy danh sách ban trực thuộc một CLB, sắp xếp theo tên.
     *
     * @param  int $clubId
     */
    public function getBansByClub(int $clubId): Collection
    {
        return Ban::where('club_id', $clubId)->orderBy('name')->get();
    }

    /**
     * Cập nhật chức vụ, vai trò ban chủ nhiệm và phân ban của một thành viên.
     * Nếu có ban_ids thì sync toàn bộ danh sách ban.
     *
     * @param  int   $memberId
     * @param  int   $clubId
     * @param  array $data  Dữ liệu đã validate từ UpdateMemberRoleRequest
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function updateMemberRole(int $memberId, int $clubId, array $data): ClubMember
    {
        $member = ClubMember::where('id', $memberId)
                            ->where('club_id', $clubId)
                            ->firstOrFail();

        $member->update([
            'position'      => $data['position'],
            'is_board'      => $data['is_board'],
            'sort_order'    => $data['sort_order']    ?? $member->sort_order,
            'academic_year' => $data['academic_year'] ?? $member->academic_year,
        ]);

        // Sync phân ban nếu có ban_ids trong request (kể cả mảng rỗng = bỏ hết ban)
        if (array_key_exists('ban_ids', $data)) {
            $validBanIds = Ban::where('club_id', $clubId)
                              ->whereIn('id', (array) $data['ban_ids'])
                              ->pluck('id')
                              ->all();
            $member->bans()->sync($validBanIds);
        }

        return $member->load('bans')->refresh();
    }

    /**
     * Xoá thành viên khỏi CLB.
     *
     * @param  int $memberId
     * @param  int $clubId
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function removeMember(int $memberId, int $clubId): bool
    {
        $member = ClubMember::where('id', $memberId)
                            ->where('club_id', $clubId)
                            ->firstOrFail();

        $deleted = (bool) $member->delete();

        if ($deleted) {
            Club::where('id', $clubId)
                ->where('member_count', '>', 0)
                ->decrement('member_count');
        }

        return $deleted;
    }

    /**
     * Lấy danh sách CLB cho trang Admin, hỗ trợ lọc theo trạng thái và tìm kiếm tên.
     *
     * @param  array{status?: string, search?: string} $filters
     */
    public function getClubsForAdmin(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return Club::with(['category', 'boardMembers'])
            ->when(
                isset($filters['status']) && $filters['status'] !== 'all',
                fn ($q) => $q->where('status', $filters['status'])
            )
            ->when(
                isset($filters['search']) && $filters['search'] !== '',
                fn ($q) => $q->where('name', 'like', '%' . $filters['search'] . '%')
            )
            ->orderByRaw("FIELD(status, 'pending', 'active', 'inactive')")
            ->orderBy('name')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Chuyển đổi trạng thái CLB: active ↔ inactive (không áp dụng cho pending).
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function toggleStatus(int $clubId): Club
    {
        $club = Club::findOrFail($clubId);

        $club->status = $club->status === Club::STATUS_ACTIVE
            ? Club::STATUS_INACTIVE
            : Club::STATUS_ACTIVE;

        $club->save();

        return $club;
    }

    /**
     * Duyệt CLB đang ở trạng thái pending, chuyển sang active và ghi nhận thời điểm duyệt.
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     * @throws \InvalidArgumentException  Khi CLB không ở trạng thái pending
     */
    public function approveClub(int $clubId): Club
    {
        $club = Club::findOrFail($clubId);

        if ($club->status !== Club::STATUS_PENDING) {
            throw new \InvalidArgumentException("CLB #{$clubId} không ở trạng thái chờ duyệt.");
        }

        $club->update([
            'status'      => Club::STATUS_ACTIVE,
            'approved_at' => now(),
        ]);

        return $club;
    }

    /** Trả về số lượng CLB theo từng trạng thái, dùng cho badge bộ lọc Admin. */
    public function getStatusCounts(): array
    {
        $counts = Club::toBase()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();

        return [
            'all'      => array_sum($counts),
            'active'   => $counts[Club::STATUS_ACTIVE]   ?? 0,
            'inactive' => $counts[Club::STATUS_INACTIVE] ?? 0,
            'pending'  => $counts[Club::STATUS_PENDING]  ?? 0,
        ];
    }

    /**
     * Tạo ban mới trực thuộc một CLB.
     *
     * @param  int   $clubId
     * @param  array $data  Dữ liệu đã validate từ BanRequest (name, description)
     */
    public function createBan(int $clubId, array $data): Ban
    {
        return Ban::create([
            'club_id'     => $clubId,
            'name'        => $data['name'],
            'description' => $data['description'] ?? null,
        ]);
    }

    /**
     * Cập nhật thông tin ban, kiểm tra IDOR theo club_id.
     *
     * @param  int   $banId
     * @param  int   $clubId
     * @param  array $data  Dữ liệu đã validate từ BanRequest
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function updateBan(int $banId, int $clubId, array $data): Ban
    {
        $ban = Ban::where('id', $banId)
                  ->where('club_id', $clubId)
                  ->firstOrFail();

        $ban->update([
            'name'        => $data['name'],
            'description' => $data['description'] ?? $ban->description,
        ]);

        return $ban->refresh();
    }

    /**
     * Xoá ban khỏi CLB, kiểm tra IDOR theo club_id.
     *
     * @param  int $banId
     * @param  int $clubId
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function deleteBan(int $banId, int $clubId): bool
    {
        $ban = Ban::where('id', $banId)
                  ->where('club_id', $clubId)
                  ->firstOrFail();

        return (bool) $ban->delete();
    }

    /**
     * Đồng bộ danh sách ban cho một thành viên CLB (sync toàn bộ).
     * Chỉ cho phép ban thuộc đúng CLB đó (chống IDOR cross-club).
     *
     * @param  int   $memberId
     * @param  int   $clubId
     * @param  array $banIds  Danh sách ban_id cần phân (mảng rỗng = bỏ hết ban)
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function syncMemberBans(int $memberId, int $clubId, array $banIds): ClubMember
    {
        $member = ClubMember::where('id', $memberId)
                            ->where('club_id', $clubId)
                            ->firstOrFail();

        $validBanIds = Ban::where('club_id', $clubId)
                          ->whereIn('id', $banIds)
                          ->pluck('id')
                          ->all();

        $member->bans()->sync($validBanIds);

        return $member->load('bans')->refresh();
    }

    /**
     * Tiếp nhận thành viên mới vào CLB và tự động phân ban (UC7).
     * Nếu user_id đã là thành viên CLB, ném InvalidArgumentException.
     *
     * @param  int   $clubId
     * @param  array $data  Dữ liệu đã validate từ OnboardMemberRequest
     * @throws \InvalidArgumentException  Khi user_id đã tồn tại trong CLB
     */
    public function onboardMember(int $clubId, array $data): ClubMember
    {
        if (!empty($data['user_id'])) {
            $exists = ClubMember::where('club_id', $clubId)
                                ->where('user_id', $data['user_id'])
                                ->exists();

            if ($exists) {
                throw new \InvalidArgumentException('Người dùng này đã là thành viên của câu lạc bộ.');
            }
        }

        $member = ClubMember::create([
            'club_id'       => $clubId,
            'user_id'       => $data['user_id']    ?? null,
            'full_name'     => $data['full_name'],
            'email'         => $data['email']       ?? null,
            'position'      => $data['position']    ?? null,
            'is_board'      => $data['is_board']    ?? false,
            'sort_order'    => $data['sort_order']  ?? 0,
            'academic_year' => $data['academic_year'] ?? null,
            'joined_at'     => $data['joined_at']   ?? now(),
            'status'        => $data['status']      ?? ClubMember::STATUS_ACTIVE,
        ]);

        if (!empty($data['ban_ids'])) {
            $validBanIds = Ban::where('club_id', $clubId)
                              ->whereIn('id', (array) $data['ban_ids'])
                              ->pluck('id')
                              ->all();

            $member->bans()->sync($validBanIds);
        }

        Club::where('id', $clubId)->increment('member_count');

        return $member->load('bans');
    }
}
