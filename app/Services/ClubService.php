<?php

namespace App\Services;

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
            // Tìm kiếm theo tên hoặc mô tả ngắn
            ->when($search, fn ($q, $s) => $q->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('short_description', 'like', "%{$s}%");
            }))
            // Lọc theo thể loại
            ->when($categoryId, fn ($q, $id) => $q->where('club_category_id', $id))
            ->orderBy('name')
            ->paginate($perPage)
            ->withQueryString(); // Giữ query string khi phân trang
    }

    /**
     * Lấy tất cả danh mục thể loại (dùng cho select/filter).
     */
    public function getAllCategories(): Collection
    {
        return ClubCategory::orderBy('name')->get();
    }

    /**
     * Lấy chi tiết một CLB theo slug, kèm theo ban chủ nhiệm.
     * Ném ModelNotFoundException nếu không tìm thấy.
     */
    public function getClubBySlug(string $slug): Club
    {
        return Club::with(['category', 'boardMembers'])
            ->active()
            ->where('slug', $slug)
            ->firstOrFail();
    }


    /**
     * Lấy CLB theo ID cho giao diện quản lý, không lọc theo status.
     */
    public function getClubById(int $clubId): Club
    {
        return Club::with('category')->findOrFail($clubId);
    }

    /**
     * Lấy danh sách thành viên của một CLB có phân trang,
     * sắp xếp: ban chủ nhiệm lên trước, sau đó theo sort_order.
     *
     * @param  int $clubId   ID câu lạc bộ
     * @param  int $perPage  Số bản ghi mỗi trang
     */
    public function getClubMembersForManager(int $clubId, int $perPage = 20): LengthAwarePaginator
    {
        return ClubMember::with('user')
            ->where('club_id', $clubId)
            ->orderByDesc('is_board')   // Ban chủ nhiệm lên đầu
            ->orderBy('sort_order')
            ->orderBy('full_name')
            ->paginate($perPage);
    }

    /**
     * Cập nhật chức vụ và vai trò ban chủ nhiệm của một thành viên.
     *
     * @param  int   $memberId
     * @param  int   $clubId
     * @param  array $data  Dữ liệu đã validate từ UpdateMemberRoleRequest
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function updateMemberRole(int $memberId, int $clubId, array $data): ClubMember
    {
        // Xác minh thành viên thuộc CLB này trước khi cập nhật (chống IDOR)
        $member = ClubMember::where('id', $memberId)
                            ->where('club_id', $clubId)
                            ->firstOrFail();

        $member->update([
            'position'      => $data['position'],
            'is_board'      => $data['is_board'],
            'sort_order'    => $data['sort_order'] ?? $member->sort_order,
            'academic_year' => $data['academic_year'] ?? $member->academic_year,
        ]);

        return $member->refresh();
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
        // Xác minh thành viên thuộc CLB này trước khi xoá (chống IDOR)
        $member = ClubMember::where('id', $memberId)
                            ->where('club_id', $clubId)
                            ->firstOrFail();

        return (bool) $member->delete();
    }
}
