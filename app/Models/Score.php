<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['implementation_id', 'evaluator_id', 'score', 'comment'])]
class Score extends Model
{
    use HasUuids;
    public function implementation(): BelongsTo
    {
        return $this->belongsTo(Implementation::class);
    }

    public function evaluator(): BelongsTo
    {
        return $this->belongsTo(Contact::class, 'evaluator_id');
    }
}
