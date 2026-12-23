<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['jiri_id', 'student_id', 'delib_score'])]
class Deliberation extends Model
{
    use HasUuids;

    public function jiri(): BelongsTo
    {
        return $this->belongsTo(Jiri::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Contact::class, 'student_id');
    }
}
