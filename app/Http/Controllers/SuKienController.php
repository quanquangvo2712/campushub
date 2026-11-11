<?php

namespace App\Http\Controllers;

use App\Http\Requests\BulkSuKienRequest;
use App\Http\Requests\SuKienRequest;
use App\Services\CauLacBoService;
use App\Services\SuKienService;
use Illuminate\Http\Request;

class SuKienController extends Controller
{
    protected SuKienService $suKienService;

    public function __construct(
        SuKienService $suKienService,
        protected CauLacBoService $cauLacBoService,
    ) {
        $this->suKienService = $suKienService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        return view('sukien.index', [
            ...$this->suKienService->getIndexData(
                $request->query('trang_thai'),
                $request->query('q'),
                $request->boolean('marked'),
                $request->integer('ma_clb') ?: null,
            ),
            'managementNavigation' => $this->cauLacBoService->getManagementNavigationData(
                $request->integer('ma_clb') ?: null,
            ),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('sukien.create');
    }

    public function show(string $id)
    {
        return view('sukien.show', [
            'suKien' => $this->suKienService->getById($id),
        ]);
    }

    public function attendance(string $id)
    {
        return view('sukien.attendance', [
            'suKien' => $this->suKienService->getById($id),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SuKienRequest $request)
    {
        $event = $this->suKienService->create($request->validated());

        return redirect()->route('sukien.index', $event->MaCLB ? ['ma_clb' => $event->MaCLB] : [])
            ->with('success', 'Đã thêm sự kiện thành công!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('sukien.edit', $this->suKienService->getEditData($id));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SuKienRequest $request, string $id)
    {
        $event = $this->suKienService->update($id, $request->validated());

        return redirect()->route('sukien.index', $event->MaCLB ? ['ma_clb' => $event->MaCLB] : [])
            ->with('success', 'Đã cập nhật sự kiện thành công!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $clubId = $this->suKienService->deleteAndGetClubId($id);

        return redirect()->route('sukien.index', $clubId ? ['ma_clb' => $clubId] : [])
            ->with('success', 'Đã xóa sự kiện thành công!');
    }

    public function bulk(BulkSuKienRequest $request)
    {
        $validated = $request->validated();
        $message = $this->suKienService->performBulkAction(
            $validated['event_ids'],
            $validated['action'],
        );

        return redirect()->route('sukien.index', $request->only('trang_thai', 'marked', 'q', 'page', 'ma_clb'))
            ->with('success', $message);
    }
}
