<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();

        $wpSitesCount = $user->wordpressSites()->count();
        $bloggerSitesCount = $user->bloggerSites()->count();
        $articlesCount = $user->articles()->count();

        return view('profile.edit', [
            'user' => $user,
            'wpSitesCount' => $wpSitesCount,
            'bloggerSitesCount' => $bloggerSitesCount,
            'articlesCount' => $articlesCount,
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account (Disabled for users; only SuperAdmin can delete accounts).
     */
    public function destroy(Request $request): RedirectResponse
    {
        abort(403, 'Penghapusan akun pengguna secara mandiri telah dinonaktifkan. Silakan hubungi SuperAdmin.');
    }
}
