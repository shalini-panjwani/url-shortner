<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\ShortUrl;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class TeamController extends Controller
{
    public function index(): View
    {
        $admin = Auth::user();

        $members = User::query()
            ->where('company_id', $admin->company_id)
            ->orderBy('name')
            ->get()
            ->map(function (User $user) {
                return [
                    'user' => $user,
                    'total_urls' => $user->shortUrls()->count(),
                    'total_hits' => $user->shortUrls()->sum('hits'),
                ];
            });

        $shortUrls = ShortUrl::query()
            ->with(['user', 'company'])
            ->visibleTo($admin)
            ->latest()
            ->paginate(10, ['*'], 'urls_page');

        return view('team.index', [
            'members' => $members,
            'shortUrls' => $shortUrls,
        ]);
    }

    public function create(): View
    {
        return view('team.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $admin = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'role' => ['required', 'in:'.implode(',', array_map(
                fn (UserRole $role) => $role->value,
                UserRole::invitableByAdmin()
            ))],
        ]);

        $role = UserRole::from($validated['role']);

        if (! $admin->canInviteInOwnCompany($role)) {
            abort(403, 'Admin cannot invite another Admin in their own company.');
        }

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make('password'),
            'role' => $role,
            'company_id' => $admin->company_id,
        ]);

        return redirect()
            ->route('team.index')
            ->with('success', 'Team member invited successfully as Member. Default password is "password".');
    }
}
