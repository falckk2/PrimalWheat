<?php

namespace App\Http\Controllers\Community;

use App\Http\Controllers\Controller;
use App\Models\GrainRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class GrainRequestResponseController extends Controller
{
    public function store(Request $request, GrainRequest $grainRequest): RedirectResponse
    {
        $this->authorize('respond', $grainRequest);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:5000'],
        ]);

        $grainRequest->responses()->create([
            'user_id' => $request->user()->id,
            'body' => $validated['body'],
        ]);

        return redirect()->route('requests.show', $grainRequest)->with('status', __('Response posted.'));
    }
}
