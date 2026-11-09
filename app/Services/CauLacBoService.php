<?php

namespace App\Services;

use App\Models\CauLacBo;
use App\Models\SuKien;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class CauLacBoService
{
    /**
     * @return array{
     *     clubs: Collection<int, CauLacBo>,
     *     categories: array<int, int>,
     *     categoryCounts: array<int, int>,
     *     search: string,
     *     filter: string,
     *     stats: array{clubs: int, activeClubs: int, events: int}
     * }
     */
    public function getManagementData(?string $search, ?string $filter, ?string $category): array
    {
        $allClubs = CauLacBo::query()->orderByDesc('NgayTao')->orderByDesc('MaCLB')->get();
        $clubIds = $allClubs->pluck('MaCLB');
        $eventsByClub = SuKien::query()
            ->whereIn('MaCLB', $clubIds)
            ->orderByDesc('ThoiGianBatDau')
            ->orderByDesc('MaSuKien')
            ->get()
            ->groupBy('MaCLB');

        foreach ($allClubs as $club) {
            $clubEvents = $eventsByClub->get($club->MaCLB, collect());
            $club->setAttribute('events_count', $clubEvents->count());
            $club->setAttribute('latest_event', $clubEvents->first());
            $club->setAttribute('is_active', $this->isActive($club->TrangThai));
        }

        $search = trim($search ?? '');
        $filter = $filter === 'active' ? 'active' : 'all';
        $clubs = $allClubs;

        if ($search !== '') {
            $normalizedSearch = Str::lower($search);
            $clubs = $clubs->filter(fn (CauLacBo $club): bool => str_contains(Str::lower($club->TenCLB), $normalizedSearch)
                || str_contains((string) $club->MaCLB, $search)
                || str_contains(Str::lower((string) $club->MaDanhMucCLB), $normalizedSearch));
        }

        if ($filter === 'active') {
            $clubs = $clubs->where('is_active', true);
        }

        if ($category !== null && ctype_digit($category)) {
            $clubs = $clubs->where('MaDanhMucCLB', (int) $category);
        }

        return [
            'clubs' => $clubs->values(),
            'categories' => $allClubs->pluck('MaDanhMucCLB')->filter()->unique()->sort()->values()->all(),
            'categoryCounts' => $allClubs->countBy('MaDanhMucCLB')->all(),
            'search' => $search,
            'filter' => $filter,
            'stats' => [
                'clubs' => $allClubs->count(),
                'activeClubs' => $allClubs->where('is_active', true)->count(),
                'events' => SuKien::query()->whereNotNull('MaCLB')->count(),
            ],
        ];
    }

    public function getAll(): Collection
    {
        return CauLacBo::query()->orderByDesc('NgayTao')->orderByDesc('MaCLB')->get();
    }

    public function getById(string $maCLB): CauLacBo
    {
        return CauLacBo::findOrFail($maCLB);
    }

    public function create(array $data): CauLacBo
    {
        $storedPaths = [];

        try {
            foreach ($this->imageDirectories() as $field => $directory) {
                if (($data[$field] ?? null) instanceof UploadedFile) {
                    $storedPath = $this->storeImage($data[$field], $directory);
                    $storedPaths[] = $storedPath;
                    $data[$field] = Storage::disk('public')->url($storedPath);
                }
            }

            return CauLacBo::create($data);
        } catch (Throwable $exception) {
            $this->deleteStoredImages($storedPaths);

            throw $exception;
        }
    }

    public function update(string $maCLB, array $data): CauLacBo
    {
        $cauLacBo = $this->getById($maCLB);
        $storedPaths = [];
        $oldImageUrls = [];

        try {
            foreach ($this->imageDirectories() as $field => $directory) {
                if (($data[$field] ?? null) instanceof UploadedFile) {
                    $oldImageUrls[] = $cauLacBo->{$field};
                    $storedPath = $this->storeImage($data[$field], $directory);
                    $storedPaths[] = $storedPath;
                    $data[$field] = Storage::disk('public')->url($storedPath);
                }
            }

            $cauLacBo->update($data);
        } catch (Throwable $exception) {
            $this->deleteStoredImages($storedPaths);

            throw $exception;
        }

        foreach ($oldImageUrls as $oldImageUrl) {
            $this->deleteManagedImage($oldImageUrl);
        }

        return $cauLacBo;
    }

    public function delete(string $maCLB): bool
    {
        return DB::transaction(function () use ($maCLB): bool {
            $club = $this->getById($maCLB);
            SuKien::query()->where('MaCLB', $club->MaCLB)->update(['MaCLB' => null]);

            return (bool) $club->delete();
        });
    }

    private function isActive(?string $status): bool
    {
        $normalized = Str::lower(Str::ascii(str_replace('_', ' ', $status ?? '')));

        return str_contains($normalized, 'active') || str_contains($normalized, 'hoat dong');
    }

    /**
     * @return array<string, string>
     */
    private function imageDirectories(): array
    {
        return [
            'URLLogo' => 'clubs/logos',
            'URLAnhNen' => 'clubs/backgrounds',
        ];
    }

    private function storeImage(UploadedFile $image, string $directory): string
    {
        $path = $image->store($directory, 'public');

        if ($path === false) {
            throw new \RuntimeException('Không thể lưu ảnh câu lạc bộ vào bộ nhớ.');
        }

        return $path;
    }

    /**
     * @param  array<int, string>  $paths
     */
    private function deleteStoredImages(array $paths): void
    {
        foreach ($paths as $path) {
            if (! Storage::disk('public')->delete($path)) {
                Log::warning('Could not delete an image after a club save failed.', ['path' => $path]);
            }
        }
    }

    private function deleteManagedImage(?string $url): void
    {
        if ($url === null) {
            return;
        }

        $publicDisk = Storage::disk('public');
        $path = ltrim(substr($url, strlen($publicDisk->url(''))), '/');

        if (! str_starts_with($url, $publicDisk->url('clubs/'))
            || ! preg_match('#^clubs/(?:logos|backgrounds)/[A-Za-z0-9._-]+$#', $path)) {
            return;
        }

        if ($publicDisk->exists($path) && ! $publicDisk->delete($path)) {
            Log::warning('Could not delete a replaced club image.', ['path' => $path]);
        }
    }
}
