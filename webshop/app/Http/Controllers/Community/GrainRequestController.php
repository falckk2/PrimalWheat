<?php

namespace App\Http\Controllers\Community;

use App\Http\Controllers\Controller;
use App\Models\GrainRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GrainRequestController extends Controller
{
    public function index(Request $request): View
    {
        $requests = GrainRequest::query()
            ->with(['user', 'responses'])
            ->when($request->query('grain'), fn ($q, $grain) => $q->where('grain_type', $grain))
            ->where('status', 'open')
            ->latest()
            ->paginate(15);

        return view('requests.index', ['requests' => $requests]);
    }

    public function show(GrainRequest $grainRequest): View
    {
        $grainRequest->load(['user', 'responses.user']);

        return view('requests.show', ['grainRequest' => $grainRequest]);
    }

    public function create(): View
    {
        return view('requests.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:5000'],
            'grain_type' => ['nullable', 'string', 'max:100'],
            'quantity' => ['nullable', 'string', 'max:100'],
        ]);

        $grainRequest = $request->user()->grainRequests()->create($validated + ['status' => 'open']);

        return redirect()->route('requests.show', $grainRequest)->with('status', __('Request published.'));
    }

    public function close(Request $request, GrainRequest $grainRequest): RedirectResponse
    {
        $this->authorize('close', $grainRequest);

        $grainRequest->update(['status' => 'closed']);

        return redirect()->route('requests.show', $grainRequest)->with('status', __('Request closed.'));
    }
}
