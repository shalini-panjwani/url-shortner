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

        $companyShortUrls = ShortUrl::query()
            ->with(['user'])
            ->visibleTo($admin)
            ->latest()
            ->paginate(10, ['*'], 'company_urls_page');

        return view('team.index', [
            'members' => $members,
            'companyShortUrls' => $companyShortUrls,
        ]);
    }

    public function create(): View
    {
        return view('team.create', [
            'roles' => UserRole::invitableByAdmin(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $admin = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'in:'.implode(',', array_map(
                fn (UserRole $role) => $role->value,
                UserRole::invitableByAdmin()
            ))],
        ]);

        $role = UserRole::from($validated['role']);

        if (! $admin->canInviteInOwnCompany($role)) {
            abort(403, 'This role cannot be invited.');
        }

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $role,
            'company_id' => $admin->company_id,
        ]);

        return redirect()
            ->route('team.index')
            ->with('success', 'Team member invited successfully.');
    }
}
