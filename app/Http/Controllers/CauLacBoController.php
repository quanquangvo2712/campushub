<?php

namespace App\Http\Controllers;

use App\Http\Requests\CauLacBoRequest;
use App\Services\CauLacBoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CauLacBoController extends Controller
{
    public function __construct(private readonly CauLacBoService $cauLacBoService) {}

    public function index(Request $request): View
    {
        return view('caulacbo.index', $this->cauLacBoService->getManagementData(
            $request->query('q'),
            $request->query('filter'),
            $request->query('category'),
        ));
    }

    public function store(CauLacBoRequest $request): RedirectResponse
    {
        $club = $this->cauLacBoService->create($request->validated());

        return redirect()
            ->route('caulacbo.index')
            ->withFragment('club-'.$club->MaCLB)
            ->with('success', 'Đã tạo câu lạc bộ.');
    }

    public function update(CauLacBoRequest $request, string $caulacbo): RedirectResponse
    {
        $this->cauLacBoService->update($caulacbo, $request->validated());

        return redirect()->route('caulacbo.index')->with('success', 'Đã cập nhật câu lạc bộ.');
    }

    public function destroy(string $caulacbo): RedirectResponse
    {
        $this->cauLacBoService->delete($caulacbo);

        return redirect()->route('caulacbo.index')->with('success', 'Đã xóa câu lạc bộ.');
    }
}
