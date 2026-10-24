<?php

namespace App\Services;

use App\Models\Club;
use App\Models\ClubCategory;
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
}
