<?php

namespace App\Services;

use App\Models\SuKien;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

class SuKienService
{
    /**
     * Lấy toàn bộ danh sách sự kiện sắp xếp mới nhất.
     */
    public function getAll(): Collection
    {
        return SuKien::query()->latest('created_at')->latest('MaSuKien')->get();
    }

    /**
     * @return array{
     *     suKiens: LengthAwarePaginator,
     *     filter: ?string,
     *     starredOnly: bool,
     *     search: string,
     *     counts: array{all: int, starred: int, statuses: array<string, int>},
     *     statuses: array<int, string>
     * }
     */
    public function getIndexData(?string $statusFilter, ?string $search, bool $starredOnly = false, ?int $clubId = null): array
    {
        $search = trim($search ?? '');
        $scopeQuery = SuKien::query();

        if ($clubId !== null) {
            $scopeQuery->where('MaCLB', $clubId);
        }

        $statuses = (clone $scopeQuery)
            ->whereNotNull('TrangThai')
            ->distinct()
            ->orderBy('TrangThai')
            ->pluck('TrangThai')
            ->all();

        if ($statusFilter !== null && ! in_array($statusFilter, $statuses, true)) {
            $statusFilter = null;
        }

        $query = (clone $scopeQuery)->latest('created_at')->latest('MaSuKien');

        if ($starredOnly) {
            $query->where('DaDanhDau', true);
        } elseif ($statusFilter !== null) {
            $query->where('TrangThai', $statusFilter);
        }

        if ($search !== '') {
            $query->where(function ($query) use ($search): void {
                $query->where('TenSuKien', 'like', "%{$search}%")
                    ->orWhere('DiaDiem', 'like', "%{$search}%");

                if (ctype_digit($search)) {
                    $query->orWhere('MaSuKien', (int) $search);
                }
            });
        }

        $statusCounts = (clone $scopeQuery)
            ->selectRaw('TrangThai, COUNT(*) AS aggregate')
            ->groupBy('TrangThai')
            ->pluck('aggregate', 'TrangThai')
            ->all();

        return [
            'suKiens' => $query->paginate(10)->withQueryString(),
            'filter' => $statusFilter,
            'starredOnly' => $starredOnly,
            'search' => $search,
            'counts' => [
                'all' => (clone $scopeQuery)->count(),
                'starred' => (clone $scopeQuery)->where('DaDanhDau', true)->count(),
                'statuses' => $statusCounts,
            ],
            'statuses' => $statuses,
        ];
    }

    /**
     * @return array{suKien: SuKien}
     */
    public function getEditData(string $maSuKien): array
    {
        return ['suKien' => $this->getById($maSuKien)];
    }

    /**
     * Tìm sự kiện theo mã, nếu không thấy tự bắn lỗi 404.
     */
    public function getById(string $maSuKien): SuKien
    {
        return SuKien::findOrFail($maSuKien);
    }

    public function create(array $data): SuKien
    {
        $image = $data['URLAnhNen'] ?? null;
        $storedPath = $image instanceof UploadedFile ? $this->storeBackgroundImage($image) : null;

        if ($storedPath !== null) {
            $data['URLAnhNen'] = Storage::disk('public')->url($storedPath);
        }

        try {
            return SuKien::create($data);
        } catch (Throwable $exception) {
            if ($storedPath !== null) {
                Storage::disk('public')->delete($storedPath);
            }

            throw $exception;
        }
    }

    public function update(string $maSuKien, array $data): SuKien
    {
        $suKien = $this->getById($maSuKien);
        $image = $data['URLAnhNen'] ?? null;
        $oldImageUrl = $suKien->URLAnhNen;
        $storedPath = $image instanceof UploadedFile ? $this->storeBackgroundImage($image) : null;

        if ($storedPath !== null) {
            $data['URLAnhNen'] = Storage::disk('public')->url($storedPath);
        } elseif (! is_string($image)) {
            unset($data['URLAnhNen']);
        }

        try {
            $suKien->update($data);
        } catch (Throwable $exception) {
            if ($storedPath !== null) {
                Storage::disk('public')->delete($storedPath);
            }

            throw $exception;
        }

        if ($storedPath !== null) {
            $this->deleteStoredBackgroundImage($oldImageUrl);
        }

        return $suKien;
    }

    private function storeBackgroundImage(UploadedFile $image): string
    {
        $path = $image->store('events/backgrounds', 'public');

        if ($path === false) {
            throw new \RuntimeException('Không thể lưu ảnh nền sự kiện vào bộ nhớ.');
        }

        return $path;
    }

    private function deleteStoredBackgroundImage(?string $url): void
    {
        $publicDisk = Storage::disk('public');
        $managedUrlPrefix = $publicDisk->url('events/backgrounds/');

        if ($url === null || ! str_starts_with($url, $managedUrlPrefix)) {
            return;
        }

        $path = ltrim(substr($url, strlen($publicDisk->url(''))), '/');

        if ($path !== '' && $publicDisk->exists($path) && ! $publicDisk->delete($path)) {
            Log::warning('Could not delete replaced event background image.', ['path' => $path]);
        }
    }

    public function delete(string $maSuKien): bool
    {
        return $this->getById($maSuKien)->delete();
    }

    /**
     * @param  array<int, int>  $ids
     */
    public function setMarked(array $ids, bool $marked): int
    {
        return SuKien::whereIn('MaSuKien', $ids)->update(['DaDanhDau' => $marked]);
    }

    /**
     * @param  array<int, int>  $ids
     */
    public function deleteMany(array $ids): int
    {
        return SuKien::whereIn('MaSuKien', $ids)->delete();
    }

    /**
     * @param  array<int, int>  $ids
     */
    public function performBulkAction(array $ids, string $action): string
    {
        if ($action === 'delete') {
            $this->deleteMany($ids);

            return 'Đã xóa các sự kiện được chọn.';
        }

        $marked = $action === 'mark';
        $this->setMarked($ids, $marked);

        return $marked
            ? 'Đã đánh dấu các sự kiện được chọn.'
            : 'Đã bỏ đánh dấu các sự kiện được chọn.';
    }
}
