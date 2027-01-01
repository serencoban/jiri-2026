<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable(['firstname', 'lastname', 'email', 'image', 'user_id', 'slug', 'archived_at'])]
class Contact extends Model
{
    use HasUuids, HasFactory;

    public function users(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function jiris(): BelongsToMany
    {
        return $this->belongsToMany(Jiri::class, 'attendances','contact_id', 'jiri_id');

    }

    public function assignments(): BelongsToMany
    {
        return $this->belongsToMany(Assignment::class, 'implementations', 'contact_id', 'assignment_id');
    }

    public function attendances(): belongsToMany
    {
        return $this->belongsToMany(Attendance::class, 'attendances', 'contact_id', 'jiri_id');
    }

    public function implementations(): HasMany
    {
        return $this->hasMany(Implementation::class);
    }

    public function scores(): HasMany
    {
        return $this->hasMany(Score::class, 'evaluator_id');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected static function booted(): void
    {
        static::creating(function (Contact $contact) {
            if (!empty($contact->slug)) {
                return;
            }

            $baseSlug = Str::slug($contact->firstname . ' ' . $contact->lastname) ?: 'contact';
            $slug = $baseSlug;
            $number = 2;

            while (Contact::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $number;
                $number++;
            }

            $contact->slug = $slug;
        });
    }
}
