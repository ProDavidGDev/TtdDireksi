<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        return match ($user->role) {
            'unit' => redirect()->route('documents.index'),
            'legal', 'secretary' => redirect()->route('review.index'),
            'director' => redirect()->route('director.index'),
            'admin', 'superadmin' => redirect()->route('admin.users.index'),
            default => redirect()->route('home.overview'),
        };
    }
}
