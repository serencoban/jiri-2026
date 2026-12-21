<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Score extends Model
{
    public function implementation(): BelongsTo
    {
        return $this->belongsTo(Implementation::class);
    }

    public function evaluator(): BelongsTo
    {
        return $this->belongsTo(Contact::class, 'evaluator_id');
    }
}
