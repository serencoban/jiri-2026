<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Implementation extends Model
{
    public function assignments(): BelongsTo
    {
        return $this->belongsTo(Assignment::class);
    }
}
