<?php

namespace App\Http\Controllers;

use App\Services\Settings;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * The home address. Visitors who are not signed in see the public APQ page;
 * signed-in staff and admins go straight to their own start page.
 */
class HomeController extends Controller
{
    public function __invoke(Request $request, Settings $settings): RedirectResponse|View
    {
        $user = $request->user();

        if (! $user) {
            return view('landing', [
                'email' => config('apq.contact.email'),
                'phone' => $settings->get('business.phone') ?: config('apq.contact.phone'),
            ]);
        }

        return $user->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('jobs.today');
    }
}
