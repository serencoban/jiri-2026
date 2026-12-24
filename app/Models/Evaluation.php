<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable('jiri_id', 'student_id', 'evaluator_id', 'submitted_at')]
class Evaluation extends Model
{
    protected $casts = [
        'submitted_at' => 'datetime',
    ];

    public function jiri()
    {
        return $this->belongsTo(Jiri::class);
    }

    public function student()
    {
        return $this->belongsTo(Contact::class, 'student_id');
    }

    public function evaluator()
    {
        return $this->belongsTo(Contact::class, 'evaluator_id');
    }
}
