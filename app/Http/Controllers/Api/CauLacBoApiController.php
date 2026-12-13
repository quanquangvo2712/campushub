<?php

namespace App\Http\Controllers\Api;

use App\Enums\NguoiDungVaiTro;
use App\Http\Controllers\Controller;
use App\Http\Requests\CauLacBoRequest;
use App\Http\Resources\CauLacBoResource;
use App\Models\NguoiDung;
use App\Services\CauLacBoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CauLacBoApiController extends Controller
{
    public function __construct(private readonly CauLacBoService $cauLacBoService) {}

    public function index(): AnonymousResourceCollection
    {
        return CauLacBoResource::collection($this->cauLacBoService->getAll());
    }

    public function show(string $caulacbo): CauLacBoResource
    {
        return new CauLacBoResource($this->cauLacBoService->getById($caulacbo));
    }

    public function store(CauLacBoRequest $request): JsonResponse
    {
        $user = $this->authenticatedUser($request);
        if ($user->VaiTro !== NguoiDungVaiTro::ADMIN) {
            abort(403, 'Chỉ Quản trị viên mới có quyền tạo câu lạc bộ trực tiếp qua API.');
        }

        return (new CauLacBoResource($this->cauLacBoService->create($request->validated())))
            ->response()
            ->setStatusCode(201);
    }

    public function update(CauLacBoRequest $request, string $caulacbo): CauLacBoResource
    {
        $user = $this->authenticatedUser($request);
        if (! $this->cauLacBoService->canManageClub($user, (int) $caulacbo)) {
            abort(403, 'Bạn không có quyền quản lý câu lạc bộ này.');
        }

        return new CauLacBoResource(
            $this->cauLacBoService->update($caulacbo, $request->validated()),
        );
    }

    public function destroy(Request $request, string $caulacbo): JsonResponse
    {
        $user = $this->authenticatedUser($request);
        if (! $this->cauLacBoService->canManageClub($user, (int) $caulacbo)) {
            abort(403, 'Bạn không có quyền quản lý câu lạc bộ này.');
        }

        $this->cauLacBoService->delete($caulacbo);

        return response()->json(['message' => 'Đã xóa câu lạc bộ thành công.']);
    }

    private function authenticatedUser(Request $request): NguoiDung
    {
        $user = $request->user();
        if (! $user instanceof NguoiDung) {
            abort(401, 'Bạn chưa đăng nhập.');
        }

        return $user;
    }
}
