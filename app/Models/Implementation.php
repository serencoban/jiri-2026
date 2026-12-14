<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
#[Fillable('assignment_id', 'contact_id', 'links')]
class Implementation extends Model
{
    public function assignments(): BelongsTo
    {
        return $this->belongsTo(Assignment::class);
    }
}
