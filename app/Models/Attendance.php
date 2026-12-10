<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable('jiri_id', 'contact_id', 'role', 'token')]
class Attendance extends Model
{
    public function jiri(): BelongsTo
    {
        return $this->belongsTo(Jiri::class);
    }

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }
}
