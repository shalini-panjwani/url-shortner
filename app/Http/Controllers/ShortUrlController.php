<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Company;
use App\Models\ShortUrl;
use App\Models\User;
use App\Services\ShortUrlService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ShortUrlController extends Controller
{
    public function __construct(private ShortUrlService $shortUrlService) {}

    public function index(): View|RedirectResponse
    {
        $user = Auth::user();

        if (! $user->canViewShortUrlList()) {
            abort(403);
        }

        $shortUrls = ShortUrl::query()
            ->with(['user', 'company'])
            ->visibleTo($user)
            ->latest()
            ->paginate(10, ['*'], 'urls_page');

        return view('short-urls.index', [
            'shortUrls' => $shortUrls,
            'canCreate' => $user->canCreateShortUrls(),
        ]);
    }

    public function create(): View|RedirectResponse
    {
        $user = Auth::user();

        if (! $user->canCreateShortUrls()) {
            abort(403);
        }

        return view('short-urls.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if (! $user->canCreateShortUrls()) {
            abort(403);
        }

        $validated = $request->validate([
            'long_url' => ['required', 'url'],
        ]);

        $this->shortUrlService->create(
            $validated['long_url'],
            $user->id,
            $user->company_id
        );

        $redirectRoute = $user->role === UserRole::Admin
            ? 'team.index'
            : 'short-urls.index';

        return redirect()
            ->route($redirectRoute)
            ->with('success', 'Short URL created successfully.');
    }

    public function redirect(string $code): RedirectResponse
    {
        $longUrl = $this->shortUrlService->resolveAndRedirect($code);

        return redirect()->away($longUrl);
    }
}
