<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Company;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function index(): View
    {
        $clients = Company::query()
            ->withCount(['users', 'shortUrls'])
            ->withSum('shortUrls', 'hits')
            ->orderBy('name')
            ->get();

        return view('clients.index', compact('clients'));
    }

    public function create(): View
    {
        return view('clients.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
        ]);

        $role = UserRole::superAdminNewClientRole();

        $company = Company::create(['name' => $validated['company_name']]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make('password'),
            'role' => $role,
            'company_id' => $company->id,
        ]);

        return redirect()
            ->route('clients.index')
            ->with('success', 'Client invited successfully as Admin. Default password is "password".');
    }
}
