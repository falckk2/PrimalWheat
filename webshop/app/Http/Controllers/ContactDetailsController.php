<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactDetailsRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Contact information + address — required before using the marketplace,
 * requests or messaging.
 */
class ContactDetailsController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.contact-details', [
            'profile' => $request->user()->profile,
        ]);
    }

    public function update(ContactDetailsRequest $request): RedirectResponse
    {
        $request->user()->profile()->updateOrCreate(
            ['user_id' => $request->user()->id],
            $request->validated(),
        );

        return back()->with('status', __('Contact details saved.'));
    }
}
