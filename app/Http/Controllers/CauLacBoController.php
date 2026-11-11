<?php

namespace App\Http\Controllers;

use App\Http\Requests\CauLacBoRequest;
use App\Models\NguoiDung;
use App\Services\CauLacBoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CauLacBoController extends Controller
{
    public function __construct(private readonly CauLacBoService $cauLacBoService) {}

    public function index(Request $request): View
    {
        $user = $request->user() instanceof NguoiDung ? $request->user() : null;

        if ($request->query('tab') === 'joined') {
            return view('caulacbo.index', [
                'tab' => 'joined',
                ...$this->cauLacBoService->getJoinedClubsData($request->query('q'), $user),
            ]);
        }

        return view('caulacbo.index', $this->cauLacBoService->getManagementData(
            $request->query('q'),
            $request->query('filter'),
            $request->query('category'),
        ) + [
            'tab' => 'managed',
            'joinedClubCount' => $this->cauLacBoService->getJoinedClubCount($user),
        ]);
    }

    public function members(Request $request, string $caulacbo): View
    {
        return view('caulacbo.members', [
            ...$this->cauLacBoService->getClubMembersData(
                $caulacbo,
                $request->query('q'),
                $request->query('role'),
                $request->query('status'),
            ),
            'managementNavigation' => $this->cauLacBoService->getManagementNavigationData((int) $caulacbo),
        ]);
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
