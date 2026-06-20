<?php

namespace App\Services;

use App\Models\ShortUrl;
use Illuminate\Support\Str;

class ShortUrlService
{
    public function create(string $longUrl, int $userId, int $companyId): ShortUrl
    {
        do {
            $code = Str::lower(Str::random(8));
        } while (ShortUrl::where('code', $code)->exists());

        return ShortUrl::create([
            'code' => $code,
            'long_url' => $longUrl,
            'user_id' => $userId,
            'company_id' => $companyId,
        ]);
    }

    public function resolveAndRedirect(string $code): string
    {
        $shortUrl = ShortUrl::where('code', $code)->firstOrFail();
        $shortUrl->increment('hits');

        return $shortUrl->long_url;
    }
}
