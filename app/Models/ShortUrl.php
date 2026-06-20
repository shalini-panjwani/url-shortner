<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\ShortUrlFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShortUrl extends Model
{
    /** @use HasFactory<ShortUrlFactory> */
    use HasFactory;

    protected $fillable = [
        'code',
        'long_url',
        'user_id',
        'company_id',
        'hits',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function scopeVisibleTo(Builder $query, User $viewer): Builder
    {
        return match ($viewer->role) {
            UserRole::SuperAdmin => $query->whereRaw('0 = 1'),
            UserRole::Admin => $query->where('company_id', '!=', $viewer->company_id),
            UserRole::Member => $query->where('user_id', '!=', $viewer->id),
            UserRole::Sales, UserRole::Manager => $query->where('company_id', $viewer->company_id),
        };
    }
}
