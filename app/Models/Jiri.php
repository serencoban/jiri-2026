<?php

namespace App\Models;

use App\Enums\EnumsAttendanceRole;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

#[Fillable(['name','date','begins_at','ends_at','status', 'user_id', 'slug'])]

class Jiri extends Model
{
    use HasUuids, HasFactory;

    public function contacts(): BelongsToMany
    {
        return $this->belongsToMany(Contact::class, 'attendances')
            ->withPivot(['role']);
    }

    public function evaluated(): BelongsToMany
    {
        return $this->contacts()->wherePivot('role', EnumsAttendanceRole::Evaluated->value);
    }

    public function evaluators(): BelongsToMany
    {
        return $this->contacts()->wherePivot('role', EnumsAttendanceRole::Evaluator->value);
    }

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class, 'assignments')
            ->withPivot('weight'); //sert a prendre la colonnes supp ds la table pivot
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function attendances(): belongsToMany
    {
        return $this->belongsToMany(Attendance::class, 'attendances', 'contact_id', 'jiri_id');
    }

    protected static function booted(): void
    {
        static::creating(function (Jiri $jiri) {
            $jiri->generateSlug();
        });

        static::updating(function (Jiri $jiri) {
            if ($jiri->isDirty('name')) {
                $jiri->generateSlug();
            }
        });
    }

    private function generateSlug(): void
    {
        $baseSlug = Str::slug($this->name) ?: 'jiri';
        $slug = $baseSlug;
        $number = 2;

        while (Jiri::where('slug', $slug)
            ->where('id', '!=', $this->id)
            ->exists()) {
            $slug = $baseSlug . '-' . $number;
            $number++;
        }

        $this->slug = $slug;
    }

}
