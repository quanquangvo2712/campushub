<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClubSearchRequest;
use App\Services\ClubService;
use Illuminate\View\View;

/**
 * Controller hiển thị danh sách CLB và trang chi tiết CLB cho sinh viên.
 * Không chứa logic nghiệp vụ – toàn bộ uỷ quyền cho ClubService.
 */
class ClubController extends Controller
{
    public function __construct(
        private readonly ClubService $clubService
    ) {}

    /**
     * Hiển thị danh sách CLB (kèm tìm kiếm & lọc thể loại).
     * GET /clubs
     */
    public function index(ClubSearchRequest $request): View
    {
        // Lấy tham số đã được validate từ Form Request
        $search     = $request->string('search')->toString() ?: null;
        $categoryId = $request->integer('category_id') ?: null;

        // Gọi service để lấy dữ liệu – Controller không query trực tiếp
        $clubs      = $this->clubService->getPaginatedClubs($search, $categoryId);
        $categories = $this->clubService->getAllCategories();

        return view('clubs.index', compact('clubs', 'categories', 'search', 'categoryId'));
    }

    /**
     * Hiển thị chi tiết thông tin một CLB theo slug.
     * GET /clubs/{slug}
     */
    public function show(string $slug): View
    {
        // Service sẽ ném 404 nếu CLB không tồn tại hoặc không active
        $club = $this->clubService->getClubBySlug($slug);

        return view('clubs.show', compact('club'));
    }
}
