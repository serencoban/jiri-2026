<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['project_id', 'jiri_id'])]
class Assignment extends Model
{
    use HasFactory, HasUuids;

    public function contacts(): BelongsToMany
    {
        return $this->belongsToMany(Contact::class, 'implementations', 'assignment_id', 'contact_id');
    }

    public function implementations(): HasMany
    {
        return $this->hasMany(Implementation::class);
    }
}
